<?php

declare(strict_types=1);

namespace admin\modules\site\events;

use webadmin\components\html\Field;
use webadmin\components\html\Form;
use webadmin\modules\site\WidgetInterface;

class EventsWidget implements WidgetInterface
{
    public function getName(): string
    {
        return 'events';
    }
    public function getForm(array $data = [], array $context = []): Form
    {
        return (new Form())
            ->addField(
                new Field(
                    'text',
                    [ 'name'    => 'title' ],
                    [ 'label'   => 'events.widgets.events.title' ]
                )
            )
            ->addField(
                new Field(
                    'text',
                    [ 'name'    => 'button' ],
                    [ 'label'   => 'events.widgets.events.button' ]
                )
            )
            ->addField(
                new Field(
                    'text',
                    [ 'name'    => 'link' ],
                    [ 'label'   => 'events.widgets.events.link' ]
                )
            )
            ->addField(
                new Field(
                    'number',
                    [ 'name'    => 'count' ],
                    [ 'label'   => 'events.widgets.events.count' ]
                )
            )
            ->setLayout([
                [ 'title', 'count' ],
                [ 'button', 'link' ]
            ])
            ->populate($data);
    }
}
