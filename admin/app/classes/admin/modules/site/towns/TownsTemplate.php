<?php

declare(strict_types=1);

namespace admin\modules\site\towns;

use webadmin\components\html\Field;
use webadmin\components\html\Form;
use webadmin\modules\site\TemplateInterface;

class TownsTemplate implements TemplateInterface
{
    public function __construct()
    {
    }
    public function getName(): string
    {
        return 'towns';
    }
    public function getForm(array $data = [], array $context = []): Form
    {
        return (new Form())
            ->addField(
                new Field(
                    'richtext',
                    [ 'name' => 'content' ],
                    [ 'label' => 'towns.templates.towns.content' ]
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
