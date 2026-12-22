<?php

namespace Modules\Image\Tests\Services\Image;

use App\Testing\Domain\DomainTestCase;
use Illuminate\Http\Testing\File;
use Illuminate\Support\Facades\Storage;
use Modules\Image\Models\Image;

class _TestCase extends DomainTestCase
{
    public int $userId = 2;

    protected function getValues(): array
    {
        return [
            'user_2.images_count' => Image::query()->where('user_id', 2)->count(),
            'user_2.files_count' => count(Storage::allFiles('images/2')),
        ];
    }

    protected function createImage(File $file): Image
    {
        $image = new Image();
        $image->file = $file;
        $image->safelySave();

        return $image;
    }
}
