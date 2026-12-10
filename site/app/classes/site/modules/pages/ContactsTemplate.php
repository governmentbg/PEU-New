<?php

declare(strict_types=1);

namespace site\modules\pages;

use Psr\SimpleCache\CacheInterface;
use site\exceptions\ValidationException;
use site\helpers\Captcha;
use vakata\http\Request;
use vakata\views\Views;
use webpublic\components\Page;
use vakata\http\Response;
use vakata\jwt\JWT;
use vakata\session\SessionInterface;
use webpublic\components\ParamsContainer;
use webpublic\modules\WidgetInterface;
use vakata\http\Uri;
use vakata\intl\Intl;

class ContactsTemplate
{
    /**
     * @param Page $page
     * @param Views $views
     * @param ParamsContainer $params
     * @param ContactsService $contacts
     * @param Intl $intl
     * @param array<string,list<WidgetInterface>> $widgets
     */
    public function __construct(
        protected Page $page,
        protected Views $views,
        protected ParamsContainer $params,
        protected ContactsService $contacts,
        protected Intl $intl,
        protected array $widgets = []
    ) {
        $views->addFolder('pages', __DIR__ . '/views');
    }
    protected function getMails(): array
    {
        $mails = json_decode($this->params->getNonEmptyString('mails', '') ?? '', true);

        if (!$mails) {
            $mails = [];
        }
        return array_filter(
            $mails,
            function (array $item): bool {
                return isset($item['mail']) && filter_var($item['mail'], FILTER_VALIDATE_EMAIL) &&
                    isset($item['title']) && strlen(trim($item['title']));
            }
        ) ?? [];
    }
    public function get(Request $request): Response
    {
        $code = Captcha::generateCode();

        $mails = $this->getMails();

        return new Response(
            200,
            $this->views->render(
                'pages::contacts',
                [
                    'page'          => $this->page,
                    'widgets'       => $this->widgets,
                    'contacts'      => $this->params->getNonEmptyString('contacts'),
                    'location'      => $this->params->getNonEmptyString('location'),
                    'phone'         => $this->params->getNonEmptyString('phone'),
                    'phoneText'     => $this->params->getNonEmptyString('phone_text'),
                    'mails'         => $mails,
                    'captcha'       => Captcha::draw($code),
                    'hash'          => $this->contacts->hash($code),
                    'errors'        => $request->getQuery('error', null),
                    'success'       => $request->getQuery('success', null)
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
            $this->contacts->send(
                $params,
                $this->getMails()
            );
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
                                'hash'  => $this->contacts->hash($code),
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
                                'hash'  => $this->contacts->hash($code),
                                'image' => Captcha::draw($code)
                            ]
                        ]) ?: ''
                    )->setContentTypeByExtension('json');
                } else {
                    $response->withHeader('Location', $url->get($this->page->url(), [ 'success' => 1 ]));
                }
            }

            return $response;
        }
    }
}
