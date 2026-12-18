<?php

declare(strict_types=1);

namespace admin\modules\site\nraservices;

use admin\components\Journal;
use admin\modules\site\contacts\ContactsModule;
use vakata\database\DBInterface;
use vakata\database\schema\Entity;
use vakata\database\schema\TableQueryMapped;
use vakata\user\User;
use webadmin\modules\common\crud\CRUDService;

/**
 * @extends CRUDService<\schema\NraservicesEntity>
 * @implements CRUDService<\schema\NraservicesEntity>
 */
class ServicesService extends CRUDService
{
    protected Journal $journal;
    public function __construct(ServicesModule $module, DBInterface $db, User $user, Journal $journal)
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
        return parent::listQuery();
    }
    public function getCategories(): array
    {
        return $this->db->all("SELECT category, title as name FROM categories ORDER BY title ASC", [], 'category', true);
    }
    public function getKeywords(): array
    {
        return $this->db->all(
            "SELECT k.keyword, (k.title || ' (' || c.title || ')') as name 
            FROM categories_keywords k
            JOIN categories c ON k.category = c.category
            ORDER BY k.title",
            null,
            'keyword',
            true
        );
    }
    protected function fromArray(Entity $entity, array $data = []): void
    {
        $data['updated'] = $entity->service ?
            date('Y-m-d H:i:s') :
            null;

        $data['categories_keywords'] = array_unique($data['categories_keywords'] ?? []);

        parent::fromArray($entity, $data);
    }
    public function toArray(Entity $entity, bool $relations = false): array
    {
        $data = parent::toArray($entity, $relations);
        $data['categories_keywords'] = $entity->getKeywords();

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
    public function getLanguages(): array
    {
        return $this->user->languages;
    }
    public function create(array $data = []): Entity
    {
        $data['created'] = date('Y-m-d H:i:s');
        $entity = parent::create($data);

        $this->journal->log(
            'Успешно създаване на услуга',
            [
                'usr'       => $this->user->getID(),
                'module'    => $this->module->getName(),
                'module_id' => $entity->contact
            ]
        );

        return $entity;
    }
    public function update(mixed $id, array $data = []): Entity
    {
        $entity = parent::update($id, $data);

        $this->journal->log(
            'Успешна редакция на услуга',
            [
                'usr'       => $this->user->getID(),
                'module'    => $this->module->getName(),
                'module_id' => $entity->contact
            ]
        );

        return $entity;
    }
    public function delete(mixed $id): void
    {
        $entity = $this->read($id);

        parent::delete($id);

        $this->journal->log(
            'Успешно изтриване на услуга',
            [
                'usr'       => $this->user->getID(),
                'module'    => $this->module->getName(),
                'module_id' => $entity->contact
            ]
        );
    }
}
