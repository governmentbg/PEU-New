<?php

declare(strict_types=1);

namespace admin\modules\site\polls\polls;

use admin\components\Journal;
use schema\PollQuestionsAnsweredGeneralizedEntity;
use vakata\database\schema\Entity;
use vakata\database\schema\TableQueryMapped;
use webadmin\modules\common\crud\CRUDService;
use schema\PollsEntity;
use vakata\collection\Collection;
use vakata\database\DBInterface;
use vakata\database\schema\MapperInterface;
use vakata\user\User;
use webadmin\modules\common\crud\CRUDException;
use webadmin\modules\common\crud\CRUDModuleInterface;

/**
 * @extends CRUDService<PollsEntity>
 */
class PollsService extends CRUDService
{
    protected Journal $journal;

    public function __construct(CRUDModuleInterface $module, DBInterface $db, User $user, Journal $journal)
    {
        parent::__construct($module, $db, $user);

        $this->journal = $journal;
    }
    public function readQuery(): TableQueryMapped
    {
        return parent::readQuery();
    }
    public function listQuery(): TableQueryMapped
    {
        return parent::listQuery()
            ->columns([ 'lang', 'title', 'hidden', 'visible_beg', 'visible_end' ]);
    }
    public function getLanguages(): array
    {
        return $this->user->languages;
    }
    protected function fromArray(Entity $entity, array $data = []): void
    {
        $data['created'] = $entity->poll ?
            $entity->created :
            date('Y-m-d H:i:s');
        $data['updated'] = $entity->poll ?
            date('Y-m-d H:i:s') :
            null;

        parent::fromArray($entity, $data);
    }
    public function getPollAnswersCount(int $poll): array
    {
        return $this->db->all(
            'SELECT
                poll_questions_answered.answer,
                COUNT(poll_questions_answered.answer)
            FROM
                poll_questions_answered
            JOIN
                poll_answered ON
                    poll_answered.id = poll_questions_answered.ans
            WHERE
                poll_questions_answered.answer IS NOT NULL AND
                poll_answered.poll = ?
            GROUP BY
                1',
            [ $poll ],
            'answer',
            true
        );
    }
    public function saveResults(PollsEntity $entity, array $data): PollsEntity
    {
        /** @var MapperInterface<PollQuestionsAnsweredGeneralizedEntity> */
        $mapper = $this->db->getMapper('poll_questions_answered_generalized');
        foreach ($data as $key => $value) {
            $question = $entity->getQuestion((int) $key);
            $question->poll_questions_answered_generalized = new Collection();

            if ($question && $question->type === 2) {
                $total = 0;
                /** @var array $value */
                foreach ($value as $item) {
                    $ans = $mapper->entity([], true);
                    $ans->answer = $item['answer'];
                    $ans->result = (int) $item['result'];
                    $question->poll_questions_answered_generalized->add($ans);
                    $total += (int) $item['result'];
                }
                if ($total > 100) {
                    throw new CRUDException('Общият сбор на резултатите от въпрос не може да е повече от 100%');
                }
            }
        }

        $this->mapper->save($entity, true);

        return $entity;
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
    public function canResults(): bool
    {
        return $this->user->hasPermission($this->module->getName() . '/results');
    }
    public function canExport(): bool
    {
        return $this->user->hasPermission($this->module->getName() . '/export');
    }
    
    public function create(array $data = []): Entity
    {
        $entity = parent::create($data);

        $this->journal->log(
            'Успешно създаване на анкета',
            [
                'usr'       => $this->user->getID(),
                'module'    => $this->module->getName(),
                'module_id' => $entity->poll
            ]
        );

        return $entity;
    }
    public function update(mixed $id, array $data = []): Entity
    {
        $entity = parent::update($id, $data);

        $this->journal->log(
            'Успешна редакция на анкета',
            [
                'usr'       => $this->user->getID(),
                'module'    => $this->module->getName(),
                'module_id' => $entity->poll
            ]
        );

        return $entity;
    }
    public function delete(mixed $id): void
    {
        $entity = $this->read($id);

        parent::delete($id);

        $this->journal->log(
            'Успешно изтриване на анкета',
            [
                'usr'       => $this->user->getID(),
                'module'    => $this->module->getName(),
                'module_id' => $entity->poll
            ]
        );
    }
}
