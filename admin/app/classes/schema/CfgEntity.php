<?php

declare(strict_types=1);

namespace schema;

use vakata\database\schema\Entity;

/**
 * @property string $key
 * @property int $lang
 * @property string $value
 * @property string $grp
 * @property LanguagesEntity $languages
 */
class CfgEntity extends Entity
{
}
