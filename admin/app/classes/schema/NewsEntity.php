<?php

declare(strict_types=1);

namespace schema;

use vakata\collection\Collection;
use vakata\database\schema\Entity;

/**
 * @property int $news
 * @property int $lang
 * @property string $fordate
 * @property string $title
 * @property string $content
 * @property int $hidden
 * @property string $visible_beg
 * @property ?string $visible_end
 * @property ?int $site
 * @property ?string $subtitle
 * @property ?string $videos
 * @property string $created
 * @property ?string $updated
 * @property int $top
 * @property \vakata\collection\Collection<int,TagsEntity> $tags via news_tags
 * @property LanguagesEntity $languages
 * @property ?SitesEntity $sites
 * @property \vakata\collection\Collection<int,NewsFilesEntity> $news_files
 * @property \vakata\collection\Collection<int,NewsImagesEntity> $news_images
 */
class NewsEntity extends Entity
{
    public function getFiles(): array
    {
        return Collection::from($this->news_files)
            ->map(function (NewsFilesEntity $item): int {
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
    public function getImages(): array
    {
        return Collection::from($this->news_images)
            ->map(function (NewsImagesEntity $item): int {
                return $item->file;
            })
            ->toArray();
    }
}
