<?php

namespace Http\Common\Auth\Tests;

use Modules\User\Enums\UserTypeEnum;
use Modules\User\Models\User;

class RegisterTest extends _TestCase
{
    public function test_success(): void
    {
        $this->sendRequest(
            method: 'POST',
            path: 'register',
            body: [
                'username' => 'new_client@local.host',
                'password' => 'User_1234',
            ],
            assertStatus: 201,
        );

        $this->assertStringStartsWith('Bearer ', $this->response->json('token'));

        $user = User::query()->where('username', 'new_client@local.host')->firstOrFail();
        $this->assertSame(UserTypeEnum::CLIENT->value, $user->type);
    }

    public function test_error___type_cannot_be_overridden(): void
    {
        $this->sendRequest(
            method: 'POST',
            path: 'register',
            body: [
                'username' => 'fake_admin@local.host',
                'password' => 'User_1234',
                'type' => UserTypeEnum::ADMIN->value,
            ],
            assertStatus: 201,
        );

        $user = User::query()->where('username', 'fake_admin@local.host')->firstOrFail();
        $this->assertSame(UserTypeEnum::CLIENT->value, $user->type);
    }

    public function test_error___username_taken(): void
    {
        $this->sendRequest(
            method: 'POST',
            path: 'register',
            body: [
                'username' => 'client_1@local.host',
                'password' => 'User_1234',
            ],
            assertStatus: 422,
        );
    }

    public function test_error___username_taken_in_other_case(): void
    {
        $this->sendRequest(
            method: 'POST',
            path: 'register',
            body: [
                'username' => 'CLIENT_1@local.host',
                'password' => 'User_1234',
            ],
            assertStatus: 422,
        );

        $this->assertSame(['The username has already been taken.'], $this->response->json('errors.username'));
    }

    public function test_error___username_taken_by_deleted_user(): void
    {
        setUser(2)->safelyDelete();
        setUser(null);

        $this->sendRequest(
            method: 'POST',
            path: 'register',
            body: [
                'username' => 'client_1@local.host',
                'password' => 'User_1234',
            ],
            assertStatus: 422,
        );
    }

    public function test_error___weak_password(): void
    {
        $this->sendRequest(
            method: 'POST',
            path: 'register',
            body: [
                'username' => 'weak@local.host',
                'password' => '12345678',
            ],
            assertStatus: 422,
        );
    }
}
