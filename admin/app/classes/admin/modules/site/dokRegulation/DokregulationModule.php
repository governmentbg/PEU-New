<?php

declare(strict_types=1);

namespace admin\modules\site\dokRegulation;

use webadmin\components\html\Form;
use webadmin\components\html\Table;
use webadmin\modules\common\crud\CRUDController;
use webadmin\modules\common\crud\CRUDModule;
use vakata\di\DIContainer;
use webadmin\components\html\Field;
use webadmin\components\html\HTML;
use webadmin\modules\PermissionsModuleInterface;

/**
 * @extends CRUDModule<\schema\DocregulationsEntity,DokregulationService>
 */
class DokregulationModule extends CRUDModule implements
    PermissionsModuleInterface
{
    public const string NAME = 'dokregulation';

    public function __construct(DIContainer $container, string $slug = '')
    {
        CRUDModule::__construct(
            $container,
            self::NAME,
            $slug,
            'book',
            'red',
            'cms',
            'docregulations',
            CRUDController::class,
            namespace\DokregulationService::class
        );
    }
    public function permissions(): array
    {
        return [ $this->getName() . '/create', $this->getName() . '/update', $this->getName() . '/delete' ];
    }
    public function getService(): DokregulationService
    {
        if (!$this->container->has(DokregulationService::class)) {
            $this->container->register(parent::getService());
        }

        return $this->container->get(DokregulationService::class);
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

        $table->getOperation('export')->show();

        $table
            ->removeColumn('regulation')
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

        return $table;
    }
    public function formCallback(Form $form): Form
    {
        $form = CRUDModule::formCallback($form);

        $service = $this->getService();

        $form
            ->removeField('regulation');

        $form->getField('hidden')->setType('checkbox');
        $form->getField('lang')->setType('select')->setOption('values', $service->getLanguages());

        $entity = $form->getContext('entity', null);
        if ($entity) {
            $form->populate($service->toArray($entity));
        }

        return $form
            ->populate($form->getContext('data', []));
    }
}
