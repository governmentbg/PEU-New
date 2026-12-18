<?php

declare(strict_types=1);

namespace schema;

use vakata\collection\Collection;
use vakata\database\schema\Entity;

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
    public function getImages(): array
    {
        return Collection::from($this->relatedQuery('town_images')->sort('pos'))
            ->map(function (TownImagesEntity $item): int {
                return $item->file;
            })
            ->toArray();
    }
}
