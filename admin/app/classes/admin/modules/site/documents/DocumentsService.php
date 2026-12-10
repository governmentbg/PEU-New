<?php

declare(strict_types=1);

namespace admin\modules\site\documents;

use admin\components\Journal;
use webadmin\modules\common\crud\CRUDServiceVersionedInterface;
use webadmin\modules\common\crud\CRUDServiceVersionTrait;
use webadmin\modules\common\crud\CRUDService;
use vakata\database\schema\Entity;
use vakata\database\schema\TableQueryMapped;
use schema\DocumentsEntity;
use webadmin\modules\common\crud\CRUDModuleInterface;
use vakata\database\DBInterface;
use vakata\user\User;

/**
 * @extends CRUDService<DocumentsEntity>
 * @implements CRUDServiceVersionedInterface<DocumentsEntity>
 */
class DocumentsService extends CRUDService implements CRUDServiceVersionedInterface
{
    protected Journal $journal;

    public function __construct(CRUDModuleInterface $module, DBInterface $db, User $user, Journal $journal)
    {
        parent::__construct($module, $db, $user);

        $this->journal = $journal;
    }
    /** @use CRUDServiceVersionTrait<DocumentsEntity> */
    use CRUDServiceVersionTrait;

    protected function entities(): TableQueryMapped
    {
        return parent::entities()
            ->filter('lang', array_keys($this->user->languages));
    }
    public function listQuery(): TableQueryMapped
    {
        return parent::listQuery()
            ->columns([ 'lang', 'title', 'hidden' ]);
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
            ->with('tags')
            ->with('document_files', true, 'pos')
            ->with('document_files.uploads');
    }
    protected function fromArray(Entity $entity, array $data = []): void
    {
        $pos = 0;
        $data['document_files'] = array_map(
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

        $data['created'] = $entity->event ?
            $entity->created :
            date('Y-m-d H:i:s');
        $data['updated'] = $entity->event ?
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
    public function tags(): array
    {
        return $this->db->rows("SELECT tag, name FROM tags")->toArray('tag', 'name');
    }
    
    public function create(array $data = []): Entity
    {
        $entity = parent::create($data);

        $this->journal->log(
            'Успешно създаване на документ',
            [
                'usr'       => $this->user->getID(),
                'module'    => $this->module->getName(),
                'module_id' => $entity->document
            ]
        );

        return $entity;
    }
    public function update(mixed $id, array $data = []): Entity
    {
        $entity = parent::update($id, $data);

        $this->journal->log(
            'Успешна редакция на документ',
            [
                'usr'       => $this->user->getID(),
                'module'    => $this->module->getName(),
                'module_id' => $entity->document
            ]
        );

        return $entity;
    }
    public function delete(mixed $id): void
    {
        $entity = $this->read($id);

        parent::delete($id);

        $this->journal->log(
            'Успешно изтриване на документ',
            [
                'usr'       => $this->user->getID(),
                'module'    => $this->module->getName(),
                'module_id' => $entity->document
            ]
        );
    }
    public function partial(mixed $id, array $data): void
    {
        $entity = parent::read($id);
        CRUDService::fromArray($entity, $data);
        $this->save($entity, true);

        $this->journal->log(
            'Успешно създаване на документ',
            [
                'usr'       => $this->user->getID(),
                'module'    => $this->module->getName(),
                'module_id' => $entity->document
            ]
        );
    }
}
