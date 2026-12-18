<?php

declare(strict_types=1);

namespace admin\modules\site\pages;

use webadmin\components\html\Field;
use webadmin\components\html\Form;
use webadmin\modules\site\WidgetInterface;

class FaqWidget implements WidgetInterface
{
    public function getName(): string
    {
        return 'faq';
    }
    public function getForm(array $data = [], array $context = []): Form
    {
        return (new Form())
            ->addField(
                new Field(
                    'text',
                    [ 'name'    => 'title' ],
                    [ 'label'   => 'pages.widgets.faq.title' ]
                )
            )
            ->addField(
                new Field(
                    'json',
                    [ 'name'    => 'faq' ],
                    [
                        'submitHidden'  => true,
                        'label' => 'pages.widgets.faq',
                        'form'  => (new Form())
                            ->addField(
                                new Field(
                                    'text',
                                    [ 'name'    => 'title' ],
                                    [ 'label'   => 'pages.widgets.faq.title' ]
                                )
                            )
                            ->addField(
                                new Field(
                                    'text',
                                    [ 'name'    => 'description' ],
                                    [ 'label'   => 'pages.widgets.faq.description' ]
                                )
                            )
                             ->addField(
                                new Field(
                                    'text',
                                    [ 'name'    => 'url' ],
                                    [ 'label'   => 'pages.widgets.faq.url' ]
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
                [ 'faq' ]
            ])
            ->populate($data);
    }
}
