<?php

declare(strict_types=1);

namespace site\modules\towns;

use vakata\views\Views;
use RuntimeException;
use vakata\http\Request;
use webpublic\components\Page;
use vakata\http\Response;
use vakata\http\Uri;
use webpublic\components\Pagination;
use webpublic\components\ParamsContainer;
use webpublic\modules\WidgetInterface;

class TownsTemplate
{
    /**
     * @param TownsService $service
     * @param Page $page
     * @param Views $views
     * @param ParamsContainer $params
     * @param array<string,list<WidgetInterface>> $widgets
     */
    public function __construct(
        protected TownsService $service,
        protected Page $page,
        protected Views $views,
        protected ParamsContainer $params,
        protected array $widgets = []
    ) {
        $views->addFolder('towns', __DIR__ . '/views');
    }
    public function get(Request $req): Response
    {
        /** @var Uri $turl */
        $turl = $req->getAttribute('turl');
        if ((int)$turl->getSegment(0)) {
            $town = $this->service->single($this->page->language()->lang(), (int) $turl->getSegment(0));
            if (!$town) {
                throw new RuntimeException('Page not found', 404);
            }
            return new Response(
                200,
                $this->views->render(
                    'towns::single',
                    [
                        'page'      => $this->page,
                        'widgets'   => $this->widgets,
                        'town'      => $town
                    ]
                )
            );
        }


        return new Response(
            200,
            $this->views->render(
                'towns::listing',
                [
                    'page'          => $this->page,
                    'widgets'       => $this->widgets,
                    'content'       => $this->params->getString('content', '') ?? '',
                    'towns'         => $this->service->listing($this->page->language()->lang())
                ]
            )
        );
    }
}
