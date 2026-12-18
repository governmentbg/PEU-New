<?php

declare(strict_types=1);

namespace site\modules\pages;

use vakata\files\FileStorageInterface;
use vakata\views\Views;
use webpublic\modules\WidgetInterface;

class SliderWidget implements WidgetInterface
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
            'pages::slider_widget',
            [
                'items'     => array_filter(
                    array_map(
                        function (array $item): array {
                            try {
                                $item['image'] = $this->files->get((string) $item['image']);
                            } catch (\Throwable $e) {
                                $item['image'] = null;
                            }

                            $item['subtitle'] = isset($item['subtitle']) && strlen(trim($item['subtitle'])) ?
                                trim($item['subtitle']) :
                                null;
                            $item['title'] = isset($item['title']) && strlen(trim($item['title'])) ?
                                trim($item['title']) :
                                null;
                            $item['button'] = isset($item['button']) && strlen(trim($item['button'])) ?
                                trim($item['button']) :
                                null;
                            $item['link'] = isset($item['link']) && strlen(trim($item['link'])) ?
                                trim($item['link']) :
                                null;

                            return $item;
                        },
                        (@json_decode($this->params['items'], true) ?? [])
                    ),
                    function (array $item): bool {
                        return isset($item['image']) && isset($item['title']);
                    }
                ),
                'links' => array_values(
                    array_filter(
                        (@json_decode($this->params['links'], true) ?? []),
                        function (array $value): bool {
                            return
                                isset($value['icon']) && strlen(trim($value['icon'])) &&
                                isset($value['title']) && strlen(trim($value['title'])) &&
                                isset($value['link']) && strlen(trim($value['link']));
                        }
                    )
                )
            ]
        );
    }
}
