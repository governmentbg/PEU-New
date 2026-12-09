<?php

declare(strict_types=1);

namespace schema;

use vakata\database\schema\Entity;

/**
 * @property int $directorate
 * @property string $title
 * @property ?string $functions
 * @property ?string $director
 * @property ?string $employees
 * @property int $hidden
 * @property string $created
 * @property ?string $updated
 * @property ?string $items
 */
class DirectoratesEntity extends Entity
{
}
