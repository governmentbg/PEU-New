<?php

declare(strict_types=1);

namespace admin\modules\site\polls\polls;

use schema\PollQuestionAnswersEntity;
use schema\PollQuestionsAnsweredGeneralizedEntity;
use schema\PollsEntity;
use vakata\collection\Collection;
use vakata\database\schema\Entity;
use vakata\validation\Validator;
use webadmin\components\html\Button;
use webadmin\components\html\Field;
use webadmin\components\html\Form;
use webadmin\components\html\TableRow;
use webadmin\modules\common\crud\CRUDForms;
use webadmin\modules\common\crud\CRUDModuleInterface;
use webadmin\modules\common\crud\CRUDServiceInterface;

/**
 * @extends CRUDForms<\schema\PollsEntity>
 */
class PollsForms extends CRUDForms
{
    /** @var PollsService */
    protected CRUDServiceInterface $service;
    public function row(Entity $entity, mixed $id): TableRow
    {
        return parent::row($entity, $id)
            ->addOperation(
                (new Button("results"))
                    ->setLabel($this->module->getName() . '.operations.results')
                    ->setIcon('calendar')
                    ->setClass('mini teal icon button')
                    ->setAttr('href', $this->module->getSlug() . '/results/' . $id)
            )
            ->addOperation(
                (new Button("export"))
                    ->setLabel($this->module->getName() . '.operations.export')
                    ->setIcon('download')
                    ->setClass('mini blue icon button')
                    ->setAttr('href', $this->module->getSlug() . '/export/' . $id)
            );
    }
    public function results(PollsEntity $entity, array $data = []): Form
    {
        $form = new Form();
        $layout = [];

        $answered = $this->service->getPollAnswersCount((int) $entity->poll);
        $count = count($entity->poll_answered);
        $validator = new Validator();

        foreach ($entity->poll_sections as $section) {
            $layout[] = $section->title;
            foreach ($section->poll_questions as $key => $question) {
                if ((int) $question->type === 1) {
                    $form->addField(
                        new Field(
                            'bar',
                            [ 'name'    => (string) $question->question ],
                            [
                                'label'   => ($key + 1) . '. '. $question->title,
                                'values'    => array_map(
                                    function (PollQuestionAnswersEntity $item) use ($count, $answered): array {
                                        return [
                                            'value' => isset($answered[$item->answer]) ? 
                                                $answered[$item->answer] / $count * 100 :
                                                0,
                                            'label' => $item->title,
                                            'count' => $answered[$item->answer] ?? 0
                                        ];
                                    },
                                    $question->poll_question_answers->toArray()
                                )
                            ]
                        )
                    );
                } else {
                    $form->addField(
                        (new Field(
                            'json',
                            [ 'name'    => (string) $question->question ],
                            [
                                'label' => ($key + 1) . '. '. $question->title,
                                'form'  => (new Form())
                                    ->addField(
                                        new Field(
                                            'text',
                                            [ 'name'    => 'answer' ],
                                            [ 'label'   => $this->module->getName() . '.columns.open.title' ]
                                        )
                                    )
                                    ->addField(
                                        new Field(
                                            'number',
                                            [ 'name'    => 'result' ],
                                            [ 'label'   => $this->module->getName() . '.columns.open.result' ]
                                        )
                                    )
                                    ->setLayout([
                                        [ 'answer:12', 'result:4' ]
                                    ])
                            ]
                        ))
                        ->setValue(
                            Collection::from($question->poll_questions_answered_generalized)
                                ->map(function (PollQuestionsAnsweredGeneralizedEntity $item) {
                                    return [
                                        'answer'    => $item->answer,
                                        'result'    => $item->result
                                    ];
                                })
                                ->toArray()
                        )
                    );
                    $validator
                        ->required($question->question . '.*.answer');
                    $validator
                        ->required($question->question . '.*.result')
                        ->int('Стойността трябва да цяло число');
                }
                $layout[] = [ (string) $question->question ];
            }
        }

        return $form
            ->setLayout($layout)
            ->populate($data);
    }
}
