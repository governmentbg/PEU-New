<?php

declare(strict_types=1);

namespace admin\modules\site\pages;

use webadmin\components\html\Field;
use webadmin\components\html\Form;
use webadmin\modules\site\WidgetInterface;

class SliderWidget implements WidgetInterface
{
    public function getName(): string
    {
        return 'slider';
    }
    public function getForm(array $data = [], array $context = []): Form
    {
        return (new Form())
            ->addField(
                new Field(
                    'json',
                    [ 'name'    => 'items'],
                    [
                        'submitHidden'  => true,
                        'label' => 'pages.widgets.slider.items',
                        'form'  => (new Form())
                            ->addField(
                                new Field(
                                    'text',
                                    [ 'name'    => 'title' ],
                                    [ 'label'   => 'pages.widgets.slider.items.title' ]
                                )
                            )
                            ->addField(
                                new Field(
                                    'text',
                                    [ 'name'    => 'subtitle' ],
                                    [ 'label'   => 'pages.widgets.slider.items.subtitle' ]
                                )
                            )
                            ->addField(
                                new Field(
                                    'image',
                                    [ 'name'    => 'image' ],
                                    [
                                        'label'   => 'pages.widgets.slider.items.image',
                                        'form'      => (new Form())
                                            ->addField(
                                                new Field(
                                                    'text',
                                                    [ 'name'    => 'title' ],
                                                    [ 'label'   => 'pages.widgets.slider.items.image.name' ]
                                                )
                                            )
                                    ]
                                )
                            )
                            ->addField(
                                new Field(
                                    'text',
                                    [ 'name'    => 'button' ],
                                    [ 'label'   => 'pages.widgets.slider.items.button' ]
                                )
                            )
                            ->addField(
                                new Field(
                                    'text',
                                    [ 'name'    => 'link' ],
                                    [ 'label'   => 'pages.widgets.slider.items.link' ]
                                )
                            )
                            ->setLayout([
                                [ 'title', 'subtitle' ],
                                [ 'image' ],
                                [ 'button', 'link' ]
                            ])
                    ]
                )
            )
            ->addField(
                new Field(
                    'json',
                    [ 'name' => 'links' ],
                    [
                        'submitHidden'  => true,
                        'label' => 'pages.widgets.slider.links',
                        'form'  => (new Form())
                            ->addField(
                                new Field(
                                    'text',
                                    [ 'name'    => 'icon' ],
                                    [ 'label'   => 'pages.widgets.slider.links.icon' ]
                                )
                            )
                            ->addField(
                                new Field(
                                    'text',
                                    [ 'name'    => 'title' ],
                                    [ 'label'   => 'pages.widgets.slider.links.title' ]
                                )
                            )
                            ->addField(
                                new Field(
                                    'text',
                                    [ 'name'    => 'link' ],
                                    [ 'label'   => 'pages.widgets.slider.links.link' ]
                                )
                            )
                    ]
                )
            )
            ->populate($data);
    }
}
