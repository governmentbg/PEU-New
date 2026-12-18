<?php

declare(strict_types=1);

namespace admin\modules\site\pages;

use webadmin\components\html\Field;
use webadmin\components\html\Form;
use webadmin\modules\site\WidgetInterface;

class BlocksWidget implements WidgetInterface
{
    public function getName(): string
    {
        return 'blocks';
    }
    public function getForm(array $data = [], array $context = []): Form
    {
        return (new Form())
            ->addField(
                new Field(
                    'json',
                    [ 'name'    => 'blocks' ],
                    [
                        'submitHidden'  => true,
                        'label' => 'pages.widgets.blocks',
                        'form'  => (new Form())
                            ->addField(
                                new Field(
                                    'text',
                                    [ 'name'    => 'title' ],
                                    [ 'label'   => 'pages.widgets.blocks.title' ]
                                )
                            )
                            ->addField(
                                new Field(
                                    'text',
                                    [ 'name'    => 'description' ],
                                    [ 'label'   => 'pages.widgets.blocks.description' ]
                                )
                            )
                             ->addField(
                                new Field(
                                    'text',
                                    [ 'name'    => 'url' ],
                                    [ 'label'   => 'pages.widgets.blocks.url' ]
                                )
                            )
                            ->setLayout([
                                [ 'title' ],
                                [ 'description' ],
                                [ 'url' ]
                            ])
                    ]
                )
            )
            ->setLayout([
                [ 'title' ],
                [ 'blocks' ]
            ])
            ->populate($data);
    }
}
