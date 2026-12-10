<?php

declare(strict_types=1);

namespace site\modules\banners;

use vakata\files\FileStorageInterface;
use vakata\views\Views;
use webpublic\components\ParamsContainer;
use webpublic\modules\WidgetInterface;

class BannersImagesWidget implements WidgetInterface
{
    /**
     * @param BannersService $banners
     * @param Views $views
     * @param FileStorageInterface $files
     * @param array<string,mixed> $params
     */
    public function __construct(
        protected BannersService $banners,
        protected Views $views,
        protected FileStorageInterface $files,
        protected array $params = []
    ) {
        $views->addFolder('banners', __DIR__ . '/views');
    }
    public function render(): string
    {
        $params = new ParamsContainer($this->params);

        $banners = $params->getNonEmptyString('images') ?
            json_decode($params->getNonEmptyString('images'), true) :
            [];

        if (!is_array($banners)) {
            $banners = [];
        }

        $banners = array_filter(
            array_map(
                function (array $item): array {
                    try {
                        $item['image'] = $this->files->get((string) $item['image']);
                    } catch (\Throwable $e) {
                        $item['image'] = null;
                    }

                    $item['url'] = isset($item['url']) && strlen(trim($item['url'])) ?
                        trim($item['url']) :
                        null;

                    return $item;
                },
                $banners
            ),
            function (array $value): bool {
                return isset($value['image']);
            }
        );

        if (!count($banners)) {
            return '';
        }

        return $this->views->render(
            'banners::bannersimageswidget',
            [
                'banners'   => $banners,
                'title'     => $params->getNonEmptyString('title'),
                'id'        => 'banners_images_widget_' . microtime(true)
            ]
        );
    }
}
