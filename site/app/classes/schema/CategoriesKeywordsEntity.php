<?php

declare(strict_types=1);

namespace schema;

use vakata\database\schema\Entity;

/**
 * @property int $keyword
 * @property int $category
 * @property string $title
 * @property int $hidden
 * @property string $created
 * @property ?string $updated
 * @property \vakata\collection\Collection<int,ContactsEntity> $contacts via contacts_keywords
 * @property \vakata\collection\Collection<int,DocalendarEntity> $docalendar via docalendar_keywords
 * @property \vakata\collection\Collection<int,NraservicesEntity> $nraservices via nraservices_keywords
 * @property CategoriesEntity $categories
 */
class CategoriesKeywordsEntity extends Entity
{
}
