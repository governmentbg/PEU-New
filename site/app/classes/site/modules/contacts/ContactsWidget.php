<?php

declare(strict_types=1);

namespace site\modules\contacts;

use vakata\views\Views;
use webpublic\modules\WidgetInterface;

class ContactsWidget implements WidgetInterface
{
    /**
     * @param Views $views
     * @param array<string,mixed> $params
     */
    public function __construct(
        protected Views $views,
        protected array $params = []
    ) {
        $views->addFolder('contacts', __DIR__ . '/views');
    }
    public function render(): string
    {
        return $this->views->render('contacts::settlements', [
            'title' => $this->params['title'] ?? '',
            'link' => $this->params['link'] ?? '',
            'description' => $this->params['description'] ?? ''
        ]);
    }
}
