<?php

declare(strict_types=1);

namespace admin\modules\site\services;

use RuntimeException;
use schema\ServicesEntity;
use webadmin\components\html\Field;
use webadmin\components\html\Form;
use webadmin\components\html\Table;
use webadmin\modules\common\crud\CRUDController;
use webadmin\modules\common\crud\CRUDModule;
use vakata\di\DIContainer;
use webadmin\modules\PermissionsModuleInterface;
use webadmin\modules\site\TemplateInterface;
use webadmin\modules\site\TemplateProviderInterface;

/**
 * @extends CRUDModule<ServicesEntity,ServicesService>
 */
class ServicesModule extends CRUDModule implements TemplateProviderInterface, PermissionsModuleInterface
{
    public const string NAME = 'services';

    public function __construct(DIContainer $container, string $slug = '')
    {
        parent::__construct(
            $container,
            self::NAME,
            $slug,
            'server',
            'teal',
            'cms',
            'services',
            CRUDController::class,
            ServicesService::class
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
    public function getTemplates(): array
    {
        return [ 'services' ];
    }
    public function getTemplate(string $name): TemplateInterface
    {
        if ($name !== 'services') {
            throw new RuntimeException();
        }
        return $this->container->instance(ServicesTemplate::class);
    }
    public function listingCallback(Table $table): Table
    {
        $table = parent::listingCallback($table);

        $table->removeColumn('service')
            ->removeColumn('url')
            ->removeColumn('description')
            ->removeColumn('section')
            ->removeColumn('subsection')
            ->removeColumn('code')
            ->removeColumn('digital')
            ->removeColumn('created')
            ->removeColumn('updated');

        foreach ($table->getRows() as $row) {
            /** @var ?ServicesEntity $entity */
            $entity = $row->getData();

            if ($entity->iisda) {
                $row->removeOperation('delete')
                    ->removeOperation('update');
            } else {
                $row->removeOperation('read');
            }
        }

        return $table;
    }
    public function formCallback(Form $form): Form
    {
        $form = parent::formCallback($form);

        $form->removeField('service')
            ->removeField('created')
            ->removeField('updated');

        $form->getField('description')
            ->setType('textarea');

        $layout = [
            [ 'name' ],
            [ 'section', 'subsection' ],
            [ 'description' ]
        ];

        /** @var ?ServicesEntity $entity */
        $entity = $form->getContext('entity', null);

        if ($entity && $entity->iisda) {
            $form->getField('digital')
                ->setType('checkbox');
            $layout[] = [ 'iisda:2', 'code:2', 'digital:2', 'url:10' ];

            $form->disable();
        } else {
            $form->removeField('iisda');
            $form->removeField('code');
            $form->removeField('digital');
            $form->removeField('url');
        }

        return $form
            ->setLayout($layout)
            ->populate($form->getContext('data', []));
    }
}
