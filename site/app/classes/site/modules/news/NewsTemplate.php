<?php

declare(strict_types=1);

namespace site\modules\news;

use vakata\views\Views;
use RuntimeException;
use site\helpers\Captcha;
use site\modules\subscriptions\SubscriptionsService;
use site\helpers\SubscriptionsTrait;
use vakata\http\Request;
use webpublic\components\Page;
use vakata\http\Response;
use vakata\http\Uri;
use vakata\intl\Intl;
use webpublic\components\Pagination;
use webpublic\components\ParamsContainer;
use webpublic\modules\WidgetInterface;

class NewsTemplate
{
    /**
     * @param NewsService $service
     * @param SubscriptionsService $subscriptions
     * @param Page $page
     * @param Views $views
     * @param ParamsContainer $params
     * @param Intl $intl
     * @param array<string,list<WidgetInterface>> $widgets
     */
    public function __construct(
        protected NewsService $service,
        protected SubscriptionsService $subscriptions,
        protected Page $page,
        protected Views $views,
        protected Intl $intl,
        protected ParamsContainer $params,
        protected array $widgets = []
    ) {
        $views->addFolder('news', __DIR__ . '/views');
    }
    public function get(Request $req): Response
    {
        /** @var Uri $turl */
        $turl = $req->getAttribute('turl');
        if ((int)$turl->getSegment(0)) {
            $news = $this->service->single(
                (int)$this->page->language()->lang(),
                (int)$turl->getSegment(0),
                $this->params->getArray('tags')
            );
            if (!$news) {
                throw new RuntimeException('Page not found', 404);
            }
            return new Response(
                200,
                $this->views->render(
                    'news::single',
                    [
                        'page'      => $this->page,
                        'widgets'   => $this->widgets,
                        'news'      => $news
                    ]
                )
            );
        }

        $params = [
            'term' => $req->getQuery('term') && strlen(trim($req->getQuery('term'))) ?
                trim($req->getQuery('term')) :
                null,
            'start' => $req->getQuery('start') && strtotime($req->getQuery('start')) !== false ?
                date('Y-m-d', strtotime($req->getQuery('start'))) :
                null,
            'end'   => $req->getQuery('end') && strtotime($req->getQuery('end')) !== false ?
                date('Y-m-d', strtotime($req->getQuery('end'))) :
                null
        ];

        $pagination = new Pagination(
            max(1, $req->getQuery('p', 1, 'int')),
            $this->params->getInt('count', 9) ?: 9,
            $params,
            $req->getUrl()->getRealPath(true)
        );

        [ 'count' => $count, 'items' => $items ] = $this->service->listing(
            (int)$this->page->language()->lang(),
            $params,
            $this->params->getArray('tags'),
            $this->params->getBool('image'),
            $pagination->getCurrentPage(),
            $pagination->getPerPage()
        );
        $pagination->setItemsCount($count);

        $code = Captcha::generateCode();

        return new Response(
            200,
            $this->views->render(
                'news::listing',
                [
                    'page'          => $this->page,
                    'widgets'       => $this->widgets,
                    'news'          => $items,
                    'pagination'    => $pagination,
                    'hasImage'      => $this->params->getBool('image'),
                    'top'           => $this->service->top(
                        1,
                        (int) $this->page->language()->lang(),
                        $this->params->getArray('tags'),
                        3
                    ),
                    'captcha'       => Captcha::draw($code),
                    'hash'          => $this->subscriptions->hash($code),
                    'errors'        => $req->getQuery('error', null),
                    'success'       => $req->getQuery('success', null)
                ]
            )
        );
    }
}
