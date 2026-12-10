<?php

declare(strict_types=1);

namespace admin\modules\site\procurements;

use RuntimeException;
use schema\ProcurementsEntity;
use webadmin\components\html\Field;
use webadmin\components\html\Form;
use webadmin\components\html\HTML;
use webadmin\components\html\Table;
use webadmin\components\html\TableColumn;
use webadmin\modules\common\crud\CRUDController;
use webadmin\modules\common\crud\CRUDModule;
use vakata\di\DIContainer;
use webadmin\modules\site\TemplateInterface;
use webadmin\modules\site\TemplateProviderInterface;

/**
 * @extends CRUDModule<ProcurementsEntity,ProcurementsService>
 */
class ProcurementsModule extends CRUDModule implements TemplateProviderInterface
{
    public const string NAME = 'procurements';

    public function __construct(DIContainer $container, string $slug = '')
    {
        parent::__construct(
            $container,
            self::NAME,
            $slug,
            'folder outline',
            'blue',
            'cms',
            'procurements',
            CRUDController::class,
            ProcurementsService::class
        );
    }
    public function permissions(): array
    {
        return [ $this->getName() . '/create', $this->getName() . '/update', $this->getName() . '/delete' ];
    }
    public function getService(): ProcurementsService
    {
        if (!$this->container->has(ProcurementsService::class)) {
            $this->container->register(parent::getService());
        }

        return $this->container->get(ProcurementsService::class);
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
        $table
            ->removeColumn('description')
            ->removeColumn('created')
            ->removeColumn('updated')
            ->removeColumn('visible_beg')
            ->removeColumn('visible_end')
            ->removeColumn('content')
            ->removeColumn('number')
            ->removeColumn('end_term')
            ->removeColumn('open_place')
            ->removeColumn('open_date')
            ->removeColumn('subject');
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
            ->getColumn('datefor')
                ->setMap(function (string $value): string {
                    return date('d.m.Y', strtotime($value));
                });
        $statuses = $service->getStatuses();
        $table
            ->getColumn('status')
                ->setMap(function (int $value) use ($statuses): string {
                    return $statuses[$value] ?? '';
                });
        $types = $service->getTypes();
        $table
            ->getColumn('type')
                ->setMap(function (int $value) use ($types): string {
                    return $types[$value] ?? '';
                });

        return $table;
    }
    public function formCallback(Form $form): Form
    {
        $form = parent::formCallback($form);
        $service = $this->getService();

        $form->removeField('procurement');
        $form->removeField('created');
        $form->removeField('updated');

        $form->getField('description')
            ->setType('textarea');
        $form->getField('content')
            ->setType('richtext');
        $form->getField('hidden')
            ->setType('checkbox');
        $form->getField('status')
            ->setType('select')
            ->setOption('values', $service->getStatuses());
        $form->getField('type')
            ->setType('select')
            ->setOption('values', $service->getTypes());
        $form->getField('open_date')
            ->setType('datetime');
        $form->getField('subject')
            ->setType('textarea');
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
                [ 'title', 'datefor' ],
                [ 'status', 'type' ],
                [ 'description' ],
                [ 'content' ],
                [ 'number', 'end_term' ],
                [ 'open_place', 'open_date' ],
                [ 'subject' ],
                [ 'visible_beg', 'visible_end', 'hidden' ],
                [ 'members' ],
                [ 'files' ]
            ])
            ->populate($form->getContext('data', []));
    }
    public function getTemplates(): array
    {
        return [ 'procurements' ];
    }
    public function getTemplate(string $name): TemplateInterface
    {
        if ($name !== 'procurements') {
            throw new RuntimeException();
        }
        return $this->container->instance(ProcurementsTemplate::class);
    }
}
