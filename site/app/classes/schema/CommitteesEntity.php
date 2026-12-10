<?php

declare(strict_types=1);

namespace schema;

use vakata\collection\Collection;
use vakata\database\schema\Entity;
use vakata\files\File;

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
    public function getTitle(): string
    {
        return $this->title;
    }
    public function getUrl(): string
    {
        return (string) $this->committee;
    }
    public function getFiles(): array
    {
        return Collection::from($this->committee_files)
            ->map(function (CommitteeFilesEntity $item): ?File {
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
    /** @return array<int,array{name:string,position:string}> */
    public function getMembers(): array
    {
        return json_decode($this->members, true);
    }
    public function getMeetings(): Collection
    {
        return $this->meetings;
    }
}
