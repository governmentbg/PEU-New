<?php

declare(strict_types=1);

namespace admin\modules\site\banners;

use RuntimeException;
use schema\BannersEntity;
use webadmin\components\html\Field;
use webadmin\components\html\Form;
use webadmin\components\html\Table;
use webadmin\modules\common\crud\CRUDController;
use webadmin\modules\common\crud\CRUDModule;
use vakata\di\DIContainer;
use webadmin\modules\PermissionsModuleInterface;
use webadmin\modules\site\WidgetInterface;
use webadmin\modules\site\WidgetProviderInterface;

/**
 * @extends CRUDModule<BannersEntity,BannersService>
 */
class BannersModule extends CRUDModule implements WidgetProviderInterface, PermissionsModuleInterface
{
    public const string NAME = 'banners';

    public function __construct(DIContainer $container, string $slug = '')
    {
        parent::__construct(
            $container,
            self::NAME,
            $slug,
            'image',
            'red',
            'cms',
            'banners',
            CRUDController::class,
            BannersService::class
        );
    }
    public function permissions(): array
    {
        return [ $this->getName() . '/create', $this->getName() . '/update', $this->getName() . '/delete' ];
    }
    public function getService(): BannersService
    {
        if (!$this->container->has(BannersService::class)) {
            $this->container->register(parent::getService());
        }

        return $this->container->get(BannersService::class);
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
        $table->removeColumn('banner');
        $table->getColumn('lang')
            ->setMap(function (mixed $v) use ($langs) {
                return $langs[$v] ?? '';
            })
            ->setFilter(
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
        $form->removeField('banner');
        $form->getField('lang')
            ->setType('select')
            ->setOption('values', $service->getLanguages());

        $form->addField(
            new Field(
                'json',
                [ 'name'    => 'images' ],
                [
                    'label'   => $this->getName() . '.columns.images',
                    'form'  => (new Form())
                        ->addField(
                            new Field(
                                'text',
                                [ 'name' => 'title' ],
                                [ 'label' => $this->getName() . '.columns.images.title' ]
                            )
                        )
                        ->addField(
                            new Field(
                                'text',
                                [ 'name' => 'url' ],
                                [ 'label' => $this->getName() . '.columns.images.url' ]
                            )
                        )
                        ->addField(
                            new Field(
                                'image',
                                [ 'name' => 'image' ],
                                [ 'label' => $this->getName() . '.columns.images.image' ]
                            )
                        )
                        ->setLayout([
                            [ 'title', 'url' ],
                            [ 'image' ]
                        ])
                ]
            )
        );
        $entity = $form->getContext('entity', null);
        if ($entity) {
            $form->populate($service->toArray($entity));
        }

        $form->getValidator()
            ->key('images.*.title')
                ->minLength(1, 'Не сте въвели заглавие')
            ->key('images.*.image')
                ->min(1, 'Не сте избрали снимка');

        if ($form->getContext('type') === 'read') {
            $form->disable();
        }

        return $form
            ->setLayout([
                [ 'title', 'lang' ],
                [ 'images' ]
            ])
            ->populate($form->getContext('data', []));
    }
    public function getWidgets(): array
    {
        return [ 'banners', 'banners-images' ];
    }
    public function getWidget(string $name): WidgetInterface
    {
        switch ($name) {
            case 'banners':
                return new BannersWidget();
            case 'banners-images':
                return new BannersImagesWidget();
            default:
                throw new RuntimeException('Invalid widget name');
        }
    }
}
