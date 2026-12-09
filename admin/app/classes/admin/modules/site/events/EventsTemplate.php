<?php

declare(strict_types=1);

namespace admin\modules\site\events;

use webadmin\components\html\Field;
use webadmin\components\html\Form;
use webadmin\modules\site\TemplateInterface;

class EventsTemplate implements TemplateInterface
{
    public function __construct(protected EventsService $service)
    {
    }
    public function getName(): string
    {
        return 'events';
    }
    public function getForm(array $data = [], array $context = []): Form
    {
        return (new Form())
            ->addField(
                new Field('text', ['name' => 'perpage'], ['label' => 'events.templates.events.perpage'])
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
