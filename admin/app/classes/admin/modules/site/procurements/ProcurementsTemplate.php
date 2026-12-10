<?php

declare(strict_types=1);

namespace admin\modules\site\procurements;

use webadmin\components\html\Field;
use webadmin\components\html\Form;
use webadmin\modules\site\TemplateInterface;

class ProcurementsTemplate implements TemplateInterface
{
    public function __construct()
    {
    }
    public function getName(): string
    {
        return 'procurements';
    }
    public function getForm(array $data = [], array $context = []): Form
    {
        return (new Form())
            ->addField(
                new Field('number', [ 'name' => 'perpage' ], [ 'label' => 'pages.templates.procurements.perpage' ])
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
