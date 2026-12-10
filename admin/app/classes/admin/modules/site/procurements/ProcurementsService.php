<?php

declare(strict_types=1);

namespace admin\modules\site\procurements;

use admin\components\Journal;
use webadmin\modules\common\crud\CRUDService;
use vakata\database\schema\Entity;
use vakata\database\schema\TableQueryMapped;
use schema\ProcurementsEntity;
use webadmin\modules\common\crud\CRUDModuleInterface;
use vakata\database\DBInterface;
use vakata\user\User;

/**
 * @extends CRUDService<ProcurementsEntity>
 */
class ProcurementsService extends CRUDService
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
            ->columns([ 'title', 'datefor', 'hidden', ]);
    }
    public function readQuery(): TableQueryMapped
    {
        return parent::readQuery()
            ->with('procurement_files');
    }
    protected function fromArray(Entity $entity, array $data = []): void
    {
        if (isset($data['files']) && is_string($data['files'])) {
            $pos = 0;
            $data['procurement_files'] = array_map(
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

        $data['created'] = $entity->town ?
            $entity->created :
            date('Y-m-d H:i:s');
        $data['updated'] = $entity->town ?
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
    public function getStatuses(): array
    {
        return [
            'Отворена',
            'Прекратена'
        ];
    }
    public function getTypes(): array
    {
        return $this->db->all('SELECT type, name FROM procurement_types', null, 'type', true);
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
            'Успешно създаване на обществена поръчка',
            [
                'usr'       => $this->user->getID(),
                'module'    => $this->module->getName(),
                'module_id' => $entity->procurement
            ]
        );

        return $entity;
    }
    public function update(mixed $id, array $data = []): Entity
    {
        $entity = parent::update($id, $data);

        $this->journal->log(
            'Успешна редакция на обществена поръчка',
            [
                'usr'       => $this->user->getID(),
                'module'    => $this->module->getName(),
                'module_id' => $entity->procurement
            ]
        );

        return $entity;
    }
    public function delete(mixed $id): void
    {
        $entity = $this->read($id);

        parent::delete($id);

        $this->journal->log(
            'Успешно изтриване на обществена поръчка',
            [
                'usr'       => $this->user->getID(),
                'module'    => $this->module->getName(),
                'module_id' => $entity->procurement
            ]
        );
    }
}
