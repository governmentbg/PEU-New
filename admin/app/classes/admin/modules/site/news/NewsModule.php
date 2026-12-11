<?php

declare(strict_types=1);

namespace admin\modules\site\news;

use RuntimeException;
use webadmin\components\html\Form;
use webadmin\components\html\Table;
use webadmin\modules\common\crud\CRUDController;
use webadmin\modules\common\crud\CRUDModule;
use vakata\di\DIContainer;
use webadmin\components\html\Field;
use webadmin\modules\PermissionsModuleInterface;
use webadmin\modules\site\news\NewsModule as BaseNewsModule;
use webadmin\modules\site\TemplateInterface;
use webadmin\modules\site\WidgetInterface;

class NewsModule extends BaseNewsModule implements PermissionsModuleInterface
{
    public function __construct(DIContainer $container, string $slug = '')
    {
        CRUDModule::__construct(
            $container,
            self::NAME,
            $slug,
            'calendar',
            'olive',
            'cms',
            'news',
            CRUDController::class,
            namespace\NewsService::class
        );
    }
    public function permissions(): array
    {
        return [ $this->getName() . '/create', $this->getName() . '/update', $this->getName() . '/delete' ];
    }
    public function getService(): NewsService
    {
        if (!$this->container->has(NewsService::class)) {
            $this->container->register(parent::getService());
        }

        return $this->container->get(NewsService::class);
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
            ->removeColumn('subtitle')
            ->removeColumn('videos')
            ->removeColumn('created')
            ->removeColumn('updated')
            ->removeColumn('top');

        foreach ($table->getRows() as $row) {
            $row->removeOperation('tags');
        }

        return $table;
    }
    public function formCallback(Form $form): Form
    {
        $form = CRUDModule::formCallback($form);

        $service = $this->getService();

        $form
            ->removeField('news')
            ->removeField('site')
            ->removeField('created')
            ->removeField('updated');

        $form->getField('content')->setType('richtext');
        $form->getField('hidden')->setType('checkbox');
        $form->getField('lang')->setType('select')->setOption('values', $service->getLanguages());
        if ($form->getContext('type') === 'create') {
            $form->getField('visible_beg')->setValue(date('Y-m-d H:i:s'));
        }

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
        $form->addField(
            new Field(
                'files',
                [ 'name'    => 'files' ],
                [
                    'label'   => $this->getName() . '.columns.files',
                    'form'      => (new Form())
                        ->addField(
                            new Field(
                                'text',
                                [ 'name'    => 'name' ],
                                [ 'label'   => $this->getName() . '.columns.files.name' ]
                            )
                        )
                ]
            )
        );
        $form->getField('top')
            ->setType('checkbox');
        $form->addField(
            new Field(
                'images',
                [ 'name'    => 'images' ],
                [
                    'label'     => $this->getName() . '.columns.images',
                    'form'      => (new Form())
                        ->addField(
                            new Field(
                                'text',
                                [ 'name'    => 'title' ],
                                [ 'label'   => $this->getName() . '.columns.images.name' ]
                            )
                        )
                ]
            )
        );
        $form->getField('tags[]')->show();

        $entity = $form->getContext('entity', null);
        if ($entity) {
            $form->populate($service->toArray($entity));
        }

        $form->getValidator()
            ->optional('visible_end')
                ->minDateRelation('visible_beg', null, 'Видима до не може да преди видима от');

        return $form
            ->setLayout([
                [ 'lang', 'fordate', 'top' ],
                [ 'title' ],
                [ 'subtitle' ],
                [ 'images' ],
                [ 'content' ],
                [ 'videos' ],
                [ 'tags[]' ],
                [ 'files' ],
                [ 'visible_beg', 'visible_end', 'hidden' ]
            ])
            ->populate($form->getContext('data', []));
    }
    public function getWidgets(): array
    {
        return [ 'news', 'news_links' ];
    }
    public function getWidget(string $name): WidgetInterface
    {
        switch ($name) {
            case 'news':
                return $this->container->instance(NewsWidget::class, [ 'service' => $this->getService() ]);
            case 'news_links':
                return $this->container->instance(NewsLinksWidget::class, [ 'service' => $this->getService() ]);
            default:
                throw new RuntimeException();
        }
    }
    public function getTemplate(string $name): TemplateInterface
    {
        if ($name !== 'news') {
            throw new RuntimeException();
        }
        return $this->container->instance(NewsTemplate::class, [ 'service' => $this->getService() ]);
    }
}
