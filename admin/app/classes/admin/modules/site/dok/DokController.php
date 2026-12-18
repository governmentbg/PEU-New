<?php

declare(strict_types=1);

namespace admin\modules\site\dok;

use vakata\collection\Collection;
use vakata\http\Request as Request;
use vakata\http\Response as Response;
use vakata\spreadsheet\Reader;
use webadmin\components\html\Field;
use webadmin\modules\common\crud\CRUDController;
use webadmin\modules\common\crud\CRUDException;
use base\components\files\Files;
use DateTime;
use Exception;
use vakata\database\DBException;
use vakata\config\Config;
use vakata\intl\Intl;
use vakata\spreadsheet\Writer;
use vakata\views\Views;
use webadmin\components\html\Form;

/**
 * @extends CRUDController<\schema\DocalendarEntity,DokService>
 */
class DokController extends CRUDController
{
    public function getSampleImport(Config $config, Intl $intl): Response
    {
        $nomenc = $this->service->getDocRegulations();
       
        $format = "xlsx";

        $samples = [
            [
                1, 
                'Данъчно-осигурителен процесуален кодекс', 
                'Подаване на SAF-T одитен файл', 
                'Подаване на Стандартен одитен файл за данъчни цели (SAF-T) по чл. 71к, ал. 1 от ДОПК за предприятия, които попадат в хипотезата на §17, ал. 1, т. 1 от ПЗР към ЗДБРБ 2025 г. за отчетен период месец ноември 2026 г.', 
                '31.12.2026', 
                '1.1.2026 00:00:00', 
                '', 
                '', 
                'Подаване на Стандартен одитен файл за данъчни цели (SAF-T) по чл. 71к, ал. 1 от ДОПК за предприятия, които попадат в хипотезата на §17, ал. 1, т. 1 от ПЗР към ЗДБРБ 2025 г. за отчетен период месец ноември 2026 г.', 
                ''
            ],
            [
                1, 
                'Закон за данъците върху доходите на физическите лица', 
                'Внасяне от работодателя на авансовия данък', 
                'Внасяне от работодателя на авансовия данък, удържан през месец декември на предходната година за доходи от трудови правоотношения.', 
                '25.1.2026', 
                '1.1.2026 00:00:00', 
                '', 
                '', 
                'Внасяне от работодателя на авансовия данък, удържан през месец декември на предходната година за доходи от трудови правоотношения', 
                'Закон за данъците върху доходите на физическите лица'
            ],

        ];

        $fields = Collection::from($this->forms->base()->getFields())
            ->filter(function (Field $v) {
                return $v->getType() !== 'hidden' && !in_array($v->getName(), ['calendar', 'created', 'updated', 'hidden']);
            })
            ->mapKey(function (Field $v) {
                return $v->getName();
            })
            ->map(function (Field $v) {
                return $this->intl->get($v->getOption('label', $this->moduleName . '.' . $v->getName()));
            })
            ->toArray();
        $columns = [];
        if (!isset($data['all_columns']) && isset($data['columns'])) {
            foreach (array_filter(explode(',', $data['columns'])) as $column) {
                if (isset($fields[$column])) {
                    $columns[$column] = $fields[$column];
                }
            }
        } else {
            $columns = $fields;
        }

        $response = new Response();
        foreach (Writer::headers($format, 'sample.xlsx') as $k => $v) {
            $response = (new Response())->withHeader((string)$k, (string)$v);
        }
        return $response
            ->withCallback(function () use ($format, $columns, $samples, $nomenc, $config, $intl) {
                $writer = Writer::toBrowser(
                    $format,
                    [ 
                        'temp' => $config->get('STORAGE_TMP'), 
                        'excel' => true, 
                        'defaultSheet' => $intl('dok')
                    ]
                );
                $driver = $writer->getDriver();
                $driver->addHeaderRow(array_values($columns));

                foreach ($samples as $row) {
                    $driver->addRow($row);
                }

                $driver->addSheet($intl('dokregulation.title'));
                $driver->addHeaderRow(['ID', $intl('dokregulation.columns.name')]);
                foreach ($nomenc as $id => $row) {
                    $driver->addRow([$id, $row]);
                }
                $driver->close();
            });
    }
    
