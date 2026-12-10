<?php

declare(strict_types=1);

namespace admin\modules\site\pages;

use webadmin\components\html\Field;
use webadmin\components\html\Form;
use webadmin\modules\site\TemplateInterface;

class ContactsTemplate implements TemplateInterface
{
    public function getName(): string
    {
        return 'contacts';
    }
    public function getForm(array $data = [], array $context = []): Form
    {
        return (new Form())
            ->addField(
                new Field(
                    'richtext',
                    [ 'name'    => 'contacts' ],
                    [ 'label'   => 'pages.template.contacts.contacts' ]
                )
            )
            ->addField(
                new Field(
                    'richtext',
                    [ 'name'    => 'location' ],
                    [ 'label'   => 'pages.template.contacts.location' ]
                )
            )
            ->addField(
                new Field(
                    'text',
                    [ 'name'    => 'phone' ],
                    [ 'label'   => 'pages.template.contacts.phone' ]
                )
            )
            ->addField(
                new Field(
                    'text',
                    [ 'name'    => 'phone_text' ],
                    [ 'label'   => 'pages.template.contacts.phone_text' ]
                )
            )
            ->addField(
                new Field(
                    'json',
                    [ 'name'    => 'mails' ],
                    [
                        'submitHidden'  => true,
                        'label' => 'pages.template.contacts.mail',
                        'form'  => (new Form())
                            ->addField(
                                new Field(
                                    'text',
                                    [ 'name'    => 'title' ],
                                    [ 'label'   => 'pages.template.contacts.title' ]
                                )
                            )
                            ->addField(
                                new Field(
                                    'mail',
                                    [ 'name'    => 'mail' ],
                                    [ 'label'   => 'pages.template.contacts.mail' ]
                                )
                            )
                    ]
                )
            )
            ->setLayout([
                [ 'contacts' ],
                [ 'location' ],
                [ 'phone', 'phone_text' ],
                [ 'mails' ]
            ])
            ->populate($data);
    }
    public function getZones(): array
    {
        return [];
    }
    public function wildcard(): bool
    {
        return false;
    }
}
