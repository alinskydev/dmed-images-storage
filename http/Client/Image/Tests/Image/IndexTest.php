<?php

namespace Http\Client\Image\Tests\Image;

class IndexTest extends _TestCase
{
    public function test_success(): void
    {
        $this->sendRequest();
    }

    public function test_error___admin(): void
    {
        $this->authAsUser(1);

        $this->sendRequest(
            assertStatus: 403,
        );
    }
}
