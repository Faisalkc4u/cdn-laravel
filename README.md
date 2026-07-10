# laravel-cdn

Upload files from any internal Laravel app to a shared CDN server over
SFTP, authenticated with an SSH key (no passwords). Returns a public URL
like:

```
https://cdn.faisalkc.com/storage/cdn/{app-folder}/NcobwrZRJUVUB76DgjJISC4Ux6vm5jfV2mBfBuxg.mp4
```

There is no database — the remote filesystem is the only source of truth.
If you need to delete a file later, hang on to the `path` (or `url`)
returned from `upload()`.

## Install (in a consuming app)

This is an internal package, not published to Packagist. Point Composer at
this repo via a VCS repository, then require it — verified end-to-end
against this exact snippet:

```jsonc
// composer.json of the consuming app
"repositories": [
    { "type": "vcs", "url": "https://github.com/Faisalkc4u/cdn-laravel" }
]
```

```bash
composer require faisalkc/laravel-cdn:^1.0
php artisan vendor:publish --tag=cdn-config
```

(The `.git` suffix on the repo URL is optional — either form works.)

## Configure

1. Place the app's SSH **private** key somewhere outside version control,
   e.g. `storage/app/keys/cdn_id_rsa`, and `chmod 600` it.
2. Set these in `.env`:

```
CDN_SFTP_HOST=cdn.faisalkc.com
CDN_SFTP_PORT=22
CDN_SFTP_USERNAME=your-sftp-user
CDN_SFTP_PRIVATE_KEY=/absolute/path/to/storage/app/keys/cdn_id_rsa
CDN_SFTP_PASSPHRASE=
CDN_SFTP_ROOT=/path/on/remote/server/storage/cdn
CDN_APP_FOLDER=your-app-name
CDN_BASE_URL=https://cdn.faisalkc.com/storage/cdn
```

`CDN_APP_FOLDER` namespaces this app's uploads under
`{CDN_SFTP_ROOT}/{CDN_APP_FOLDER}/...`, matching the public URL
`{CDN_BASE_URL}/{CDN_APP_FOLDER}/...`.

Uploads are written with `private` visibility, so files and any
auto-created subfolders land at `0700` (configurable via the `permissions`
map in `config/cdn.php`) — this is deterministic regardless of the remote
server's umask. Note: `0700` is only readable by the owning SFTP user, so
the web server serving `CDN_BASE_URL` must run as that same user or the
public URL will 404.

3. Verify connectivity:

```bash
php artisan cdn:test-connection
```

## Usage

```php
use FaisalKc\LaravelCdn\Facades\Cdn;

// Upload
$result = Cdn::upload($request->file('video'));
// $result = ['path' => 'your-app-name/xxxx.mp4', 'url' => 'https://cdn.faisalkc.com/storage/cdn/your-app-name/xxxx.mp4']

// Upload into a specific subfolder instead of the default app folder
Cdn::upload($request->file('video'), 'invoices');

// Delete (accepts either the stored path or the full url)
Cdn::delete($result['path']);

// Build a url from a stored path
Cdn::url('your-app-name/xxxx.mp4');
```

## Testing

```bash
composer install
vendor/bin/pest
```

Tests run against a local Flysystem disk (swapped in for the `sftp` driver
in `tests/TestCase.php`), so no live server is needed to run the suite.
