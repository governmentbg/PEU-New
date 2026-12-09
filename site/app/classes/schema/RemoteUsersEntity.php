<?php

declare(strict_types=1);

namespace schema;

use vakata\database\schema\Entity;

/**
 * @property int $usr
 * @property string $egn
 * @property string $name
 * @property string $mail
 * @property int $disabled
 * @property \vakata\collection\Collection<int,GrpsEntity> $grps via remote_user_groups
 */
class RemoteUsersEntity extends Entity
{
}
