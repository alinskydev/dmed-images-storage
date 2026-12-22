<?php

namespace Modules\User\Enums;

use App\Base\EnumTrait;

enum UserTypeEnum: string
{
    use EnumTrait;

    case ADMIN = 'admin';
    case CLIENT = 'client';

    public static function labels(): array
    {
        return [
            self::ADMIN->value => __('Administrator'),
            self::CLIENT->value => __('Client'),
        ];
    }
}
