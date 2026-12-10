<?php

declare(strict_types=1);

namespace admin\modules\site\pages;

use webadmin\components\html\Field;
use webadmin\components\html\Form;
use webadmin\modules\site\WidgetInterface;

class DocumentsWidget implements WidgetInterface
{
    public function getName(): string
    {
        return 'documents';
    }
    public function getForm(array $data = [], array $context = []): Form
    {
        return (new Form())
            ->addField(
                new Field(
                    'text',
                    [ 'name'    => 'title' ],
                    [ 'label'   => 'pages.widgets.documents.title' ]
                )
            )
            ->addField(
                new Field(
                    'files',
                    [ 'name'    => 'files' ],
                    [
                        'label' => 'pages.widgets.documents.files',
                        'form'  => (new Form())
                            ->addField(
                                new Field(
                                    'text',
                                    [ 'name'    => 'name' ],
                                    [ 'label'   => 'pages.widgets.documents.files.name' ]
                                )
                            )
                    ]
                )
            )
            ->setLayout([
                [ 'title' ],
                [ 'files' ]
            ])
            ->populate($data);
    }
}