    public function getImport(Request $request): Response
    {  
        $this->views->addFolder('dok', __DIR__ . '/views');
        
        $fields = Collection::from($this->forms->base()->getFields())
            ->filter(function (Field $v) {
                return $v->getType() !== 'hidden';
            })
            ->mapKey(function (Field $v) {
                return $v->getName();
            })
            ->map(function (Field $v): string {
                return $v->getOption('label', $this->moduleName . '.' . $v->getName());
            })
            ->toArray();
        return (new Response())->setBody(
            $this->render(
                'dok::import',
                [
                    'form' => (new Form())
                        ->addField(new Field(
                            "file",
                            ['name' => 'import'],
                            ['label' => $this->moduleName . '.import' ]
                        )),
                    'fields' => $fields,
                    'title' => $this->moduleName . '.titles.import',
                    'icon' => 'upload',
                    'breadcrumb' => $this->moduleName . '.breadcrumb.import',
                    'errors' => $this->session->del('import_errors'),
                    'back' => $request->getUrl()->linkTo(
                        $this->session->get($this->moduleName  . '.index', $this->module->getSlug())
                    )
                ]
            )
        );
    }

    public function postImport(Request $request, Files $files): Response
    {
        try {
            $data   = $request->getPost();
            if (!is_array($data) || !isset($data['import'])) {
                throw new CRUDException('Invalid input');
            }
            $file   = $files->get($data['import']);
            $name   = $file->name();
            $first  = true;
            $fields = Collection::from($this->forms->create()->getFields())
                ->mapKey(function (Field $v) {
                    return $v->getName();
                })
                ->map(function (Field $v) {
                    return $this->moduleName . '.columns.' . $v->getName();
                })
                ->toArray();
            $nomenc = $this->service->dokRegulationsMapTextKey();
            $keywords = $this->service->keywordsMapTextKey();
            $errors = [];
            foreach ((new Reader($file->path() ?: throw new \RuntimeException(), $file->ext())) as $k => $row) {
                if (isset($data['skip_first']) && $first) {
                    $first = false;
                    continue;
                }
                $first = false;
                $temp = [];
                foreach ($data['columns'] as $ind => $name) {
                    if (!$name || !isset($fields[$name])) {
                        continue;
                    }
                    if((string)$name == "regulation" && isset($row[$ind])) {
                        $key = $this->service->makeKey($row[$ind]);

                        $temp[(string)$name] = $nomenc[$key] ?? null;
                    } else if((string) $name == "categories_keywords[]" && isset($row[$ind])) {
                        $key = $this->service->makeKey($row[$ind]);

                        if(isset($keywords[$key])) {
                            $temp['categories_keywords'][] = $keywords[$key];
                        }
                    } else if(
                        isset($row[$ind]) && 
                        in_array((string)$name, ['event_date', 'visible_beg', 'visible_end', 'next_workday'])
                    ) {
                        try {
                            $date = new DateTime($row[$ind]);
                            $temp[(string)$name] = $date->format('Y-m-d'); 
                        } catch(\Exception $e) {
                        }
                    } else {
                        $temp[(string)$name] = $row[$ind] ?? null;                    
                    }
                }
                try {
                    $this->service->create($temp);
                } catch(DBException $e) {
                    $errors[$k][] = "import.database";

                    if (count($errors) >= 5) {
                        break;
                    }
                }  catch (CRUDException $e) {
                    $temp = Collection::from($e->getErrors())
                        ->pluck('message')
                        ->values()
                        ->toArray();
                    if (!count($temp)) {
                        $temp[] = $e->getMessage();
                    }
                    $errors[$k] = $temp;
                    if (count($errors) >= 5) {
                        break;
                    }
                }
            }
            if (count($errors)) {
                $this->session->set('import_errors', $errors);
                return (new Response(303))->withHeader('Location', (string)$request->getUri());
            }
        } catch (CRUDException $e) {
            $errors = ['common.error.tryagain'];
            $errors = Collection::from($e->getErrors())->pluck('message')->toArray();
            if (!count($errors)) {
                $errors[] = $e->getMessage();
            }
            $this->session->set('error', $errors);
            $this->session->set('removeLS', 'local:/' . trim($request->getUrl()->getPath(), '/'));
            return (new Response(303))->withHeader('Location', (string)$request->getUri());
        }
        $this->session->set('success', $this->moduleName . '.messages.imported');
        $this->session->set('removeLS', 'local:/' . trim($request->getUrl()->getPath(), '/'));
        return (new Response(303))->withHeader(
            'Location',
            $request->getUrl()->linkTo(
                $this->session->get($this->moduleName  . '.index', $this->module->getSlug())
            )
        );
    }
}