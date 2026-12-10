<?php

declare(strict_types=1);

namespace schema;

use vakata\database\schema\Entity;

/**
 * @property int $poll
 * @property int $lang
 * @property string $title
 * @property string $description
 * @property ?string $info_text
 * @property string $success_text
 * @property int $results
 * @property int $show_title
 * @property int $hidden
 * @property string $visible_beg
 * @property ?string $visible_end
 * @property string $created
 * @property ?string $updated
 * @property LanguagesEntity $languages
 * @property \vakata\collection\Collection<int,PollAnsweredEntity> $poll_answered
 * @property \vakata\collection\Collection<int,PollSectionsEntity> $poll_sections
 */
class PollsEntity extends Entity
{
    public function getQuestion(int $question): ?PollQuestionsEntity
    {
        foreach ($this->poll_sections as $section) {
            foreach ($section->poll_questions as $item) {
                if ($item->question === $question) {
                    return $item;
                }
            }
        }

        return null;
    }
}
