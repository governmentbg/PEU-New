<?php

declare(strict_types=1);

namespace admin\modules\system\file_link_picker;

use vakata\di\DIContainer;
use webadmin\modules\VisualModule;

class FileLinkPickerModule extends VisualModule
{
    public const string NAME = 'file_link_picker';
    public function __construct(DIContainer $container, string $slug = '')
    {
        parent::__construct(
            $container,
            self::NAME,
            $slug,
            'home',
            'green',
            '',
            namespace\FileLinkPickerController::class
        );
    }
    public function onDashboard(): bool
    {
        return false;
    }
    public function inMenu(): bool
    {
        return false;
    }
}
