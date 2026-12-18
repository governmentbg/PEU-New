<?php

declare(strict_types=1);

namespace site\modules\pages;

use vakata\views\Views;
use webpublic\modules\WidgetInterface;

class TaxesListWidgets implements WidgetInterface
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
            'pages::taxes_list_widget',
            [
                'links' => array_filter(
                    isset($this->params['links']) && is_string($this->params['links']) ?
                        json_decode($this->params['links'], true) :
                        [],
                    function (array $item): bool {
                        return isset($item['title']) && strlen(trim($item['title']))
                            && isset($item['link']) && strlen(trim($item['link']))
                        ;
                    }
                ),
            ]
        );
    }
}
