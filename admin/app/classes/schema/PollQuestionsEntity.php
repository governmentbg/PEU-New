<?php

declare(strict_types=1);

namespace schema;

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
}
