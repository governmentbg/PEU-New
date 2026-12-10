<?php

declare(strict_types=1);

namespace admin\modules\site\messages;

use DateTime;
use RuntimeException;
use schema\MessagesEntity;
use webadmin\components\html\Field;
use webadmin\components\html\Form;
use webadmin\components\html\HTML;
use webadmin\components\html\Table;
use webadmin\modules\common\crud\CRUDController;
use webadmin\modules\common\crud\CRUDModule;
use vakata\di\DIContainer;
use webadmin\api\APIProviderInterface;
use webadmin\modules\PermissionsModuleInterface;
use webadmin\modules\site\TemplateInterface;
use webadmin\modules\site\TemplateProviderInterface;

/**
 * @extends CRUDModule<MessagesEntity,MessagesService>
 */
class MessagesModule extends CRUDModule implements
    TemplateProviderInterface,
    APIProviderInterface,
    PermissionsModuleInterface
{
    public const string NAME = 'messages';

    public function __construct(DIContainer $container, string $slug = '')
    {
        parent::__construct(
            $container,
            self::NAME,
            $slug,
            'envelope',
            'teal',
            'cms',
            'messages',
            CRUDController::class,
            MessagesService::class
        );
    }

    public function permissions(): array
    {
        return [ $this->getName() . '/create', $this->getName() . '/update', $this->getName() . '/delete' ];
    }
    public function getService(): MessagesService
    {
        if (!$this->container->has(MessagesService::class)) {
            $this->container->register(parent::getService());
        }

        return $this->container->get(MessagesService::class);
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
            ->removeColumn('message')
            ->removeColumn('visible_beg')
            ->removeColumn('visible_end')
            ->removeColumn('content')
            ->removeColumn('created')
            ->removeColumn('updated')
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

        $form->removeField('message');
        $form->removeField('created');
        $form->removeField('updated');

        $form->getField('content')
            ->setType('richtext');
        $form->getField('hidden')
            ->setType('checkbox');
        $form->getField('hidden')
            ->setType('checkbox');
        $form->getField('top')
            ->setType('checkbox');
        $form->getField('lang')
            ->setType('select')
            ->setOption('values', $service->getLanguages());

        if ($form->getContext('type') === 'create') {
            $form->getField('visible_beg')->setValue(date('Y-m-d H:i:s'));
        }

        $form->getValidator()
            ->required('title');
        $form->getValidator()
            ->optional('visible_end')
                ->minDateRelation('visible_beg', null, 'Видима до не може да преди видима от');

        return $form
            ->setLayout([
                [ 'lang', 'fordate', 'top' ],
                [ 'title' ],
                [ 'content' ],
                [ 'visible_beg', 'visible_end', 'hidden' ]
            ]);
    }
    public function getTemplates(): array
    {
        return [ 'messages' ];
    }
    public function getTemplate(string $name): TemplateInterface
    {
        if ($name !== 'messages') {
            throw new RuntimeException();
        }
        return $this->container->instance(MessagesTemplate::class, [ 'service' => $this->getService() ]);
    }
}
