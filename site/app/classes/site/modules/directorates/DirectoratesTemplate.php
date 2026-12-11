<?php

declare(strict_types=1);

namespace site\modules\directorates;

use vakata\views\Views;
use RuntimeException;
use vakata\http\Request;
use webpublic\components\Page;
use vakata\http\Response;
use vakata\http\Uri;
use webpublic\components\Pagination;
use webpublic\components\ParamsContainer;
use webpublic\modules\WidgetInterface;

class DirectoratesTemplate
{
    /**
     * @param DirectoratesService $service
     * @param Page $page
     * @param Views $views
     * @param ParamsContainer $params
     * @param array<string,list<WidgetInterface>> $widgets
     */
    public function __construct(
        protected DirectoratesService $service,
        protected Page $page,
        protected Views $views,
        protected ParamsContainer $params,
        protected array $widgets = []
    ) {
        $views->addFolder('messages', __DIR__ . '/views');
    }
    public function get(Request $req): Response
    {
        /** @var Uri $turl */
        $turl = $req->getAttribute('turl');
        if ((int)$turl->getSegment(0)) {
            $directorate = $this->service->single((int)$turl->getSegment(0));
            if (!$directorate) {
                throw new RuntimeException('Page not found', 404);
            }
            return new Response(
                200,
                $this->views->render(
                    'messages::single',
                    [
                        'page'          => $this->page,
                        'widgets'       => $this->widgets,
                        'directorate'   => $directorate
                    ]
                )
            );
        }

        return new Response(
            200,
            $this->views->render(
                'messages::listing',
                [
                    'page'          => $this->page,
                    'widgets'       => $this->widgets,
                    'directorates'  => $this->service->listing()
                ]
            )
        );
    }
}
