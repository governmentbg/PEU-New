<?php

declare(strict_types=1);

namespace site\modules\polls;

use schema\PollsEntity;
use site\exceptions\ValidationException;
use vakata\cache\CacheInterface;
use vakata\collection\Collection;
use vakata\config\Config;
use vakata\database\DBInterface;
use vakata\database\schema\TableQueryMapped;
use vakata\jwt\JWT;
use vakata\validation\Validator;

class PollsService
{
    public function __construct(
        protected DBInterface $db,
        protected CacheInterface $cache,
        protected Config $config
    )
    {
    }
    /**
     * @psalm-suppress all
     * @return TableQueryMapped<PollsEntity>
     */
    protected function repository(int $lang): TableQueryMapped
    {
        /** @psalm-suppress all */
        return $this->db->tableMapped('polls')
            ->filter('lang', $lang)
            ->where(
                'polls.hidden = 0 AND polls.visible_beg <= ? AND (polls.visible_end IS NULL OR polls.visible_end >= ?)',
                [ date('Y-m-d H:i:s'), date('Y-m-d H:i:s') ]
            );
    }

    public function single(int $lang, int $id): ?PollsEntity
    {
        return $this->repository($lang)
            ->filter('poll', $id)
            ->with('poll_sections', true, 'section')
            ->with('poll_sections.poll_questions', true, 'pos')
            ->with('poll_sections.poll_questions.poll_question_answers', true, 'pos')
            ->with('poll_sections.poll_questions.poll_questions_answered_generalized')
            ->select()[0] ?? null;
    }
    /**
     * @return array{count:int,items:Collection<int,PollsEntity>}
     */
    public function listing(int $lang, array $params = [], int $page = 1, int $perpage = 10): array
    {
        $repo = $this->repository($lang)
            ->paginate(max(1, $page), $perpage)
            ->order('visible_beg DESC, poll DESC');

        if (isset($params['start'])) {
            $repo->where('? BETWEEN visible_beg AND visible_end', [ $params['start'] ]);
        }
        if (isset($params['end'])) {
            $repo->where('? BETWEEN visible_beg AND visible_end', [ $params['end'] ]);
        }
        if (isset($params['term'])) {
            $repo->where(
                'polls.tsindex @@ websearch_to_tsquery(?, ?)',
                [ ($lang === 1 ? 'bulgarian' : 'english'), $params['term'] ]);
        }
        $columns = [ 'title', 'visible_beg' ];

        return [
            'count' => $repo->count(),
            'items' => $repo->collection($columns)
        ];
    }
    protected function hashCode(string $code): string
    {
        return sha1('saltzzzz' . $code . '&*%1');
    }
    public function hash(string $code): string
    {
        $hash = $this->hashCode($code);

        return (new JWT())
            ->setClaim('hash', $hash)
            ->setExpiration(time() + 15 * 60)
            ->sign($this->config->getString('SIGNATUREKEY'))
            ->toString();
    }
    public function submit(PollsEntity $poll, array $data): void
    {
        try {
            if (
                !isset($data['hash']) ||
                !strlen(trim($data['hash'])) ||
                !isset($data['captcha']) ||
                !strlen(trim($data['captcha']))
            ) {
                throw new ValidationException();
            }
            $hash = JWT::fromString($data['hash']);

            if (
                !$hash->isValid() ||
                !$hash->verify($this->config->getString('SIGNATUREKEY')) ||
                $hash->getClaim('hash') !== $this->hashCode($data['captcha'])
            ) {
                throw new ValidationException();
            }
            if ($this->cache->get('polls_' . $poll->poll . '_' . $hash->getClaim('hash'))) {
                throw new ValidationException();
            }
            $this->cache->set('polls_' . $poll->poll . '_' . $hash->getClaim('hash'), 1, time() + 15 * 60);

        } catch (\Throwable $e) {
            throw new ValidationException('forms.captcha.invalid');
        }
        $errors = $this->validate($poll, $data);

        if (count($errors)) {
            throw (new ValidationException())
                ->setErrors(
                    array_map(
                        function (array $item): string {
                            return $item['message'];
                        },
                        $errors
                    )
                );
        }

        try {
            $this->db->begin();

            $id = $this->db->table('poll_answered')
                ->insert([
                    'poll'      => $poll->poll,
                    'created'   => date('Y-m-d H:i:s')
                ])['id'];

            $save = [];
            $comments = [];
            foreach ($poll->getSections() as $section) {
                foreach ($section->getQuestions() as $question) {
                    if (isset($data['answers'][$question->question])) {
                        if ($question->type === 1) {
                            if ($question->multiple) {
                                foreach ($data['answers'][$question->question] as $item) {
                                    $save[] = [
                                        'ans'       => $id,
                                        'question'  => $question->question,
                                        'answer'    => (int) $item,
                                        'content'   => null
                                    ];
                                }
                            } else {
                                $save[] = [
                                    'ans'       => $id,
                                    'question'  => $question->question,
                                    'answer'    => (int) $data['answers'][$question->question],
                                    'content'   => null
                                ];
                            }
                        }
                        else {
                            $save[] = [
                                'ans'       => $id,
                                'question'  => $question->question,
                                'answer'    => null,
                                'content'   => trim($data['answers'][$question->question])
                            ];
                        }
                        if (
                            $question->comment &&
                            isset($data['comments'][$question->question]) &&
                            is_string($data['comments'][$question->question])
                        ) {
                            $comments[] = [
                                'ans'       => $id,
                                'question'  => $question->question,
                                'comment'   => trim($data['comments'][$question->question])
                            ];
                        }
                    }
                }
            }

            foreach ($save as $item) {
                $this->db->table('poll_questions_answered')
                    ->insert($item);
            }
            foreach ($comments as $item) {
                $this->db->table('poll_question_comments')
                    ->insert($item);
            }

            $this->db->commit();
        } catch (\Throwable $e) {
            $this->db->rollback();

            throw $e;
        }
    }
    protected function validate(PollsEntity $poll, array $data): array
    {
        $validator = new Validator();

        foreach ($poll->getSections() as $section) {
            foreach ($section->getQuestions() as $question) {
                if ($question->required) {
                    $validator->required('answers.' . $question->question, 'polls.required');
                } else {
                    $validator->optional('answers.' . $question->question);
                }
                if ($question->type === 1) {
                    if ($question->multiple) {
                        $validator
                            ->callback(
                                function (mixed $value) use ($question): bool {
                                    if (!is_array($value)) {
                                        return false;
                                    }

                                    foreach ($value as $val) {
                                        if (!$question->findAnswer((int) $val)) {
                                            return false;
                                        }
                                    }

                                    return true;
                                },
                                'polls.inarray'
                            );
                    } else {
                        $validator->inArray($question->getAnswerIDs(), 'polls.inarray');
                    }
                } else {
                    $validator->maxLength(1000, 'polls.maxlength');
                }
                if ($question->comment) {
                    $validator->optional('comments.' . $question->question)
                        ->maxLength(1000, 'polls.comment.maxlength');
                }
            }
        }

        return $validator->run($data);
    }
    public function getPollAnswersCount(int $poll): array
    {
        return $this->db->all(
            'SELECT
                poll_questions_answered.answer,
                COUNT(poll_questions_answered.answer)
            FROM
                poll_questions_answered
            JOIN
                poll_answered ON
                    poll_answered.id = poll_questions_answered.ans
            WHERE
                poll_questions_answered.answer IS NOT NULL AND
                poll_answered.poll = ?
            GROUP BY
                1',
            [ $poll ],
            'answer',
            true
        );
    }
}
