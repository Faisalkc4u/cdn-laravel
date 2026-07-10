<?php

namespace FaisalKc\LaravelCdn;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class Cdn
{
    public function upload(UploadedFile|string $file, ?string $folder = null): array
    {
        $extension = $file instanceof UploadedFile
            ? ($file->getClientOriginalExtension() ?: $file->extension())
            : pathinfo($file, PATHINFO_EXTENSION);

        $filename = Str::random(40).($extension ? ".{$extension}" : '');

        $path = trim($folder ?? (string) config('cdn.app_folder'), '/')."/{$filename}";

        $stream = $file instanceof UploadedFile
            ? fopen($file->getRealPath(), 'r')
            : fopen($file, 'r');

        $this->disk()->put($path, $stream, 'private');

        if (is_resource($stream)) {
            fclose($stream);
        }

        return [
            'path' => $path,
            'url' => $this->url($path),
        ];
    }

    public function delete(string $pathOrUrl): bool
    {
        return $this->disk()->delete($this->normalizePath($pathOrUrl));
    }

    public function url(string $path): string
    {
        return rtrim((string) config('cdn.base_url'), '/').'/'.ltrim($path, '/');
    }

    protected function normalizePath(string $pathOrUrl): string
    {
        $baseUrl = rtrim((string) config('cdn.base_url'), '/').'/';

        return Str::startsWith($pathOrUrl, $baseUrl)
            ? Str::after($pathOrUrl, $baseUrl)
            : ltrim($pathOrUrl, '/');
    }

    protected function disk()
    {
        return Storage::build((array) config('cdn.disk'));
    }
}
