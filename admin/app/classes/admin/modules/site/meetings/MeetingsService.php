<?php

declare(strict_types=1);

namespace admin\modules\site\meetings;

use admin\components\Journal;
use webadmin\modules\common\crud\CRUDService;
use vakata\database\schema\Entity;
use vakata\database\schema\TableQueryMapped;
use schema\MeetingsEntity;
use webadmin\modules\common\crud\CRUDModuleInterface;
use vakata\database\DBInterface;
use vakata\user\User;

/**
 * @extends CRUDService<MeetingsEntity>
 */
class MeetingsService extends CRUDService
{
    protected Journal $journal;

    public function __construct(CRUDModuleInterface $module, DBInterface $db, User $user, Journal $journal)
    {
        parent::__construct($module, $db, $user);

        $this->journal = $journal;
    }
    protected function entities(): TableQueryMapped
    {
        return parent::entities()
            ->filter('lang', array_keys($this->user->languages));
    }
    public function listQuery(): TableQueryMapped
    {
        return parent::listQuery()
            ->columns([ 'title', 'lang', 'hidden' ]);
    }
    public function readQuery(): TableQueryMapped
    {
        return parent::readQuery()
            ->with('meeting_files');
    }
    public function getLanguages(): array
    {
        return $this->user->languages;
    }
    protected function fromArray(Entity $entity, array $data = []): void
    {
        if (isset($data['files']) && is_string($data['files'])) {
            $pos = 0;
            $data['meeting_files'] = array_map(
                function (string $value) use (&$pos): array {
                    return [ 'file' => (int) $value, 'pos' => $pos++ ];
                },
                array_filter(
                    explode(
                        ',',
                        $data['files']
                    ),
                    function (mixed $value): bool {
                        return (bool) (int) $value;
                    }
                )
            );
            unset($data['files']);
        }

        $data['created'] = $entity->meeting ?
            $entity->created :
            date('Y-m-d H:i:s');
        $data['updated'] = $entity->meeting ?
            date('Y-m-d H:i:s') :
            null;

        parent::fromArray($entity, $data);
    }
    public function toArray(Entity $entity, bool $relations = false): array
    {
        $data = parent::toArray($entity, $relations);

        $data['files'] = $entity->getFiles();

        return $data;
    }
    public function getTypes(): array
    {
        return [
            1 => 'Общински съвет',
            2 => 'Комисия'
        ];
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
            'Успешно създаване на заседания',
            [
                'usr'       => $this->user->getID(),
                'module'    => $this->module->getName(),
                'module_id' => $entity->meeting
            ]
        );

        return $entity;
    }
    public function update(mixed $id, array $data = []): Entity
    {
        $entity = parent::update($id, $data);

        $this->journal->log(
            'Успешна редакция на заседания',
            [
                'usr'       => $this->user->getID(),
                'module'    => $this->module->getName(),
                'module_id' => $entity->meeting
            ]
        );

        return $entity;
    }
    public function delete(mixed $id): void
    {
        $entity = $this->read($id);

        parent::delete($id);

        $this->journal->log(
            'Успешно изтриване на заседания',
            [
                'usr'       => $this->user->getID(),
                'module'    => $this->module->getName(),
                'module_id' => $entity->meeting
            ]
        );
    }
}
