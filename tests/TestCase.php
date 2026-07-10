<?php

namespace FaisalKc\LaravelCdn\Tests;

use FaisalKc\LaravelCdn\CdnServiceProvider;
use Orchestra\Testbench\TestCase as Orchestra;

class TestCase extends Orchestra
{
    protected function getPackageProviders($app): array
    {
        return [CdnServiceProvider::class];
    }

    protected function defineEnvironment($app): void
    {
        $app['config']->set('cdn.app_folder', 'test-app');
        $app['config']->set('cdn.base_url', 'https://cdn.faisalkc.com/storage/cdn');

        // Swap the sftp-backed disk for a local one so tests don't need a live server.
        $diskConfig = [
            'driver' => 'local',
            'root' => sys_get_temp_dir().'/cdn-laravel-tests',
        ];

        $app['config']->set('cdn.disk', $diskConfig);

        // Registered only so tests can assert against it via Storage::disk('cdn').
        $app['config']->set('filesystems.disks.cdn', $diskConfig);
    }
}
