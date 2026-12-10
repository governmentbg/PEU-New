<?php

declare(strict_types=1);

namespace schema;

use vakata\collection\Collection;
use vakata\database\schema\Entity;

/**
 * @property int $meeting
 * @property string $title
 * @property string $datefor
 * @property string $created
 * @property ?string $updated
 * @property ?string $description
 * @property ?string $content
 * @property int $hidden
 * @property string $visible_beg
 * @property ?string $visible_end
 * @property int $lang
 * @property int $type
 * @property ?int $committee
 * @property ?string $video
 * @property ?string $video_live
 * @property ?CommitteesEntity $committees
 * @property LanguagesEntity $languages
 * @property \vakata\collection\Collection<int,MeetingFilesEntity> $meeting_files
 */
class MeetingsEntity extends Entity
{
    public function getFiles(): array
    {
        return Collection::from($this->relatedQuery('meeting_files')->sort('pos'))
            ->map(function (MeetingFilesEntity $item): int {
                return $item->file;
            })
            ->toArray();
    }
}
