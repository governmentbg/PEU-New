#!/usr/bin/env php
<?php

declare(strict_types=1);

use site\App;
use site\Jobs;

set_time_limit(0);

if (php_sapi_name() !== 'cli') {
    echo 'Command line usage only!';
    exit(1);
}

$env = $argv[1] ?? null;

if (!$env) {
    echo 'Invalid env';
    exit(1);
}

$_SERVER['SERVER_NAME'] = $argv[1] . '.egov.bg';

require_once __DIR__ . '/../vendor/autoload.php';

$jobs = App::init()->di()->instance(Jobs::class);

try {
    switch ($argv[2] ?? '') {
        case 'setup':
            $jobs->setup();
            break;
        case 'permissions':
            $jobs->permissions();
            break;
        case 'cache:clean':
            $jobs->cacheClean();
            break;
        case 'cache:env':
            $jobs->cacheEnv($argv[1]);
            break;
        case 'cache:langs':
            $jobs->cacheLangs();
            break;
        case 'cache:schema':
            $jobs->cacheSchema();
            break;
        case 'tmp:clean':
            $jobs->tmpClean();
            break;
        case 'migrations:up':
            $jobs->migrationsUp();
            break;
        case 'migrations:test':
            $jobs->migrationsTest();
            break;
        case 'migrations:reset':
            $jobs->migrationsReset();
            break;
        case 'version:create':
            $jobs->versionCreate($argv[3] ?? '', $argv[4] ?? null);
            break;
        case 'version:deploy':
            $jobs->versionDeploy($argv[3] ?? '');
            break;
        case 'version:revert':
            $jobs->versionRevert();
            break;
        case 'index':
            $jobs->index($argv[3] ?? null);
            break;
        case 'schema':
            $jobs->schema();
            break;
        default:
            throw new RuntimeException('Invalid command');
    }
    exit(0);
} catch (RuntimeException $e) {
    echo $e->getMessage() . "\r\n";
    exit(1);
}
