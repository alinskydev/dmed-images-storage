<?php

namespace Modules\Image\Tests\Exceptions\Image;

use App\Testing\Feature\Helpers\FormHelper;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Modules\Image\Exceptions\ImageException;

class CreateTest extends _TestCase
{
    protected function getValues(): array
    {
        $paths = Storage::allFiles('images/2');
        $pathsWithPhp = array_filter($paths, fn($path) => str_contains(Storage::get($path), '<?php'));

        return [
            ...parent::getValues(),
            'user_2.files_with_php_count' => count($pathsWithPhp),
        ];
    }

    public function test_success(): void
    {
        $this->assertChanges(
            callback: fn() => $this->createImage(FormHelper::files()),
            expected: [
                'user_2.images_count' => [2, 3],
                'user_2.ready_images_count' => [2, 3],
                'user_2.files_count' => [0, 1],
            ],
        );
    }

    public function test_success___php_payload_stripped(): void
    {
        ob_start();
        imagepng(imagecreatetruecolor(100, 100));
        $content = ob_get_clean() . '<?php echo 1; ?>';

        $this->assertChanges(
            callback: fn() => $this->createImage(UploadedFile::fake()->createWithContent('image.png', $content)),
            expected: [
                'user_2.images_count' => [2, 3],
                'user_2.ready_images_count' => [2, 3],
                'user_2.files_count' => [0, 1],
            ],
        );
    }

    public function test_error___already_uploaded(): void
    {
        $this->createImage(FormHelper::files());

        $this->assertChanges(
            callback: fn() => $this->createImage(FormHelper::files()),
            error: ImageException::ALREADY_UPLOADED,
        );
    }

    public function test_error___unreadable(): void
    {
        $this->assertChanges(
            callback: fn() => $this->createImage(FormHelper::files(name: 'document.pdf', mime: 'application/pdf')),
            error: ImageException::UNREADABLE,
        );
    }
}
