<?php

declare(strict_types=1);

namespace schema;

use vakata\database\schema\Entity;

/**
 * @property int $type
 * @property string $name
 * @property \vakata\collection\Collection<int,ProcurementsEntity> $procurements
 */
class ProcurementTypesEntity extends Entity
{
}
