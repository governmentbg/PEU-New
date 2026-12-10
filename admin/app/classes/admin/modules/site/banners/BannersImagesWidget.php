<?php

declare(strict_types=1);

namespace admin\modules\site\banners;

use webadmin\components\html\Field;
use webadmin\components\html\Form;
use webadmin\modules\site\WidgetInterface;

class BannersImagesWidget implements WidgetInterface
{
    public function getName(): string
    {
        return 'banners-images';
    }
    public function getForm(array $data = [], array $context = []): Form
    {
        return (new Form())
            ->addField(
                new Field(
                    'text',
                    [ 'name'    => 'title' ],
                    [ 'label'   => 'banners.widgets.banners-images.title' ]
                )
            )
            ->addField(
                new Field(
                    'json',
                    [ 'name'    => 'images' ],
                    [
                        'submitHidden'  => true,
                        'label'   => 'banners.widgets.banners-images.images',
                        'form'  => (new Form())
                            ->addField(
                                new Field(
                                    'text',
                                    [ 'name' => 'title' ],
                                    [ 'label' => 'banners.widgets.banners-images.images.title' ]
                                )
                            )
                            ->addField(
                                new Field(
                                    'text',
                                    [ 'name' => 'url' ],
                                    [ 'label' => 'banners.widgets.banners-images.images.url' ]
                                )
                            )
                            ->addField(
                                new Field(
                                    'image',
                                    [ 'name' => 'image' ],
                                    [ 'label' => 'banners.widgets.banners-images.images.image' ]
                                )
                            )
                            ->setLayout([
                                [ 'title', 'url' ],
                                [ 'image' ]
                            ])
                    ]
                )
            )
            ->setLayout([
                [ 'title' ],
                [ 'images' ]
            ])
            ->populate($data);
    }
}
