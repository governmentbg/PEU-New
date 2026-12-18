<?php

declare(strict_types=1);

namespace site\modules\galleries;

use vakata\views\Views;
use RuntimeException;
use vakata\http\Request;
use webpublic\components\Page;
use vakata\http\Response;
use vakata\http\Uri;
use webpublic\components\Pagination;
use webpublic\components\ParamsContainer;
use webpublic\modules\WidgetInterface;

class GalleryTemplate
{
    /**
     * @param GalleriesService $service
     * @param Page $page
     * @param Views $views
     * @param ParamsContainer $params
     * @param array<string,list<WidgetInterface>> $widgets
     */
    public function __construct(
        protected GalleriesService $service,
        protected Page $page,
        protected Views $views,
        protected ParamsContainer $params,
        protected array $widgets = []
    ) {
        $views->addFolder('galleries', __DIR__ . '/views');
    }
    public function get(Request $req): Response
    {
        /** @var Uri $turl */
        $turl = $req->getAttribute('turl');
        if ((int)$turl->getSegment(0)) {
            $gallery = $this->service->single((int)$this->page->language()->lang(), (int)$turl->getSegment(0));
            if (!$gallery) {
                throw new RuntimeException('Page not found', 404);
            }
            return new Response(
                200,
                $this->views->render(
                    'galleries::single',
                    [
                        'page'      => $this->page,
                        'widgets'   => $this->widgets,
                        'gallery'   => $gallery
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
            $this->params->getInt('count', 9) ?: 9,
            $params,
            $req->getUrl()->getRealPath(true)
        );

        [ 'count' => $count, 'items' => $items ] = $this->service->listing(
            (int)$this->page->language()->lang(),
            $params,
            $this->params->getArray('tags'),
            $pagination->getCurrentPage(),
            $pagination->getPerPage()
        );

        foreach ($items as $item) {
            $item->getImage();
        }
        $pagination->setItemsCount($count);

        return new Response(
            200,
            $this->views->render(
                'galleries::listing',
                [
                    'page'          => $this->page,
                    'widgets'       => $this->widgets,
                    'galleries'     => $items,
                    'pagination'    => $pagination
                ]
            )
        );
    }
}
