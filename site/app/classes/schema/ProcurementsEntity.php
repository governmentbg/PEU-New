<?php

declare(strict_types=1);

namespace schema;

use vakata\collection\Collection;
use vakata\database\schema\Entity;
use vakata\files\File;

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
    protected const array STATUSES = [
        'Отворена',
        'Прекратена'
    ];
    public function getDate(): int
    {
        return (int) strtotime($this->datefor);
    }
    public function getUrl(): string
    {
        return (string) $this->procurement;
    }
    public function getTitle(): string
    {
        return $this->title;
    }
    public function getDescription(): ?string
    {
        return $this->description;
    }
    public function getStatus(): string
    {
        return static::STATUSES[$this->status];
    }
    public function getType(): string
    {
        return $this->procurement_types->name;
    }
    /** @return array<int,File> */
    public function getFiles(): array
    {
        return Collection::from($this->procurement_files)
            ->map(function (ProcurementFilesEntity $item): ?File {
                return $item->uploads?->file();
            })
            ->compact()
            ->toArray();
    }
    public function getCreated(): int
    {
        return (int) strtotime($this->created);
    }
    public function getUpdated(): ?int
    {
        $temp = $this->updated ? strtotime($this->updated) : false;

        return $temp !== false ?
            $temp :
            null;
    } 
}
