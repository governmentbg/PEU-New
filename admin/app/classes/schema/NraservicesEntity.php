<?php

declare(strict_types=1);

namespace schema;

use vakata\collection\Collection;
use vakata\database\schema\Entity;

/**
 * @property int $service
 * @property int $lang
 * @property string $title
 * @property ?string $services
 * @property int $hidden
 * @property string $created
 * @property ?string $updated
 * @property \vakata\collection\Collection<int,CategoriesKeywordsEntity> $categories_keywords via nraservices_keywords
 * @property LanguagesEntity $lang_languages
 */
class NraservicesEntity extends Entity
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
