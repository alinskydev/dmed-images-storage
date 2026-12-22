<?php

namespace Modules\Image\Models;

use App\Base\Model;
use App\Observers\UserIdObserver;
use Illuminate\Http\UploadedFile;
use Modules\Image\Observers\ImageObserver;
use Modules\Image\Resources\ImageResource;
use Modules\Image\Services\Image\ImageService;

/**
 * @property int $id
 * @property int $user_id
 * @property string $status
 * @property string $hash
 * @property string $path
 * @property string $original_name
 * @property ?int $size
 * @property int $width
 * @property int $height
 * @property string $created_at
 * @property string $updated_at
 *
 * @property class-string<ImageResource> $resourceClass
 */
class Image extends Model
{
    protected $table = 'image';

    protected $hidden = [
        'path',
    ];

    public string $resourceClass = ImageResource::class;

    public UploadedFile $file;

    public function getService(): ImageService
    {
        return new ImageService($this);
    }

    protected static function booted(): void
    {
        self::observe([
            UserIdObserver::class,
            ImageObserver::class,
        ]);
    }
}
