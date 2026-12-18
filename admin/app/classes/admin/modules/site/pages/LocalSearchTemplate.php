<?php

declare(strict_types=1);

namespace admin\modules\site\pages;

use webadmin\components\html\Form;
use webadmin\modules\site\TemplateInterface;

class LocalSearchTemplate implements TemplateInterface
{
    public function getName(): string
    {
        return 'local_search';
    }
    public function getForm(array $data = [], array $context = []): Form
    {
        return new Form();
    }
    public function getZones(): array
    {
        return [];
    }
    public function wildcard(): bool
    {
        return false;
    }
}
