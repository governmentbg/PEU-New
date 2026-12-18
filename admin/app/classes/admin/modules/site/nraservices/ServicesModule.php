<?php

declare(strict_types=1);

namespace admin\modules\site\nraservices;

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

/**
 * @extends CRUDModule<\schema\NraservicesEntity,ServicesService>
 */
class ServicesModule extends CRUDModule implements
    PermissionsModuleInterface,
    TemplateProviderInterface
{
    public const string NAME = 'nraservices';

    public function __construct(DIContainer $container, string $slug = '')
    {
        CRUDModule::__construct(
            $container,
            self::NAME,
            $slug,
            'book',
            'red',
            'cms',
            'nraservices',
            CRUDController::class,
            namespace\ServicesService::class
        );
    }
    public function permissions(): array
    {
        return [ $this->getName() . '/create', $this->getName() . '/update', $this->getName() . '/delete' ];
    }
    public function getService(): ServicesService
    {
        if (!$this->container->has(ServicesService::class)) {
            $this->container->register(parent::getService());
        }

        return $this->container->get(ServicesService::class);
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
        $keywords = $service->getKeywords();

        $table
            ->removeColumn('services')
            ->removeColumn('created')
            ->removeColumn('updated')
            ;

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

        // $table->getColumn('keyword')
        //     ->setMap(function (mixed $v) use ($keywords) {
        //         return $keywords[$v] ?? '';
        //     });

        return $table;
    }
    public function formCallback(Form $form): Form
    {
        $form = CRUDModule::formCallback($form);
        $service = $this->getService();

        $form
            ->removeField('service')
            ->removeField('created')
            ->removeField('updated');

        $form->getField('hidden')->setType('checkbox');
        $form->getField('lang')->setType('select')->setOption('values', $service->getLanguages());

        $form->getField('services')
            ->setType('json')
            ->setOption('reorder', true)
            ->setOption(
                'form',
                (new Form())
                    ->addField(new Field('text', ['name' => 'name'], ['label' => self::NAME.'.columns.title']))
                    ->addField(new Field('text', ['name' => 'link'], ['label' => self::NAME.'.columns.link']))
            );

        $form->getField('categories_keywords[]')->show();
        
        // if ($form->getContext('type') === 'create') {
        //     $form->getField('visible_beg')->setValue(date('Y-m-d H:i:s'));
        // }

        $entity = $form->getContext('entity', null);
        if ($entity) {
            $form->populate($service->toArray($entity));
        }

        return $form
            ->setLayout([
                [ 'lang', ],
                [ 'title' ],
                [ 'services' ],
                [ 'hidden' ],
                [ 'categories_keywords[]' ]
            ])
            ->populate($form->getContext('data', []));
    }
    public function getTemplates(): array
    {
        return [ ServicesTemplate::NAME ];
    }
    public function getTemplate(string $name): TemplateInterface
    {
        if ($name !== ServicesTemplate::NAME) {
            throw new RuntimeException();
        }
        return $this->container->instance(ServicesTemplate::class, [ 'service' => $this->getService() ]);
    }
}
