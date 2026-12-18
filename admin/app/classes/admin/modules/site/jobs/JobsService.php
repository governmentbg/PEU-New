<?php

declare(strict_types=1);

namespace admin\modules\site\jobs;

use admin\components\Journal;
use admin\modules\site\jobs\JobsModule;
use vakata\database\DBInterface;
use vakata\database\schema\Entity;
use vakata\database\schema\TableQueryMapped;
use vakata\user\User;
use webadmin\modules\common\crud\CRUDService;

/**
 * @extends CRUDService<\schema\JobsEntity>
 * @implements CRUDService<\schema\JobsEntity>
 */
class JobsService extends CRUDService
{
    protected Journal $journal;
    public function __construct(JobsModule $module, DBInterface $db, User $user, Journal $journal)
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
    protected function fromArray(Entity $entity, array $data = []): void
    {
        $data['updated'] = $entity->service ?
            date('Y-m-d H:i:s') :
            null;

        
        $data['approved_candidates'] = $data['approved_candidates'] ?: null;
        

        parent::fromArray($entity, $data);
    }
    public function toArray(Entity $entity, bool $relations = false): array
    {
        $data = parent::toArray($entity, $relations);
        $data['tags'] = $entity->getTags();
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
    public function getStatuses(): array
    {
        return [
            0 => '',
            1 => 'Активна',
            2 => 'Неактивна',
            3 => 'Архивирана',
        ];
    }

    public function getStatusesTemplate(): array
    {
        return [
            1 => 'Активна',
            2 => 'Неактивна',
        ];
    }
    public function create(array $data = []): Entity
    {
        $data['created'] = date('Y-m-d H:i:s');
        $entity = parent::create($data);

        $this->journal->log(
            'Успешно създаване на обявление за подбор',
            [
                'usr'       => $this->user->getID(),
                'module'    => $this->module->getName(),
                'module_id' => $entity->job
            ]
        );

        return $entity;
    }
    public function update(mixed $id, array $data = []): Entity
    {
        $entity = parent::update($id, $data);

        $this->journal->log(
            'Успешна редакция на обявление за подбор',
            [
                'usr'       => $this->user->getID(),
                'module'    => $this->module->getName(),
                'module_id' => $entity->job
            ]
        );

        return $entity;
    }
    public function delete(mixed $id): void
    {
        $entity = $this->read($id);

        parent::delete($id);

        $this->journal->log(
            'Успешно изтриване на обявление за подбор',
            [
                'usr'       => $this->user->getID(),
                'module'    => $this->module->getName(),
                'module_id' => $entity->job
            ]
        );
    }
}
