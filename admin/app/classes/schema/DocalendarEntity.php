<?php

declare(strict_types=1);

namespace schema;

use vakata\collection\Collection;
use vakata\database\schema\Entity;

/**
 * @property int $calendar
 * @property int $lang
 * @property int $regulation
 * @property string $name
 * @property ?string $description
 * @property string $event_date
 * @property string $visible_beg
 * @property ?string $visible_end
 * @property ?string $next_workday
 * @property int $hidden
 * @property string $created
 * @property ?string $updated
 * @property ?string $long_name
 * @property \vakata\collection\Collection<int,CategoriesKeywordsEntity> $categories_keywords via docalendar_keywords
 * @property LanguagesEntity $languages
 * @property DocregulationsEntity $docregulations
 */
class DocalendarEntity extends Entity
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
