<?php

declare(strict_types=1);

namespace admin\modules\site\galleries;

use admin\components\Journal;
use vakata\database\DBInterface;
use vakata\database\schema\Entity;
use vakata\user\User;
use webadmin\modules\common\crud\CRUDService;
use webadmin\modules\site\galleries\GalleriesService as BaseGalleriesService;

class GalleriesService extends BaseGalleriesService
{
    protected Journal $journal;
    public function __construct(GalleriesModule $module, DBInterface $db, User $user, Journal $journal)
    {
        parent::__construct($module, $db, $user);
        $this->journal = $journal;
    }
    public function create(array $data = []): Entity
    {
        $entity = parent::create($data);

        $this->journal->log(
            'Успешно създаване на галерия',
            [
                'usr'       => $this->user->getID(),
                'module'    => $this->module->getName(),
                'module_id' => $entity->gallery
            ]
        );

        return $entity;
    }
    public function update(mixed $id, array $data = []): Entity
    {
        unset($data['site']);
        $entity = CRUDService::update($id, $data);
        $images = is_array($data['images']) ? $data['images'] : array_filter(explode(',', $data['images'] ?? ''));
        if (count($images)) {
            $this->db->table('gallery_images')->filter("gallery", $entity->gallery)->delete();
            $pos = 0;
            foreach ($images as $image) {
                $this->db->table('gallery_images')
                    ->insert([ 'gallery' => $entity->gallery, 'upload' => $image, 'pos' => ++$pos ]);
            }
        }
        $this->version($entity, 1, true);

        $this->journal->log(
            'Успешна редакция на галерия',
            [
                'usr'       => $this->user->getID(),
                'module'    => $this->module->getName(),
                'module_id' => $entity->gallery
            ]
        );

        return $entity;
    }
    public function delete(mixed $id): void
    {
        $entity = $this->read($id);

        parent::delete($id);

        $this->journal->log(
            'Успешно изтриване на галерия',
            [
                'usr'       => $this->user->getID(),
                'module'    => $this->module->getName(),
                'module_id' => $entity->gallery
            ]
        );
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
    public function fromArray(Entity $entity, array $data = []): void
    {
        $data['created'] = $entity->gallery ?
            $entity->created :
            date('Y-m-d H:i:s');
        $data['updated'] = $entity->gallery ?
            date('Y-m-d H:i:s') :
            null;

        $data['tags'] = array_unique($data['tags'] ?? []);

        parent::fromArray($entity, $data);
    }
    public function toArray(Entity $entity, bool $relations = false): array
    {
        $data = parent::toArray($entity, $relations);

        $data['tags'] = $entity->getTags();

        return $data;
    }
    public function partial(mixed $id, array $data): void
    {
        $entity = CRUDService::read($id);
        CRUDService::fromArray($entity, $data);
        $this->save($entity, true);
        $this->version($entity, 1, true);
    }
}
