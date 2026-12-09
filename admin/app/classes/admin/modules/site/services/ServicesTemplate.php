<?php

declare(strict_types=1);

namespace admin\modules\site\services;

use webadmin\components\html\Field;
use webadmin\components\html\Form;
use webadmin\modules\site\TemplateInterface;

class ServicesTemplate implements TemplateInterface
{
    public function __construct()
    {
    }
    public function getName(): string
    {
        return 'services';
    }
    public function getForm(array $data = [], array $context = []): Form
    {
        return (new Form())
            ->addField(
                new Field(
                    'checkbox',
                    [ 'name'    => 'digital' ],
                    [ 'label'   => 'services.templates.services.type' ]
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
