<?php

declare(strict_types=1);

namespace admin\modules\site\pages;

use webadmin\components\html\Field;
use webadmin\components\html\Form;
use webadmin\modules\site\WidgetInterface;

class AccordionWidget implements WidgetInterface
{
    public function getName(): string
    {
        return 'accordion';
    }
    public function getForm(array $data = [], array $context = []): Form
    {
        return (new Form())
            ->addField(
                new Field(
                    'text',
                    [ 'name'    => 'title' ],
                    [ 'label'   => 'pages.widgets.accordion.title' ]
                )
            )
            ->addField(
                new Field(
                    'json',
                    [ 'name'    => 'accordion' ],
                    [
                        'submitHidden'  => true,
                        'label' => 'pages.widgets.accordion',
                        'form'  => (new Form())
                            ->addField(
                                new Field(
                                    'text',
                                    [ 'name'    => 'title' ],
                                    [ 'label'   => 'pages.widgets.accordion.title' ]
                                )
                            )
                            ->addField(
                                new Field(
                                    'richtext',
                                    [ 'name'    => 'content' ],
                                    [ 'label'   => 'pages.widgets.accordion.content' ]
                                )
                            )
                            ->setLayout([
                                [ 'title' ],
                                [ 'content' ]
                            ])
                    ]
                )
            )
            ->setLayout([
                [ 'title' ],
                [ 'accordion' ]
            ])
            ->populate($data);
    }
}
