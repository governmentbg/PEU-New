<?php

declare(strict_types=1);

namespace admin\modules\site\directorates;

use webadmin\components\html\Field;
use webadmin\components\html\Form;
use webadmin\modules\site\TemplateInterface;

class DirectoratesTemplate implements TemplateInterface
{
    public function __construct()
    {
    }
    public function getName(): string
    {
        return 'directorates';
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
            ->populate($data);
    }
    public function getZones(): array
    {
        return [];
    }
    public function wildcard(): bool
    {
        return true;
    }
}
