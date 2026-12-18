<?php

declare(strict_types=1);

namespace admin\modules\site\pages;

use webadmin\components\html\Field;
use webadmin\components\html\Form;
use webadmin\modules\site\TemplateInterface;

class CategoryServicesTemplate implements TemplateInterface
{
    public function getName(): string
    {
        return 'category_services';
    }
    public function getForm(array $data = [], array $context = []): Form
    {
        return (new Form())
            ->addField(
                new Field(
                    'text',
                    [ 'name'    => 'subtitle' ],
                    [ 'label'   => 'pages.template.payments.subtitle' ]
                )
            )
            ->addField(
                new Field(
                    'json',
                    [ 'name'    => 'payments' ],
                    [
                        'submitHidden'  => true,
                        'label' => 'pages.template.payments.payments',
                        'form'  => (new Form())
                            ->addField(
                                new Field(
                                    'text',
                                    [ 'name'    => 'title' ],
                                    [ 'label'   => 'pages.template.payments.title' ]
                                )
                            )
                            ->addField(
                                new Field(
                                    'text',
                                    [ 'name'    => 'description' ],
                                    [ 'label'   => 'pages.template.payments.description' ]
                                )
                            )
                            ->addField(
                                new Field(
                                    'text',
                                    [ 'name'    => 'link' ],
                                    [ 'label'   => 'pages.template.payments.link' ]
                                )
                            )
                    ]
                )
            )
            ->setLayout([
                [ 'subtitle' ],
                [ 'payments' ],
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
