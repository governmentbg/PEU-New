<?php

declare(strict_types=1);

namespace admin\modules\site\polls\sections;

use admin\components\Journal;
use vakata\database\schema\Entity;
use vakata\database\schema\TableQueryMapped;
use webadmin\modules\common\crud\CRUDService;
use schema\PollSectionsEntity;
use vakata\collection\Collection;
use vakata\database\DBInterface;
use vakata\database\schema\MapperInterface;
use vakata\user\User;
use webadmin\modules\common\crud\CRUDException;
use webadmin\modules\common\crud\CRUDModuleInterface;

/**
 * @extends CRUDService<PollSectionsEntity>
 */
class SectionsService extends CRUDService
{
    protected Journal $journal;

    public function __construct(CRUDModuleInterface $module, DBInterface $db, User $user, Journal $journal)
    {
        parent::__construct($module, $db, $user);

        $this->journal = $journal;
    }
    public function readQuery(): TableQueryMapped
    {
        return parent::readQuery()
            ->with('polls')
            ->with('poll_questions', true, 'pos')
            ->with('poll_questions.poll_question_answers', true, 'pos');
    }
    public function listQuery(): TableQueryMapped
    {
        return parent::listQuery()
            ->columns([ 'title' ]);
    }
    protected function fromArray(Entity $entity, array $data = []): void
    {
        if (!$entity->section) {
            $data['poll'] = null;
            $entity->polls = null;
        }

        $questions = $data['questions'] ?? [];
        unset($data['questions']);

        /** @var MapperInterface<PollQuestionsEntity> */
        $questionsMapper = $this->db->getMapper('poll_questions');
        /** @var MapperInterface<\schema\PollQuestionAnswersEntity> */
            $answersMapper = $this->db->getMapper('poll_question_answers');

        $index = 0;
        foreach ($questions as $key => $question) {
            if (!isset($question['question']) || !($item = $entity->findQuestion((int) $question['question']))) {
                $item = $questionsMapper->entity([], true);
            }
            $item->type = (int) $question['type'];
            $item->title = (string) $question['title'];
            $item->multiple = isset($question['multiple']) ? 
                (int) $question['multiple'] :
                0;
            $item->required = (int) $question['required'];
            $item->comment = isset($question['comment']) && strlen(trim($question['comment'])) ?
                trim($question['comment']) :
                null;
            $item->pos = $index++;
            $item->poll_question_answers = new Collection();

            if (isset($question['answers'])) {
                $answers = array_values(
                    array_filter(
                        explode(
                            "\n",
                            str_replace("\r", '', (string) $question['answers'])
                        )
                    )
                );

                foreach ($answers as $pos => $answer) {
                    $new = $answersMapper->entity([], true);
                    $new->title = trim($answer);
                    $new->pos = $pos;
                    $item->poll_question_answers->add($new);
                }
            }

            $entity->poll_questions->add($item);
        }

        if ($entity->polls) {
            $entity->polls->updated = date('Y-m-d H:i:s');
        }

        parent::fromArray($entity, $data);
    }
    public function toArray(Entity $entity, bool $relations = false): array
    {
        $data = parent::toArray($entity, $relations);

        $data['questions'] = $entity->getQuestionsJSON();

        return $data;
    }
    protected function validate(Entity $entity): Entity
    {
        if (!$this->canUpdate($entity)) {
            throw new CRUDException('Не можете да променяте въпросите на анкета, която вече е видима.');
        }

        return $entity;
    }
    public function canUpdate(?Entity $entity = null): bool
    {
        if (!$this->user->hasPermission($this->module->getName() . '/update')) {
            return false;
        }

        return isset($entity) ?
            !($entity->polls?->visible_beg && strtotime($entity->polls?->visible_beg) <= time()) :
            false;
    }

    public function canCreate(): bool
    {
        return $this->user->hasPermission($this->module->getName() . '/create');
    }
    public function canDelete(): bool
    {
        return $this->user->hasPermission($this->module->getName() . '/delete');
    }
    
    public function create(array $data = []): Entity
    {
        $entity = parent::create($data);

        $this->journal->log(
            'Успешно създаване на секция',
            [
                'usr'       => $this->user->getID(),
                'module'    => $this->module->getName(),
                'module_id' => $entity->section
            ]
        );

        return $entity;
    }
    public function update(mixed $id, array $data = []): Entity
    {
        $entity = parent::update($id, $data);

        $this->journal->log(
            'Успешна редакция на секция',
            [
                'usr'       => $this->user->getID(),
                'module'    => $this->module->getName(),
                'module_id' => $entity->section
            ]
        );

        return $entity;
    }
    public function delete(mixed $id): void
    {
        $entity = $this->read($id);

        parent::delete($id);

        $this->journal->log(
            'Успешно изтриване на секция',
            [
                'usr'       => $this->user->getID(),
                'module'    => $this->module->getName(),
                'module_id' => $entity->section
            ]
        );
    }
}
