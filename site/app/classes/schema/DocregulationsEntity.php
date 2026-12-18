<?php

declare(strict_types=1);

namespace schema;

use vakata\database\schema\Entity;

/**
 * @property int $regulation
 * @property int $lang
 * @property string $name
 * @property int $hidden
 * @property LanguagesEntity $languages
 * @property \vakata\collection\Collection<int,DocalendarEntity> $docalendar
 */
class DocregulationsEntity extends Entity
{
}
