<?php

declare(strict_types=1);

namespace site\modules\pages;

use vakata\views\Views;
use webpublic\modules\WidgetInterface;

class AccordionSidebarWidgets implements WidgetInterface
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
            'pages::accordion_sidebar_widget',
            [
                'title'     => isset($this->params['title']) && strlen(trim((string) $this->params['title'])) ?
                    trim((string) $this->params['title']) :
                    null,

                'showDescription' => isset($this->params['show_description']) ?
                    (bool) $this->params['show_description'] :
                    false,
                'accordion' => array_filter(
                    isset($this->params['accordion']) && is_string($this->params['accordion']) ?
                        json_decode($this->params['accordion'], true) :
                        [],
                    function (array $item): bool {
                        return isset($item['title']) && strlen(trim($item['title']));
                    }
                ),
                'id'        => 'accordion_widget_' . md5(microtime() . rand(0, 100))
            ]
        );
    }
}
