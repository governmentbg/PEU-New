<?php

declare(strict_types=1);

namespace site\modules\polls;

use vakata\views\Views;
use RuntimeException;
use site\exceptions\ValidationException;
use site\helpers\Captcha;
use vakata\http\Request;
use webpublic\components\Page;
use vakata\http\Response;
use vakata\http\Uri;
use vakata\intl\Intl;
use webpublic\components\Pagination;
use webpublic\components\ParamsContainer;
use webpublic\modules\WidgetInterface;

class PollsTemplate
{
    /**
     * @param PollsService $service
     * @param Page $page
     * @param Views $views
     * @param ParamsContainer $params
     * @param Intl $intl
     * @param array<string,list<WidgetInterface>> $widgets
     */
    public function __construct(
        protected PollsService $service,
        protected Page $page,
        protected Views $views,
        protected ParamsContainer $params,
        protected Intl $intl,
        protected array $widgets = []
    ) {
        $views->addFolder('polls', __DIR__ . '/views');
    }
    public function get(Request $request): Response
    {
        /** @var Uri $turl */
        $turl = $request->getAttribute('turl');
        if ((int)$turl->getSegment(0)) {
            $poll = $this->service->single((int)$this->page->language()->lang(), (int)$turl->getSegment(0));
            if (!$poll) {
                throw new RuntimeException('Page not found', 404);
            }

            if ($turl->getSegment(1) === 'results') {
                return new Response(
                    200,
                    $this->views->render(
                        'polls::results',
                        [
                            'page'      => $this->page,
                            'widgets'   => $this->widgets,
                            'poll'      => $poll,
                            'answered'  => $this->service->getPollAnswersCount($poll->poll)
                        ]
                    )
                );
            }

            $code = Captcha::generateCode();

            return new Response(
                200,
                $this->views->render(
                    'polls::single',
                    [
                        'page'      => $this->page,
                        'widgets'   => $this->widgets,
                        'poll'      => $poll,
                        'captcha'   => Captcha::draw($code),
                        'hash'      => $this->service->hash($code),
                        'errors'    => $request->getQuery('error', null),
                        'success'   => $request->getQuery('success', null)
                    ]
                )
            );
        }

        $params = [
            'term' => $request->getQuery('term') && strlen(trim($request->getQuery('term'))) ?
                trim($request->getQuery('term')) :
                null,
            'start' => $request->getQuery('start') && strtotime($request->getQuery('start')) !== false ?
                date('Y-m-d', strtotime($request->getQuery('start')) ?: 0) :
                null,
            'end'   => $request->getQuery('end') && strtotime($request->getQuery('end')) !== false ?
                date('Y-m-d', strtotime($request->getQuery('end')) ?: 0) :
                null
        ];

        $pagination = new Pagination(
            max(1, $request->getQuery('p', 1, 'int')),
            $this->params->getInt('perpage', 9) ?: 9,
            $params,
            $request->getUrl()->getRealPath(true)
        );

        [ 'count' => $count, 'items' => $items ] = $this->service->listing(
            (int)$this->page->language()->lang(),
            $params,
            $pagination->getCurrentPage(),
            $pagination->getPerPage()
        );
        $pagination->setItemsCount($count);

        return new Response(
            200,
            $this->views->render(
                'polls::listing',
                [
                    'page'          => $this->page,
                    'widgets'       => $this->widgets,
                    'polls'         => $items,
                    'pagination'    => $pagination,
                ]
            )
        );
    }
    public function post(Request $request): Response
    {
        /** @var Uri $url */
        $url = $request->getUrl();
        $params = $request->getPost();

        $errors = [];
        $log = null;

        try {
            /** @var Uri $turl */
            $turl = $request->getAttribute('turl');
            $poll = $this->service->single((int)$this->page->language()->lang(), (int)$turl->getSegment(0));
            if (!$poll) {
                /** @phpstan-ignore finally.exitPoint */
                throw new ValidationException('polls.notfound', 404);
            }

            $this->service->submit($poll, $params);
        } catch (ValidationException $e) {
            $errors = array_filter(
                array_merge(
                    $e->getErrors(),
                    [ $e->getMessage() ]
                )
            );
        } catch (\Throwable $e) {
            $errors = [ 'errors.common' ];
            $log = 'Exception: ' . $e->getMessage() . ' in ' . $e->getFile() . ' on line ' . $e->getLine();
        } finally {
            $response = new Response();

            if (count($errors)) {
                $response->withStatus($log ? 500 : 400);

                if ($log) {
                    $response->withHeader('X-Log', $log);
                }
                if ($request->isAjax()) {
                    $code = Captcha::generateCode();
                    $response->setBody(
                        json_encode([
                            'errors' => array_map(
                                function (string $error): string {
                                    return $this->intl->get($error);
                                },
                                $errors
                            ),
                            'captcha' => [
                                'hash'  => $this->service->hash($code),
                                'image' => Captcha::draw($code)
                            ]
                        ]) ?: ''
                    )->setContentTypeByExtension('json');
                } else {
                    $response->withHeader('Location', $url->get($this->page->url(), [ 'error' => 1 ]));
                }
            } else {
                if ($request->isAjax()) {
                    $code = Captcha::generateCode();
                    $response->setBody(
                        json_encode([
                            'success' => true,
                            'captcha' => [
                                'hash'  => $this->service->hash($code),
                                'image' => Captcha::draw($code)
                            ]
                        ]) ?: ''
                    )
                        ->setContentTypeByExtension('json');
                } else {
                    $response->withHeader('Location', $url->get($this->page->url(), [ 'success' => 1 ]));
                }
            }

            /** @phpstan-ignore finally.exitPoint */
            return $response;
        }
    }
}
