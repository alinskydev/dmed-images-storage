<?php

namespace Modules\Image\Exceptions;

use App\Exceptions\BusinessException;

class ImageException extends BusinessException
{
    public const ALREADY_UPLOADED = 'already_uploaded';
    public const UNREADABLE = 'unreadable';

    protected function messages(): array
    {
        return [
            self::ALREADY_UPLOADED => 'This image has already been uploaded (ID :id)',
            self::UNREADABLE => 'Unable to read the image',
        ];
    }
}
