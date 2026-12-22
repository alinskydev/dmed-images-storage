<?php

namespace Http\Common\Image\Tests\Image;

use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\URL;

class FileTest extends _TestCase
{
    public function test_success(): void
    {
        $this->sendRequest(
            path: '1/file',
            query: $this->signedQuery(1),
        );
    }

    public function test_error___without_signature(): void
    {
        $this->sendRequest(
            path: '1/file',
            assertStatus: 403,
        );
    }

    public function test_error___signature_of_other_image(): void
    {
        $this->sendRequest(
            path: '3/file',
            query: $this->signedQuery(1),
            assertStatus: 403,
        );
    }

    public function test_error___expired(): void
    {
        $this->sendRequest(
            path: '1/file',
            query: $this->signedQuery(1, now()->subMinute()),
            assertStatus: 403,
        );
    }

    private function signedQuery(int $id, ?Carbon $expiration = null): array
    {
        $path = URL::temporarySignedRoute(
            name: 'common.image.image.file',
            expiration: $expiration ?? now()->addMinutes(15),
            parameters: ['model' => $id],
            absolute: false,
        );

        parse_str(parse_url($path, PHP_URL_QUERY), $query);

        return $query;
    }
}
