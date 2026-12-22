<?php

namespace Http\Client\Image\Tests\Image;

use Modules\Image\Models\Image;

class DownloadTest extends _TestCase
{
    public function test_success(): void
    {
        $this->sendRequest(
            path: '1/download',
        );
    }

    public function test_error___file_missing(): void
    {
        Image::query()->where('id', 1)->update(['path' => 'test_data/images/missing.webp']);

        $this->sendRequest(
            path: '1/download',
            assertStatus: 404,
        );
    }

    public function test_error___other_user(): void
    {
        $this->sendRequest(
            path: '3/download',
            assertStatus: 404,
        );
    }
}
