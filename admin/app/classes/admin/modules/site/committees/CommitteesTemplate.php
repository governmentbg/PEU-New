<?php

declare(strict_types=1);

namespace admin\modules\site\committees;

use webadmin\components\html\Field;
use webadmin\components\html\Form;
use webadmin\modules\site\TemplateInterface;

class CommitteesTemplate implements TemplateInterface
{
    public function __construct()
    {
    }
    public function getName(): string
    {
        return 'committees';
    }
    public function getForm(array $data = [], array $context = []): Form
    {
        return (new Form())
            ->addField(
                new Field(
                    'text',
                    [ 'name' => 'link' ],
                    [ 'label' => 'committees.templates.committees.link' ]
                )
            )
            ->addField(
                new Field(
                    'richtext',
                    [ 'name' => 'content' ],
                    [ 'label' => 'committees.templates.committees.content' ]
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
