<?php

declare(strict_types=1);

namespace schema;

use vakata\database\schema\Entity;

/**
 * @property int $category
 * @property int $lang
 * @property string $title
 * @property int $hidden
 * @property string $created
 * @property ?string $updated
 * @property LanguagesEntity $languages
 * @property \vakata\collection\Collection<int,CategoriesKeywordsEntity> $categories_keywords
 */
class CategoriesEntity extends Entity
{
}
