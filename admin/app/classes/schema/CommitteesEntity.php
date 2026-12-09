<?php

declare(strict_types=1);

namespace schema;

use vakata\collection\Collection;
use vakata\database\schema\Entity;

/**
 * @property int $committee
 * @property int $lang
 * @property string $title
 * @property ?string $description
 * @property string $members
 * @property int $hidden
 * @property string $created
 * @property ?string $updated
 * @property string $visible_beg
 * @property ?string $visible_end
 * @property LanguagesEntity $languages
 * @property \vakata\collection\Collection<int,CommitteeFilesEntity> $committee_files
 * @property \vakata\collection\Collection<int,MeetingsEntity> $meetings
 */
class CommitteesEntity extends Entity
{
    public function getFiles(): array
    {
        return Collection::from($this->relatedQuery('committee_files')->sort('pos'))
            ->map(function (CommitteeFilesEntity $item): int {
                return $item->file;
            })
            ->toArray();
    }
}
