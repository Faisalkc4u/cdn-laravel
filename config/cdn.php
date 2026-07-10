<?php

use Illuminate\Support\Str;

return [
    /*
    |--------------------------------------------------------------------------
    | SFTP connection (SSH key auth)
    |--------------------------------------------------------------------------
    |
    | privateKey must be an absolute path to the key file on this server's
    | filesystem (e.g. storage_path('app/keys/cdn_id_rsa')). Never commit the
    | key itself — only the path.
    |
    */
    'disk' => [
        'driver' => 'sftp',
        'host' => env('CDN_SFTP_HOST'),
        'port' => (int) env('CDN_SFTP_PORT', 22),
        'username' => env('CDN_SFTP_USERNAME'),
        'privateKey' => env('CDN_SFTP_PRIVATE_KEY'),
        'passphrase' => env('CDN_SFTP_PASSPHRASE'),
        'root' => env('CDN_SFTP_ROOT', '/'),
        'timeout' => (int) env('CDN_SFTP_TIMEOUT', 30),

        // Deterministic modes for uploaded files/dirs, instead of relying on
        // the remote server's umask. Cdn::upload() writes with 'public'
        // visibility, so files land at 0644 and auto-created dirs at 0755.
        'permissions' => [
            'file' => [
                'public' => 0644,
                'private' => 0600,
            ],
            'dir' => [
                'public' => 0755,
                'private' => 0700,
            ],
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Public base URL
    |--------------------------------------------------------------------------
    |
    | The web-facing root that maps to the SFTP root above, e.g.
    | https://cdn.faisalkc.com/storage/cdn
    |
    */
    'base_url' => env('CDN_BASE_URL', 'https://cdn.faisalkc.com/storage/cdn'),

    /*
    |--------------------------------------------------------------------------
    | App folder
    |--------------------------------------------------------------------------
    |
    | Default remote subfolder this app's uploads are namespaced under, e.g.
    | uploads land in {root}/{app_folder}/{random-filename}.{ext}. Override
    | per-call via Cdn::upload($file, $folder).
    |
    */
    'app_folder' => env('CDN_APP_FOLDER', Str::slug(config('app.name', 'app'))),
];
