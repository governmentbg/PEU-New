<?php

declare(strict_types=1);

namespace admin\modules\site\documents;

use RuntimeException;
use schema\DocumentsEntity;
use webadmin\components\html\Field;
use webadmin\components\html\Form;
use webadmin\components\html\HTML;
use webadmin\components\html\Table;
use webadmin\modules\common\crud\CRUDModule;
use vakata\di\DIContainer;
use webadmin\components\html\TableColumn;
use webadmin\modules\PermissionsModuleInterface;
use webadmin\modules\site\TemplateInterface;
use webadmin\modules\site\TemplateProviderInterface;

/**
 * @extends CRUDModule<DocumentsEntity,DocumentsService>
 */
class DocumentsModule extends CRUDModule implements TemplateProviderInterface, PermissionsModuleInterface
{
    public const string NAME = 'documents';

    public function __construct(DIContainer $container, string $slug = '')
    {
        parent::__construct(
            $container,
            self::NAME,
            $slug,
            'file',
            'teal',
            'cms',
            'documents',
            DocumentsController::class,
            DocumentsService::class
        );
    }
    public function permissions(): array
    {
        return [ $this->getName() . '/create', $this->getName() . '/update', $this->getName() . '/delete' ];
    }
    public function getService(): DocumentsService
    {
        if (!$this->container->has(DocumentsService::class)) {
            $this->container->register(parent::getService());
        }

        return $this->container->get(DocumentsService::class);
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
            ->removeColumn('document')
            ->removeColumn('content')
            ->removeColumn('created')
            ->removeColumn('updated')
            ->removeColumn('visible_beg')
            ->removeColumn('visible_end');

        $table->getColumn('title')
            ->setMap(function (mixed $v) {
                if (strlen($v) > 50) {
                    return mb_substr($v, 0, 150) . '...';
                }
                return $v;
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

        $table->addColumn(
                (new TableColumn('tags.tag'))
                    ->setMap(function (mixed $k, DocumentsEntity $row) {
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
            );

        return $table;
    }
    public function formCallback(Form $form): Form
    {
        $form = parent::formCallback($form);
        $service = $this->getService();

        $form->removeField('document');
        $form->removeField('created');
        $form->removeField('updated');

        $form->getField('content')
            ->setType('richtext');
        $form->getField('hidden')
            ->setType('checkbox');
        $form->getField('lang')
            ->setType('select')
            ->setOption('values', $service->getLanguages());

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
        $form->getField('tags[]')
            ->show();

        $entity = $form->getContext('entity', null);
        if ($entity) {
            $form->populate($service->toArray($entity));
        }

        $form->getValidator()
            ->optional('visible_end')
                ->minDateRelation('visible_beg', null, 'Видима до не може да преди видима от');

        return $form
            ->setLayout([
                [ 'lang', 'title' ],
                [ 'datefor', 'visible_beg', 'visible_end', 'hidden' ],
                [ 'files' ],
                [ 'tags[]' ]
            ])
            ->populate($form->getContext('data', []));
    }
    public function getTemplates(): array
    {
        return [ 'documents' ];
    }
    public function getTemplate(string $name): TemplateInterface
    {
        if ($name !== 'documents') {
            throw new RuntimeException();
        }
        return $this->container->instance(DocumentsTemplate::class, [ 'service' => $this->getService() ]);
    }
}
