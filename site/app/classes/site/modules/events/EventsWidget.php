<?php

declare(strict_types=1);

namespace site\modules\events;

use vakata\views\Views;
use webpublic\components\Page;
use webpublic\components\ParamsContainer;
use webpublic\modules\WidgetInterface;

class EventsWidget implements WidgetInterface
{
    /**
     * @param EventsService $events
     * @param Views $views
     * @param Page $page
     * @param array<string,mixed> $params
     */
    public function __construct(
        protected EventsService $events,
        protected Views $views,
        protected Page $page,
        protected array $params = []
    ) {
        $views->addFolder('events', __DIR__ . '/views');
    }
    public function render(): string
    {
        $params = new ParamsContainer($this->params);

        if (!$params->getNonEmptyString('link')) {
            return '';
        }

        return $this->views->render(
            'events::eventswidget',
            [
                'events'      => $this->events->top(
                    $this->page->language()->lang(),
                    $params->getInt('count', 2)
                ),
                'title'     => $params->getNonEmptyString('title'),
                'link'      => $params->getNonEmptyString('link'),
                'button'    => $params->getNonEmptyString('button'),
                'dates'     => $this->events->dates()
            ]
        );
    }
}
