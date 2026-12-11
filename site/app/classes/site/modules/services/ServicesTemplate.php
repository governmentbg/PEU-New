<?php

declare(strict_types=1);

namespace site\modules\services;

use vakata\views\Views;
use RuntimeException;
use vakata\http\Request;
use webpublic\components\Page;
use vakata\http\Response;
use vakata\http\Uri;
use webpublic\components\Pagination;
use webpublic\components\ParamsContainer;
use webpublic\modules\WidgetInterface;

class ServicesTemplate
{
    /**
     * @param ServicesService $service
     * @param Page $page
     * @param Views $views
     * @param ParamsContainer $params
     * @param array<string,list<WidgetInterface>> $widgets
     */
    public function __construct(
        protected ServicesService $service,
        protected Page $page,
        protected Views $views,
        protected ParamsContainer $params,
        protected array $widgets = []
    ) {
        $views->addFolder('services', __DIR__ . '/views');
    }
    public function get(Request $req): Response
    {
        $params = [
            'term' => $req->getQuery('term') && strlen(trim($req->getQuery('term'))) ?
                trim($req->getQuery('term')) :
                null
        ];

        $pagination = new Pagination(
            max(1, $req->getQuery('p', 1, 'int')),
            10,
            $params,
            $req->getUrl()->getRealPath(true)
        );

        [ 'count' => $count, 'items' => $items ] = $this->service->listing(
            $this->params->getBool('type'),
            $params,
            $pagination->getCurrentPage(),
            $pagination->getPerPage()
        );
        $pagination->setItemsCount($count);

        return new Response(
            200,
            $this->views->render(
                'services::listing',
                [
                    'page'          => $this->page,
                    'widgets'       => $this->widgets,
                    'services'      => $items,
                    'pagination'    => $pagination
                ]
            )
        );
    }
}
