<?php

namespace Http\Client\Image\Tests\Image;

class ShowTest extends _TestCase
{
    public function test_success(): void
    {
        $this->sendRequest(
            path: '1',
        );
    }

    public function test_error___other_user(): void
    {
        $this->sendRequest(
            path: '3',
            assertStatus: 404,
        );
    }
}
