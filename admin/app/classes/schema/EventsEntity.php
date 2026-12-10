<?php

declare(strict_types=1);

namespace schema;

use vakata\collection\Collection;
use vakata\database\schema\Entity;

/**
 * @property int $event
 * @property int $lang
 * @property string $title
 * @property ?int $image
 * @property ?int $gallery
 * @property ?string $description
 * @property string $content
 * @property ?string $place
 * @property int $hidden
 * @property string $date_start
 * @property ?string $date_end
 * @property ?string $hours
 * @property string $created
 * @property ?string $updated
 * @property ?GalleriesEntity $galleries
 * @property ?UploadsEntity $uploads
 * @property LanguagesEntity $languages
 * @property \vakata\collection\Collection<int,EventFilesEntity> $event_files
 */
class EventsEntity extends Entity
{
    public function getFiles(): array
    {
        return Collection::from($this->relatedQuery('event_files')->sort('pos'))
            ->map(function (EventFilesEntity $item): int {
                return $item->file;
            })
            ->toArray();
    }
}
