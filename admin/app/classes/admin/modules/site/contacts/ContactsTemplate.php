<?php

declare(strict_types=1);

namespace admin\modules\site\contacts;

use webadmin\components\html\Field;
use webadmin\components\html\Form;
use webadmin\modules\site\TemplateInterface;

class ContactsTemplate implements TemplateInterface
{
    public const string NAME = 'settlements';

    public function __construct(protected ContactsService $service)
    {
    }
    public function getName(): string
    {
        return ContactsModule::NAME;
    }
    public function getForm(array $data = [], array $context = []): Form
    {
        return (new Form())
            ->addField(
                new Field(
                    'text',
                    [ 'name'    => 'subtitle' ],
                    [ 'label'   => 'settelment.templates.contacts.subtitle' ]
                )
            )
           ->addField(
               new Field(
                   'text',
                   [ 'name'    => 'mapcontent' ],
                   [ 'label'   => 'settelment.templates.settelment.mapcontent' ]
               )
           )
            ->populate($data);
    }
    public function getZones(): array
    {
        return [];
    }
    public function wildcard(): bool
    {
        return true;
    }
}
