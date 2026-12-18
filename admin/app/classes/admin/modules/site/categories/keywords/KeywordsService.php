<?php

declare(strict_types=1);

namespace admin\modules\site\categories\keywords;

use admin\components\Journal;
use vakata\database\schema\Entity;
use vakata\database\schema\TableQueryMapped;
use webadmin\modules\common\crud\CRUDService;
use schema\CategoriesKeywordsEntity;
use vakata\database\DBInterface;
use vakata\user\User;
use webadmin\modules\common\crud\CRUDModuleInterface;

/**
 * @extends CRUDService<CategoriesKeywordsEntity>
 */
class KeywordsService extends CRUDService
{
    protected Journal $journal;

    public function __construct(CRUDModuleInterface $module, DBInterface $db, User $user, Journal $journal)
    {
        parent::__construct($module, $db, $user);

        $this->journal = $journal;
    }
    public function readQuery(): TableQueryMapped
    {
        return parent::readQuery()
            ->with('categories');
    }
    public function listQuery(): TableQueryMapped
    {
        return parent::listQuery()
            ->columns([ 'title', 'hidden' ]);
    }
    protected function fromArray(Entity $entity, array $data = []): void
    {
        if (!$entity->keyword) {
            $data['keyword'] = null;
            $entity->categories = null;
        }

        $data['created'] = $entity->keyword ?
            $entity->created :
            date('Y-m-d H:i:s');
        $data['updated'] = $entity->keyword ?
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
            'Успешно създаване на ключова дума',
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
        $entity = parent::update($id, $data);

        $this->journal->log(
            'Успешна редакция на ключова дума',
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

        parent::delete($id);

        $this->journal->log(
            'Успешно изтриване на ключова дума',
            [
                'usr'       => $this->user->getID(),
                'module'    => $this->module->getName(),
                'module_id' => $entity->category
            ]
        );
    }
    public function getCagegories(): array
    {
        return $this->db->all(
            "SELECT category, title as name FROM categories ORDER BY title ASC", 
            [], 
            'category', 
            true
        );
    }
}
