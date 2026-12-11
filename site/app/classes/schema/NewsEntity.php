<?php

declare(strict_types=1);

namespace schema;

use vakata\collection\Collection;
use vakata\database\schema\Entity;
use vakata\files\File;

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
    protected ?NewsEntity $prev;
    protected ?NewsEntity $next;

    public function __construct(array $data = [], array $lazy = [], array $relations = [])
    {
        $this->prev = null;
        $this->next = null;

        parent::__construct($data, $lazy, $relations);
    }
    public function getImage(): ?File
    {
        return $this->getImages()[0] ?? null;
    }
    public function getDate(): int
    {
        return (int) strtotime($this->fordate);
    }
    public function getUrl(): string
    {
        return (string) $this->news;
    }
    public function getTitle(): string
    {
        return $this->title;
    }
    public function getSubtitle(): ?string
    {
        return $this->subtitle;
    }
    /** @return array<int,File> */
    public function getFiles(): array
    {
        return Collection::from($this->news_files)
            ->map(function (NewsFilesEntity $item): ?File {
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
    /** @return array<int,File> */
    public function getImages(): array
    {
        return Collection::from($this->news_images)
            ->map(function (NewsImagesEntity $item): ?File {
                return $item->uploads?->file();
            })
            ->compact()
            ->toArray();
    }
    public function setPrev(?NewsEntity $item): static
    {
        $this->prev = $item;

        return $this;
    }
    public function setNext(?NewsEntity $item): static
    {
        $this->next = $item;

        return $this;
    }
    public function getPrev(): ?NewsEntity
    {
        return $this->prev;
    }
    public function getNext(): ?NewsEntity
    {
        return $this->next;
    }
    public function getVideos(): array
    {
        return $this->videos ?
            array_map(
                function (array $item): array {
                    return [
                        'url'           => (string) $item['url'],
                        'description'   => isset($item['description']) && strlen(trim($item['description'])) ?
                            trim($item['description']) :
                            null
                    ];
                },
                json_decode($this->videos, true)
            ) :
            [];
    }
}
