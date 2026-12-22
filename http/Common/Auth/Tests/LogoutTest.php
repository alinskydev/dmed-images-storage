<?php

namespace Http\Common\Auth\Tests;

use Modules\User\Models\AccessToken;

class LogoutTest extends _TestCase
{
    public function test_success(): void
    {
        $this->authAsUser(2);

        $token = user()->createToken('test')->accessToken;
        user()->withAccessToken($token);

        $this->sendRequest(
            method: 'POST',
            path: 'logout',
        );

        $this->assertNull(AccessToken::query()->find($token->id));
    }

    public function test_error___unauthenticated(): void
    {
        $this->sendRequest(
            method: 'POST',
            path: 'logout',
            assertStatus: 401,
        );
    }
}
