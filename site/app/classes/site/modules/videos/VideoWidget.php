<?php

declare(strict_types=1);

namespace site\modules\videos;

use base\components\files\Files;
use vakata\views\Views;
use webpublic\components\Page;
use webpublic\components\ParamsContainer;
use webpublic\modules\WidgetInterface;

class VideoWidget implements WidgetInterface
{
    /**
     * @param Files $files
     * @param Views $views
     * @param Page $page
     * @param array<string,mixed> $params
     */
    public function __construct(
        protected Files $files,
        protected Views $views,
        protected Page $page,
        protected array $params = []
    ) {
        $views->addFolder('videos', __DIR__ . '/views');
    }
    public function render(): string
    {
        $params = new ParamsContainer($this->params, $this->files);


        return $this->views->render(
            'videos::videowidget',
            [
                'title'         => $params->getNonEmptyString('title'),
                'file'          => $params->getFile('file'),
                'description'   => $params->getNonEmptyString('description'),
                'videoUrl'      => $params->getNonEmptyString('url')
            ]
        );
    }
}
