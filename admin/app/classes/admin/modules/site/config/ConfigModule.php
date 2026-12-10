<?php

declare(strict_types=1);

namespace admin\modules\site\config;

use webadmin\modules\common\crud\CRUDController;
use vakata\di\DIContainer;
use webadmin\modules\PermissionsModuleInterface;
use webadmin\modules\VisualModule;

class ConfigModule extends VisualModule implements PermissionsModuleInterface
{
    public const string NAME = 'config';

    public function __construct(DIContainer $container, string $slug = '')
    {
        parent::__construct(
            $container,
            self::NAME,
            $slug,
            'cogs',
            'teal',
            'cms',
            ConfigController::class
        );
    }
    public function permissions(): array
    {
        return [ $this->getName() . '/master' ];
    }
}
