<?php

declare(strict_types=1);

namespace admin\modules\site\nraservices;

use webadmin\components\html\Field;
use webadmin\components\html\Form;
use webadmin\modules\site\TemplateInterface;

class ServicesTemplate implements TemplateInterface
{
    public const string NAME = 'nraservices';

    public function __construct(protected ServicesService $service)
    {
    }
    public function getName(): string
    {
        return ServicesModule::NAME;
    }
    public function getForm(array $data = [], array $context = []): Form
    {
        return (new Form())
            ->addField(
                new Field(
                    'text',
                    [ 'name'    => 'subtitle' ],
                    [ 'label'   => 'nraservices.templates.subtitle' ]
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
