<?php

declare(strict_types=1);

namespace admin\modules\system\remoteusers;

use webadmin\modules\common\crud\CRUDService;
use schema\RemoteUsersEntity;
use vakata\config\Config;
use vakata\database\DBInterface;
use vakata\database\schema\Entity;
use vakata\user\User;
use webadmin\modules\common\crud\CRUDException;
use webadmin\modules\common\crud\CRUDModuleInterface;

/**
 * @extends CRUDService<RemoteUsersEntity>
 */
class RemoteusersService extends CRUDService
{
    protected Config $config;

    public function __construct(RemoteusersModule $module, DBInterface $db, User $user, Config $config)
    {
        parent::__construct($module, $db, $user);

        $this->config = $config;
    }
    public function validate(Entity $entity): Entity
    {
        if (
            (
                $entity->usr &&
                $this->db->one(
                    'SELECT
                        1
                    FROM
                        remote_users
                    WHERE
                        egn = ? AND
                        usr <> ?',
                    [ $entity->egn, $entity->usr ]
                )
            ) ||
            (
                !$entity->usr &&
                $this->db->one(
                    'SELECT
                        1
                    FROM
                        remote_users
                    WHERE
                        egn = ?',
                    [ $entity->egn ]
                )
            )
        ) {
            throw new CRUDException('Вече съществува потребител с това ЕГН');
        }

        return parent::validate($entity);
    }
    protected function save(Entity $entity, bool $relations = false): void
    {
        parent::save($entity, $relations);

        $this->push($entity);
    }
    protected function push(Entity $entity): void
    {
        file_get_contents(
            $this->config->getString('POSTCURL') . '/' . $this->config->getString('SITENAME'),
            false,
            stream_context_create([
                'http' => [
                    'method'    => 'POST',
                    'header'    => "Content-type: applications/json\r\nAuthorization: Bearer " .
                        $this->config->getString('SYNCTOKEN'),
                    'content'   => json_encode($entity)
                ],
                'ssl' => [
                    'verify_peer' => false,
                    'verify_peer_name' => false
                ]
            ])
        );
    }
    public function canCreate(): bool
    {
        return $this->user->hasPermission($this->module->getName() . '/create');
    }
    public function canUpdate(): bool
    {
        return $this->user->hasPermission($this->module->getName() . '/update');
    }
    public function canDelete(): bool
    {
        return $this->user->hasPermission($this->module->getName() . '/delete');
    }
    public function isMaster(): bool
    {
        return $this->user->hasPermission($this->module->getName() . '/master', true);
    }
    public function getGroups(): array
    {
        if ($this->isMaster()) {
            return $this->db->all('SELECT grp, name FROM grps ORDER BY name ASC', null, 'grp', true);
        }

        return $this->db->all(
            'SELECT
                grps.grp,
                grps.name
            FROM
                grps
            WHERE
                NOT EXISTS (
                    SELECT
                        1
                    FROM
                        group_permissions
                    WHERE
                        grps.grp = group_permissions.grp AND
                        group_permissions.perm = ?
                )
            ORDER BY
                grps.name ASC',
            [ 'remoteusers/master' ],
            'grp',
            true
        );
    }
    public function toArray(Entity $entity, bool $relations = false): array
    {
        $data = parent::toArray($entity, $relations);

        $data['grps'] = $entity->getGroups();

        return $data;
    }
}
