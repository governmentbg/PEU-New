<?php

declare(strict_types=1);

namespace admin\modules\site\pages;

use webadmin\components\html\Field;
use webadmin\components\html\Form;
use webadmin\modules\site\WidgetInterface;

class LinksWidget implements WidgetInterface
{
    public function getName(): string
    {
        return 'links';
    }
    public function getForm(array $data = [], array $context = []): Form
    {
        $form = (new Form())
            ->addField(
                new Field(
                    'text',
                    [ 'name'    => 'title' ],
                    [ 'label'   => 'pages.widgets.links.title' ]
                )
            )
            ->addField(
                new Field(
                    'select',
                    [ 'name'    => 'columns', 'data-redraw' => true ],
                    [
                        'label'   => 'pages.widgets.links.columns',
                        'values' => [
                            1 => 1,
                            2 => 2,
                            3 => 3,
                            4 => 4,
                            6 => 6
                        ]
                    ]
                )
            );

        $layout = [
            [ 'title:12', 'columns:4' ]
        ];

        if (isset($data['columns']) && (int) $data['columns']) {
            for ($i = 0; $i < (int) $data['columns']; $i++) {
                $form->addField(
                    new Field(
                        'json',
                        [ 'name'    => 'column-' . $i ],
                        [
                            'submitHidden'  => true,
                            'label' => 'pages.widgets.links.column',
                            'form'  => (new Form())
                                ->addField(
                                    new Field(
                                        'text',
                                        [ 'name'    => 'title' ],
                                        [ 'label'   => 'pages.widgets.links.column.title' ]
                                    )
                                )
                                ->addField(
                                    new Field(
                                        'text',
                                        [ 'name'    => 'link' ],
                                        [ 'label'   => 'pages.widgets.links.column.link' ]
                                    )
                                )
                        ]
                    )
                );
                $layout[] = [ 'column-' . $i ];
            }
        }

        return $form->setLayout($layout)
            ->populate($data);
    }
}
