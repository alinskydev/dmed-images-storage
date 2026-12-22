<?php

namespace Http\Common\Auth\Tests;

class LoginTest extends _TestCase
{
    public function test_as_admin(): void
    {
        $this->sendRequest(
            method: 'POST',
            path: 'login',
            body: [
                'username' => 'admin@local.host',
                'password' => 'User_1234',
            ],
        );

        $this->assertStringStartsWith('Bearer ', $this->response->json('token'));
    }

    public function test_as_client(): void
    {
        $this->sendRequest(
            method: 'POST',
            path: 'login',
            body: [
                'username' => 'client_1@local.host',
                'password' => 'User_1234',
            ],
        );

        $this->assertStringStartsWith('Bearer ', $this->response->json('token'));
    }

    public function test_error___wrong_password(): void
    {
        $this->sendRequest(
            method: 'POST',
            path: 'login',
            body: [
                'username' => 'client_1@local.host',
                'password' => 'Wrong_1234',
            ],
            assertStatus: 422,
        );
    }

    public function test_error___deleted_user(): void
    {
        setUser(2)->safelyDelete();
        setUser(null);

        $this->sendRequest(
            method: 'POST',
            path: 'login',
            body: [
                'username' => 'client_1@local.host',
                'password' => 'User_1234',
            ],
            assertStatus: 422,
        );
    }

    public function test_error___throttle(): void
    {
        $this->sendRequest(
            method: 'POST',
            path: 'login',
            body: [
                'username' => 'client_1@local.host',
                'password' => 'Wrong_1234',
            ],
            assertStatus: 422,
            throttleCount: 5,
        );
    }
}
