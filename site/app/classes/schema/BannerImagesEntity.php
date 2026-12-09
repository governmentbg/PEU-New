<?php

declare(strict_types=1);

namespace schema;

use vakata\database\schema\Entity;
use vakata\files\File;

/**
 * @property int $banner
 * @property int $image
 * @property string $title
 * @property ?string $url
 * @property int $pos
 * @property BannersEntity $banners
 * @property UploadsEntity $uploads
 */
class BannerImagesEntity extends Entity
{
    public function getFile(): ?File
    {
        return $this->uploads?->file();
    }
    public function getUrl(): ?string
    {
        return $this->url && strlen(trim($this->url)) ?
            trim($this->url) :
            null;
    }
    public function getTitle(): string
    {
        return $this->title;
    }
}
