<?php

declare(strict_types=1);

namespace site\modules\pages;

use vakata\views\Views;
use webpublic\modules\WidgetInterface;

class LinksWidget implements WidgetInterface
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
        $count = isset($this->params['columns']) && (int) $this->params['columns'] ?
            (int) $this->params['columns'] :
            0;

        $columns = [];
        for ($i = 0; $i < $count; $i++) {
            if (isset($this->params['column-' . $i]) && is_string($this->params['column-' . $i])) {
                $column = @json_decode($this->params['column-' . $i], true);
                if (is_array($column)) {
                    $columns[] = array_filter(
                        $column,
                        function (mixed $value) {
                            return
                                isset($value['title']) && strlen(trim($value['title'])) &&
                                isset($value['link']) && strlen(trim($value['link']));
                        }
                    );
                }
            }
        }

        if (!count($columns)) {
            return '';
        }

        return $this->views->render(
            'pages::links_widget',
            [
                'columns' => $columns,
                'title'     => isset($this->params['title']) && strlen(trim($this->params['title'])) ?
                    trim($this->params['title']) :
                    null
            ]
        );
    }
}
