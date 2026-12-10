<?php

declare(strict_types=1);

namespace schema;

use vakata\database\schema\Entity;

/**
 * @property int $id
 * @property int $ans
 * @property int $question
 * @property ?int $answer
 * @property ?string $content
 * @property PollAnsweredEntity $poll_answered
 * @property ?PollQuestionAnswersEntity $poll_question_answers
 * @property PollQuestionsEntity $poll_questions
 */
class PollQuestionsAnsweredEntity extends Entity
{
}
