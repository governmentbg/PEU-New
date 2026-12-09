<?php

declare(strict_types=1);

namespace schema;

use vakata\database\schema\Entity;

/**
 * @property int $id
 * @property int $poll
 * @property string $created
 * @property PollsEntity $polls
 * @property \vakata\collection\Collection<int,PollQuestionCommentsEntity> $poll_question_comments
 * @property \vakata\collection\Collection<int,PollQuestionsAnsweredEntity> $poll_questions_answered
 */
class PollAnsweredEntity extends Entity
{
}
