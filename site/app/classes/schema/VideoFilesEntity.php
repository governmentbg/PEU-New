<?php

declare(strict_types=1);

namespace schema;

use vakata\database\schema\Entity;

/**
 * @property int $video
 * @property int $file
 * @property int $pos
 * @property UploadsEntity $uploads
 * @property VideosEntity $videos
 */
class VideoFilesEntity extends Entity
{
}
