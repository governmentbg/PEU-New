<?php

declare(strict_types=1);

namespace admin\modules\site\jobs;

use RuntimeException;
use webadmin\components\html\Form;
use webadmin\components\html\Table;
use webadmin\modules\common\crud\CRUDController;
use webadmin\modules\common\crud\CRUDModule;
use vakata\di\DIContainer;
use webadmin\components\html\Field;
use webadmin\components\html\HTML;
use webadmin\modules\PermissionsModuleInterface;
use webadmin\modules\site\TemplateInterface;
use webadmin\modules\site\TemplateProviderInterface;


/**
 * @extends CRUDModule<\schema\JobsEntity,JobsService>
 */
class JobsModule extends CRUDModule implements
    PermissionsModuleInterface,
    TemplateProviderInterface
{
    public const string NAME = 'jobs';

    public function __construct(DIContainer $container, string $slug = '')
    {
        CRUDModule::__construct(
            $container,
            self::NAME,
            $slug,
            'calendar',
            'blue',
            'cms',
            'jobs',
            CRUDController::class,
            namespace\JobsService::class
        );
    }
    public function permissions(): array
    {
        return [ $this->getName() . '/create', $this->getName() . '/update', $this->getName() . '/delete' ];
    }
    public function getService(): JobsService
    {
        if (!$this->container->has(JobsService::class)) {
            $this->container->register(parent::getService());
        }

        return $this->container->get(JobsService::class);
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
        $service = $this->getService();
        $langs = $service->getLanguages();
        $statuses = $service->getStatuses();

        $table
            ->removeColumn('job')
            ->removeColumn('upload')
            ->removeColumn('visible_beg')
            ->removeColumn('visible_end')
            ->removeColumn('approved_candidates')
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
        $table
            ->getColumn('lang')
                ->setMap(function (mixed $v) use ($langs) {
                    return $langs[$v] ?? '';
                })->setFilter(
                    (new Form())
                        ->addField(new Field(
                            "select",
                            [ 'name' => 'lang' ],
                            [ 'label' => $this->name . '.filters.lang', 'values' => $langs ]
                        ))
                );

        $table
            ->getColumn('status')
                ->setMap(function (mixed $v) use ($statuses) {
                    return $statuses[$v] ?? '';
                })->setFilter(
                    (new Form())
                        ->addField(new Field(
                            "select",
                            [ 'name' => 'status' ],
                            [ 'label' => $this->name . '.filters.status', 'values' => $statuses ]
                        ))
                );

        return $table;
    }
    public function formCallback(Form $form): Form
    {
        $form = CRUDModule::formCallback($form);

        $service = $this->getService();

        $form
            ->removeField('calendar')
            ->removeField('created')
            ->removeField('updated');

        $form->getField('hidden')->setType('checkbox');
        $form->getField('lang')
            ->setType('select')
            ->setOption('values', $service->getLanguages());

        $form->getField('status')
            ->setType('select')
            ->setOption('values', $service->getStatuses());

        $form->getField('tags[]')?->show();

        $form->getField('upload')
            ->setOption('form',  
                (new Form())
                    ->addField(
                        new Field(
                            'text',
                            [ 'name'    => 'name' ],
                            [ 'label'   => $this->getName() . '.columns.files.name' ]
                        )
                    )
            );
        $form->getField('approved_candidates')
            ->setOption('form',  
                (new Form())
                    ->addField(
                        new Field(
                            'text',
                            [ 'name'    => 'name' ],
                            [ 'label'   => $this->getName() . '.columns.files.name' ]
                        )
                    )
            );
            
       
        if ($form->getContext('type') === 'create') {
            $form->getField('visible_beg')->setValue(date('Y-m-d H:i:s'));
        }

        $form->getValidator()
            ->optional('visible_end')
                ->minDateRelation('visible_beg', null, 'Видима до не може да преди видима от');

        $entity = $form->getContext('entity', null);
        if ($entity) {
            $form->populate($service->toArray($entity));
        }

        return $form
            ->populate($form->getContext('data', []));
    }
    public function getTemplates(): array
    {
        return [ JobsTemplate::NAME ];
    }
    public function getTemplate(string $name): TemplateInterface
    {
        if ($name !== JobsTemplate::NAME) {
            throw new RuntimeException();
        }
        return $this->container->instance(JobsTemplate::class, [ 'service' => $this->getService() ]);
    }
}
