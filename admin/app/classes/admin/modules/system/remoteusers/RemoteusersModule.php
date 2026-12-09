<?php

declare(strict_types=1);

namespace admin\modules\system\remoteusers;

use webadmin\components\html\Form;
use webadmin\components\html\Table;
use webadmin\modules\common\crud\CRUDController;
use webadmin\modules\common\crud\CRUDModule;
use vakata\di\DIContainer;
use schema\RemoteUsersEntity;
use webadmin\components\html\Field;

/**
 * @extends CRUDModule<RemoteUsersEntity,RemoteusersService>
 */
class RemoteusersModule extends CRUDModule
{
    public const string NAME = 'remoteusers';

    public function __construct(DIContainer $container, string $slug = '')
    {
        parent::__construct(
            $container,
            self::NAME,
            $slug,
            'user',
            'teal',
            'system',
            'remote_users',
            CRUDController::class,
            RemoteusersService::class
        );
    }
    public function permissions(): array
    {
        return [ $this->getName() . '/create', $this->getName() . '/update', $this->getName() . '/delete' ];
    }
    public function getService(): RemoteusersService
    {
        if (!$this->container->has(RemoteusersService::class)) {
            $this->container->register(parent::getService());
        }

        return $this->container->get(RemoteusersService::class);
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
        return false;
    }
    public function canRead(): bool
    {
        return true;
    }
    public function formCallback(Form $form): Form
    {
        $form = parent::formCallback($form);
        $service = $this->getService();

        $form->addField(
            new Field(
                'multipleselect',
                [ 'name' => 'grps[]' ],
                [ 'label' => $this->getName() . '.columns.grps', 'values' => $service->getGroups() ]
            )
        );
        $form->getField('disabled')
            ->setType('checkbox');

        $layout = [
            [ 'name', 'egn', 'mail', 'disabled' ],
            [ 'grps[]' ]
        ];

        if ($entity = $form->getContext('entity')) {
            $form->populate($service->toArray($entity));
        }
        if ($form->getContext('type') === 'read') {
            $form->disable();
        }

        return $form
            ->setLayout($layout);
    }
    public function listingCallback(Table $table): Table
    {
        $table = parent::listingCallback($table);
        $table->getColumn('disabled')
            ->setMap(function (int $value): string {
                return $value ? 'Да' : 'Не';
            })
            ->setFilter(
                (new Form())
                    ->addField(
                        new Field(
                            'select',
                            [ 'name' => 'disabled' ],
                            [ 'label' => $this->getName() . '.columns.disabled', 'values' => [ 'Не', 'Да' ] ]
                        )
                    )
            );

        return $table;
    }
}
