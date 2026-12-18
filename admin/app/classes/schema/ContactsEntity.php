<?php

declare(strict_types=1);

namespace schema;

use vakata\collection\Collection;
use vakata\database\schema\Entity;

/**
 * @property int $contact
 * @property int $lang
 * @property int $town
 * @property string $title
 * @property string $coordinates
 * @property ?string $address
 * @property ?string $phones
 * @property ?string $emails
 * @property ?string $worktime
 * @property ?string $links
 * @property ?int $site
 * @property int $hidden
 * @property ?string $description
 * @property \vakata\collection\Collection<int,CategoriesKeywordsEntity> $categories_keywords via contacts_keywords
 * @property LanguagesEntity $lang_languages
 * @property ?SitesEntity $sites
 * @property TownsEntity $towns
 */
class ContactsEntity extends Entity
{
    public function getKeywords(): array
    {
        return Collection::from($this->categories_keywords)
            ->map(function (CategoriesKeywordsEntity $item): int {
                return $item->keyword;
            })
            ->toArray();
    }
}
