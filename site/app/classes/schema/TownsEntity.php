<?php

declare(strict_types=1);

namespace schema;

use vakata\collection\Collection;
use vakata\database\schema\Entity;
use vakata\files\File;

/**
 * @property int $town
 * @property int $lang
 * @property string $name
 * @property string $coordinates
 * @property ?string $mayor
 * @property ?string $phones
 * @property ?string $mails
 * @property ?string $content
 * @property int $hidden
 * @property int $main
 * @property string $created
 * @property ?string $updated
 * @property LanguagesEntity $languages
 * @property \vakata\collection\Collection<int,ContactsEntity> $contacts
 * @property \vakata\collection\Collection<int,TownImagesEntity> $town_images
 */
class TownsEntity extends Entity
{
    public function getUrl(): string
    {
        return (string) $this->town;
    }
    public function getTitle(): string
    {
        return $this->name;
    }
    /** @return array<int,File> */
    public function getImages(): array
    {
        return Collection::from($this->town_images)
            ->map(function (TownImagesEntity $item): ?File {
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
    public function getMayor(): ?string
    {
        return $this->mayor;
    }
    public function getPhones(): array
    {
        return $this->phones ?
            array_map(
                function (array $item): ?string {
                    return preg_replace('/[^0-9]/', '', (string) $item['phone']);
                },
                json_decode($this->phones, true) ?? ""
            ) :
            [];
    }
    public function getMails(): array
    {
        return $this->mails ?
            array_map(
                function (array $item): string {
                    return (string) $item['mail'];
                },
                json_decode($this->mails, true)
            ) :
            [];
    }
    public function getCoordinates(): array
    {
        return json_decode($this->coordinates, true) ?? ['lat' => 0, 'lng' => 0];
    }
}
