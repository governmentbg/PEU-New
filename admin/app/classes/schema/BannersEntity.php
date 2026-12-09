<?php

declare(strict_types=1);

namespace schema;

use vakata\collection\Collection;
use vakata\database\schema\Entity;

/**
 * @property int $banner
 * @property string $title
 * @property int $lang
 * @property LanguagesEntity $languages
 * @property \vakata\collection\Collection<int,BannerImagesEntity> $banner_images
 */
class BannersEntity extends Entity
{
    public function getImages(): array
    {
        return Collection::from($this->relatedQuery('banner_images')->sort('pos'))
            ->map(function (BannerImagesEntity $item): array {
                return [
                    'image' => $item->image,
                    'title' => $item->title,
                    'url'   => $item->url
                ];
            })
            ->toArray();
    }
}
