<?php

declare(strict_types=1);

namespace schema;

use vakata\database\schema\Entity;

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
}
