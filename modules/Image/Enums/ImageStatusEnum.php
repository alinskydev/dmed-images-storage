<?php

namespace Modules\Image\Enums;

use App\Base\EnumTrait;

enum ImageStatusEnum: string
{
    use EnumTrait;

    case PENDING = 'pending';
    case READY = 'ready';
    case FAILED = 'failed';

    public static function labels(): array
    {
        return [
            self::PENDING->value => __('Pending'),
            self::READY->value => __('Ready'),
            self::FAILED->value => __('Failed'),
        ];
    }
}
