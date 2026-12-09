<?php

declare(strict_types=1);

namespace schema;

use vakata\collection\Collection;
use vakata\database\schema\Entity;
use vakata\files\File;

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
    public function getUrl(): string
    {
        return (string) $this->event;
    }
    public function getTitle(): string
    {
        return $this->title;
    }
    public function getHours(): array
    {
        return $this->hours ?
            array_map(
                function (array $value): string {
                    return (string) $value['row'];
                },
                json_decode($this->hours, true)
            ) :
            [];
    }
    public function getStartDate(): ?int
    {
        $temp = strtotime($this->date_start);

        return $temp !== false ?
            $temp :
            null;
    }
    public function getEndDate(): ?int
    {
        $temp = $this->date_end ? strtotime($this->date_end) : false;

        return $temp !== false ?
            $temp :
            null;
    }
    public function getDescription(): string
    {
        return (string) $this->description;
    }
    public function getPlace(): ?string
    {
        return $this->place;
    }
    public function getImage(): ?File
    {
        return $this->uploads?->file();
    }
    public function getImages(): array
    {
        $images = [];

        if ($this->image) {
            $images[] = $this->getImage();
        }
        if ($this->galleries) {
            $images = array_merge($images, $this->galleries->getImages());
        }

        return array_values(array_filter($images));
    }
    /** @return array<File> */
    public function getFiles(): array
    {
        return Collection::from($this->event_files)
            ->map(function (EventFilesEntity $item): ?File {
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
}
