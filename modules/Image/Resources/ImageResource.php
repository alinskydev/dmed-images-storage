<?php

namespace Modules\Image\Resources;

use App\Base\Resource;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\URL;

class ImageResource extends Resource
{
    private const URL_WINDOW = 900;

    public function toArray($request): array
    {
        $expiration = Carbon::createFromTimestamp((intdiv(time(), self::URL_WINDOW) + 2) * self::URL_WINDOW);

        $path = URL::temporarySignedRoute(
            name: 'common.image.image.file',
            expiration: $expiration,
            parameters: ['model' => $this->id],
            absolute: false,
        );

        return array_replace_recursive(parent::toArray($request), [
            'url' => url($path),
        ]);
    }
}
