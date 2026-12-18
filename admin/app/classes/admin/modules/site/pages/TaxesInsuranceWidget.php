<?php

declare(strict_types=1);

namespace admin\modules\site\pages;

use webadmin\components\html\Field;
use webadmin\components\html\Form;
use webadmin\modules\site\WidgetInterface;

class TaxesInsuranceWidget implements WidgetInterface
{
    public function getName(): string
    {
        return 'taxes_insurance';
    }
    public function getForm(array $data = [], array $context = []): Form
    {
        return (new Form())
            ->addField(
                new Field(
                    'text',
                    [ 'name'    => 'big_button_title' ],
                    [ 'label'   => 'pages.widgets.taxes_insurance.big_button_title' ]
                )
            )
            ->addField(
                new Field(
                    'text',
                    [ 'name'    => 'big_button_url' ],
                    [ 'label'   => 'pages.widgets.taxes_insurance.big_button_url' ]
                )
            )
            ->addField(
                new Field(
                    'text',
                    [ 'name'    => 'left_column_title' ],
                    [ 'label'   => 'pages.widgets.taxes_insurance.left_column_title' ]
                )
            )
            ->addField(
                new Field(
                    'text',
                    [ 'name'    => 'left_column_url' ],
                    [ 'label'   => 'pages.widgets.taxes_insurance.left_column_url' ]
                )
            )
            ->addField(
                new Field(
                    'json',
                    [ 'name'    => 'left_column' ],
                    [
                        'submitHidden'  => true,
                        'label' => 'pages.widgets.left_column',
                        'form'  => (new Form())
                            ->addField(
                                new Field(
                                    'text',
                                    [ 'name'    => 'title' ],
                                    [ 'label'   => 'pages.widgets.taxes_insurance.title' ]
                                )
                            )
                            ->addField(
                                new Field(
                                    'text',
                                    [ 'name'    => 'url' ],
                                    [ 'label'   => 'pages.widgets.taxes_insurance.url' ]
                                )
                            )
                            ->setLayout([
                                [ 'title' ],
                                [ 'url' ]
                            ])
                    ]
                )
            )
            ->addField(
                new Field(
                    'text',
                    [ 'name'    => 'middle_column_title' ],
                    [ 'label'   => 'pages.widgets.taxes_insurance.middle_column_title' ]
                )
            )
            ->addField(
                new Field(
                    'text',
                    [ 'name'    => 'middle_column_url' ],
                    [ 'label'   => 'pages.widgets.taxes_insurance.middle_column_url' ]
                )
            )
            ->addField(
                new Field(
                    'json',
                    [ 'name'    => 'middle_column' ],
                    [
                        'submitHidden'  => true,
                        'label' => 'pages.widgets.middle_column',
                        'form'  => (new Form())
                            ->addField(
                                new Field(
                                    'text',
                                    [ 'name'    => 'title' ],
                                    [ 'label'   => 'pages.widgets.taxes_insurance.title' ]
                                )
                            )
                            ->addField(
                                new Field(
                                    'text',
                                    [ 'name'    => 'url' ],
                                    [ 'label'   => 'pages.widgets.taxes_insurance.url' ]
                                )
                            )
                            ->setLayout([
                                [ 'title'], 
                                [ 'url' ],
                            ])
                    ]
                )
            )
            ->addField(
                new Field(
                    'json',
                    [ 'name'    => 'right_column' ],
                    [
                        'submitHidden'  => true,
                        'label' => 'pages.widgets.right_column',
                        'form'  => (new Form())
                            ->addField(
                                new Field(
                                    'text',
                                    [ 'name'    => 'title' ],
                                    [ 'label'   => 'pages.widgets.taxes_insurance.title' ]
                                )
                            )
                            ->addField(
                                new Field(
                                    'text',
                                    [ 'name'    => 'url' ],
                                    [ 'label'   => 'pages.widgets.taxes_insurance.url' ]
                                )
                            )
                            ->setLayout([
                                [ 'title'], 
                                [ 'url' ],
                            ])
                    ]
                )
            )
            ->setLayout([
                [ 'big_button_title', 'big_button_url' ],
                [ 'left_column_title', 'left_column_url' ],
                [ 'left_column' ],
                [ 'middle_column_title', 'middle_column_url' ],
                [ 'middle_column' ],
                [ 'right_column' ],
            ])
            ->populate($data);
    }
}
