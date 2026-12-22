<?php

namespace Http\Client\Image\Tests\Image;

use App\Testing\Feature\Helpers\FormHelper;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Modules\Image\Models\Image;

class CreateTest extends _TestCase
{
    public function test_success___png(): void
    {
        $this->sendRequest(
            method: 'POST',
            body: [
                'file' => FormHelper::files(name: 'image.png', mime: 'image/png'),
            ],
        );

        $this->deleteCreatedFile();
    }

    public function test_success___jpeg(): void
    {
        $this->sendRequest(
            method: 'POST',
            body: [
                'file' => FormHelper::files(),
            ],
        );

        $this->deleteCreatedFile();
    }

    public function test_error___wrong_type(): void
    {
        $this->sendRequest(
            method: 'POST',
            body: [
                'file' => FormHelper::files(name: 'image.gif', mime: 'image/gif'),
            ],
            assertStatus: 422,
        );
    }

    public function test_error___too_large(): void
    {
        $this->sendRequest(
            method: 'POST',
            body: [
                'file' => FormHelper::files()->size(1024 * 5 + 1),
            ],
            assertStatus: 422,
        );
    }

    public function test_error___too_many_pixels(): void
    {
        $this->sendRequest(
            method: 'POST',
            body: [
                'file' => UploadedFile::fake()->image('image.png', 10000, 1),
            ],
            assertStatus: 422,
        );
    }

    public function test_error___throttle(): void
    {
        $this->sendRequest(
            method: 'POST',
            body: [
                'file' => FormHelper::files(name: 'image.gif', mime: 'image/gif'),
            ],
            assertStatus: 422,
            throttleCount: 30,
        );
    }

    private function deleteCreatedFile(): void
    {
        $path = Image::query()->whereKey($this->response->json('id'))->value('path');

        Storage::delete($path);
    }
}
