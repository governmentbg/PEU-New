<?php

declare(strict_types=1);

namespace schema;

use vakata\database\schema\Entity;

/**
 * @property int $answer
 * @property int $question
 * @property string $title
 * @property int $pos
 * @property PollQuestionsEntity $poll_questions
 * @property \vakata\collection\Collection<int,PollQuestionsAnsweredEntity> $poll_questions_answered
 */
class PollQuestionAnswersEntity extends Entity
{
}
