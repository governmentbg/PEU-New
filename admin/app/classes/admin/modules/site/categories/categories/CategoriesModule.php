<?php

declare(strict_types=1);

namespace admin\modules\site\categories\categories;

use schema\CategoriesEntity;
use webadmin\components\html\Form;
use webadmin\components\html\Table;
use webadmin\modules\common\crud\CRUDModule;
use vakata\di\DIContainer;
use webadmin\components\html\Field;
use webadmin\components\html\HTML;
use webadmin\modules\common\crud\CRUDController;
use webadmin\modules\PermissionsModuleInterface;

/**
 * @extends CRUDModule<CategoriesEntity,CategoriesService>
 */
class CategoriesModule extends CRUDModule implements PermissionsModuleInterface
{
    public const string NAME = 'categories';
    public function __construct(DIContainer $container, string $slug = '')
    {
        CRUDModule::__construct(
            $container,
            self::NAME,
            $slug,
            'clone',
            'blue',
            'cms',
            'categories',
            CRUDController::class,
            namespace\CategoriesService::class
        );
    }
    public function permissions(): array
    {
        return [ $this->getName() . '/create', $this->getName() . '/update', $this->getName() . '/delete' ];
    }
    public function getService(): CategoriesService
    {
        if (!$this->container->has(CategoriesService::class)) {
            $this->container->register(parent::getService());
        }

        return $this->container->get(CategoriesService::class);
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
        /** @var CategoriesService $service */
        $service = $this->getService();

        $table
            ->removeColumn('category')
            ->removeColumn('updated')
            ->removeColumn('created')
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
        $langs = $service->getLanguages();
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

        foreach ($table->getRows() as $row) {
            $row->getOperation('categories_keywords')?->show();
        }

        return $table;
    }
    public function formCallback(Form $form): Form
    {
        $form = parent::formCallback($form);
        $service = $this->getService();

        $form->removeField('poll');
        $form->removeField('created');
        $form->removeField('updated');

        $form->getField('lang')
            ->setType('select')
            ->setOption('values', $service->getLanguages());
            
        $form->getField('hidden')->setType('checkbox');

        return $form
            ->setLayout([
                [ 'lang:2', 'title:12' ],
                [ 'visible_beg', 'visible_end', 'hidden' ],
            ])
            ->populate($form->getContext('data', []));
    }
}
