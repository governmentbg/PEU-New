<?php

declare(strict_types=1);

namespace schema;

use vakata\database\schema\Entity;

/**
 * @property int $procurement
 * @property int $file
 * @property int $pos
 * @property ProcurementsEntity $procurements
 * @property UploadsEntity $uploads
 */
class ProcurementFilesEntity extends Entity
{
}
