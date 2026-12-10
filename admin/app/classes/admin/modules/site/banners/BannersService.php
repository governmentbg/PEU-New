<?php

declare(strict_types=1);

namespace admin\modules\site\banners;

use admin\components\Journal;
use vakata\database\DBInterface;
use webadmin\modules\common\crud\CRUDServiceVersionedInterface;
use webadmin\modules\common\crud\CRUDServiceVersionTrait;
use webadmin\modules\common\crud\CRUDService;
use vakata\database\schema\Entity;
use vakata\database\schema\TableQueryMapped;
use vakata\user\User;
use webadmin\modules\common\crud\CRUDException;
use schema\BannersEntity;
use webadmin\modules\common\crud\CRUDModuleInterface;

/**
 * @extends CRUDService<BannersEntity>
 */
class BannersService extends CRUDService
{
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
            'Успешно създаване на банер',
            [
                'usr'       => $this->user->getID(),
                'module'    => $this->module->getName(),
                'module_id' => $entity->banner
            ]
        );

        return $entity;
    }
    public function update(mixed $id, array $data = []): Entity
    {
        $entity = parent::update($id, $data);

        $this->journal->log(
            'Успешна редакция на банер',
            [
                'usr'       => $this->user->getID(),
                'module'    => $this->module->getName(),
                'module_id' => $entity->banner
            ]
        );

        return $entity;
    }
    public function delete(mixed $id): void
    {
        $entity = $this->read($id);

        parent::delete($id);

        $this->journal->log(
            'Успешно изтриване на банер',
            [
                'usr'       => $this->user->getID(),
                'module'    => $this->module->getName(),
                'module_id' => $entity->banner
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
            ->columns([ 'lang', 'title' ]);
    }
    public function getLanguages(): array
    {
        return $this->user->languages;
    }
    public function readQuery(): TableQueryMapped
    {
        return parent::readQuery()
            ->with('banner_images');
    }
    protected function fromArray(Entity $entity, array $data = []): void
    {
        $pos = 0;
        $data['banner_images'] = array_map(
            function (array $value) use (&$pos): array {
                $value['pos'] = $pos++;

                return $value;
            },
            /** @phpstan-ignore argument.type */
            array_filter(
                $data['images'],
                function (mixed $value): bool {
                    return is_array($value) &&
                        isset($value['title']) &&
                        strlen(trim($value['title'])) &&
                        isset($value['image']) &&
                        (int) $value['image'];
                }
            )
        );
        unset($data['images']);

        parent::fromArray($entity, $data);
    }
    protected function validate(Entity $entity): Entity
    {
        $files = [];
        foreach ($entity->banner_images as $image) {
            if (isset($files[$image->image])) {
                throw new CRUDException('Не може създавате банер с еднакви снимки');
            }
            $files[$image->image] = true;
        }

        return parent::validate($entity);
    }
    public function toArray(Entity $entity, bool $relations = false): array
    {
        $data = parent::toArray($entity, $relations);

        $data['images'] = $entity->getImages();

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
}
