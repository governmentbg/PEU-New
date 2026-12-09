#!/usr/bin/env php
<?php

declare(strict_types=1);

use admin\App;
use admin\Jobs;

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

require_once __DIR__ . '/../vendor/autoload.php';

/** @var Jobs $jobs */
$jobs = App::init()->di()->instance(Jobs::class);

try {
    switch ($argv[2] ?? '') {
        case 'install':
            $jobs->setup();
            $jobs = App::init()->di()->instance(Jobs::class);
            $jobs->migrationsUp();
            $jobs->search();
            $jobs->permissions();
            $jobs->cacheClean();
            $jobs->cacheLangs();
            $jobs->cacheEnv($argv[1]);
            break;
        case 'setup':
            $jobs->setup();
            break;
        case 'permissions':
            $jobs->permissions();
            break;
        case 'schema':
            $jobs->schema();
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
        case 'cache:public':
            $jobs->cachePublic();
            break;
        case 'cache:schema':
            $jobs->cacheSchema();
            break;
        case 'tmp:clean':
            $jobs->tmpClean();
            break;
        case 'migrations:up':
            $jobs->migrationsUp();
            $jobs->search();
            break;
        case 'migrations:test':
            $jobs->migrationsTest();
            break;
        case 'migrations:reset':
            $jobs->migrationsReset();
            $jobs->search();
            break;
        case 'passwords:encrypt':
            $jobs->passwordsEncrypt();
            break;
        case 'passwords:decrypt':
            $jobs->passwordsDecrypt();
            break;
        case 'frontend:fix':
            $jobs->frontendFix();
            break;
        case 'frontend:svg':
            $jobs->frontendSVG();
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
        case 'mailer':
            $jobs->mailer();
            break;
        case 'search':
            $jobs->search();
            break;
        case 'ekatte':
            $jobs->ekatte();
            break;
        case 'sync:permissions':
            $jobs->permissionsSync();
            break;
        case 'sync:services':
            $jobs->servicesSync();
            break;
        default:
            throw new RuntimeException('Invalid command');
    }
    exit(0);
} catch (RuntimeException $e) {
    echo $e->getMessage() . "\r\n";
    exit(1);
}
