<?php

declare(strict_types=1);

namespace site\modules\banners;

use vakata\views\Views;
use webpublic\components\Page;
use webpublic\components\ParamsContainer;
use webpublic\modules\WidgetInterface;

class BannersWidget implements WidgetInterface
{
    /**
     * @param BannersService $banners
     * @param Views $views
     * @param array<string,mixed> $params
     */
    public function __construct(
        protected BannersService $banners,
        protected Views $views,
        protected array $params = []
    ) {
        $views->addFolder('banners', __DIR__ . '/views');
    }
    public function render(): string
    {
        $params = new ParamsContainer($this->params);

        if (!$params->getInt('banner') || !($banners = $this->banners->listing($params->getInt('banner')))) {
            return '';
        }

        return $this->views->render(
            'banners::bannerswidget',
            [
                'banners'   => $banners,
                'title'     => $params->getNonEmptyString('title'),
                'id'        => 'banners_widget_' . microtime(true)
            ]
        );
    }
}
