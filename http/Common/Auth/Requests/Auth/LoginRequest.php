<?php

namespace Http\Common\Auth\Requests\Auth;

use App\Requests\FormRequest;
use Illuminate\Support\Facades\Auth;

class LoginRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'username' => 'required|string|max:255',
            'password' => 'required|string|max:255',
        ];
    }

    protected function additionalValidation(): void
    {
        $credentials = $this->only('username', 'password');

        if (!Auth::attempt($credentials)) {
            $this->validator->errors()->add('password', __('Invalid username or password'));
        }
    }
}
