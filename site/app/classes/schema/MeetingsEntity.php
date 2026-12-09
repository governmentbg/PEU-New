<?php

declare(strict_types=1);

namespace schema;

use vakata\collection\Collection;
use vakata\database\schema\Entity;
use vakata\files\File;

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
    public function getUrl(): string
    {
        return (string) $this->meeting;
    }
    public function getTitle(): string
    {
        return $this->title;
    }
    public function getDate(): int
    {
        return (int) strtotime($this->datefor);
    }
    public function getFiles(): array
    {
        return Collection::from($this->meeting_files)
            ->map(function (MeetingFilesEntity $item): ?File {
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
    public function getVideo(): ?string
    {
        return $this->video;
    }
    public function getLive(): ?string
    {
        return $this->video_live;
    }
}
