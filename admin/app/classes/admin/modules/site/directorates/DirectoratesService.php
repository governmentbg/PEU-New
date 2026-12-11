<?php

declare(strict_types=1);

namespace admin\modules\site\directorates;

use admin\components\Journal;
use webadmin\modules\common\crud\CRUDService;
use vakata\database\schema\Entity;
use vakata\database\schema\TableQueryMapped;
use schema\DirectoratesEntity;
use vakata\database\DBInterface;
use vakata\user\User;
use webadmin\modules\common\crud\CRUDModuleInterface;

/**
 * @extends CRUDService<DirectoratesEntity>
 */
class DirectoratesService extends CRUDService
{
    protected Journal $journal;

    public function __construct(CRUDModuleInterface $module, DBInterface $db, User $user, Journal $journal)
    {
        parent::__construct($module, $db, $user);

        $this->journal = $journal;
    }
    
    public function create(array $data = []): Entity
    {
        $entity = parent::create($data);

        $this->journal->log(
            'Успешно създаване на териториална дирекция',
            [
                'usr'       => $this->user->getID(),
                'module'    => $this->module->getName(),
                'module_id' => $entity->directorate
            ]
        );

        return $entity;
    }
    public function update(mixed $id, array $data = []): Entity
    {
        $entity = parent::update($id, $data);

        $this->journal->log(
            'Успешна редакция на териториална дирекция',
            [
                'usr'       => $this->user->getID(),
                'module'    => $this->module->getName(),
                'module_id' => $entity->directorate
            ]
        );

        return $entity;
    }
    public function delete(mixed $id): void
    {
        $entity = $this->read($id);

        parent::delete($id);

        $this->journal->log(
            'Успешно изтриване на териториална дирекция',
            [
                'usr'       => $this->user->getID(),
                'module'    => $this->module->getName(),
                'module_id' => $entity->directorate
            ]
        );
    }
    public function listQuery(): TableQueryMapped
    {
        return parent::listQuery()
            ->columns([ 'title', 'hidden' ]);
    }
    protected function fromArray(Entity $entity, array $data = []): void
    {
        $data['created'] = $entity->town ?
            $entity->created :
            date('Y-m-d H:i:s');
        $data['updated'] = $entity->town ?
            date('Y-m-d H:i:s') :
            null;
        if (isset($data['items']) && is_array($data['items'])) {
            foreach ($data['items'] as $key => $value) {
                $data['items'][$key]['coordinates'] = [
                    'lat'   => $value['lat'] ?? null,
                    'lng'   => $value['lng'] ?? null
                ];
            }
        }

        parent::fromArray($entity, $data);
    }
    public function toArray(Entity $entity, bool $relations = false): array
    {
        $data = parent::toArray($entity, $relations);

        return $data;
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
}
