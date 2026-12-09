<?php

declare(strict_types=1);

namespace site\modules\committees;

use vakata\views\Views;
use RuntimeException;
use vakata\http\Request;
use webpublic\components\Page;
use vakata\http\Response;
use vakata\http\Uri;
use webpublic\components\ParamsContainer;
use webpublic\modules\WidgetInterface;

class CommitteesTemplate
{
    /**
     * @param CommitteesService $service
     * @param Page $page
     * @param Views $views
     * @param ParamsContainer $params
     * @param array<string,list<WidgetInterface>> $widgets
     */
    public function __construct(
        protected CommitteesService $service,
        protected Page $page,
        protected Views $views,
        protected ParamsContainer $params,
        protected array $widgets = []
    ) {
        $views->addFolder('committees', __DIR__ . '/views');
    }
    public function get(Request $req): Response
    {
        /** @var Uri $turl */
        $turl = $req->getAttribute('turl');
        if ((int)$turl->getSegment(0)) {
            $committee = $this->service->single((int)$this->page->language()->lang(), (int)$turl->getSegment(0));
            if (!$committee) {
                throw new RuntimeException('Page not found', 404);
            }
            return new Response(
                200,
                $this->views->render(
                    'committees::single',
                    [
                        'page'          => $this->page,
                        'widgets'       => $this->widgets,
                        'committee'     => $committee,
                        'link'          => $this->params->getNonEmptyString('link')
                    ]
                )
            );
        }

        return new Response(
            200,
            $this->views->render(
                'committees::listing',
                [
                    'page'          => $this->page,
                    'widgets'       => $this->widgets,
                    'committees'    => $this->service->listing($this->page->language()->lang()),
                    'content'       => $this->params->getString('content', '')
                ]
            )
        );
    }
}
