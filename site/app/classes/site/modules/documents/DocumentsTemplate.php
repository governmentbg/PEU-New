<?php

declare(strict_types=1);

namespace site\modules\documents;

use RuntimeException;
use vakata\views\Views;
use vakata\http\Request;
use webpublic\components\Page;
use vakata\http\Response;
use webpublic\components\Pagination;
use webpublic\components\ParamsContainer;
use webpublic\modules\WidgetInterface;

class DocumentsTemplate
{
    /**
     * @param DocumentsService $service
     * @param Page $page
     * @param Views $views
     * @param ParamsContainer $params
     * @param array<string,list<WidgetInterface>> $widgets
     */
    public function __construct(
        protected DocumentsService $service,
        protected Page $page,
        protected Views $views,
        protected ParamsContainer $params,
        protected array $widgets = []
    ) {
        $views->addFolder('documents', __DIR__ . '/views');
    }
    public function get(Request $req): Response
    {
        /** @var Uri $turl */
        $turl = $req->getAttribute('turl');
        if ((int)$turl->getSegment(0)) {
            $documents = $this->service->single((int)$this->page->language()->lang(), (int)$turl->getSegment(0));
            if (!$documents) {
                throw new RuntimeException('Page not found', 404);
            }
            return new Response(
                200,
                $this->views->render(
                    'documents::single',
                    [
                        'page'      => $this->page,
                        'widgets'   => $this->widgets,
                        'documents' => $documents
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
            $this->params->getInt('perpage', 9) ?: 9,
            $params,
            $req->getUrl()->getRealPath(true)
        );
        [ 'count' => $count, 'items' => $items ] = $this->service->listing(
            $this->page->language()->lang(),
            $params,
            $this->params->getArray('tags'),
            $pagination->getCurrentPage(),
            $pagination->getPerPage()
        );
        $pagination->setItemsCount($count);

        return new Response(
            200,
            $this->views->render(
                'documents::listing',
                [
                    'page'          => $this->page,
                    'widgets'       => $this->widgets,
                    'documents'     => $items,
                    'pagination'    => $pagination
                ]
            )
        );
    }
}
