<?php

declare(strict_types=1);

namespace schema;

use vakata\collection\Collection;
use vakata\database\schema\Entity;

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
    public function getFiles(): array
    {
        return Collection::from($this->relatedQuery('video_files')->sort('pos'))
            ->map(function (VideoFilesEntity $item): int {
                return $item->file;
            })
            ->toArray();
    }
    public function getTags(): array
    {
        return Collection::from($this->tags)
            ->map(function (TagsEntity $item): int {
                return $item->tag;
            })
            ->toArray();
    }
}
