<?php

declare(strict_types=1);

namespace admin\modules\site\categories\categories;

use admin\components\Journal;
use vakata\database\schema\Entity;
use vakata\database\schema\TableQueryMapped;
use webadmin\modules\common\crud\CRUDService;
use schema\CategoriesEntity;
use vakata\database\DBInterface;
use vakata\user\User;
use webadmin\modules\common\crud\CRUDModuleInterface;
use webadmin\modules\common\crud\CRUDException;

/**
 * @extends CRUDService<CategoriesEntity>
 */
class CategoriesService extends CRUDService
{
    protected Journal $journal;

    public function __construct(CRUDModuleInterface $module, DBInterface $db, User $user, Journal $journal)
    {
        parent::__construct($module, $db, $user);

        $this->journal = $journal;
    }
    public function readQuery(): TableQueryMapped
    {
        return parent::readQuery();
    }
    public function listQuery(): TableQueryMapped
    {
        return parent::listQuery()
            ->columns([ 'lang', 'title', 'hidden' ]);
    }
    public function getLanguages(): array
    {
        return $this->user->languages;
    }
    protected function fromArray(Entity $entity, array $data = []): void
    {
        $data['created'] = $entity->category ?
            $entity->created :
            date('Y-m-d H:i:s');
        $data['updated'] = $entity->category ?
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
            'Успешно създаване на Категория (таксономия)',
            [
                'usr'       => $this->user->getID(),
                'module'    => $this->module->getName(),
                'module_id' => $entity->category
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
            'Успешна редакция на Категория (таксономия)',
            [
                'usr'       => $this->user->getID(),
                'module'    => $this->module->getName(),
                'module_id' => $entity->category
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
            'Успешно изтриване на Категория (таксономия)',
            [
                'usr'       => $this->user->getID(),
                'module'    => $this->module->getName(),
                'module_id' => $entity->category
            ]
        );
    }
}
