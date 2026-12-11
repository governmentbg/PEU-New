<?php

declare(strict_types=1);

namespace admin\modules\site\directorates;

use RuntimeException;
use schema\DirectoratesEntity;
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
 * @extends CRUDModule<DirectoratesEntity,DirectoratesService>
 */
class DirectoratesModule extends CRUDModule implements TemplateProviderInterface, PermissionsModuleInterface
{
    public const string NAME = 'directorates';

    public function __construct(DIContainer $container, string $slug = '')
    {
        parent::__construct(
            $container,
            self::NAME,
            $slug,
            'users',
            'blue',
            'cms',
            'directorates',
            CRUDController::class,
            DirectoratesService::class
        );
    }
    public function permissions(): array
    {
        return [ $this->getName() . '/create', $this->getName() . '/update', $this->getName() . '/delete' ];
    }
    public function getService(): DirectoratesService
    {
        if (!$this->container->has(DirectoratesService::class)) {
            $this->container->register(parent::getService());
        }

        return $this->container->get(DirectoratesService::class);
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
        $table
            ->removeColumn('directorate')
            ->removeColumn('created')
            ->removeColumn('updated')
            ->removeColumn('functions')
            ->removeColumn('director')
            ->removeColumn('employees')
            ->removeColumn('info')
            ->removeColumn('content')
            ->removeColumn('items');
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

        return $table;
    }
    public function formCallback(Form $form): Form
    {
        $form = parent::formCallback($form);
        $service = $this->getService();

        $form->removeField('directorate');
        $form->removeField('created');
        $form->removeField('updated');

        $form->getField('functions')
            ->setType('richtext');
        $form->getField('director')
            ->setType('richtext');
        $form->getField('employees')
            ->setType('richtext');
        $form->getField('hidden')
            ->setType('checkbox');
        $form->getField('items')
            ->setType('json')
            ->setOption(
                'form',
                (new Form())
                    ->addField(
                        new Field(
                            'text',
                            [ 'name'    => 'title' ],
                            [ 'label'   => $this->getName() . '.columns.items.title' ]
                        )
                    )
                    ->addField(
                        new Field(
                            'text',
                            [ 'name'    => 'lat' ],
                            [ 'label'   => $this->getName() . '.columns.items.lat' ]
                        )
                    )
                    ->addField(
                        new Field(
                            'text',
                            [ 'name'    => 'lng' ],
                            [ 'label'   => $this->getName() . '.columns.items.lng' ]
                        )
                    )
                    ->addField(
                        new Field(
                            'text',
                            [ 'name'    => 'code' ],
                            [ 'label'   => $this->getName() . '.columns.items.code' ]
                        )
                    )
                    ->addField(
                        new Field(
                            'text',
                            [ 'name'    => 'address' ],
                            [ 'label'   => $this->getName() . '.columns.items.address' ]
                        )
                    )
                    ->addField(
                        new Field(
                            'text',
                            [ 'name'    => 'phone' ],
                            [ 'label'   => $this->getName() . '.columns.items.phone' ]
                        )
                    )
                    ->addField(
                        new Field(
                            'text',
                            [ 'name'    => 'mail' ],
                            [ 'label'   => $this->getName() . '.columns.items.mail' ]
                        )
                    )
                    ->addField(
                        new Field(
                            'text',
                            [ 'name'    => 'fax' ],
                            [ 'label'   => $this->getName() . '.columns.items.fax' ]
                        )
                    )
                    ->addField(
                        new Field(
                            'textarea',
                            [ 'name'    => 'hours' ],
                            [ 'label'   => $this->getName() . '.columns.items.hours' ]
                        )
                    )
                    ->addField(
                        new Field(
                            'select',
                            [ 'name'    => 'transit' ],
                            [
                                'label'     => $this->getName() . '.columns.items.transit',
                                'values'    => [ 'NA' => '-', 'X' => 'X', 'X1' => 'X1', 'X2' => 'X2' ]
                            ]
                        )
                    )
                    ->addField(
                        new Field(
                            'select',
                            [ 'name'    => 'circulation' ],
                            [
                                'label'     => $this->getName() . '.columns.items.circulation',
                                'values'    => [ 'NA' => '-', 'X' => 'X', 'X1' => 'X1', 'X2' => 'X2' ]
                            ]
                        )
                    )
                    ->addField(
                        new Field(
                            'select',
                            [ 'name'    => 'special' ],
                            [
                                'label'     => $this->getName() . '.columns.items.special',
                                'values'    => [ 'NA' => '-', 'X' => 'X', 'X1' => 'X1', 'X2' => 'X2' ]
                            ]
                        )
                    )
                    ->addField(
                        new Field(
                            'select',
                            [ 'name'    => 'export' ],
                            [
                                'label'     => $this->getName() . '.columns.items.export',
                                'values'    => [ 'NA' => '-', 'X' => 'X', 'X1' => 'X1', 'X2' => 'X2' ]
                            ]
                        )
                    )
                    ->setLayout([
                        [ 'title', 'code' ],
                        [ 'address', 'phone', 'mail', 'fax' ],
                        [ 'circulation', 'transit', 'special', 'export' ],
                        [ 'hours' ],
                        [ 'lat', 'lng' ]
                    ])
            );


        $entity = $form->getContext('entity', null);
        if ($entity) {
            $form->populate($service->toArray($entity));
        }

        if (in_array($form->getContext('type'), [ 'create', 'update' ])) {
            $form->getValidator()
                ->required('items.*.title', 'Полето заглавие е задължително')
                ->required('items.*.code', 'Полето код е задължително')
                ->required('items.*.address', 'Полето адрес е задължително')
                ->required('items.*.phone', 'Полето телефон е задължително')
                ->required('items.*.mail', 'Полето е-мейл е задължително')
                ->required('items.*.circulation', 'Полето допускане за свободно обращение е задължително')
                ->required('items.*.transit', 'Полето транзит е задължително')
                ->required('items.*.special', 'Полето специални режими,различни от транзит е задължително')
                ->required('items.*.export', 'Полето износ е задължително')
                ->required('items.*.lat', 'Полето географска ширина е задължително')
                    ->float('Полето географска ширина е трябва да е число с десетична запетая')
                ->required('items.*.lng', 'Полето географска дължина е задължително')
                    ->float('Полето географска дължина е трябва да е число с десетична запетая');
        }

        return $form
            ->setLayout([
                [ 'title:12', 'hidden:4' ],
                [ 'functions' ],
                [ 'director' ],
                [ 'employees' ],
                [ 'info' ],
                [ 'description', ],
                [ 'visible_beg', 'visible_end',  ],
                [ 'items' ]
            ])
            ->populate($form->getContext('data', []));
    }
    public function getTemplates(): array
    {
        return [ 'directorates' ];
    }
    public function getTemplate(string $name): TemplateInterface
    {
        if ($name !== 'directorates') {
            throw new RuntimeException();
        }
        return $this->container->instance(DirectoratesTemplate::class);
    }
}
