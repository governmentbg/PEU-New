<?php

declare(strict_types=1);

namespace admin\modules\site\pages;

use webadmin\components\html\Field;
use webadmin\components\html\Form;
use webadmin\modules\site\TemplateInterface;

class TaxesTemplate implements TemplateInterface
{
    public function getName(): string
    {
        return 'taxes';
    }
    public function getForm(array $data = [], array $context = []): Form
    {
        return (new Form())
            ->addField(
                new Field(
                    'text',
                    [ 'name'    => 'subtitle' ],
                    [ 'label'   => 'pages.template.page_navigation.subtitle' ]
                )
            )
            ->setLayout([
                [ 'subtitle' ],
            ])
            ->populate($data);
    }
    public function getZones(): array
    {
        return [ 'main', 'sidebar' ];
    }
    public function wildcard(): bool
    {
        return false;
    }
}
