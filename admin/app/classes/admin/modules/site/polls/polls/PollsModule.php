<?php

declare(strict_types=1);

namespace admin\modules\site\polls\polls;

use admin\modules\site\polls\polls\PollsService;
use admin\modules\site\polls\polls\PollsTemplate;
use RuntimeException;
use schema\PollsEntity;
use webadmin\components\html\Form;
use webadmin\components\html\Table;
use webadmin\modules\common\crud\CRUDModule;
use vakata\di\DIContainer;
use webadmin\components\html\Field;
use webadmin\components\html\HTML;
use webadmin\modules\PermissionsModuleInterface;
use webadmin\modules\site\TemplateInterface;
use webadmin\modules\site\TemplateProviderInterface;

/**
 * @extends CRUDModule<PollsEntity,PollsService>
 */
class PollsModule extends CRUDModule implements TemplateProviderInterface, PermissionsModuleInterface
{
    public const string NAME = 'polls';
    public function __construct(DIContainer $container, string $slug = '')
    {
        CRUDModule::__construct(
            $container,
            self::NAME,
            $slug,
            'poll',
            'olive',
            'cms',
            'polls',
            PollsController::class,
            PollsService::class,
            __DIR__ . '/views'
        );
    }
    public function permissions(): array
    {
        return [ $this->getName() . '/create', $this->getName() . '/update', $this->getName() . '/delete' ];
    }
    public function getService(): PollsService
    {
        if (!$this->container->has(PollsService::class)) {
            $this->container->register(parent::getService());
        }

        return $this->container->get(PollsService::class);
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
    public function getForms(): PollsForms
    {
        return new PollsForms($this, $this->getService());
    }
    public function getTemplates(): array
    {
        return [ 'polls' ];
    }
    public function listingCallback(Table $table): Table
    {
        $table = parent::listingCallback($table);
        /** @var PollsService $service */
        $service = $this->getService();

        $table
            ->removeColumn('poll')
            ->removeColumn('application')
            ->removeColumn('description')
            ->removeColumn('info_text')
            ->removeColumn('success_text')
            ->removeColumn('results')
            ->removeColumn('updated')
            ->removeColumn('created')
            ->removeColumn('show_title');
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
        $langs = $service->getLanguages();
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
        $table->getColumn('visible_beg')
            ->setMap(function (string $value): string {
                return date('d.m.Y H:i', strtotime($value));
            });
        $table->getColumn('visible_end')
            ->setMap(function (?string $value): string {
                return isset($value) ? date('d.m.Y H:i', strtotime($value)) : '';
            });

        foreach ($table->getRows() as $row) {
            $row->getOperation('poll_sections')
                ->show();
        }

        return $table;
    }
    public function formCallback(Form $form): Form
    {
        $form = parent::formCallback($form);
        $service = $this->getService();

        $form->removeField('poll');
        $form->removeField('created');
        $form->removeField('updated');

        $form->getField('lang')
            ->setType('select')
            ->setOption('values', $service->getLanguages());
        $form->getField('hidden')
            ->setType('checkbox');
        $form->getField('description')
            ->setType('textarea');
        $form->getField('info_text')
            ->setType('richtext');
        $form->getField('success_text')
            ->setType('richtext');
        $form->getField('results')
            ->setType('checkbox');
        $form->getField('show_title')
            ->setType('checkbox');
        $form->getValidator()
            ->optional('visible_end')
                ->minDateRelation('visible_beg', null, 'Видима до не може да преди видима от');

        return $form
            ->setLayout([
                [ 'lang:2', 'show_title:2', 'title:12' ],
                [ 'visible_beg', 'visible_end', 'hidden', 'results' ],
                [ 'description' ],
                [ 'info_text' ],
                [ 'success_text' ]
            ])
            ->populate($form->getContext('data', []));
    }
    public function getWidgets(): array
    {
        return [ 'polls' ];
    }
    public function getTemplate(string $name): TemplateInterface
    {
        if ($name !== 'polls') {
            throw new RuntimeException();
        }
        return $this->container->instance(PollsTemplate::class);
    }
}
