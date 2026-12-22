<?php

namespace Modules\Image\Services\Image;

use App\Base\ModelService;
use App\Helpers\Database\DatabaseTransactionHelper;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Intervention\Image\Encoders\WebpEncoder;
use Intervention\Image\Exceptions\DecoderException;
use Intervention\Image\ImageManager;
use Modules\Image\Exceptions\ImageException;
use Modules\Image\Models\Image;

/**
 * @property Image $model
 */
class ImageService extends ModelService
{
    public function storeFile(): void
    {
        $file = $this->model->file;
        $hash = hash_file('sha256', $file->getRealPath());

        $this->lock($hash);

        $existingId = Image::query()
            ->where('user_id', $this->model->user_id)
            ->where('hash', $hash)
            ->value('id');

        if ($existingId) {
            throw new ImageException(ImageException::ALREADY_UPLOADED, ['id' => $existingId]);
        }

        try {
            $image = app(ImageManager::class)->decodePath($file->getRealPath());
        } catch (DecoderException) {
            throw new ImageException(ImageException::UNREADABLE);
        }

        $content = (string)$image->encode(new WebpEncoder(quality: 90));
        $path = "images/{$this->model->user_id}/$hash.webp";

        $this->model->hash = $hash;
        $this->model->path = $path;
        $this->model->original_name = Str::limit($file->getClientOriginalName(), 255, '');
        $this->model->size = strlen($content);
        $this->model->width = $image->width();
        $this->model->height = $image->height();

        Storage::put($path, $content);
        DB::afterRollBack(fn() => Storage::delete($path));
    }

    public function deleteFile(): void
    {
        $path = $this->model->path;

        DB::afterCommit(fn() => Storage::delete($path));
        $this->lock($this->model->hash);
    }

    private function lock(string $hash): void
    {
        DatabaseTransactionHelper::lock("image:{$this->model->user_id}:$hash");
    }
}
