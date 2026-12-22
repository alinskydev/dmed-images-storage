<?php

namespace Http\Common\Auth\Controllers;

use App\Controllers\Controller;
use Http\Common\Auth\Requests\Auth\LoginRequest;
use Http\Common\Auth\Requests\Auth\RegisterRequest;
use Illuminate\Http\JsonResponse;
use Modules\User\Models\User;

class AuthController extends Controller
{
    public function register(RegisterRequest $request): JsonResponse
    {
        $user = new User();
        $user->safelySave($request->validatedData);
        $user->getService()->createNewAccessToken();

        return $this->successResponseWithAccessToken($user, 201);
    }

    public function login(LoginRequest $request): JsonResponse
    {
        user()->getService()->createNewAccessToken();
        return $this->successResponseWithAccessToken(user());
    }

    public function logout(): JsonResponse
    {
        user()->currentAccessToken()->delete();
        return $this->successResponse();
    }
}
