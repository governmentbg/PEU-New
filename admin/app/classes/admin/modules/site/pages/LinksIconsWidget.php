<?php

declare(strict_types=1);

namespace admin\modules\site\pages;

use webadmin\components\html\Field;
use webadmin\components\html\Form;
use webadmin\modules\site\WidgetInterface;

class LinksIconsWidget implements WidgetInterface
{
    public function getName(): string
    {
        return 'links-icons';
    }
    public function getForm(array $data = [], array $context = []): Form
    {
        return (new Form())
            ->addField(
                new Field(
                    'text',
                    [ 'name'    => 'title' ],
                    [ 'label'   => 'pages.widgets.links-icons.title' ]
                )
            )
            ->addField(
                new Field(
                    'json',
                    [ 'name'    => 'links' ],
                    [
                        'submitHidden'  => true,
                        'label' => 'pages.widgets.links-icons.links',
                        'form'  => (new Form())
                            ->addField(
                                new Field(
                                    'text',
                                    [ 'name'    => 'icon' ],
                                    [ 'label'   => 'pages.widgets.links-icons.links.icon' ]
                                )
                            )
                            ->addField(
                                new Field(
                                    'text',
                                    [ 'name'    => 'title' ],
                                    [ 'label'   => 'pages.widgets.links-icons.links.title' ]
                                )
                            )
                            ->addField(
                                new Field(
                                    'text',
                                    [ 'name'    => 'link' ],
                                    [ 'label'   => 'pages.widgets.links-icons.links.link' ]
                                )
                            )
                    ]
                )
            )
            ->setLayout([
                [ 'title' ],
                [ 'links' ]
            ])
            ->populate($data);
    }
}
