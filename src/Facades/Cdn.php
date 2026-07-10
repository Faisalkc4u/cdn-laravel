<?php

namespace FaisalKc\LaravelCdn\Facades;

use Illuminate\Support\Facades\Facade;

/**
 * @method static array upload(\Illuminate\Http\UploadedFile|string $file, ?string $folder = null)
 * @method static bool delete(string $pathOrUrl)
 * @method static string url(string $path)
 *
 * @see \FaisalKc\LaravelCdn\Cdn
 */
class Cdn extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return \FaisalKc\LaravelCdn\Cdn::class;
    }
}
