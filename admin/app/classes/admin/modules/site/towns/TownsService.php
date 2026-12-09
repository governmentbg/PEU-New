<?php

declare(strict_types=1);

namespace admin\modules\site\towns;

use admin\components\Journal;
use webadmin\modules\common\crud\CRUDService;
use vakata\database\schema\Entity;
use vakata\database\schema\TableQueryMapped;
use schema\TownsEntity;
use webadmin\modules\common\crud\CRUDModuleInterface;
use vakata\database\DBInterface;
use vakata\user\User;

/**
 * @extends CRUDService<TownsEntity>
 */
class TownsService extends CRUDService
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
            ->columns([ 'name', 'lang', 'hidden', ]);
    }
    public function readQuery(): TableQueryMapped
    {
        return parent::readQuery()
            ->with('town_images');
    }
    public function getLanguages(): array
    {
        return $this->user->languages;
    }
    protected function fromArray(Entity $entity, array $data = []): void
    {
        if (isset($data['images']) && is_string($data['images'])) {
            $pos = 0;
            $data['town_images'] = array_map(
                function (string $value) use (&$pos): array {
                    return [ 'file' => (int) $value, 'pos' => $pos++ ];
                },
                array_filter(
                    explode(
                        ',',
                        $data['images']
                    ),
                    function (mixed $value): bool {
                        return (bool) (int) $value;
                    }
                )
            );
            unset($data['images']);
        }

        $data['created'] = $entity->town ?
            $entity->created :
            date('Y-m-d H:i:s');
        $data['updated'] = $entity->town ?
            date('Y-m-d H:i:s') :
            null;

        $data['mails'] = $data['mails'] ?? null;
        $data['phones'] = $data['phones'] ?? null;

        $data['coordinates'] = isset($data['lat']) && trim($data['lat']) && isset($data['lng']) && trim($data['lng']) ?
            [ 'lat' => trim($data['lat']), 'lng' => trim($data['lng']) ] :
            [];
        $data['coordinates'] = json_encode($data['coordinates']);

        if (isset($data['main']) && (int) $data['main'] && isset($data['lang']) && (int) $data['lang']) {
            $this->entities()
                ->filter('main', 1)
                ->filter('lang', $data['lang'])
                ->update([ 'main' => 0 ]);
        }

        parent::fromArray($entity, $data);
    }
    public function toArray(Entity $entity, bool $relations = false): array
    {
        $data = parent::toArray($entity, $relations);

        $data['images'] = $entity->getImages();

        $coordinates = $entity->coordinates ? json_decode($entity->coordinates, true) : [];

        if (count($coordinates)) {
            $data['lat'] = $coordinates['lat'];
            $data['lng'] = $coordinates['lng'];
        }

        return $data;
    }
    
    public function create(array $data = []): Entity
    {
        $entity = parent::create($data);

        $this->journal->log(
            'Успешно създаване на населено място',
            [
                'usr'       => $this->user->getID(),
                'module'    => $this->module->getName(),
                'module_id' => $entity->town
            ]
        );

        return $entity;
    }
    public function update(mixed $id, array $data = []): Entity
    {
        $entity = parent::update($id, $data);

        $this->journal->log(
            'Успешна редакция на населено място',
            [
                'usr'       => $this->user->getID(),
                'module'    => $this->module->getName(),
                'module_id' => $entity->town
            ]
        );

        return $entity;
    }
    public function delete(mixed $id): void
    {
        $entity = $this->read($id);

        parent::delete($id);

        $this->journal->log(
            'Успешно изтриване на населено място',
            [
                'usr'       => $this->user->getID(),
                'module'    => $this->module->getName(),
                'module_id' => $entity->town
            ]
        );
    }
}
