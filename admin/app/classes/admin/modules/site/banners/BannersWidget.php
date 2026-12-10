<?php

declare(strict_types=1);

namespace admin\modules\site\banners;

use webadmin\components\html\Field;
use webadmin\components\html\Form;
use webadmin\modules\site\WidgetInterface;

class BannersWidget implements WidgetInterface
{
    public function getName(): string
    {
        return 'banners';
    }
    public function getForm(array $data = [], array $context = []): Form
    {
        return (new Form())
            ->addField(
                new Field(
                    'text',
                    [ 'name'    => 'title' ],
                    [ 'label'   => 'banners.widgets.banners.title' ]
                )
            )
            ->addField(
                new Field(
                    'module',
                    [ 'name'    => 'banner' ],
                    [
                        'label'     => 'banners.widgets.banners.banner',
                        'multiple'  => false,
                        'createUrl' => false,
                        'url'       => 'banners',
                        'id'        => 'banner'
                    ]
                )
            )
            ->setLayout([
                [ 'title' ],
                [ 'banner' ]
            ])
            ->populate($data);
    }
}
