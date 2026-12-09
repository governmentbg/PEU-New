<?php

declare(strict_types=1);

namespace admin\modules\site\services;

use admin\components\Journal;
use webadmin\modules\common\crud\CRUDService;
use vakata\database\schema\Entity;
use vakata\database\schema\TableQueryMapped;
use schema\ServicesEntity;
use webadmin\modules\common\crud\CRUDModuleInterface;
use vakata\database\DBInterface;
use vakata\user\User;
use webadmin\modules\common\crud\CRUDException;

/**
 * @extends CRUDService<ServicesEntity>
 */
class ServicesService extends CRUDService
{
    protected Journal $journal;

    public function __construct(CRUDModuleInterface $module, DBInterface $db, User $user, Journal $journal)
    {
        parent::__construct($module, $db, $user);

        $this->journal = $journal;
    }
    public function listQuery(): TableQueryMapped
    {
        return parent::listQuery()
            ->columns([ 'name' ]);
    }
    protected function fromArray(Entity $entity, array $data = []): void
    {
        $data['created'] = $entity->service ?
            $entity->created :
            date('Y-m-d H:i:s');
        $data['updated'] = $entity->service ?
            date('Y-m-d H:i:s') :
            null;

        parent::fromArray($entity, $data);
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
    
    public function create(array $data = []): Entity
    {
        $entity = parent::create($data);

        $this->journal->log(
            'Успешно създаване на услуга',
            [
                'usr'       => $this->user->getID(),
                'module'    => $this->module->getName(),
                'module_id' => $entity->service
            ]
        );

        return $entity;
    }
    public function update(mixed $id, array $data = []): Entity
    {
        $entity = $this->read($id);
        if ($entity->iisda) {
            throw new CRUDException('Нямате право да редактирате тази услуга');
        }
        $entity = parent::update($id, $data);

        $this->journal->log(
            'Успешна редакция на услуга',
            [
                'usr'       => $this->user->getID(),
                'module'    => $this->module->getName(),
                'module_id' => $entity->service
            ]
        );

        return $entity;
    }
    public function delete(mixed $id): void
    {
        $entity = $this->read($id);

        if ($entity->iisda) {
            throw new CRUDException('Нямате право да триете тази услуга');
        }

        parent::delete($id);

        $this->journal->log(
            'Успешно изтриване на услуга',
            [
                'usr'       => $this->user->getID(),
                'module'    => $this->module->getName(),
                'module_id' => $entity->service
            ]
        );
    }
}
