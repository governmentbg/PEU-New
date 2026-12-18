<?php

declare(strict_types=1);

namespace site\modules\jobs;

use vakata\views\Views;
use site\modules\jobs\JobsService;
use vakata\http\Request;
use webpublic\components\Page;
use vakata\http\Response;
use vakata\intl\Intl;
use webpublic\components\Pagination;
use webpublic\components\ParamsContainer;
use webpublic\modules\WidgetInterface;

class JobsTemplate
{
    /**
     * @param JobsService $service
     * @param Page $page
     * @param Views $views
     * @param ParamsContainer $params
     * @param Intl $intl
     * @param array<string,list<WidgetInterface>> $widgets
     */
    public function __construct(
        protected JobsService $service,
        protected Page $page,
        protected Views $views,
        protected Intl $intl,
        protected ParamsContainer $params,
        protected array $widgets = []
    ) {
        $views->addFolder('jobs', __DIR__ . '/views');
    }
    public function get(Request $req): Response
    {
        $lang = (int)$this->page->language()->lang();

        switch ($this->params->getInt('menu')) {
            case 1:
                $sideMenu = $this->page->siblings(10);
                break;
            case 2:
                $sideMenu = $this->page->children(10);
                break;
            default:
                $sideMenu = null;
        }

        $params = [
            'q'      => $req->getQuery('q', ''),
            'year'   => $req->getQuery('year', date('Y')),
            'status' => $this->params->getInt('status', 1)
        ];

        $pagination = new Pagination(
            max(1, $req->getQuery('p', 1, 'int')),
            $this->params->getInt('count', 9) ?: 9,
            $params,
            $req->getUrl()->getRealPath(true)
        );

        [ 'count' => $count, 'items' => $items ] = $this->service->listing(
            $lang,
            $params,
            $pagination->getCurrentPage(),
            $pagination->getPerPage()
        );
        $pagination->setItemsCount($count);
        $firstYear = $this->service->firstYear($lang);

        return new Response(
            200,
            $this->views->render(
                'jobs::listing',
                [
                    'page'          => $this->page,
                    'widgets'       => $this->widgets,
                    'sideMenu'      => $sideMenu,
                    'firstYear'     => $firstYear,
                    'currentYear'   => $params['year'] ?? date('Y'),
                    'q'             => $params['q'],
                    'jobs'          => $items,
                    'pagination'    => $pagination,
                    'subtitle'      => $this->params->getString('subtitle', '') ?? '',
                    'showApprovedCandidates' => $params['status'] === 2,
                ]
            )
        );
    }
}
