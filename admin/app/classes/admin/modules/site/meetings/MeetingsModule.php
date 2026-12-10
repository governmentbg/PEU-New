<?php

declare(strict_types=1);

namespace admin\modules\site\meetings;

use RuntimeException;
use schema\MeetingsEntity;
use webadmin\components\html\Field;
use webadmin\components\html\Form;
use webadmin\components\html\HTML;
use webadmin\components\html\Table;
use webadmin\components\html\TableColumn;
use webadmin\modules\common\crud\CRUDController;
use webadmin\modules\common\crud\CRUDModule;
use vakata\di\DIContainer;
use webadmin\modules\PermissionsModuleInterface;
use webadmin\modules\site\TemplateInterface;
use webadmin\modules\site\TemplateProviderInterface;

/**
 * @extends CRUDModule<MeetingsEntity,MeetingsService>
 */
class MeetingsModule extends CRUDModule implements TemplateProviderInterface, PermissionsModuleInterface
{
    public const string NAME = 'meetings';

    public function __construct(DIContainer $container, string $slug = '')
    {
        parent::__construct(
            $container,
            self::NAME,
            $slug,
            'video',
            'blue',
            'cms',
            'meetings',
            CRUDController::class,
            MeetingsService::class
        );
    }
    public function permissions(): array
    {
        return [ $this->getName() . '/create', $this->getName() . '/update', $this->getName() . '/delete' ];
    }
    public function getService(): MeetingsService
    {
        if (!$this->container->has(MeetingsService::class)) {
            $this->container->register(parent::getService());
        }

        return $this->container->get(MeetingsService::class);
    }
    public function canCreate(): bool
    {
        return $this->getService()->canCreate();
    }
    public function canUpdate(): bool
    {
        return $this->getService()->canUpdate();
    }
    public function canDelete(): bool
    {
        return $this->getService()->canDelete();
    }
    public function canRead(): bool
    {
        return true;
    }
    public function listingCallback(Table $table): Table
    {
        $service = $this->getService();
        $table = parent::listingCallback($table);
        $langs = $service->getLanguages();
        $table
            ->removeColumn('description')
            ->removeColumn('created')
            ->removeColumn('updated')
            ->removeColumn('visible_beg')
            ->removeColumn('visible_end')
            ->removeColumn('content')
            ->removeColumn('video')
            ->removeColumn('video_live')
            ->removeColumn('committee');
        $table
            ->getColumn('hidden')
                ->setMap(function (mixed $v) {
                    return new HTML(
                        '<button
                            data-value="1"
                            data-field="hidden"
                            class="state-button ui mini basic icon button ' . ($v ? 'hide' : '') . '">
                                <i class="ui eye icon"></i></button>' .
                        '<button
                            data-value="0"
                            data-field="hidden"
                            class="state-button ui mini basic icon button ' . (!$v ? 'hide' : '') . '">
                                <i class="ui eye slash icon"></i></button>'
                    );
                });
        $table->getColumn('lang')
            ->setMap(function (mixed $v) use ($langs) {
                return $langs[$v] ?? '';
            })->setFilter(
                (new Form())
                    ->addField(new Field(
                        "select",
                        [ 'name' => 'lang' ],
                        [ 'label' => $this->name . '.filters.lang', 'values' => $service->getLanguages() ]
                    ))
            );
        $table->getColumn('datefor')
            ->setMap(function (string $value): string {
                return date('d.m.Y', strtotime($value));
            });
        $types = $service->getTypes();
        $table->getColumn('type')
            ->setMap(function (int $value) use ($types): string {
                return $types[$value] ?? '';
            });

        return $table;
    }
    public function formCallback(Form $form): Form
    {
        $form = parent::formCallback($form);
        $service = $this->getService();

        $form->removeField('meetings');
        $form->removeField('created');
        $form->removeField('updated');

        $form->removeField('description');
        $form->getField('content')
            ->setType('richtext');
        $form->getField('hidden')
            ->setType('checkbox');
        $form->getField('lang')
            ->setType('select')
            ->setOption('values', $service->getLanguages());
        $form->getField('type')
            ->setType('select')
            ->setOption('values', $service->getTypes())
            ->setAttr('data-redraw', true);

        $form->addField(
            new Field(
                'files',
                [ 'name'    => 'files' ],
                [
                    'label'     => $this->getName() . '.columns.files',
                    'form'      => (new Form())
                        ->addField(
                            new Field(
                                'text',
                                [ 'name'    => 'name' ],
                                [ 'label'   => $this->getName() . '.columns.files.name' ]
                            )
                        )
                ]
            )
        );
        

        $entity = $form->getContext('entity', null);
        $data = $form->getContext('data', []);
        if ($entity) {
            $form->populate($service->toArray($entity));
        } else {
            $form->getField('visible_beg')->setValue(date('Y-m-d H:i:s'));
        }

        $type = isset($data['type']) && (int) $data['type'] ?
            (int) $data['type'] :
            (
                isset($entity) ?
                    (int) $entity->type :
                    1
            );

        if ($type === 1) {
            $form->removeField('committee');
            $layout = [
                [ 'lang', 'title'],
                [ 'datefor', 'type' ],
                [ 'committee' ],
                [ 'content' ],
                [ 'visible_beg', 'visible_end', 'hidden' ],
                [ 'video' ],
                [ 'video_live' ],
                [ 'files' ]
            ];
        } else {
            $form->getField('committee')
                ->show();
            $layout = [
                [ 'lang', 'title'],
                [ 'datefor', 'type' ],
                [ 'committee' ],
                [ 'content' ],
                [ 'visible_beg', 'visible_end', 'hidden' ],
                [ 'video' ],
                [ 'video_live' ],
                [ 'files' ]
            ];
            $form->getValidator()
                ->required('committee', 'Полето комисия е задължително');
        }

        $form->getValidator()
            ->optional('video')
            ->regex(
                '%(?:youtube(?:-nocookie)?\.com/(?:[^/]+/.+/|(?:v|e(?:mbed)?)/|.*[?&]v=)|youtu\.be/)([^"&?/ ]{11})%i',
                'Невалиден адрес на видео'
            );
        $form->getValidator()
            ->optional('visible_end')
                ->minDateRelation('visible_beg', null, 'Видима до не може да преди видима от');

        return $form
            ->setLayout($layout)
            ->populate($data);
    }
    public function getTemplates(): array
    {
        return [ 'meetings' ];
    }
    public function getTemplate(string $name): TemplateInterface
    {
        if ($name !== 'meetings') {
            throw new RuntimeException();
        }
        return $this->container->instance(MeetingsTemplate::class, [ 'service' => $this->getService() ]);
    }
}
