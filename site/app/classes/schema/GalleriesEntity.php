<?php

declare(strict_types=1);

namespace schema;

use vakata\collection\Collection;
use vakata\database\schema\Entity;
use vakata\files\File;

/**
 * @property int $gallery
 * @property int $lang
 * @property string $fordate
 * @property string $title
 * @property string $content
 * @property int $hidden
 * @property string $visible_beg
 * @property ?string $visible_end
 * @property ?int $site
 * @property ?string $videos
 * @property string $created
 * @property ?string $updated
 * @property \vakata\collection\Collection<int,TagsEntity> $tags via gallery_tags
 * @property LanguagesEntity $languages
 * @property ?SitesEntity $sites
 * @property \vakata\collection\Collection<int,EventsEntity> $events
 * @property \vakata\collection\Collection<int,GalleryImagesEntity> $gallery_images
 */
class GalleriesEntity extends Entity
{
    /**
     * @return array<int,File>
     */
    public function getImages(): array
    {
        return Collection::from($this->gallery_images)
            ->map(function (GalleryImagesEntity $item): ?File {
                return $item->uploads?->file();
            })
            ->compact()
            ->toArray();
    }
    public function getImage(): ?File
    {
        $collection = Collection::from($this->gallery_images);

        return isset($collection[0]) ?
            $collection[0]?->uploads?->file() :
            null;
    }
    public function getDate(): int
    {
        return (int) strtotime($this->fordate);
    }
    public function getUrl(): string
    {
        return (string) $this->gallery;
    }
    public function getTitle(): string
    {
        return $this->title;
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
    public function getVideos(): array
    {
        return $this->videos ?
            array_filter(
                array_map(
                    function (array $item): array {
                        return [ 'url' => $item['url'] ];
                    },
                    json_decode($this->videos, true)
                )
            ) :
            [];
    }
}
