<?php

use FaisalKc\LaravelCdn\Cdn;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

it('uploads a file and returns a namespaced path and public url', function () {
    $file = UploadedFile::fake()->create('video.mp4', 10);

    $result = app(Cdn::class)->upload($file);

    expect($result['path'])->toStartWith('test-app/')
        ->and($result['path'])->toEndWith('.mp4')
        ->and($result['url'])->toBe('https://cdn.faisalkc.com/storage/cdn/'.$result['path']);

    Storage::disk('cdn')->assertExists($result['path']);
});

it('uploads into a custom folder when one is given', function () {
    $file = UploadedFile::fake()->create('doc.pdf', 5);

    $result = app(Cdn::class)->upload($file, 'custom-folder');

    expect($result['path'])->toStartWith('custom-folder/');
});

it('deletes a file by path', function () {
    $file = UploadedFile::fake()->create('image.png', 1);
    $result = app(Cdn::class)->upload($file);

    expect(app(Cdn::class)->delete($result['path']))->toBeTrue();

    Storage::disk('cdn')->assertMissing($result['path']);
});

it('deletes a file by its full public url', function () {
    $file = UploadedFile::fake()->create('image.png', 1);
    $result = app(Cdn::class)->upload($file);

    expect(app(Cdn::class)->delete($result['url']))->toBeTrue();

    Storage::disk('cdn')->assertMissing($result['path']);
});

it('builds a public url from a path', function () {
    expect(app(Cdn::class)->url('test-app/foo.txt'))
        ->toBe('https://cdn.faisalkc.com/storage/cdn/test-app/foo.txt');
});
