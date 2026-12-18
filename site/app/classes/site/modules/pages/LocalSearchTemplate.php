<?php

declare(strict_types=1);

namespace site\modules\pages;

use RuntimeException;
use vakata\config\Config;
use vakata\views\Views;
use vakata\http\Request;
use webpublic\components\Page;
use vakata\http\Response;
use webadmin\modules\site\pages\PagesException;
use webpublic\components\Pagination;
use webpublic\components\ParamsContainer;
use webpublic\components\Site;
use webpublic\modules\WidgetInterface;

class LocalSearchTemplate
{
    /**
     * @param SearchService $service
     * @param Site $site
     * @param Page $page
     * @param Views $views
     * @param ParamsContainer $params
     * @param array<string,list<WidgetInterface>> $widgets
     */
    public function __construct(
        protected SearchService $service,
        protected Site $site,
        protected Page $page,
        protected Views $views,
        protected Config $config,
        protected ParamsContainer $params,
        protected array $widgets = []
    ) {
        $views->addFolder('pages', __DIR__ . '/views');
    }
    public function get(Request $req): Response
    {
        $params = [
            'keyword'  => (int)$req->getQuery('keyword', 0, 'int'),
            'term'     => (string)$req->getQuery('term', '', 'string'),
            'start'    => (string)$req->getQuery('start', '', 'string'),
            'end'      => (string)$req->getQuery('end', '', 'string'),
        ];

        $keyword = $this->service->getKeyword($req->getQuery('keyword', 0, 'int'));
        if (!$keyword) {
            throw new RuntimeException('Page not found', 404);
        }

        $items = $this->service->localSearch(
            (int)$this->page->language()->lang(),
            $params,
        );

        return new Response(
            200,
            $this->views->render(
                'pages::local_search',
                [
                    'page'          => $this->page,
                    'widgets'       => $this->widgets,
                    'params'        => $params,
                    'results'       => $items,
                    'keyword'       => $keyword,
                    "urls"          => [
                        'calendar'  => $this->config->get('CALENDAR_URL'),
                        'contacts'  => $this->config->get('CONTACTS_URL'),
                        'page'      => ''
                    ],
                ]
            )
        );
    }
}
