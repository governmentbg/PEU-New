<?php

declare(strict_types=1);

namespace site\modules\messages;

use vakata\views\Views;
use RuntimeException;
use site\helpers\Captcha;
use site\modules\subscriptions\SubscriptionsService;
use vakata\http\Request;
use webpublic\components\Page;
use vakata\http\Response;
use vakata\http\Uri;
use webpublic\components\Pagination;
use webpublic\components\ParamsContainer;
use webpublic\modules\WidgetInterface;

class MessagesTemplate
{
    /**
     * @param MessagesService $service
     * @param SubscriptionsService $subscriptions
     * @param Page $page
     * @param Views $views
     * @param ParamsContainer $params
     * @param array<string,list<WidgetInterface>> $widgets
     */
    public function __construct(
        protected MessagesService $service,
        protected SubscriptionsService $subscriptions,
        protected Page $page,
        protected Views $views,
        protected ParamsContainer $params,
        protected array $widgets = []
    ) {
        $views->addFolder('messages', __DIR__ . '/views');
    }
    public function get(Request $req): Response
    {
        /** @var Uri $turl */
        $turl = $req->getAttribute('turl');
        if ((int)$turl->getSegment(0)) {
            $message = $this->service->single($this->page->language()->lang(), (int)$turl->getSegment(0));
            if (!$message) {
                throw new RuntimeException('Page not found', 404);
            }
            return new Response(
                200,
                $this->views->render(
                    'messages::single',
                    [
                        'page'      => $this->page,
                        'widgets'   => $this->widgets,
                        'message'   => $message
                    ]
                )
            );
        }

        $params = [
            'term' => $req->getQuery('term') && strlen(trim($req->getQuery('term'))) ?
                trim($req->getQuery('term')) :
                null,
            'start' => $req->getQuery('start') && strtotime($req->getQuery('start')) !== false ?
                date('Y-m-d', strtotime($req->getQuery('start')) ?: 0) :
                null,
            'end'   => $req->getQuery('end') && strtotime($req->getQuery('end')) !== false ?
                date('Y-m-d', strtotime($req->getQuery('end')) ?: 0) :
                null
        ];

        $pagination = new Pagination(
            max(1, $req->getQuery('p', 1, 'int')),
            $this->params->getInt('perpage', 10) ?: 10,
            $params,
            $req->getUrl()->getRealPath(true)
        );

        [ 'count' => $count, 'items' => $items ] = $this->service->listing(
            (int)$this->page->language()->lang(),
            $params,
            $pagination->getCurrentPage(),
            $pagination->getPerPage()
        );
        $pagination->setItemsCount($count);

        $code = Captcha::generateCode();

        return new Response(
            200,
            $this->views->render(
                'messages::listing',
                [
                    'page'          => $this->page,
                    'widgets'       => $this->widgets,
                    'messages'      => $items,
                    'pagination'    => $pagination,
                    'captcha'       => Captcha::draw($code),
                    'hash'          => $this->subscriptions->hash($code),
                    'errors'        => $req->getQuery('error', null),
                    'success'       => $req->getQuery('success', null)
                ]
            )
        );
    }
}
