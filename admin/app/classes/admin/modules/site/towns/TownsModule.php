<?php

declare(strict_types=1);

namespace admin\modules\site\towns;

use RuntimeException;
use schema\TownsEntity;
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
 * @extends CRUDModule<TownsEntity,TownsService>
 */
class TownsModule extends CRUDModule implements TemplateProviderInterface
{
    public const string NAME = 'towns';

    public function __construct(DIContainer $container, string $slug = '')
    {
        parent::__construct(
            $container,
            self::NAME,
            $slug,
            'city',
            'blue',
            'cms',
            'towns',
            CRUDController::class,
            TownsService::class
        );
    }
    public function onDashboard(): bool
    {
        return false;
    }
    public function inMenu(): bool
    {
        return false;
    }
    public function canRead(): bool
    {
        return false;
    }
    public function canCopy(): bool
    {
        return true;
    }
    public function listingCallback(Table $table): Table
    {
        $service = $this->getService();
        $table = parent::listingCallback($table);
        $langs = $service->getLanguages();
        $table
            ->removeColumn('coordinates')
            ->removeColumn('mayor')
            ->removeColumn('phones')
            ->removeColumn('mails')
            ->removeColumn('created')
            ->removeColumn('updated')
            ->removeColumn('main')
            ->removeColumn('content');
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
            $row->getOperation('copy')
            ->show();
        }

        return $table;
    }
    public function formCallback(Form $form): Form
    {
        $form = parent::formCallback($form);
        $service = $this->getService();

        $form->removeField('town');
        $form->removeField('created');
        $form->removeField('updated');

        $form->getField('content')
            ->setType('richtext');
        $form->getField('main')
            ->setType('checkbox');
        $form->getField('hidden')
            ->setType('checkbox');
        $form->getField('lang')
            ->setType('select')
            ->setOption('values', $service->getLanguages());
        $form->getField('phones')
            ->setType('json')
            ->setOption(
                'form',
                (new Form())
                    ->addField(
                        new Field(
                            'text',
                            [ 'name'    => 'phone' ],
                            [ 'lalbe'   => $this->getName() . '.columns.phones.phone' ]
                        )
                    )
            );
        $form->removeField('coordinates');
        $form->getField('mails')
            ->setType('json')
            ->setOption(
                'form',
                (new Form())
                    ->addField(
                        new Field(
                            'text',
                            [ 'name'    => 'mail' ],
                            [ 'lalbe'   => $this->getName() . '.columns.phones.mail' ]
                        )
                    )
            );

        $form->addField(
            new Field(
                'images',
                [ 'name'    => 'images' ],
                [
                    'label'   => $this->getName() . '.columns.images',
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
        )
        ->addField(
            new Field(
                'text',
                [ 'name' => 'lat' ],
                [ 'label' => $this->getName() . '.columns.lat' ]
            )
        )
        ->addField(
            new Field(
                'text',
                [ 'name' => 'lng' ],
                [ 'label' => $this->getName() . '.columns.lng' ]
            )
        );

        $form->getValidator()
            ->optional('phones.*.phone')
                ->regex('(^[^a-zA-Zа-яА-Я]+$)', 'Телефонният номер не може да съдържа букви')
            ->optional('mails.*.mail')
                ->mail('Невалиден мейл адрес')
            ->optional('mayor')
                ->notNumeric('Полето кмет не може да съдържа цифри')
            ->required('lat')
            ->required('lng');

        $entity = $form->getContext('entity', null);
        if ($entity) {
            $form->populate($service->toArray($entity));
        }

        return $form
            ->setLayout([
                [ 'lang', 'name', 'main' ],
                [ 'mayor', ],
                [ 'phones' ],
                [ 'mails' ],
                [ 'lat', 'lng' ],
                [ 'content' ],
                [ 'images' ]
            ])
            ->populate($form->getContext('data', []));
    }
    public function getTemplates(): array
    {
        return [ 'towns' ];
    }
    public function getTemplate(string $name): TemplateInterface
    {
        if ($name !== 'towns') {
            throw new RuntimeException();
        }
        return $this->container->instance(TownsTemplate::class);
    }
}
