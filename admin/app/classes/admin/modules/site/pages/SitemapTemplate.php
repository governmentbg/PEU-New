<?php

declare(strict_types=1);

namespace admin\modules\site\pages;

use webadmin\components\html\Form;
use webadmin\modules\site\TemplateInterface;

class SitemapTemplate implements TemplateInterface
{
    public function getName(): string
    {
        return 'sitemap';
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
