<?php

declare(strict_types=1);

namespace admin\modules\site\polls\sections;

use admin\modules\site\polls\sections\SectionsService;
use webadmin\components\html\Form;
use webadmin\components\html\Table;
use webadmin\modules\common\crud\CRUDController;
use webadmin\modules\common\crud\CRUDModule;
use vakata\di\DIContainer;
use webadmin\components\html\Field;
use webadmin\modules\PermissionsModuleInterface;

/**
 * @extends CRUDModule<PollSectionsEntity,SectionsService>
 */
class SectionsModule extends CRUDModule implements PermissionsModuleInterface
{
    public const string NAME = 'sections';
    public function __construct(DIContainer $container, string $slug = '')
    {
        CRUDModule::__construct(
            $container,
            self::NAME,
            $slug,
            'poll',
            'olive',
            'cms',
            'poll_sections',
            CRUDController::class,
            SectionsService::class
        );
    }
    public function permissions(): array
    {
        return [ $this->getName() . '/create', $this->getName() . '/update', $this->getName() . '/delete' ];
    }
    public function getService(): SectionsService
    {
        if (!$this->container->has(SectionsService::class)) {
            $this->container->register(parent::getService());
        }

        return $this->container->get(SectionsService::class);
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
    public function inMenu(): bool
    {
        return false;
    }
    public function onDashboard(): bool
    {
        return false;
    }
    public function listingCallback(Table $table): Table
    {
        $table = parent::listingCallback($table);
        $service = $this->getService();

        $table
            ->removeColumn('poll')
            ->removeColumn('section')
            ->removeColumn('description')
            ->removeColumn('show_title');

        foreach ($table->getRows() as $row) {
            if (!$service->canUpdate($row->getData())) {
                $row->removeOperation('update');
            }
        }

        return $table;
    }
    public function formCallback(Form $form): Form
    {
        $form = parent::formCallback($form);
        $service = $this->getService();

        $form->removeField('poll');
        $form->removeField('section');
        $form->getField('description')
            ->setType('richtext');
        $form->getField('show_title')
            ->setType('checkbox');

        $form->addField(
            new Field(
                'json',
                [ 'name'    => 'questions' ],
                [
                    'label' =>  $this->getName() . '.columns.sections.questions',
                    'form'  => (new Form())
                        ->addField(
                            new Field(
                                'hidden',
                                [ 'name'    => 'question' ]
                            )
                        )
                        ->addField(
                            new Field(
                                'text',
                                [ 'name'    => 'title' ],
                                [ 'label'   =>  $this->getName() . '.columns.sections.questions.title' ]
                            )
                        )
                        ->addField(
                            new Field(
                                'checkbox',
                                [ 'name'    => 'multiple' ],
                                [ 'label'   =>  $this->getName() . '.columns.sections.questions.multiple' ]
                            )
                        )
                        ->addField(
                            new Field(
                                'checkbox',
                                [ 'name'    => 'required' ],
                                [ 'label'   =>  $this->getName() . '.columns.sections.questions.required' ]
                            )
                        )
                        ->addField(
                            new Field(
                                'text',
                                [ 'name'    => 'comment' ],
                                [ 'label'   =>  $this->getName() . '.columns.sections.questions.comment' ]
                            )
                        )
                        ->addField(
                            new Field(
                                'textarea',
                                [ 'name'    => 'answers' ],
                                [ 'label'   => $this->getName() . '.columns.sections.questions.answers' ]
                            )
                        )
                        ->addField(
                            new Field(
                                'select',
                                [ 'name'    => 'type' ],
                                [
                                    'label'   => $this->getName() . '.columns.sections.questions.type',
                                    'values' => [ 1 => 'Затворен', 2 => 'Отворен' ]
                                ]
                            )
                        )
                        ->setLayout([
                            [ 'question' ],
                            [ 'title' ],
                            [ 'type', 'multiple', 'required' ],
                            [ 'comment' ],
                            [ 'answers' ]
                        ])
                    ]
            )
        );

        $entity = $form->getContext('entity', null);
        if ($entity) {
            $form->populate($service->toArray($entity));
            if (!$service->canUpdate($entity)) {
                $form->disable();
            }
        }

        return $form
            ->setLayout([
                [ 'title:12', 'show_title:4' ],
                [ 'description' ],
                [ 'questions' ]
            ])
            ->populate($form->getContext('data', []));
    }
}
