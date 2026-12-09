<?php

declare(strict_types=1);

namespace schema;

use vakata\collection\Collection;
use vakata\database\schema\Entity;

/**
 * @property int $procurement
 * @property string $title
 * @property string $datefor
 * @property int $status
 * @property int $type
 * @property ?string $description
 * @property ?string $content
 * @property int $hidden
 * @property string $visible_beg
 * @property ?string $visible_end
 * @property string $created
 * @property ?string $updated
 * @property ?string $number
 * @property ?string $end_term
 * @property ?string $open_place
 * @property ?string $open_date
 * @property ?string $subject
 * @property ProcurementTypesEntity $procurement_types
 * @property \vakata\collection\Collection<int,ProcurementFilesEntity> $procurement_files
 */
class ProcurementsEntity extends Entity
{
    public function getFiles(): array
    {
        return Collection::from($this->relatedQuery('procurement_files')->sort('pos'))
            ->map(function (ProcurementFilesEntity $item): int {
                return $item->file;
            })
            ->toArray();
    }
}
