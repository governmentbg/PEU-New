<?php

declare(strict_types=1);

namespace admin\modules\site\news;

use admin\components\Journal;
use admin\components\JournalTrait;
use vakata\database\DBInterface;
use vakata\database\schema\Entity;
use vakata\database\schema\TableQueryMapped;
use webadmin\modules\site\news\NewsModule;
use vakata\user\User;
use webadmin\modules\site\news\NewsService as BaseNewsService;

class NewsService extends BaseNewsService
{
    protected Journal $journal;
    public function __construct(NewsModule $module, DBInterface $db, User $user, Journal $journal)
    {
        parent::__construct($module, $db, $user);
        $this->journal = $journal;
    }
    public function readQuery(): TableQueryMapped
    {
        return parent::readQuery()
            ->with('tags')
            ->with('news_files', true, 'pos')
            ->with('news_files.uploads')
            ->with('news_images', true, 'pos')
            ->with('news_images.uploads');
    }
    public function listQuery(): TableQueryMapped
    {
        return parent::listQuery()
            ->sort('fordate', true);
    }
    protected function fromArray(Entity $entity, array $data = []): void
    {
        if (isset($data['files']) && is_string($data['files'])) {
            $pos = 0;
            $data['news_files'] = array_map(
                function (string $value) use (&$pos): array {
                    return [ 'file' => (int) $value, 'pos' => $pos++ ];
                },
                array_unique(
                    array_filter(
                        explode(
                            ',',
                            $data['files']
                        ),
                        function (mixed $value): bool {
                            return (bool) (int) $value;
                        }
                    )
                )
            );
            unset($data['files']);
        }

        if (isset($data['images']) && is_string($data['images'])) {
            $pos = 0;
            $data['news_images'] = array_map(
                function (string $value) use (&$pos): array {
                    return [ 'file' => (int) $value, 'pos' => $pos++ ];
                },
                array_unique(
                    array_filter(
                        explode(
                            ',',
                            $data['images']
                        ),
                        function (mixed $value): bool {
                            return (bool) (int) $value;
                        }
                    )
                )
            );
            unset($data['images']);
        }

        $data['created'] = $entity->news ?
            $entity->created :
            date('Y-m-d H:i:s');
        $data['updated'] = $entity->news ?
            date('Y-m-d H:i:s') :
            null;
        $data['tags'] = array_unique($data['tags'] ?? []);

        parent::fromArray($entity, $data);
    }
    public function toArray(Entity $entity, bool $relations = false): array
    {
        $data = parent::toArray($entity, $relations);

        $data['files'] = $entity->getFiles();
        $data['tags'] = $entity->getTags();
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
    public function create(array $data = []): Entity
    {
        $entity = parent::create($data);

        $this->journal->log(
            'Успешно създаване на новина',
            [
                'usr'       => $this->user->getID(),
                'module'    => $this->module->getName(),
                'module_id' => $entity->news
            ]
        );

        return $entity;
    }
    public function update(mixed $id, array $data = []): Entity
    {
        $entity = parent::update($id, $data);

        $this->journal->log(
            'Успешна редакция на новина',
            [
                'usr'       => $this->user->getID(),
                'module'    => $this->module->getName(),
                'module_id' => $entity->news
            ]
        );

        return $entity;
    }
    public function delete(mixed $id): void
    {
        $entity = $this->read($id);

        parent::delete($id);

        $this->journal->log(
            'Успешно изтриване на новина',
            [
                'usr'       => $this->user->getID(),
                'module'    => $this->module->getName(),
                'module_id' => $entity->news
            ]
        );
    }
}
