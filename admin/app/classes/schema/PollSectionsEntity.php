<?php

declare(strict_types=1);

namespace schema;

use vakata\database\schema\Entity;
use vakata\collection\Collection;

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
    public function findQuestion(int $id): ?PollQuestionsEntity
    {
        return $this->poll_questions
            ->find(function (PollQuestionsEntity $item) use ($id): bool {
                return $item->question === $id;
            });
    }
    public function getQuestionsJSON(): string
    {
        $questions = [];
        foreach ($this->poll_questions as $key => $question) {
            $questions[$key] = [
                'question'  => $question->question,
                'required'  => $question->required,
                'title'     => $question->title,
                'multiple'  => $question->multiple,
                'type'      => $question->type,
                'comment'   => $question->comment,
                'answers'   => []
            ];
            $questions[$key]['answers'] = implode(
                "\n",
                Collection::from($question->poll_question_answers)
                    ->map(
                        function (\schema\PollQuestionAnswersEntity $item) {
                            return $item->title;
                        }
                    )
                    ->toArray()
            );
        }

        return json_encode($questions) ?: '';
    }
}
