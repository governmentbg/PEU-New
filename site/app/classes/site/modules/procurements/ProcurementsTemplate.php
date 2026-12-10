<?php

declare(strict_types=1);

namespace site\modules\procurements;

use vakata\views\Views;
use RuntimeException;
use vakata\http\Request;
use webpublic\components\Page;
use vakata\http\Response;
use vakata\http\Uri;
use webpublic\components\Pagination;
use webpublic\components\ParamsContainer;
use webpublic\modules\WidgetInterface;

class ProcurementsTemplate
{
    /**
     * @param ProcurementsService $service
     * @param Page $page
     * @param Views $views
     * @param ParamsContainer $params
     * @param array<string,list<WidgetInterface>> $widgets
     */
    public function __construct(
        protected ProcurementsService $service,
        protected Page $page,
        protected Views $views,
        protected ParamsContainer $params,
        protected array $widgets = []
    ) {
        $views->addFolder('procurements', __DIR__ . '/views');
    }
    public function get(Request $req): Response
    {
        /** @var Uri $turl */
        $turl = $req->getAttribute('turl');
        if ((int)$turl->getSegment(0)) {
            $procurement = $this->service->single((int)$turl->getSegment(0));
            if (!$procurement) {
                throw new RuntimeException('Page not found', 404);
            }
            return new Response(
                200,
                $this->views->render(
                    'procurements::single',
                    [
                        'page'          => $this->page,
                        'widgets'       => $this->widgets,
                        'procurement'   => $procurement
                    ]
                )
            );
        }

        $pagination = new Pagination(
            max(1, $req->getQuery('p', 1, 'int')),
            $this->params->getInt('count', 9) ?: 9,
            [],
            $req->getUrl()->getRealPath(true)
        );

        [ 'count' => $count, 'items' => $items ] = $this->service->listing(
            $pagination->getCurrentPage(),
            $pagination->getPerPage()
        );
        $pagination->setItemsCount($count);

        return new Response(
            200,
            $this->views->render(
                'procurements::listing',
                [
                    'page'          => $this->page,
                    'widgets'       => $this->widgets,
                    'procurements'  => $items,
                    'pagination'    => $pagination
                ]
            )
        );
    }
}
