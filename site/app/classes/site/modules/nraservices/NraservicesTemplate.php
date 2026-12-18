<?php

declare(strict_types=1);

namespace site\modules\nraservices;

use vakata\views\Views;
use vakata\http\Request;
use webpublic\components\Page;
use vakata\http\Response;
use vakata\intl\Intl;
use webpublic\components\ParamsContainer;
use webpublic\modules\WidgetInterface;

class NraservicesTemplate
{
    /**
     * @param NraservicesService $service
     * @param Page $page
     * @param Views $views
     * @param ParamsContainer $params
     * @param Intl $intl
     * @param array<string,list<WidgetInterface>> $widgets
     */
    public function __construct(
        protected NraservicesService $service,
        protected Page $page,
        protected Views $views,
        protected Intl $intl,
        protected ParamsContainer $params,
        protected array $widgets = []
    ) {
        $views->addFolder('nraservices', __DIR__ . '/views');
    }
    public function get(Request $req): Response
    {
        $items = $this->service->listing((int)$this->page->language()->lang());

        return new Response(
            200,
            $this->views->render(
                'nraservices::listing',
                [
                    'page'          => $this->page,
                    'widgets'       => $this->widgets,
                    'services'      => $items,
                    'subtitle'      => $this->params->getString('subtitle', '') ?? '',
                ]
            )
        );
    }
}
