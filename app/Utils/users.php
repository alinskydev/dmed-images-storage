<?php

use Modules\User\Models\User;

if (!function_exists('user')) {
    function user(): ?User
    {
        return request()->user();
    }
}

if (!function_exists('setUser')) {
    function setUser(User|int|null $user): ?User
    {
        if ($user !== null && !($user instanceof User)) {
            $user = User::query()->findOrFail($user);
        }

        request()->setUserResolver(fn() => $user);

        return $user;
    }
}
