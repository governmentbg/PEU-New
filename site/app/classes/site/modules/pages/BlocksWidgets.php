<?php

declare(strict_types=1);

namespace site\modules\pages;

use vakata\views\Views;
use webpublic\modules\WidgetInterface;

class BlocksWidgets implements WidgetInterface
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
            'pages::blocks_widget',
            [
                'blocks' => array_filter(
                    isset($this->params['blocks']) && is_string($this->params['blocks']) ?
                        json_decode($this->params['blocks'], true) :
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
