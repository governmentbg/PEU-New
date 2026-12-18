<?php

declare(strict_types=1);

namespace admin\modules\site\contacts;

use RuntimeException;
use webadmin\components\html\Form;
use webadmin\components\html\Table;
use webadmin\modules\common\crud\CRUDController;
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
 * @extends CRUDModule<\schema\ContactsEntity,ContactsService>
 */
class ContactsModule extends CRUDModule implements
    PermissionsModuleInterface,
    TemplateProviderInterface,
    WidgetProviderInterface
{
    public const string NAME = 'contacts';

    public function __construct(DIContainer $container, string $slug = '')
    {
        CRUDModule::__construct(
            $container,
            self::NAME,
            $slug,
            'address book',
            'olive',
            'cms',
            'contacts',
            CRUDController::class,
            namespace\ContactsService::class
        );
    }
    public function permissions(): array
    {
        return [ $this->getName() . '/create', $this->getName() . '/update', $this->getName() . '/delete' ];
    }
    public function getService(): ContactsService
    {
        if (!$this->container->has(ContactsService::class)) {
            $this->container->register(parent::getService());
        }

        return $this->container->get(ContactsService::class);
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
    public function canCopy(): bool
    {
        return true;
    }
    public function listingCallback(Table $table): Table
    {
        $table = parent::listingCallback($table);
        $service = $this->getService();
        $langs = $service->getLanguages();
        $towns = $service->getTowns();

        $table
            ->removeColumn('site')
            ->removeColumn('coordinates')
            ->removeColumn('address')
            ->removeColumn('phones')
            ->removeColumn('emails')
            ->removeColumn('worktime')
            ->removeColumn('links')
            ->removeColumn('keyword');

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
                    return $langs[$v] ?? $v;
                })->setFilter(
                    (new Form())
                        ->addField(new Field(
                            "select",
                            [ 'name' => 'lang' ],
                            [ 'label' => $this->name . '.filters.lang', 'values' => $langs ]
                        ))
                );
        $table
            ->getColumn('town')
                ->setMap(function (mixed $v) use ($towns) {
                    return $towns[$v] ?? $v;
                })->setFilter(
                    (new Form())
                        ->addField(new Field(
                            "select",
                            [ 'name' => 'town' ],
                            [ 'label' => $this->name . '.filters.town', 'values' => $towns ]
                        ))
                );

        foreach ($table->getRows() as $v) {
            $v->getOperation('copy')?->show();
        }

        $table->setOrder([ 'lang', 'title', 'town', 'hidden' ]);
        return $table;
    }
    public function formCallback(Form $form): Form
    {
        $form = CRUDModule::formCallback($form);

        $service = $this->getService();
        $entity = $form->getContext('entity');

        $form
            ->removeField('contact')
            ->removeField('site');

        $form->getField('hidden')->setType('checkbox');
        $form->getField('lang')->setType('select')->setOption('values', $service->getLanguages());
        $form->getField('town')->setType('select')->setOption('values', $service->getTowns());

        $form->getField('coordinates')->setType('mapwithfields');
        $form->getField('address')
            ->setType('json')
            ->setOption(
                'form',
                (new Form())
                    ->addField(new Field('text', ['name' => 'name'], ['label' => 'contacts.columns.addres']))
            );
        $form->getField('phones')
            ->setType('json')
            ->setOption(
                'form',
                (new Form())
                    ->addField(new Field('text', ['name' => 'name'], ['label' => 'contacts.columns.phone']))
            );
        $form->getField('emails')
            ->setType('json')
            ->setOption(
                'form',
                (new Form())
                    ->addField(new Field('text', ['name' => 'name'], ['label' => 'contacts.columns.email']))
            );
        ;
        $form->getField('worktime')
            ->setType('json')
            ->setOption(
                'form',
                (new Form())
                    ->addField(new Field('text', ['name' => 'name'], ['label' => 'contacts.columns.worktime']))
            );

        $form->getField('links')->setType('json')
            ->setOption(
                'form',
                (new Form())
                    ->addField(new Field('text', ['name' => 'name'], ['label' => 'contacts.columns.title']))
                    ->addField(new Field('text', ['name' => 'link'], ['label' => 'contacts.columns.link']))
            );

        $form->getField('categories_keywords[]')->show();

        $entity = $form->getContext('entity', null);
        if ($entity) {
            $form->populate($service->toArray($entity));
        }

        return $form
            ->setLayout([
                [ 'lang', ],
                [ 'town' ],
                [ 'title' ],
                [ 'description' ],
                [ 'coordinates' ],
                [ 'address' ],
                [ 'phones' ],
                [ 'emails' ],
                [ 'worktime' ],
                [ 'links' ],
                [ 'hidden' ],
                [ 'categories_keywords[]' ]
            ])
            ->populate($form->getContext('data', []));
    }
    public function getTemplates(): array
    {
        return [ ContactsTemplate::NAME ];
    }
    public function getTemplate(string $name): TemplateInterface
    {
        if ($name !== ContactsTemplate::NAME) {
            throw new RuntimeException();
        }
        return $this->container->instance(ContactsTemplate::class, [ 'service' => $this->getService() ]);
    }
    public function getWidgets(): array
    {
        return [ ContactsWidget::NAME ];
    }
    public function getWidget(string $name): WidgetInterface
    {
        switch ($name) {
            case ContactsWidget::NAME:
                return $this->container->instance(ContactsWidget::class, [ 'service' => $this->getService() ]);
            default:
                throw new RuntimeException();
        }
    }
}
