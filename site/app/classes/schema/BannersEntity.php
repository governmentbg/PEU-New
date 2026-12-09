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
    /** @return Collection<int,BannerImagesEntity> */
    public function getImages(): Collection
    {
        return Collection::from($this->banner_images);
    }
}
