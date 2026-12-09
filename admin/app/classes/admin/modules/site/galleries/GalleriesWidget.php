<?php

declare(strict_types=1);

namespace admin\modules\site\galleries;

use webadmin\components\html\Field;
use webadmin\components\html\Form;
use webadmin\modules\site\WidgetInterface;

class GalleriesWidget implements WidgetInterface
{
    public function __construct()
    {
    }
    public function getName(): string
    {
        return 'galleries';
    }
    /**
     * @param array<string,mixed> $data
     * @param array<string,mixed> $context
     * @return Form
     */
    public function getForm(array $data = [], array $context = []): Form
    {
        return (new Form())
            ->addField(
                new Field(
                    'text',
                    [ 'name'    => 'title' ],
                    [ 'label'   => 'galleries.widgets.galleries.title' ]
                )
            )
            ->addField(
                new Field(
                    'images',
                    [ 'name'    => 'images' ],
                    [
                        'label'     => 'galleries.widgets.galleries.images',
                        'form'      => (new Form())
                            ->addField(
                                new Field(
                                    'text',
                                    [ 'name'    => 'title' ],
                                    [ 'label'   => 'galleries.widgets.galleries.images.title' ]
                                )
                            )
                    ]
                )
            )
            ->populate($data)
            ->setLayout([
                [ 'title' ],
                [ 'images' ]
            ]);
    }
}
