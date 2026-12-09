<?php

declare(strict_types=1);

namespace admin\modules\site\subscribers;

use admin\components\Journal;
use vakata\database\DBInterface;
use webadmin\modules\common\crud\CRUDService;
use vakata\database\schema\Entity;
use vakata\database\schema\TableQueryMapped;
use vakata\user\User;
use webadmin\modules\common\crud\CRUDException;
use schema\SubscribersEntity;
use webadmin\modules\common\crud\CRUDModuleInterface;

/**
 * @extends CRUDService<SubscribersEntity>
 */
class SubscribersService extends CRUDService
{
    protected Journal $journal;

    public function __construct(CRUDModuleInterface $module, DBInterface $db, User $user, Journal $journal)
    {
        parent::__construct($module, $db, $user);

        $this->journal = $journal;
    }
    public function create(array $data = []): Entity
    {
        throw new CRUDException('Not allowed');
    }
    public function update(mixed $id, array $data = []): Entity
    {
        $entity = parent::update($id, $data);

        $this->journal->log(
            'Успешна редакция на абонамент',
            [
                'usr'       => $this->user->getID(),
                'module'    => $this->module->getName(),
                'module_id' => $entity->subscriber
            ]
        );

        return $entity;
    }
    public function delete(mixed $id): void
    {
        throw new CRUDException('Not allowed');
    }
    public function readQuery(): TableQueryMapped
    {
        return parent::readQuery()
            ->with('subscriptions.lang_tree_data_pub.languages');
    }
    protected function fromArray(Entity $entity, array $data = []): void
    {
        foreach (($data['subs'] ?? []) as $item) {
            if (isset($item['subscription']) && ($temp = $entity->findSubscriptionByID((int) $item['subscription']))) {
                $temp->unsubscribed = isset($item['unsubscribed']) && strtotime($item['unsubscribed']) !== false ?
                    date('Y-m-d H:i:s', strtotime($item['unsubscribed'])) :
                    null;
                $temp->confirmed = isset($item['confirmed']) && strtotime($item['confirmed']) !== false ?
                    date('Y-m-d H:i:s', strtotime($item['confirmed'])) :
                    null;
            }
        }
        parent::fromArray($entity, $data);
    }
    public function toArray(Entity $entity, bool $relations = false): array
    {
        $data = parent::toArray($entity, $relations);

        $data['subs'] = $entity->getSubs();

        return $data;
    }
}
