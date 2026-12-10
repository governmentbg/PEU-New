<?php

declare(strict_types=1);

namespace schema;

use vakata\database\schema\Entity;

/**
 * @property int $id
 * @property int $ans
 * @property int $question
 * @property string $comment
 * @property PollAnsweredEntity $poll_answered
 * @property PollQuestionsEntity $poll_questions
 */
class PollQuestionsCommentEntity extends Entity
{
}
