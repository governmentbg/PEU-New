<?php

declare(strict_types=1);

namespace admin\modules\site\videos;

use admin\components\Journal;
use vakata\database\DBInterface;
use webadmin\modules\common\crud\CRUDServiceVersionedInterface;
use webadmin\modules\common\crud\CRUDServiceVersionTrait;
use webadmin\modules\common\crud\CRUDService;
use vakata\database\schema\Entity;
use vakata\database\schema\TableQueryMapped;
use vakata\user\User;
use webadmin\modules\common\crud\CRUDException;
use schema\VideosEntity;

/**
 * @extends CRUDService<VideosEntity>
 * @implements CRUDServiceVersionedInterface<VideosEntity>
 */
class VideosService extends CRUDService implements CRUDServiceVersionedInterface
{
    protected Journal $journal;
    /** @use CRUDServiceVersionTrait<VideosEntity> */
    use CRUDServiceVersionTrait;

    public function __construct(VideosModule $module, DBInterface $db, User $user, Journal $journal)
    {
        if (!$user->site) {
            throw new CRUDException('No site configured for user');
        }
        if (!count($user->languages ?? [])) {
            throw new CRUDException('No languages configured for user');
        }
        parent::__construct($module, $db, $user);
        $this->journal = $journal;
    }
    protected function entities(): TableQueryMapped
    {
        return parent::entities()
            ->filter('lang', array_keys($this->user->languages))
            ->with('tags');
    }
    public function listQuery(): TableQueryMapped
    {
        return parent::listQuery()
            ->limitOnMainTable(true)
            ->columns([ 'lang', 'fordate', 'title', 'hidden', 'tags.tag', 'tags.name' ]);
    }
    public function getLanguages(): array
    {
        return $this->user->languages;
    }
    public function tags(): array
    {
        return $this->db->rows("SELECT tag, name FROM tags")->toArray('tag', 'name');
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
            ->with('file_uploads')
            ->with('image_uploads');
    }
    protected function fromArray(Entity $entity, array $data = []): void
    {
        if (isset($data['files']) && is_string($data['files'])) {
            $pos = 0;
            $data['video_files'] = array_map(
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

        $data['file'] = isset($data['file']) && (int) $data['file'] ?
            (int) $data['file'] :
            null;

        $data['image'] = isset($data['image']) && (int) $data['image'] ?
            (int) $data['image'] :
            null;

        $data['created'] = $entity->video ?
            $entity->created :
            date('Y-m-d H:i:s');
        $data['updated'] = $entity->video ?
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

        return $data;
    }
    public function create(array $data = []): Entity
    {
        $entity = parent::create($data);

        $this->journal->log(
            'Успешно създаване на видео',
            [
                'usr'       => $this->user->getID(),
                'module'    => $this->module->getName(),
                'module_id' => $entity->video
            ]
        );

        return $entity;
    }
    public function update(mixed $id, array $data = []): Entity
    {
        $entity = parent::update($id, $data);

        $this->journal->log(
            'Успешна редакция на видео',
            [
                'usr'       => $this->user->getID(),
                'module'    => $this->module->getName(),
                'module_id' => $entity->video
            ]
        );

        return $entity;
    }
    public function delete(mixed $id): void
    {
        $entity = $this->read($id);

        parent::delete($id);

        $this->journal->log(
            'Успешно изтриване на видео',
            [
                'usr'       => $this->user->getID(),
                'module'    => $this->module->getName(),
                'module_id' => $entity->video
            ]
        );
    }
}
