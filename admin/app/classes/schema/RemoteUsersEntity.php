<?php

declare(strict_types=1);

namespace schema;

use vakata\database\schema\Entity;
use vakata\collection\Collection;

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
    public function jsonSerialize(): mixed
    {
        return [
            'egn'       => $this->egn,
            'name'      => $this->name,
            'mail'      => $this->mail,
            'disabled'  => $this->disabled,
            'groups'    => Collection::from($this->grps)
                ->map(function (GrpsEntity $item): int {
                    return $item->grp;
                })
        ];
    }
    public function getGroups(): array
    {
        return Collection::from($this->grps)
            ->map(function (GrpsEntity $item): int {
                return $item->grp;
            })
            ->toArray();
    }
}
