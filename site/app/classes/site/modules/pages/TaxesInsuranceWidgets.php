<?php

declare(strict_types=1);

namespace site\modules\pages;

use vakata\views\Views;
use webpublic\modules\WidgetInterface;

class TaxesInsuranceWidgets implements WidgetInterface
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
            'pages::taxes_insurance_widget',
            [
                'big_button_title'     =>
                    isset($this->params['big_button_title'])
                    && strlen(trim((string) $this->params['big_button_title'])) ?
                    trim((string) $this->params['big_button_title']) :
                    null,
                'big_button_url'     =>
                    isset($this->params['big_button_url']) && strlen(trim((string) $this->params['big_button_url'])) ?
                    trim((string) $this->params['big_button_url']) :
                    null,
                'left_column_url'     =>
                    isset($this->params['left_column_url']) && strlen(trim((string) $this->params['left_column_url'])) ?
                    trim((string) $this->params['left_column_url']) :
                    null, 
                'middle_column_url'     =>
                    isset($this->params['middle_column_url']) && strlen(trim((string) $this->params['middle_column_url'])) ?
                    trim((string) $this->params['middle_column_url']) :
                    null,
                'left_column_title'     =>
                    isset($this->params['left_column_title'])
                    && strlen(trim((string) $this->params['left_column_title'])) ?
                    trim((string) $this->params['left_column_title']) :
                    null,
                'middle_column_title'     =>
                    isset($this->params['middle_column_title'])
                    && strlen(trim((string) $this->params['middle_column_title'])) ?
                    trim((string) $this->params['middle_column_title']) :
                    null,
                'left_column' => array_filter(
                    isset($this->params['left_column']) && is_string($this->params['left_column']) ?
                        json_decode($this->params['left_column'], true) :
                        [],
                    function (array $item): bool {
                        return isset($item['title']) &&
                            strlen(trim($item['title'])) &&
                            isset($item['url']) &&
                            strlen(trim(strip_tags($item['url'])));
                    }
                ),
                'middle_column' => array_filter(
                    isset($this->params['middle_column']) && is_string($this->params['middle_column']) ?
                        json_decode($this->params['middle_column'], true) :
                        [],
                    function (array $item): bool {
                        return isset($item['title']) &&
                            strlen(trim($item['title'])) &&
                            isset($item['url']) &&
                            strlen(trim(strip_tags($item['url'])));
                    }
                ),
                'right_column' => array_filter(
                    isset($this->params['right_column']) && is_string($this->params['right_column']) ?
                        json_decode($this->params['right_column'], true) :
                        [],
                    function (array $item): bool {
                        return isset($item['title']) &&
                            strlen(trim($item['title'])) &&
                            isset($item['url']) &&
                            strlen(trim(strip_tags($item['url'])));
                    }
                ),
            ]
        );
    }
}
