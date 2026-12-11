<?php

declare(strict_types=1);

namespace admin\modules\site\videos;

use admin\modules\site\videos\VideoWidget;
use DateTime;
use Override;
use RuntimeException;
use schema\VideosEntity;
use webadmin\components\html\Field;
use webadmin\components\html\Form;
use webadmin\components\html\HTML;
use webadmin\components\html\Table;
use webadmin\components\html\TableColumn;
use webadmin\modules\common\crud\CRUDController;
use webadmin\modules\common\crud\CRUDModule;
use vakata\di\DIContainer;
use webadmin\api\APIProviderInterface;
use webadmin\modules\PermissionsModuleInterface;
use webadmin\modules\site\TemplateInterface;
use webadmin\modules\site\TemplateProviderInterface;
use webadmin\modules\site\WidgetInterface;
use webadmin\modules\site\WidgetProviderInterface;

/**
 * @extends CRUDModule<VideosEntity,VideosService>
 */
class VideosModule extends CRUDModule implements
    TemplateProviderInterface,
    APIProviderInterface,
    PermissionsModuleInterface,
    WidgetProviderInterface
{
    public const string NAME = 'videos';

    public function __construct(DIContainer $container, string $slug = '')
    {
        parent::__construct(
            $container,
            self::NAME,
            $slug,
            'video',
            'teal',
            'cms',
            'videos',
            CRUDController::class,
            VideosService::class
        );
    }

    public function getWidgets(): array
    {
        return [ 'video' ];
    }
    public function getWidget(string $name): WidgetInterface
    {
        if ($name !== 'video') {
            throw new RuntimeException();
        }
        return new VideoWidget();
    }

    public function permissions(): array
    {
        return [ $this->getName() . '/create', $this->getName() . '/update', $this->getName() . '/delete' ];
    }
    public function getService(): VideosService
    {
        if (!$this->container->has(VideosService::class)) {
            $this->container->register(parent::getService());
        }

        return $this->container->get(VideosService::class);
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
        $table
            ->removeColumn('video')
            ->removeColumn('visible_beg')
            ->removeColumn('visible_end')
            ->removeColumn('image')
            ->removeColumn('file')
            ->removeColumn('content')
            ->removeColumn('url')
            ->removeColumn('created')
            ->removeColumn('updated')
            ->removeColumn('alt')
            ->removeColumn('image_alt')
            ->addColumn(
                (new TableColumn('tags.tag'))
                    ->setMap(function (mixed $k, VideosEntity $row) {
                        $tags = [];
                        foreach ($row->tags as $tag) {
                            /** @psalm-suppress PossiblyNullPropertyFetch */
                            $tags[] = '<span class="ui horizontal label">' . $tag->name . '</span>';
                        }
                        return new HTML(implode('', $tags));
                    })
                    ->setSortable(false)
                    ->setFilter(
                        (new Form())
                            ->addField(new Field(
                                "multipleselect",
                                [ 'name' => 'tags.tag[]' ],
                                [ 'label' => $this->name . '.filters.tags', 'values' => $service->tags() ]
                            ))
                    )
            )
            ->getColumn('fordate')
                ->setMap(function (mixed $v) {
                    return new HTML(
                        '<i class="ui clock icon"></i> ' .
                        (($temp = DateTime::createFromFormat('Y-m-d', $v)) ?
                            $temp->format('d.m.Y') : ''
                        )
                    );
                });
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
        foreach ($table->getRows() as $row) {
            $row->removeOperation('tags');
        }

        return $table;
    }
    public function formCallback(Form $form): Form
    {
        $form = parent::formCallback($form);
        $service = $this->getService();

        $form->removeField('video');
        $form->removeField('created');
        $form->removeField('updated');

        $form->getField('tags[]')
            ->show();
        $form->getField('image')
            ->setType('image')
            ->setOption('editor', true);
        $form->getField('file')
            ->setType('file')
            ->setOption('types', 'mp4');
        $form->getField('content')
            ->setType('richtext');
        $form->getField('hidden')
            ->setType('checkbox');
        $form->getField('lang')
            ->setType('select')
            ->setOption('values', $service->getLanguages());

        if ($form->getContext('type') === 'create') {
            $form->getField('visible_beg')->setValue(date('Y-m-d H:i:s'));
        }

        $form->getValidator()
            ->optional('url')
                ->regex(
                    '%(?:youtube(?:-nocookie)?\.com/(?:[^/]+/.+/|(?:v|e(?:mbed)?)/|.*[?&]v=)|youtu\.be/)([^"&?/ ]{11})%i',
                    'Невалиден адрес на видео'
                )
            ->required('title');
        $form->addField(
            new Field(
                'files',
                [ 'name'    => 'files' ],
                [ 'label'   => $this->getName() . '.columns.files' ]
            )
        );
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
                [ 'image', 'image_alt' ],
                [ 'file', 'url' ],
                [ 'alt' ],
                [ 'content' ],
                [ 'tags[]' ],
                [ 'files' ],
                [ 'visible_beg', 'visible_end', 'hidden' ]
            ])
            ->populate($form->getContext('data', []));
    }
    public function getTemplates(): array
    {
        return [ 'videos' ];
    }
    public function getTemplate(string $name): TemplateInterface
    {
        if ($name !== 'videos') {
            throw new RuntimeException();
        }
        return $this->container->instance(VideosTemplate::class, [ 'service' => $this->getService() ]);
    }
}
