<?php

declare(strict_types=1);

namespace admin\modules\site\dok;

use admin\components\Journal;
use vakata\database\DBInterface;
use vakata\database\schema\Entity;
use vakata\database\schema\TableQueryMapped;
use vakata\user\User;
use webadmin\modules\common\crud\CRUDService;

/**
 * @extends CRUDService<\schema\DocalendarEntity>
 * @implements CRUDService<\schema\DocalendarEntity>
 */
class DokService extends CRUDService
{
    protected Journal $journal;
    public function __construct(DokModule $module, DBInterface $db, User $user, Journal $journal)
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
            ->sort('event_date', true);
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
    public function getDocRegulations(): array
    {
        return $this->db->all("SELECT regulation, name FROM docregulations ORDER BY name ASC", [], 'regulation', true);
    }
    public function dokRegulationsMapTextKey() : array
    {
        $data = [];
        foreach($this->getDocRegulations() as $k => $v) {
            $data[$this->makeKey($v)] = $k;
        }
        return $data;
    }
    public function keywordsMapTextKey() : array
    {
        $data = [];
        foreach($this->db->all("SELECT keyword, title FROM categories_keywords ORDER BY title ASC") as $v) {
            $data[$this->makeKey($v['title'])] = $v['keyword'];
        }
        return $data;
    }
    public function getCategories(): array
    {
        return $this->db->all("SELECT category, title as name FROM categories ORDER BY title ASC", [], 'category', true);
    }    
    public function getKewwordsByCategory(int $category): array
    {
        return $this->db->all(
            "SELECT keyword, title as name  FROM categories_keywords WHERE category = ? ORDER BY title ASC"
            , [ $category ]
            , 'keyword'
            , true
        );
    }
    public function create(array $data = []): Entity
    {
        $data['created'] = date('Y-m-d H:i:s');
        $entity = parent::create($data);

        $this->journal->log(
            'Успешно създаване на данъчно-осигурителен календар',
            [
                'usr'       => $this->user->getID(),
                'module'    => $this->module->getName(),
                'module_id' => $entity->calendar
            ]
        );

        return $entity;
    }
    public function update(mixed $id, array $data = []): Entity
    {
        $entity = parent::update($id, $data);

        $this->journal->log(
            'Успешна редакция на данъчно-осигурителен календар',
            [
                'usr'       => $this->user->getID(),
                'module'    => $this->module->getName(),
                'module_id' => $entity->calendar
            ]
        );

        return $entity;
    }
    public function delete(mixed $id): void
    {
        $entity = $this->read($id);

        parent::delete($id);

        $this->journal->log(
            'Успешно изтриване на данъчно-осигурителен календар',
            [
                'usr'       => $this->user->getID(),
                'module'    => $this->module->getName(),
                'module_id' => $entity->calendar
            ]
        );
    }

    public function makeKey(string $text) : string
    {
        $lower = mb_strtolower($text, 'UTF-8');
    
        return preg_replace('/\s+/', '', $lower);
    }
}
