<?php

declare(strict_types=1);

namespace admin\modules\site\meetings;

use webadmin\components\html\Field;
use webadmin\components\html\Form;
use webadmin\modules\site\TemplateInterface;

class MeetingsTemplate implements TemplateInterface
{
    public function __construct(protected MeetingsService $service)
    {
    }
    public function getName(): string
    {
        return 'meetings';
    }
    public function getForm(array $data = [], array $context = []): Form
    {
        return (new Form())
            ->addField(
                new Field(
                    'select',
                    [ 'name'    => 'type' ],
                    [ 'label'   => 'meetings.templates.meetings.type', 'values' => $this->service->getTypes() ]
                )
            )
            ->addField(
                new Field(
                    'number',
                    [ 'name'    => 'perpage' ],
                    [ 'label'   => 'meetings.templates.meetings.perpage' ]
                )
            )
            ->setLayout([
                [ 'type', 'perpage' ]
            ])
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
