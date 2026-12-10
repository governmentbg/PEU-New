<?php

declare(strict_types=1);

namespace admin\modules\site\messages;

use webadmin\components\html\Field;
use webadmin\components\html\Form;
use webadmin\modules\site\TemplateInterface;

class MessagesTemplate implements TemplateInterface
{
    public function __construct(protected MessagesService $service)
    {
    }
    public function getName(): string
    {
        return 'videos';
    }
    public function getForm(array $data = [], array $context = []): Form
    {
        return (new Form())
            ->addField(
                new Field('text', ['name' => 'perpage'], ['label' => 'pages.templates.videos.perpage'])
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
