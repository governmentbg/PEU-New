<?php

declare(strict_types=1);

namespace admin\modules\site\pages;

use webadmin\components\html\Field;
use webadmin\components\html\Form;
use webadmin\modules\site\WidgetInterface;

class CombinedWidget implements WidgetInterface
{
    public function getName(): string
    {
        return 'combined';
    }
    public function getForm(array $data = [], array $context = []): Form
    {
        return (new Form())
            ->addField(
                new Field(
                    'text',
                    [ 'name'    => 'lat' ],
                    [ 'label'   => 'pages.widgets.combined.lat' ]
                )
            )
            ->addField(
                new Field(
                    'text',
                    [ 'name'    => 'lng' ],
                    [ 'label'   => 'pages.widgets.combined.lng' ]
                )
            )
            ->addField(
                new Field(
                    'text',
                    [ 'name'    => 'signals' ],
                    [ 'label'   => 'pages.widgets.combined.signals' ]
                )
            )
            ->addField(
                new Field(
                    'text',
                    [ 'name'    => 'polls' ],
                    [ 'label'   => 'pages.widgets.combined.polls' ]
                )
            )
            ->addField(
                new Field(
                    'module',
                    [ 'name'    => 'poll' ],
                    [
                        'label'   => 'pages.widgets.combined.poll',
                        'multiple'  => false,
                        'createUrl' => false,
                        'url'       => 'polls',
                        'id'        => 'poll'
                    ]
                )
            )
            ->populate($data);
    }
}
