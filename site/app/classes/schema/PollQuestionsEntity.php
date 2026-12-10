<?php

declare(strict_types=1);

namespace schema;

use vakata\collection\Collection;
use vakata\database\schema\Entity;

/**
 * @property int $question
 * @property int $section
 * @property int $type
 * @property string $title
 * @property ?int $multiple
 * @property ?int $required
 * @property ?string $comment
 * @property int $pos
 * @property PollSectionsEntity $poll_sections
 * @property \vakata\collection\Collection<int,PollQuestionAnswersEntity> $poll_question_answers
 * @property \vakata\collection\Collection<int,PollQuestionsAnsweredGeneralizedEntity> $poll_questions_answered_generalized
 * @property \vakata\collection\Collection<int,PollQuestionsAnsweredEntity> $poll_questions_answered
 * @property \vakata\collection\Collection<int,PollQuestionCommentsEntity> $poll_question_comments
 */
class PollQuestionsEntity extends Entity
{
    public function getTitle(): string
    {
        return $this->title;
    }
    public function findAnswer(int $id): ?PollQuestionAnswersEntity
    {
        return Collection::from($this->poll_question_answers)
            ->find(function (PollQuestionAnswersEntity $item) use ($id): bool {
                return $item->answer === $id;
            });
    }
    public function getAnswerIDs(): array
    {
        return Collection::from($this->poll_question_answers)
            ->map(function (PollQuestionAnswersEntity $item): int {
                return $item->answer;
            })
            ->toArray();
    }
}
