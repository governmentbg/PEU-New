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
    public function get(): Response
    {
        return new Response(
            200,
            $this->views->render(
                'services::listing',
                [
                    'page'          => $this->page,
                    'widgets'       => $this->widgets,
                    'services'      => $this->service->listing($this->params->getBool('type'))
                ]
            )
        );
    }
}
