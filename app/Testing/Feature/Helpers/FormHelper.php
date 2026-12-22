<?php

namespace App\Testing\Feature\Helpers;

use Illuminate\Http\Testing\File;
use Illuminate\Http\UploadedFile;

class FormHelper
{
    public static function files(
        string $name = 'image.jpg',
        string $mime = 'image/jpeg',
        int $size = 100,
        int $count = 1,
    ): File|array {
        $fileClosure = match ($mime) {
            'image/jpeg' => fn() => UploadedFile::fake()->image($name, 100, 100),
            'image/png' => fn() => UploadedFile::fake()->image($name, 100, 100),
            default => fn() => UploadedFile::fake()->create($name, $size, $mime),
        };

        return match ($count) {
            1 => $fileClosure(),
            default => array_map($fileClosure, range(1, $count)),
        };
    }
}
