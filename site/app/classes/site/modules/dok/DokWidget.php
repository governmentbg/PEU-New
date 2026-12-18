<?php

declare(strict_types=1);

namespace site\modules\dok;

use site\components\Page;
use vakata\views\Views;
use webpublic\modules\WidgetInterface;

class DokWidget implements WidgetInterface
{
    /**
     * @param Views $views
     * @param array<string,mixed> $params
     */
    public function __construct(
        protected DokService $service,
        protected Views $views,
        protected Page $page,
        protected array $params = []
    ) {
        $views->addFolder('dok', __DIR__ . '/views');
    }
    public function render(): string
    {
        $lang = (int)$this->page->language()->lang();
        $regulations = $this->service->getRegulations($lang);
        $doks = $this->service->getWidgetData($lang, isset($this->params['limit']) ? (int)$this->params['limit'] : 20);

        return $this->views->render('dok::widgets', [
            'title'         => $this->params['title'] ?? '',
            'link'          => $this->params['link'] ?? '',
            'link_text'     => $this->params['link_text'] ?? '',
            'regulations'   => $regulations,
            'doks'          => $doks,
            'lang'          => $this->page->language()->code()
        ]);
    }
}
