<?php

declare(strict_types=1);

namespace admin\modules\site\dok;

use webadmin\components\html\Field;
use webadmin\components\html\Form;
use webadmin\modules\site\TemplateInterface;

class DokTemplate implements TemplateInterface
{
    public const string NAME = 'dok';

    public function __construct(protected DokService $service)
    {
    }
    public function getName(): string
    {
        return DokModule::NAME;
    }
    public function getForm(array $data = [], array $context = []): Form
    {
        return (new Form())
            ->addField(
                new Field(
                    'text',
                    [ 'name'    => 'subtitle' ],
                    [ 'label'   => DokModule::NAME.'.templates.subtitle', 'translate' => true ]
                )
            )
            ->populate($data);
    }
    public function getZones(): array
    {
        return ['main', 'sidebar'];
    }
    public function wildcard(): bool
    {
        return true;
    }
}
