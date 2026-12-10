<?php

declare(strict_types=1);

namespace schema;

use vakata\database\schema\Entity;

/**
 * @property int $town
 * @property int $file
 * @property int $pos
 * @property TownsEntity $towns
 * @property UploadsEntity $uploads
 */
class TownImagesEntity extends Entity
{
}
