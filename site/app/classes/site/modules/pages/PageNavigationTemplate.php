<?php

declare(strict_types=1);

namespace site\modules\pages;

use site\modules\pages\PageService;
use vakata\views\Views;
use webpublic\components\Page;
use vakata\http\Response;
use webpublic\components\ParamsContainer;
use webpublic\modules\WidgetInterface;

class PageNavigationTemplate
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
        $keywords = $this->params->getArray('keywords')
            ? $this->service->getKeywords($this->params->getArray('keywords'))
            : [];
        $documents = $this->params->getArray('documents') || $this->params->getArray('tags')
            ? $this->service->getDocuments(
                $this->page->language()->lang(),
                $this->params->getArray('documents'), 
                $this->params->getArray('tags')
            )
            : [];

        return new Response(
            200,
            $this->views->render(
                'pages::page_navigation',
                [
                    'page'              => $this->page,
                    'widgets'           => $this->widgets,
                    'subtitle'          => $this->params->getString('subtitle', ''),
                    'before_sections'   => $this->params->getString('before_sections', ''),
                    'video_link'        => $this->params->getString('video_link', ''),
                    'video_text'        => $this->params->getString('video_text', ''),
                    'document_title'    => $this->params->getString('document_title', ''),
                    'keywords'          => $keywords,
                    'documents'         => $documents,
                    'contents'   => array_filter(
                        is_string($this->params->getString('contents')) ?
                            json_decode($this->params->getString('contents'), true) :
                            [],
                        function (array $item): bool {
                            return isset($item['title']) &&
                                strlen(trim($item['title'])) &&
                                isset($item['description']) &&
                                strlen(trim(strip_tags($item['description'])));
                        }
                    ),
                  
                ]
            )
        );
    }
}
