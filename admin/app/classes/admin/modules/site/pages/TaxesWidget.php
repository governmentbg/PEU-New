<?php

declare(strict_types=1);

namespace admin\modules\site\pages;

use webadmin\components\html\Field;
use webadmin\components\html\Form;
use webadmin\modules\site\WidgetInterface;

class TaxesWidget implements WidgetInterface
{
    public function getName(): string
    {
        return 'taxes';
    }
    public function getForm(array $data = [], array $context = []): Form
    {
        return (new Form())
            ->addField(
                new Field(
                    'text',
                    [ 'name'    => 'title' ],
                    [ 'label'   => 'pages.widgets.taxes.title' ]
                )
            )
            ->addField(
                new Field(
                    'text',
                    [ 'name'    => 'description' ],
                    [ 'label'   => 'pages.widgets.taxes.description' ]
                )
            )
            ->addField(
                new Field(
                    'text',
                    [ 'name'    => 'link' ],
                    [ 'label'   => 'pages.widgets.taxes.link' ]
                )
            )
            ->addField(
                new Field(
                    'json',
                    [ 'name'    => 'links' ],
                    [
                        'submitHidden'  => true,
                        'label' => 'pages.widgets.links',
                        'form'  => (new Form())
                            ->addField(
                                new Field(
                                    'text',
                                    [ 'name'    => 'title' ],
                                    [ 'label'   => 'pages.widgets.taxes.title' ]
                                )
                            )
                            ->addField(
                                new Field(
                                    'text',
                                    [ 'name'    => 'link' ],
                                    [ 'label'   => 'pages.widgets.taxes.link' ]
                                )
                            )
                            ->setLayout([
                                [ 'title' ],
                                [ 'link' ]
                            ])
                    ]
                )
            )
            ->setLayout([
                [ 'title' ],
                [ 'description' ],
                [ 'link' ],
                [ 'links' ]
            ])
            ->populate($data);
    }
}
