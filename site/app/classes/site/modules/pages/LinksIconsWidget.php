<?php

declare(strict_types=1);

namespace site\modules\pages;

use vakata\views\Views;
use webpublic\components\ParamsContainer;
use webpublic\modules\WidgetInterface;

class LinksIconsWidget implements WidgetInterface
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
        if (
            isset($this->params['links']) &&
            is_string($this->params['links']) &&
            json_validate($this->params['links'])
        ) {
            $params = json_decode($this->params['links'], true);
        }

        if (!isset($params) || !is_array($params)) {
            $params = [];
        }

        return $this->views->render(
            'pages::linksiconswidget',
            [
                'links' => array_values(
                    array_filter(
                        $params,
                        function (array $value): bool {
                            return
                                isset($value['icon']) && strlen(trim($value['icon'])) &&
                                isset($value['title']) && strlen(trim($value['title'])) &&
                                isset($value['link']) && strlen(trim($value['link']));
                        }
                    )
                ),
                'title' => isset($this->params['title']) && strlen(trim($this->params['title'])) ?
                    trim($this->params['title']) :
                    null
            ]
        );
    }
}
