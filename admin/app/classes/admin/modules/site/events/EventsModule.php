<?php

declare(strict_types=1);

namespace admin\modules\site\events;

use DateTime;
use RuntimeException;
use schema\EventsEntity;
use webadmin\components\html\Field;
use webadmin\components\html\Form;
use webadmin\components\html\HTML;
use webadmin\components\html\Table;
use webadmin\components\html\TableColumn;
use webadmin\modules\common\crud\CRUDController;
use webadmin\modules\common\crud\CRUDModule;
use vakata\di\DIContainer;
use webadmin\api\APIProviderInterface;
use webadmin\modules\PermissionsModuleInterface;
use webadmin\modules\site\TemplateInterface;
use webadmin\modules\site\TemplateProviderInterface;
use webadmin\modules\site\WidgetInterface;
use webadmin\modules\site\WidgetProviderInterface;

/**
 * @extends CRUDModule<EventsEntity,EventsService>
 */
class EventsModule extends CRUDModule implements
    TemplateProviderInterface,
    APIProviderInterface,
    PermissionsModuleInterface,
    WidgetProviderInterface
{
    public const string NAME = 'events';

    public function __construct(DIContainer $container, string $slug = '')
    {
        parent::__construct(
            $container,
            self::NAME,
            $slug,
            'calendar',
            'blue',
            'cms',
            'events',
            CRUDController::class,
            EventsService::class
        );
    }

    public function getWidgets(): array
    {
        return [ 'events' ];
    }

    public function getWidget(string $name): WidgetInterface
    {
        switch ($name) {
            case 'events':
                return new EventsWidget();
            default:
                throw new RuntimeException('Invalid widget name');
        }
    }

    public function permissions(): array
    {
        return [ $this->getName() . '/create', $this->getName() . '/update', $this->getName() . '/delete' ];
    }
    public function getService(): EventsService
    {
        if (!$this->container->has(EventsService::class)) {
            $this->container->register(parent::getService());
        }

        return $this->container->get(EventsService::class);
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
            ->removeColumn('event')
            ->removeColumn('image')
            ->removeColumn('content')
            ->removeColumn('created')
            ->removeColumn('updated')
            ->removeColumn('date_start')
            ->removeColumn('date_end')
            ->removeColumn('gallery')
            ->removeColumn('description')
            ->removeColumn('hours');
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
                            [ 'label' => $this->name . '.filters.lang', 'values' => $service->getLanguages() ]
                        ))
                );

        return $table;
    }
    public function formCallback(Form $form): Form
    {
        $form = parent::formCallback($form);
        $service = $this->getService();

        $form->removeField('event');
        $form->removeField('created');
        $form->removeField('updated');

        $form->getField('image')
            ->setType('image')
            ->setOption('editor', true);
        $form->getField('content')
            ->setType('richtext');
        $form->getField('hidden')
            ->setType('checkbox');
        $form->getField('lang')
            ->setType('select')
            ->setOption('values', $service->getLanguages());
        $form->getField('description')
            ->setType('textarea');

        $form->addField(
            new Field(
                'files',
                [ 'name'    => 'files' ],
                [
                    'label'   => $this->getName() . '.columns.files',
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
        $form->getField('hours')
            ->setType('json')
            ->setOption(
                'form',
                (new Form())
                    ->addField(
                        new Field(
                            'text',
                            [ 'name'    => 'row' ],
                            [ 'label'   => $this->getName() . '.columns.hours.row' ]
                        )
                    )
            );

        $entity = $form->getContext('entity', null);
        if ($entity) {
            $form->populate($service->toArray($entity));
        }
        $form->getValidator()
            ->optional('date_end')
                ->minDateRelation('date_start', null, 'Крайната дата не може да бъде преди началната');

        return $form
            ->setLayout([
                [ 'lang', 'title' ],
                [ 'date_start', 'date_end', 'place', 'hidden' ],
                [ 'hours' ],
                [ 'image' ],
                [ 'description' ],
                [ 'content' ],
                [ 'gallery' ],
                [ 'files' ],
            ])
            ->populate($form->getContext('data', []));
    }
    public function getTemplates(): array
    {
        return [ 'events' ];
    }
    public function getTemplate(string $name): TemplateInterface
    {
        if ($name !== 'events') {
            throw new RuntimeException();
        }
        return $this->container->instance(EventsTemplate::class, [ 'service' => $this->getService() ]);
    }
}
