<?php

declare(strict_types=1);

namespace schema;

use vakata\collection\Collection;
use vakata\database\schema\Entity;

/**
 * @property int $id
 * @property int $question
 * @property string $answer
 * @property int $result
 * @property PollQuestionsEntity $poll_questions
 */
class PollQuestionsAnsweredGeneralizedEntity extends Entity
{
}
