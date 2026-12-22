<?php

namespace Modules\Image\Tests\Services\Image;

use App\Testing\Feature\Helpers\FormHelper;

class DeleteTest extends _TestCase
{
    public function test_success(): void
    {
        $image = $this->createImage(FormHelper::files());

        $this->assertChanges(
            callback: fn() => $image->safelyDelete(),
            expected: [
                'user_2.images_count' => [3, 2],
                'user_2.files_count' => [1, 0],
            ],
        );
    }
}
