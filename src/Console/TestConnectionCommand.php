<?php

namespace FaisalKc\LaravelCdn\Console;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class TestConnectionCommand extends Command
{
    protected $signature = 'cdn:test-connection';

    protected $description = 'Verify SFTP/SSH-key connectivity to the CDN server';

    public function handle(): int
    {
        $this->info('Host:       '.config('cdn.disk.host'));
        $this->info('Root:       '.config('cdn.disk.root'));
        $this->info('App folder: '.config('cdn.app_folder'));

        $path = trim((string) config('cdn.app_folder'), '/').'/.cdn-test-'.Str::random(8).'.txt';

        try {
            $disk = Storage::build((array) config('cdn.disk'));

            $disk->put($path, 'cdn connection test');

            if (! $disk->exists($path)) {
                $this->error('Wrote file but could not confirm it exists remotely.');

                return self::FAILURE;
            }

            $disk->delete($path);

            $this->info('Success: wrote, verified, and deleted a test file at '.$path);

            return self::SUCCESS;
        } catch (\Throwable $e) {
            $this->error('Connection failed: '.$e->getMessage());

            return self::FAILURE;
        }
    }
}
