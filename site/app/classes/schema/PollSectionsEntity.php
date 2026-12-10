<?php

declare(strict_types=1);

namespace schema;

use vakata\collection\Collection;
use vakata\database\schema\Entity;

/**
 * @property int $section
 * @property ?int $poll
 * @property string $title
 * @property ?string $description
 * @property int $show_title
 * @property ?PollsEntity $polls
 * @property \vakata\collection\Collection<int,PollQuestionsEntity> $poll_questions
 */
class PollSectionsEntity extends Entity
{
    public function getTitle(): ?string
    {
        return (bool) $this->show_title ? $this->title : null;
    }
    /** @return Collection<int,PollQuestionsEntity> */
    public function getQuestions(): Collection
    {
        return $this->poll_questions;
    }
}
