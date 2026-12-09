<?php

declare(strict_types=1);

namespace site\modules\pages;

use vakata\files\File;
use vakata\files\FileStorageInterface;
use vakata\views\Views;
use webpublic\modules\WidgetInterface;

class DocumentsWidget implements WidgetInterface
{
    /**
     * @param Views $views
     * @param FileStorageInterface $files
     * @param array<string,mixed> $params
     */
    public function __construct(
        protected Views $views,
        protected FileStorageInterface $files,
        protected array $params = []
    ) {
        $views->addFolder('pages', __DIR__ . '/views');
    }
    public function render(): string
    {
        return $this->views->render(
            'site::files',
            [
                'files' => array_filter(
                    array_map(
                        function (string $item): ?File {
                            try {
                                return $this->files->get($item);
                            } catch (\Throwable $e) {
                                return null;
                            }
                        },
                        explode(
                            ',',
                            isset($this->params['files']) && is_string($this->params['files']) ?
                                $this->params['files'] :
                                ''
                        )
                    )
                ),
                'title' => isset($this->params['title']) && strlen(trim($this->params['title'])) ?
                    trim($this->params['title']) :
                    null
            ]
        );
    }
}
