<?php

declare(strict_types=1);

namespace admin\modules\site\events;

use admin\components\Journal;
use vakata\database\DBInterface;
use webadmin\modules\common\crud\CRUDServiceVersionedInterface;
use webadmin\modules\common\crud\CRUDServiceVersionTrait;
use webadmin\modules\common\crud\CRUDService;
use vakata\database\schema\Entity;
use vakata\database\schema\TableQueryMapped;
use vakata\user\User;
use webadmin\modules\common\crud\CRUDException;
use schema\EventsEntity;
use webadmin\modules\common\crud\CRUDModuleInterface;

/**
 * @extends CRUDService<EventsEntity>
 * @implements CRUDServiceVersionedInterface<EventsEntity>
 */
class EventsService extends CRUDService implements CRUDServiceVersionedInterface
{
    protected Journal $journal;

    public function __construct(CRUDModuleInterface $module, DBInterface $db, User $user, Journal $journal)
    {
        parent::__construct($module, $db, $user);

        $this->journal = $journal;
    }
    /** @use CRUDServiceVersionTrait<EventsEntity> */
    use CRUDServiceVersionTrait;

    protected function entities(): TableQueryMapped
    {
        return parent::entities()
            ->filter('lang', array_keys($this->user->languages));
    }
    public function listQuery(): TableQueryMapped
    {
        return parent::listQuery()
            ->columns([ 'lang', 'title', 'hidden', ]);
    }
    public function getLanguages(): array
    {
        return $this->user->languages;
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
    public function readQuery(): TableQueryMapped
    {
        return parent::readQuery()
            ->with('event_files');
    }
    protected function fromArray(Entity $entity, array $data = []): void
    {
        if (isset($data['files']) && is_string($data['files'])) {
            $pos = 0;
            $data['event_files'] = array_map(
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

        $data['gallery'] = isset($data['gallery']) && (int) $data['gallery'] ?
            (int) $data['gallery'] :
            null;

        $data['image'] = isset($data['image']) && (int) $data['image'] ?
            (int) $data['image'] :
            null;

        $data['created'] = $entity->event ?
            $entity->created :
            date('Y-m-d H:i:s');
        $data['updated'] = $entity->event ?
            date('Y-m-d H:i:s') :
            null;
        if (!isset($data['hours'])) {
            $data['hours'] = null;
        }

        parent::fromArray($entity, $data);
    }
    public function toArray(Entity $entity, bool $relations = false): array
    {
        $data = parent::toArray($entity, $relations);

        $data['files'] = $entity->getFiles();

        return $data;
    }
    
    public function create(array $data = []): Entity
    {
        $entity = parent::create($data);

        $this->journal->log(
            'Успешно създаване на събитие',
            [
                'usr'       => $this->user->getID(),
                'module'    => $this->module->getName(),
                'module_id' => $entity->event
            ]
        );

        return $entity;
    }
    public function update(mixed $id, array $data = []): Entity
    {
        $entity = parent::update($id, $data);

        $this->journal->log(
            'Успешна редакция на събитие',
            [
                'usr'       => $this->user->getID(),
                'module'    => $this->module->getName(),
                'module_id' => $entity->event
            ]
        );

        return $entity;
    }
    public function delete(mixed $id): void
    {
        $entity = $this->read($id);

        parent::delete($id);

        $this->journal->log(
            'Успешно изтриване на събитие',
            [
                'usr'       => $this->user->getID(),
                'module'    => $this->module->getName(),
                'module_id' => $entity->event
            ]
        );
    }
}
