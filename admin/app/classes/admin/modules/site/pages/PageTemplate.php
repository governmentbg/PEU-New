<?php

declare(strict_types=1);

namespace admin\modules\site\pages;

use webadmin\components\html\Field;
use webadmin\components\html\Form;
use vakata\intl\Intl;
use webadmin\modules\site\TemplateInterface;

class PageTemplate implements TemplateInterface
{
    public function getName(): string
    {
        return 'page';
    }
    public function getForm(array $data = [], array $context = []): Form
    {
        return (new Form())
            ->addField(
                new Field(
                    'select',
                    [ 'name' => 'menu' ],
                    [
                        'label'     => 'pages.template.page.menu',
                        'values'    => [ 0 => 'Без меню', 1 => 'Съседни страници', 2 => 'Подстраници' ]
                    ]
                )
            )
            ->addField(
                new Field(
                    'richtext',
                    [ 'name' => 'content' ],
                    [ 'label' => '' ]
                )
            )
            ->setLayout([
                [ 'menu' ],
                [ 'content' ]
            ])
            ->populate($data);
    }
    public function getZones(): array
    {
        return [];
    }
    public function wildcard(): bool
    {
        return false;
    }
}
