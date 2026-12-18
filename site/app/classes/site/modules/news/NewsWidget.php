<?php

declare(strict_types=1);

namespace site\modules\news;

use vakata\views\Views;
use webpublic\components\Page;
use webpublic\components\ParamsContainer;
use webpublic\modules\WidgetInterface;

class NewsWidget implements WidgetInterface
{
    /**
     * @param NewsService $news
     * @param Views $views
     * @param Page $page
     * @param array<string,mixed> $params
     */
    public function __construct(
        protected NewsService $news,
        protected Views $views,
        protected Page $page,
        protected array $params = []
    ) {
        $views->addFolder('news', __DIR__ . '/views');
    }
    public function render(): string
    {
        $params = new ParamsContainer($this->params);

        if (!$params->getNonEmptyString('link')) {
            return '';
        }

        return $this->views->render(
            'news::newswidget',
            [
                'news'      => $this->news->top(
                    $params->getInt('type', 1) ?? 1,
                    $this->page->language()->lang(),
                    $params->getArray('tags'),
                    $params->getInt('count', 4) ?? 4
                ),
                'type'      => $params->getInt('type', 1),
                'title'     => $params->getNonEmptyString('title'),
                'link'      => $params->getNonEmptyString('link'),
                'button'    => $params->getNonEmptyString('button')
            ]
        );
    }
}
