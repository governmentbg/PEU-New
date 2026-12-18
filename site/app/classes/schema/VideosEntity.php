<?php

declare(strict_types=1);

namespace schema;

use vakata\collection\Collection;
use vakata\database\schema\Entity;
use vakata\files\File;

/**
 * @property int $video
 * @property int $lang
 * @property string $fordate
 * @property string $title
 * @property ?int $file
 * @property ?int $image
 * @property ?string $url
 * @property string $content
 * @property int $hidden
 * @property string $visible_beg
 * @property ?string $visible_end
 * @property string $created
 * @property ?string $updated
 * @property ?string $poster
 * @property ?string $alt
 * @property ?string $image_alt
 * @property \vakata\collection\Collection<int,TagsEntity> $tags via video_tags
 * @property ?UploadsEntity $file_uploads
 * @property ?UploadsEntity $image_uploads
 * @property LanguagesEntity $languages
 * @property \vakata\collection\Collection<int,VideoFilesEntity> $video_files
 */
class VideosEntity extends Entity
{
    public function getImage(): File|string|null
    {
        if ($this->image) {
            return $this->image_uploads?->file();
        }
        if ($this->poster) {
            return $this->poster;
        }

        return null;
    }
    public function getVideo(): File|string|null
    {
        if ($this->file) {
            return $this->file_uploads?->file();
        }
        if ($this->url) {
            return $this->url;
        }

        return null;
    }
    public function getDate(): int
    {
        return (int) strtotime($this->fordate);
    }
    public function getUrl(): string
    {
        return (string) $this->video;
    }
    public function getTitle(): string
    {
        return $this->title;
    }
    /** @return array<int,File> */
    public function getFiles(): array
    {
        return Collection::from($this->video_files)
            ->map(function (VideoFilesEntity $item): ?File {
                return $item->uploads->file();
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
    public function getAlt(): ?string
    {
        return $this->alt;
    }
    public function getPosterAlt(): ?string
    {
        return $this->image_alt;
    }
}
