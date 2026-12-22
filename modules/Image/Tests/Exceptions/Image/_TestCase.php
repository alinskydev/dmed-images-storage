<?php

namespace Modules\Image\Tests\Exceptions\Image;

use App\Testing\Domain\DomainTestCase;
use Illuminate\Http\Testing\File;
use Illuminate\Support\Facades\Storage;
use Modules\Image\Enums\ImageStatusEnum;
use Modules\Image\Models\Image;

class _TestCase extends DomainTestCase
{
    public int $userId = 2;

    private array $createdImages = [];

    protected function tearDown(): void
    {
        foreach ($this->createdImages as $image) {
            if ($image->path) {
                Storage::delete($image->path);
            }
        }

        parent::tearDown();
    }

    protected function getValues(): array
    {
        return [
            'user_2.images_count' => Image::query()->where('user_id', 2)->count(),
            'user_2.ready_images_count' => Image::query()->where('user_id', 2)->where('status', ImageStatusEnum::READY->value)->count(),
            'user_2.files_count' => count(Storage::allFiles('images/2')),
        ];
    }

    protected function createImage(File $file): Image
    {
        $image = new Image();
        $image->file = $file;

        $this->createdImages[] = $image;
        $image->safelySave();

        return $image;
    }
}
