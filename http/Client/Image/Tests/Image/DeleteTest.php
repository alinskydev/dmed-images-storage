<?php

namespace Http\Client\Image\Tests\Image;

use App\Testing\Feature\Helpers\FormHelper;
use Modules\Image\Models\Image;

class DeleteTest extends _TestCase
{
    public function test_success(): void
    {
        $image = new Image();
        $image->file = FormHelper::files();
        $image->safelySave();

        $this->sendRequest(
            method: 'DELETE',
            path: (string)$image->id,
        );
    }

    public function test_error___other_user(): void
    {
        $this->sendRequest(
            method: 'DELETE',
            path: '3',
            assertStatus: 404,
        );
    }
}
