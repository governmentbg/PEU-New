<?php

declare(strict_types=1);

namespace schema;

use vakata\database\schema\Entity;

/**
 * @property int $service
 * @property ?int $iisda
 * @property ?string $url
 * @property string $name
 * @property ?string $description
 * @property ?string $section
 * @property ?string $subsection
 * @property ?string $code
 * @property int $digital
 * @property string $created
 * @property ?string $updated
 */
class ServicesEntity extends Entity
{
}
