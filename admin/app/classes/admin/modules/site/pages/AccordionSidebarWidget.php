<?php

declare(strict_types=1);

namespace admin\modules\site\pages;

use webadmin\components\html\Field;
use webadmin\components\html\Form;
use webadmin\modules\site\WidgetInterface;

class AccordionSidebarWidget implements WidgetInterface
{
    public function getName(): string
    {
        return 'accordion_sidebar';
    }
    public function getForm(array $data = [], array $context = []): Form
    {
        return (new Form())
            ->addField(
                new Field(
                    'text',
                    [ 'name'    => 'title' ],
                    [ 'label'   => 'pages.widgets.accordion_sidebar.title' ]
                )
            )
            ->addField(
                new Field(
                    'checkbox',
                    [ 'name'    => 'show_description' ],
                    [ 'label'   => 'pages.widgets.accordion_sidebar.show_description' ]
                )
            )
            ->addField(
                new Field(
                    'json',
                    [ 'name'    => 'accordion' ],
                    [
                        'submitHidden'  => true,
                        'label' => 'pages.widgets.accordion_sidebar',
                        'form'  => (new Form())
                            ->addField(
                                new Field(
                                    'text',
                                    [ 'name'    => 'title' ],
                                    [ 'label'   => 'pages.widgets.accordion_sidebar.title' ]
                                )
                            )    
                            ->addField(
                                new Field(
                                    'text',
                                    [ 'name'    => 'url' ],
                                    [ 'label'   => 'pages.widgets.accordion_sidebar.url' ]
                                )
                            )
                            ->addField(
                                new Field(
                                    'text',
                                    [ 'name'    => 'description' ],
                                    [ 'label'   => 'pages.widgets.accordion_sidebar.description' ]
                                )
                            )
                            ->setLayout([
                                [ 'title' ],
                                [ 'url' ],
                                [ 'description' ]
                            ])
                    ]
                )
            )
            ->setLayout([
                [ 'title' ],
                [ 'show_description' ],
                [ 'accordion' ]
            ])
            ->populate($data);
    }
}
