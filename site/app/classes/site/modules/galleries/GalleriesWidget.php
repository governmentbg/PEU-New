<?php

declare(strict_types=1);

namespace site\modules\galleries;

use vakata\files\File;
use vakata\files\FileStorageInterface;
use vakata\views\Views;
use webpublic\components\Page;
use webpublic\components\ParamsContainer;
use webpublic\modules\WidgetInterface;

class GalleriesWidget implements WidgetInterface
{
    /**
     * @param NewsService $news
     * @param Views $views
     * @param Page $page
     * @param array<string,mixed> $params
     */
    public function __construct(
        protected FileStorageInterface $files,
        protected Views $views,
        protected Page $page,
        protected array $params = []
    ) {
        $views->addFolder('galleries', __DIR__ . '/views');
    }
    public function render(): string
    {
        $params = new ParamsContainer($this->params);

        return $this->views->render(
            'galleries::gallerieswidget',
            [
                'images'    => array_filter(
                    array_map(
                        function (mixed $value): ?File {
                            try {
                                return $this->files->get((string) $value);
                            } catch (\Throwable $e) {
                                return null;
                            }
                        },
                        explode(',', $params->getNonEmptyString('images'))
                    )
                ),
                'title'     => $params->getNonEmptyString('title'),
                'alt'       => $this->page->title()
            ]
        );
    }
}
