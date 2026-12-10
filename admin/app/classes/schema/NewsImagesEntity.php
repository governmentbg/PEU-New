<?php

declare(strict_types=1);

namespace schema;

use vakata\database\schema\Entity;

/**
 * @property int $news
 * @property int $file
 * @property int $pos
 * @property NewsEntity $news_news
 * @property UploadsEntity $uploads
 */
class NewsImagesEntity extends Entity
{
}
