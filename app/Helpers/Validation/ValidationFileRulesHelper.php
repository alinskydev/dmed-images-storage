<?php

namespace App\Helpers\Validation;

class ValidationFileRulesHelper
{
    public static function image(): array
    {
        return static::generate(
            mimes: ['jpg', 'png'],
            max: 1024 * 5,
            additional: [
                'dimensions:max_width=4096,max_height=4096',
            ],
        );
    }

    protected static function generate(array $mimes, int $max, array $additional = []): array
    {
        return [
            'file',
            'mimes:' . implode(',', $mimes),
            "max:$max",
            ...$additional,
        ];
    }
}
