<?php

declare(strict_types=1);

namespace admin\modules\site\categories\keywords;

use schema\CategoriesKeywordsEntity;
use webadmin\components\html\Form;
use webadmin\components\html\Table;
use webadmin\modules\common\crud\CRUDModule;
use vakata\di\DIContainer;
use webadmin\components\html\Field;
use webadmin\components\html\HTML;
use webadmin\modules\common\crud\CRUDController;
use webadmin\modules\PermissionsModuleInterface;

/**
 * @extends CRUDModule<CategoriesKeywordsEntity,KeywordsService>
 */
class KeywordsModule extends CRUDModule implements PermissionsModuleInterface
{
    public const string NAME = 'keywords';
    public function __construct(DIContainer $container, string $slug = '')
    {
        CRUDModule::__construct(
            $container,
            self::NAME,
            $slug,
            'tags',
            'green',
            'cms',
            'categories_keywords',
            CRUDController::class,
            namespace\KeywordsService::class
        );
    }
    public function permissions(): array
    {
        return [ $this->getName() . '/create', $this->getName() . '/update', $this->getName() . '/delete' ];
    }
    public function getService(): KeywordsService
    {
        if (!$this->container->has(KeywordsService::class)) {
            $this->container->register(parent::getService());
        }

        return $this->container->get(KeywordsService::class);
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
    public function inMenu(): bool
    {
        return false;
    }
    public function onDashboard(): bool
    {
        return false;
    }
    public function listingCallback(Table $table): Table
    {
        $table = parent::listingCallback($table);

        $table
            ->removeColumn('keyword')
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

        return $table;
    }
    public function formCallback(Form $form): Form
    {
        $form = parent::formCallback($form);

        $form->removeField('keyword');
        $form->removeField('created');
        $form->removeField('updated');

        $form->getField('hidden')->setType('checkbox');

        $form->getField('category')
            ->setType('select')
            ->setOption('values', ['' => 'моля изберете'] + $this->getService()->getCagegories());
  
        return $form
            ->setLayout([
                [ 'title' ],
                [ 'category' ],
                [ 'hidden' ],
            ])
            ->populate($form->getContext('data', []));
    }
}
