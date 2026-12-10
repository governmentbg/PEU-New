<?php

declare(strict_types=1);

namespace admin\modules\site\polls\polls;

use vakata\config\Config;
use vakata\http\Request as Request;
use vakata\http\Response as Response;
use vakata\intl\Intl;
use vakata\session\SessionInterface;
use vakata\spreadsheet\Writer;
use vakata\views\Views;
use webadmin\modules\common\crud\CRUDController;
use webadmin\modules\common\crud\CRUDException;
use webadmin\modules\common\crud\CRUDFormsInterface;
use webadmin\modules\common\crud\CRUDModuleInterface;
use webadmin\modules\common\crud\CRUDNotFoundException;
use webadmin\modules\common\crud\CRUDServiceInterface;

/**
 * @extends CRUDController<\schema\PollsEntity,PollsService>
 */
class PollsController extends CRUDController
{
    /** @var PollsForms */
    protected CRUDFormsInterface $forms;
    /** @var PollsService */
    protected CRUDServiceInterface $service;

    public function getResults(Request $request): Response
    {
        try {
            if (!$this->service->canResults()) {
                throw new CRUDNotFoundException('crud.results.notallowed');
            }
            $entity = $this->service->read($request->getUrl()->getSegment(2));
        } catch (CRUDException $e) {
            return $this->exceptionResponse($request, $e);
        }

        $form = $this->forms->results($entity, $this->session->del($this->moduleName . '.update') ?? []);

        return (new Response())->setBody(
            $this->render(
                'update',
                [
                    'form' => $form,
                    'pkey' => $this->service->id($entity),
                    'entity' => $entity,
                    'title' => $this->moduleName . '.titles.update',
                    'name' => $this->service->name($entity),
                    'icon' => 'pencil',
                    'breadcrumb' => $this->moduleName . '.breadcrumb.update',
                    'back' => $request->getUrl()->linkTo(
                        $this->session->get($this->moduleName  . '.index', $this->module->getSlug())
                    )
                ]
            )
        );
    }
    public function postResults(Request $request): Response
    {
        try {
            if (!$this->service->canResults()) {
                throw new CRUDNotFoundException('crud.results.notallowed');
            }
            $data = $request->getPost();
            $entity = $this->service->read($request->getUrl()->getSegment(2));
            $errors = $this->forms->results($entity, $data)->getValidator()->run($data);
            if (count($errors)) {
                foreach ($errors as $k => $v) {
                    if (!$v['message']) {
                        $errors[$k]['message'] = 'validation.' . $v['key'] . '.' . $v['rule'];
                    }
                }
                throw (new CRUDException("validation", 400))->setErrors($errors);
            }
            $entity = $this->service->saveResults($entity, $data);
        } catch (CRUDException $e) {
            $this->session->set($this->moduleName . '.update', $request->getPost());
            $this->session->set('removeLS', 'local:/' . trim($request->getUrl()->getPath(), '/'));
            return $this->exceptionResponse($request, $e);
        }
        $this->session->del($this->moduleName . '.update');
        $this->session->set('success', $this->moduleName . '.messages.update');
        $this->session->set('removeLS', 'local:/' . trim($request->getUrl()->getPath(), '/'));
        return (new Response(303))->withHeader(
            'Location',
            (int)$request->getPost('redirect_to_id') ?
                $request->getUrl()->linkTo($this->module->getSlug(), $this->service->id($entity)) :
                $request->getUrl()->linkTo($this->session->get($this->moduleName  . '.index', $this->module->getSlug()))
        );
    }
    public function getExport(Request $request, Config $config): Response
    {
        try {
            if (!$this->service->canExport()) {
                throw new CRUDNotFoundException('crud.results.notallowed');
            }
            $entity = $this->service->read($request->getUrl()->getSegment(2));
        } catch (\Throwable $e) {
            return $this->exceptionResponse($request, $e);
        }

        $format = 'xlsx';
        $response = new Response();
        foreach (Writer::headers($format, $entity->title . '.' . $format) as $k => $v) {
            $response = (new Response())->withHeader((string)$k, (string)$v);
        }
        return $response
            ->withCallback(function () use ($format, $entity, $config) {
                $writer = Writer::toBrowser(
                    $format,
                    [ 'temp' => $config->get('STORAGE_TMP'), 'excel' => true, 'defaultSheet' => 'Sheet1' ]
                );
                $driver = $writer->getDriver();
                $driver->addRow([ $entity->title ]);
                $answered = $this->service->getPollAnswersCount((int) $entity->poll);

                foreach ($entity->poll_sections as $section) {
                    $driver->addRow([ $section->title ]);
                    foreach ($section->poll_questions as $key => $question) {
                        $driver->addRow([ ($key + 1) . '. '. $question->title ]);
                        if ((int) $question->type === 1) {
                            foreach ($question->poll_question_answers as $item) {
                                $driver->addRow([ $item->title, $answered[$item->answer] ?? 0 ]);
                            }
                        } else {
                            foreach ($question->poll_questions_answered as $item) {
                                $driver->addRow([ $item->content ]);
                            }
                        }
                        if ($question->comment) {
                            $driver->addRow([ 'Коментар:', $question->comment ]);
                            foreach ($question->poll_question_comments as $item) {
                                $driver->addRow([ $item->comment ]);
                            }
                        }
                    }
                }

                $driver->close();
            });
    }
}
