<?php

namespace App\Helpers\Controller;

use Symfony\Component\HttpFoundation\StreamedResponse;
use Symfony\Component\HttpKernel\Exception\HttpException;

class ControllerStreamHelper
{
    public static function download(
        string $name,
        ?string $path = null,
        ?string $content = null,
        bool $shouldBeDeleted = false,
        array $headers = [],
    ): StreamedResponse {
        if ($content === null && $path === null) {
            throw new \InvalidArgumentException('Either $path or $content must be passed');
        }

        if ($path !== null && !is_file($path)) {
            throw new HttpException(404, __('File not found'));
        }

        return response()->streamDownload(
            callback: function () use ($content, $path, $shouldBeDeleted) {
                $path === null ? print($content) : readfile($path);

                if ($shouldBeDeleted && $path !== null) {
                    unlink($path);
                }
            },
            name: $name,
            headers: $headers,
        );
    }
}
