<?php

declare(strict_types=1);

namespace site\modules\pages;

use vakata\views\Views;
use webpublic\modules\WidgetInterface;

class FaqWidgets implements WidgetInterface
{
    /**
     * @param Views $views
     * @param array<string,mixed> $params
     */
    public function __construct(
        protected Views $views,
        protected array $params = []
    ) {
        $views->addFolder('pages', __DIR__ . '/views');
    }
    public function render(): string
    {
        return $this->views->render(
            'pages::faq_widget',
            [
                'title'     => isset($this->params['title']) && strlen(trim((string) $this->params['title'])) ?
                    trim((string) $this->params['title']) :
                    null,
                'faq' => array_filter(
                    isset($this->params['faq']) && is_string($this->params['faq']) ?
                        json_decode($this->params['faq'], true) :
                        [],
                    function (array $item): bool {
                        return isset($item['title']) &&
                            strlen(trim($item['title'])) &&
                            isset($item['description']) &&
                            strlen(trim(strip_tags($item['description'])));
                    }
                ),
            ]
        );
    }
}
