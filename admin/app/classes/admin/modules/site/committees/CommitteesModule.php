<?php

declare(strict_types=1);

namespace admin\modules\site\committees;

use RuntimeException;
use schema\CommitteesEntity;
use webadmin\components\html\Field;
use webadmin\components\html\Form;
use webadmin\components\html\HTML;
use webadmin\components\html\Table;
use webadmin\components\html\TableColumn;
use webadmin\modules\common\crud\CRUDController;
use webadmin\modules\common\crud\CRUDModule;
use vakata\di\DIContainer;
use webadmin\modules\PermissionsModuleInterface;
use webadmin\modules\site\TemplateInterface;
use webadmin\modules\site\TemplateProviderInterface;

/**
 * @extends CRUDModule<CommitteesEntity,CommitteesService>
 */
class CommitteesModule extends CRUDModule implements TemplateProviderInterface, PermissionsModuleInterface
{
    public const string NAME = 'committees';

    public function __construct(DIContainer $container, string $slug = '')
    {
        parent::__construct(
            $container,
            self::NAME,
            $slug,
            'users',
            'blue',
            'cms',
            'committees',
            CRUDController::class,
            CommitteesService::class
        );
    }
    public function permissions(): array
    {
        return [ $this->getName() . '/create', $this->getName() . '/update', $this->getName() . '/delete' ];
    }
    public function getService(): CommitteesService
    {
        if (!$this->container->has(CommitteesService::class)) {
            $this->container->register(parent::getService());
        }

        return $this->container->get(CommitteesService::class);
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
            ->removeColumn('description')
            ->removeColumn('created')
            ->removeColumn('updated')
            ->removeColumn('visible_beg')
            ->removeColumn('visible_end')
            ->removeColumn('members');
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

        return $table;
    }
    public function formCallback(Form $form): Form
    {
        $form = parent::formCallback($form);
        $service = $this->getService();

        $form->removeField('committee');
        $form->removeField('created');
        $form->removeField('updated');

        $form->removeField('description');
        $form->getField('hidden')
            ->setType('checkbox');
        $form->getField('lang')
            ->setType('select')
            ->setOption('values', $service->getLanguages());
        $form->getField('members')
            ->setType('json')
            ->setOption(
                'form',
                (new Form())
                    ->addField(
                        new Field(
                            'text',
                            [ 'name'    => 'name' ],
                            [ 'label'   => $this->getName() . '.columns.members.name' ]
                        )
                    )
                    ->addField(
                        new Field(
                            'text',
                            [ 'name'    => 'position' ],
                            [ 'label'   => $this->getName() . '.columns.members.position' ]
                        )
                    )
            );
        $form->addField(
            new Field(
                'files',
                [ 'name'    => 'files' ],
                [
                    'label'     => $this->getName() . '.columns.files',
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

        $entity = $form->getContext('entity', null);
        if ($entity) {
            $form->populate($service->toArray($entity));
        } else {
            $form->getField('visible_beg')->setValue(date('Y-m-d H:i:s'));
        }
        $form->getValidator()
            ->optional('visible_end')
                ->minDateRelation('visible_beg', null, 'Видима до не може да преди видима от');

        return $form
            ->setLayout([
                [ 'lang', 'title' ],
                [ 'visible_beg', 'visible_end', 'hidden' ],
                [ 'members' ],
                [ 'files' ]
            ])
            ->populate($form->getContext('data', []));
    }
    public function getTemplates(): array
    {
        return [ 'committees' ];
    }
    public function getTemplate(string $name): TemplateInterface
    {
        if ($name !== 'committees') {
            throw new RuntimeException();
        }
        return $this->container->instance(CommitteesTemplate::class);
    }
}
