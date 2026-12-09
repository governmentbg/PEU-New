<?php

declare(strict_types=1);

namespace site\modules\pages;

use vakata\views\Views;
use webpublic\components\Page;
use vakata\http\Response;
use webpublic\components\ParamsContainer;
use webpublic\modules\WidgetInterface;

class PageTemplate
{
    /**
     * @param Page $page
     * @param Views $views
     * @param ParamsContainer $params
     * @param array<string,list<WidgetInterface>> $widgets
     */
    public function __construct(
        protected Page $page,
        protected Views $views,
        protected ParamsContainer $params,
        protected array $widgets = []
    ) {
        $views->addFolder('pages', __DIR__ . '/views');
    }
    public function get(): Response
    {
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
        return new Response(
            200,
            $this->views->render(
                'pages::page',
                [
                    'page'      => $this->page,
                    'widgets'   => $this->widgets,
                    'content'   => $this->params->getString('content', '') ?? '',
                    'sideMenu'  => $sideMenu
                ]
            )
        );
    }
}
