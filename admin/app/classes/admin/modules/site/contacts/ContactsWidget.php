<?php

declare(strict_types=1);

namespace admin\modules\site\contacts;

use webadmin\components\html\Field;
use webadmin\components\html\Form;
use webadmin\modules\site\WidgetInterface;

class ContactsWidget implements WidgetInterface
{
    public const string NAME = 'settlements';

    public function __construct(protected ContactsService $service)
    {
    }
    public function getName(): string
    {
        return self::NAME;
    }
    /**
     * @param array<string,mixed> $data
     * @param array<string,mixed> $context
     * @return Form
     */
    public function getForm(array $data = [], array $context = []): Form
    {
        return (new Form())
            ->addField(
                new Field(
                    'text',
                    [ 'name'    => 'title' ],
                    [ 'label'   => self::NAME . '.widgets.' . self::NAME . '.title' ]
                )
            )
            ->addField(
                new Field(
                    'text',
                    [ 'name'    => 'link' ],
                    [ 'label'   => self::NAME . '.widgets.' . self::NAME . '.link' ]
                )
            )
             ->addField(
                 new Field(
                     'richtext',
                     [ 'name'    => 'description' ],
                     [ 'label'   => self::NAME . '.widgets.' . self::NAME . '.description' ]
                 )
             )
            ->populate($data)
            ->setLayout([
                [ 'title' ],
                [ 'link' ],
                [ 'description' ]
            ]);
    }
}
