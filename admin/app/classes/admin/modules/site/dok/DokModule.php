<?php

declare(strict_types=1);

namespace admin\modules\site\dok;

use DateTime;
use RuntimeException;
use webadmin\components\html\Form;
use webadmin\components\html\Table;
use webadmin\modules\common\crud\CRUDModule;
use vakata\di\DIContainer;
use webadmin\components\html\Field;
use webadmin\components\html\HTML;
use webadmin\modules\PermissionsModuleInterface;
use webadmin\modules\site\TemplateInterface;
use webadmin\modules\site\TemplateProviderInterface;
use webadmin\modules\site\WidgetProviderInterface;
use webadmin\modules\site\WidgetInterface;


/**
 * @extends CRUDModule<\schema\DocalendarEntity,DokService>
 */
class DokModule extends CRUDModule implements
    PermissionsModuleInterface,
    TemplateProviderInterface,
    WidgetProviderInterface
{
    public const string NAME = 'dok';

    public function __construct(DIContainer $container, string $slug = '')
    {
        CRUDModule::__construct(
            $container,
            self::NAME,
            $slug,
            'calendar',
            'red',
            'cms',
            'docalendar',
            namespace\DokController::class,
            namespace\DokService::class
        );
    }
    public function permissions(): array
    {
        return [ $this->getName() . '/create', $this->getName() . '/update', $this->getName() . '/delete' ];
    }
    public function getService(): DokService
    {
        if (!$this->container->has(DokService::class)) {
            $this->container->register(parent::getService());
        }

        return $this->container->get(DokService::class);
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
        $table = parent::listingCallback($table);
        $service = $this->getService();
        $langs = $service->getLanguages();
        $regulations = $service->getDocRegulations();

        $table
            ->removeColumn('calendar')
            ->removeColumn('long_name')
            ->removeColumn('description')
            ->removeColumn('visible_beg')
            ->removeColumn('visible_end')
            ->removeColumn('next_workday')
            ->removeColumn('keyword')
            ->removeColumn('created')
            ->removeColumn('updated')
            ;

        $table->getOperation('import')->show();

        $table
            ->getColumn('name')
            ->setMap(function (mixed $v) {
                if (strlen($v) > 50) {
                    return mb_substr($v, 0, 100) . '...';
                }
                return $v;
            });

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
        $table
            ->getColumn('lang')
                ->setMap(function (mixed $v) use ($langs) {
                    return $langs[$v] ?? '';
                })->setFilter(
                    (new Form())
                        ->addField(new Field(
                            "select",
                            [ 'name' => 'lang' ],
                            [ 'label' => $this->name . '.filters.lang', 'values' => $langs ]
                        ))
                );

        $table
            ->getColumn('regulation')
                ->setMap(function (mixed $v) use ($regulations) {
                    $value = $regulations[$v] ?? '';
                    if (strlen($value) > 50) {
                        return mb_substr($value, 0, 100) . '...';
                    }
                    return $value;
                })->setFilter(
                    (new Form())
                        ->addField(new Field(
                            "select",
                            [ 'name' => 'regulation' ],
                            [ 'label' => $this->name . '.filters.regulation', 'values' => $regulations ]
                        ))
                );

        $table->getColumn('event_date')
                ->setMap(function (mixed $v) {
                    return new HTML(
                        '<i class="ui clock icon"></i> ' .
                        (($temp = DateTime::createFromFormat('Y-m-d', $v)) ?
                            $temp->format('d.m.Y') : ''
                        )
                    );
                });

        $table->setOrder(['lang', 'regulation', 'event_date', 'name']);

        return $table;
    }
    public function formCallback(Form $form): Form
    {
        $form = CRUDModule::formCallback($form);
        $service = $this->getService();
  
        $form
            ->removeField('calendar')
            ->removeField('created')
            ->removeField('updated');

        $form->getField('hidden')->setType('checkbox');
        $form->getField('lang')
            ->setType('select')
            ->setOption('values', $service->getLanguages());
        $form->getField('description')->setType('richtext');
        $form->getField('regulation')
            ->setType('select')
            ->setOption('values', ['' => 'моля изберете'] + $service->getDocRegulations());

        $form->getField('categories_keywords[]')->show();

        if ($form->getContext('type') === 'create') {
            $form->getField('visible_beg')->setValue(date('Y-m-d H:i:s'));
        }

        $form->getValidator()
            ->required('regulation')
            ->optional('visible_end')
                ->minDateRelation('visible_beg', null, 'Видима до не може да преди видима от');

        $entity = $form->getContext('entity', null);
        if ($entity) {
            $form->populate($service->toArray($entity));
        }

        return $form
            ->setLayout([
                [ 'lang:2', 'regulation:10', 'hidden:2' ],
                [ 'name' ],
                [ 'long_name' ],
                [ 'description' ],
                [ 'event_date', 'next_workday', 'visible_beg', 'visible_end' ],
                [ 'categories_keywords[]' ]
            ])
            ->populate($form->getContext('data', []));
    }
    public function getTemplates(): array
    {
        return [ DokTemplate::NAME ];
    }
    public function getTemplate(string $name): TemplateInterface
    {
        if ($name !== DokTemplate::NAME) {
            throw new RuntimeException();
        }
        return $this->container->instance(DokTemplate::class, [ 'service' => $this->getService() ]);
    }
    public function getWidgets(): array
    {
        return [ DokWidget::NAME ];
    }
    public function getWidget(string $name): WidgetInterface
    {
        switch ($name) {
            case DokWidget::NAME:
                return $this->container->instance(DokWidget::class, [ 'service' => $this->getService() ]);
            default:
                throw new RuntimeException();
        }
    }
}
