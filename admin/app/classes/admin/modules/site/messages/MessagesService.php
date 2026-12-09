<?php

declare(strict_types=1);

namespace admin\modules\site\messages;

use admin\components\Journal;
use webadmin\modules\common\crud\CRUDServiceVersionedInterface;
use webadmin\modules\common\crud\CRUDServiceVersionTrait;
use webadmin\modules\common\crud\CRUDService;
use vakata\database\schema\Entity;
use vakata\database\schema\TableQueryMapped;
use schema\MessagesEntity;
use vakata\database\DBInterface;
use vakata\user\User;
use webadmin\modules\common\crud\CRUDModuleInterface;

/**
 * @extends CRUDService<MessagesEntity>
 * @implements CRUDServiceVersionedInterface<MessagesEntity>
 */
class MessagesService extends CRUDService implements CRUDServiceVersionedInterface
{
    /** @use CRUDServiceVersionTrait<MessagesEntity> */
    use CRUDServiceVersionTrait;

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
            'Успешно създаване на съобщение',
            [
                'usr'       => $this->user->getID(),
                'module'    => $this->module->getName(),
                'module_id' => $entity->message
            ]
        );

        return $entity;
    }
    public function update(mixed $id, array $data = []): Entity
    {
        $entity = parent::update($id, $data);

        $this->journal->log(
            'Успешна редакция на съобщение',
            [
                'usr'       => $this->user->getID(),
                'module'    => $this->module->getName(),
                'module_id' => $entity->message
            ]
        );

        return $entity;
    }
    public function delete(mixed $id): void
    {
        $entity = $this->read($id);

        parent::delete($id);

        $this->journal->log(
            'Успешно изтриване на съобщение',
            [
                'usr'       => $this->user->getID(),
                'module'    => $this->module->getName(),
                'module_id' => $entity->message
            ]
        );
    }
    protected function entities(): TableQueryMapped
    {
        return parent::entities()
            ->filter('lang', array_keys($this->user->languages));
    }
    public function listQuery(): TableQueryMapped
    {
        return parent::listQuery()
            ->columns([ 'lang', 'fordate', 'title', 'hidden' ]);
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
    protected function fromArray(Entity $entity, array $data = []): void
    {
        $data['created'] = $entity->message ?
            $entity->created :
            date('Y-m-d H:i:s');
        $data['updated'] = $entity->message ?
            date('Y-m-d H:i:s') :
            null;

        parent::fromArray($entity, $data);
    }
}
