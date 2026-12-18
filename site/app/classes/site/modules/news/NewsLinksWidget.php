<?php

declare(strict_types=1);

namespace site\modules\news;

use vakata\views\Views;
use webpublic\components\Page;
use webpublic\components\ParamsContainer;
use webpublic\modules\WidgetInterface;

class NewsLinksWidget implements WidgetInterface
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

        $links = [];
        if ($params->getNonEmptyString('links') && json_validate($params->getNonEmptyString('links'))) {
            $links = json_decode($params->getNonEmptyString('links'), true);

            if (!is_array($links)) {
                $links = [];
            }
        }

        return $this->views->render(
            'news::newslinkswidget',
            [
                'news'      => $this->news->top(
                    1,
                    $this->page->language()->lang(),
                    $params->getArray('tags'),
                    $params->getInt('count', 4) ?? 0
                ),
                'title'     => $params->getNonEmptyString('title'),
                'link'      => $params->getNonEmptyString('link'),
                'links'     => array_values(
                    array_filter(
                        $links,
                        function (array $value): bool {
                            return
                                isset($value['icon']) && strlen(trim($value['icon'])) &&
                                isset($value['title']) && strlen(trim($value['title'])) &&
                                isset($value['link']) && strlen(trim($value['link']));
                        }
                    )
                )
            ]
        );
    }
}
