<?php

namespace Modules\Image\Services\Image;

use App\Base\ModelService;
use App\Helpers\Database\DatabaseTransactionHelper;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Intervention\Image\Encoders\WebpEncoder;
use Intervention\Image\ImageManager;
use Modules\Image\Enums\ImageStatusEnum;
use Modules\Image\Exceptions\ImageException;
use Modules\Image\Models\Image;

/**
 * @property Image $model
 */
class ImageService extends ModelService
{
    public function storeSource(): void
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

        $dimensions = @getimagesize($file->getRealPath());

        if (!$dimensions) {
            throw new ImageException(ImageException::UNREADABLE);
        }

        $date = date('Y/m/d');
        $path = "images/{$this->model->user_id}/$date/$hash.webp";
        $sourcePath = $this->sourcePath($path);

        $this->model->status = ImageStatusEnum::PENDING->value;
        $this->model->hash = $hash;
        $this->model->path = $path;
        $this->model->original_name = Str::limit($file->getClientOriginalName(), 255, '');
        $this->model->width = $dimensions[0];
        $this->model->height = $dimensions[1];

        Storage::put($sourcePath, file_get_contents($file->getRealPath()));
        DB::afterRollBack(fn() => Storage::delete($sourcePath));
    }

    public function compress(): void
    {
        $this->model->safelyDBProcess(function () {
            $this->lock($this->model->hash);

            $sourcePath = $this->sourcePath($this->model->path);
            $image = app(ImageManager::class)->decodePath(Storage::path($sourcePath));
            $content = (string)$image->encode(new WebpEncoder(quality: 90));

            Storage::put($this->model->path, $content);
            Storage::delete($sourcePath);

            $this->model->updateQuietly([
                'status' => ImageStatusEnum::READY->value,
                'size' => strlen($content),
            ]);
        });
    }

    public function markFailed(): void
    {
        Storage::delete($this->sourcePath($this->model->path));
        $this->model->updateQuietly(['status' => ImageStatusEnum::FAILED->value]);
    }

    public function deleteFiles(): void
    {
        $path = $this->model->path;
        $sourcePath = $this->sourcePath($path);

        DB::afterCommit(fn() => Storage::delete([$path, $sourcePath]));
        $this->lock($this->model->hash);
    }

    private function sourcePath(string $path): string
    {
        return "$path.source";
    }

    private function lock(string $hash): void
    {
        DatabaseTransactionHelper::lock("image:{$this->model->user_id}:$hash");
    }
}
