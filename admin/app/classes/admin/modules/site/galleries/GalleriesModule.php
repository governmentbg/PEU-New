<?php

declare(strict_types=1);

namespace admin\modules\site\galleries;

use RuntimeException;
use vakata\di\DIContainer;
use webadmin\components\html\Field;
use webadmin\components\html\Form;
use webadmin\components\html\Table;
use webadmin\modules\common\crud\CRUDController;
use webadmin\modules\common\crud\CRUDModule;
use webadmin\modules\PermissionsModuleInterface;
use webadmin\modules\site\galleries\GalleriesModule as BaseGalleriesModule;
use webadmin\modules\site\TemplateInterface;
use webadmin\modules\site\WidgetInterface;
use webadmin\modules\site\WidgetProviderInterface;

class GalleriesModule extends BaseGalleriesModule implements PermissionsModuleInterface, WidgetProviderInterface
{
    public function __construct(DIContainer $container, string $slug = '')
    {
        CRUDModule::__construct(
            $container,
            self::NAME,
            $slug,
            'image',
            'yellow',
            'cms',
            'galleries',
            namespace\GalleriesController::class,
            namespace\GalleriesService::class
        );
    }

    public function getWidgets(): array
    {
        return [ 'galleries' ];
    }
    public function getWidget(string $name): WidgetInterface
    {
        if ($name !== 'galleries') {
            throw new RuntimeException();
        }

        return new GalleriesWidget();
    }
    public function permissions(): array
    {
        return [ $this->getName() . '/create', $this->getName() . '/update', $this->getName() . '/delete' ];
    }
    public function getService(): GalleriesService
    {
        if (!$this->container->has(GalleriesService::class)) {
            $this->container->register(parent::getService());
        }

        return $this->container->get(GalleriesService::class);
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

        $table->removeColumn('videos');
        $table->removeColumn('created');
        $table->removeColumn('updated');

        foreach ($table->getRows() as $row) {
            $row->removeOperation('tags');
        }

        return $table;
    }
    public function formCallback(Form $form): Form
    {
        $form = parent::formCallback($form);
        $service = $this->getService();

        $form->removeField('created');
        $form->removeField('updated');

        $form->getField('videos')
            ->setType('json')
            ->setOption(
                'form',
                (new Form())
                    ->addField(
                        new Field(
                            'text',
                            [ 'name'    => 'url' ],
                            [ 'label'   => $this->getName() . '.columns.url' ]
                        )
                    )
            );
        $form->getValidator()
            ->optional('videos.*.url')
                ->regex(
                    '%(?:youtube(?:-nocookie)?\.com/(?:[^/]+/.+/|(?:v|e(?:mbed)?)/|.*[?&]v=)|youtu\.be/)([^"&?/ ]{11})%i',
                    'Невалиден адрес на видео'
                )
            ->required('title');
        $entity = $form->getContext('entity', null);
        if ($entity) {
            $form->populate($service->toArray($entity));
        }
        $form->getValidator()
            ->optional('visible_end')
                ->minDateRelation('visible_beg', null, 'Видима до не може да преди видима от');

        return $form
            ->setLayout([
                [ 'lang', 'fordate' ],
                [ 'title' ],
                [ 'content' ],
                [ 'images' ],
                [ 'videos' ],
                [ 'tags[]' ],
                [ 'visible_beg', 'visible_end', 'hidden' ]
            ])
            ->populate($form->getContext('data', []));
    }
    public function getTemplate(string $name): TemplateInterface
    {
        if ($name !== 'gallery') {
            throw new RuntimeException();
        }
        return $this->container->instance(GalleriesTemplate::class, [ 'service' => $this->getService() ]);
    }
}
