<?php

declare(strict_types=1);

namespace admin\modules\site\subscribers;

use Override;
use schema\SubscribersEntity;
use webadmin\components\html\Field;
use webadmin\components\html\Form;
use webadmin\modules\common\crud\CRUDController;
use webadmin\modules\common\crud\CRUDModule;
use vakata\di\DIContainer;
use webadmin\components\html\Table;

/**
 * @extends CRUDModule<SubscribersEntity,SubscribersService>
 */
class SubscribersModule extends CRUDModule
{
    public const string NAME = 'subscribers';

    public function __construct(DIContainer $container, string $slug = '')
    {
        parent::__construct(
            $container,
            self::NAME,
            $slug,
            'users',
            'teal',
            'cms',
            'subscribers',
            CRUDController::class,
            SubscribersService::class
        );
    }
    public function canCreate(): bool
    {
        return false;
    }
    public function canUpdate(): bool
    {
        return true;
    }
    public function canDelete(): bool
    {
        return false;
    }
    public function canRead(): bool
    {
        return false;
    }
    public function formCallback(Form $form): Form
    {
        $form = parent::formCallback($form);
        $service = $this->getService();

        $form->removeField('subscriber');

        $form->getField('mail')
            ->disable();

        $form->addField(
            new Field(
                'json',
                [ 'name'    => 'subs' ],
                [
                    'add'       => false,
                    'delete'    => false,
                    'label'     => $this->getName() . '.columns.subscriptions',
                    'form'      => (new Form())
                        ->addField(
                            new Field(
                                'hidden',
                                [ 'name' => 'subscription' ]
                            )
                        )
                        ->addField(
                            (new Field(
                                'text',
                                [ 'name' => 'title' ],
                                [ 'label' => $this->getName() . '.columns.subscriptions.title' ]
                            ))
                            ->disable()
                        )
                        ->addField(
                            (new Field(
                                'datetime',
                                [ 'name' => 'created' ],
                                [ 'label' => $this->getName() . '.columns.subscriptions.created' ]
                            ))->disable()
                        )
                        ->addField(
                            new Field(
                                'datetime',
                                [ 'name' => 'unsubscribed' ],
                                [ 'label' => $this->getName() . '.columns.subscriptions.unsubscribed' ]
                            )
                        )
                        ->addField(
                            new Field(
                                'datetime',
                                [ 'name' => 'confirmed' ],
                                [ 'label' => $this->getName() . '.columns.subscriptions.confirmed' ]
                            )
                        )
                ]
            )
        );
        $form->getValidator()
            ->remove('mail');

        $entity = $form->getContext('entity', null);
        if ($entity) {
            $form->populate($service->toArray($entity));
        }

        return $form
            ->setLayout([
                [ 'mail' ],
                [ 'subs' ]
            ])
            ->populate($form->getContext('data', []));
    }
    #[Override]
    public function listingCallback(Table $table): Table
    {
        $table = parent::listingCallback($table);

        $table->removeColumn('subscriber');

        return $table;
    }
}
