<?php

declare(strict_types=1);

namespace site\modules\pages;

use site\modules\pages\PageService;
use vakata\views\Views;
use webpublic\components\Page;
use vakata\http\Response;
use webpublic\components\ParamsContainer;
use webpublic\modules\WidgetInterface;

class CategoryServicesTemplate
{
    /**
     * @param PageService $service
     * @param Page $page
     * @param Views $views
     * @param ParamsContainer $params
     * @param array<string,list<WidgetInterface>> $widgets
     */
    public function __construct(
        protected PageService $service,
        protected Page $page,
        protected Views $views,
        protected ParamsContainer $params,
        protected array $widgets = []
    ) {
        $views->addFolder('pages', __DIR__ . '/views');
    }
    public function get(): Response
    {

        return new Response(
            200,
            $this->views->render(
                'pages::category_services',
                [
                    'page'       => $this->page,
                    'widgets'    => $this->widgets,
                    'subtitle'   => $this->params->getString('subtitle', ''),
                    'payments'   => array_filter(
                        is_string($this->params->getString('payments')) ?
                            json_decode($this->params->getString('payments'), true) :
                            [],
                        function (array $item): bool {
                            return isset($item['title']) &&
                                strlen(trim($item['title']));
                        }
                    ),
                ]
            )
        );
    }
}
