<?php

namespace Http\Common\Auth\Requests\Auth;

use App\Requests\FormRequest;
use App\Rules\UniqueRule;
use Illuminate\Validation\Rules\Password;
use Modules\User\Enums\UserTypeEnum;
use Modules\User\Models\User;

class RegisterRequest extends FormRequest
{
    protected array $defaults = [
        'type' => UserTypeEnum::CLIENT->value,
    ];

    public function rules(): array
    {
        return [
            'username' => [
                'required',
                'string',
                'email',
                'max:255',
                new UniqueRule(
                    model: new User(),
                    isFieldLocalized: false,
                    shouldShowDetailedErrorMessage: false,
                ),
            ],
            'password' => ['required', 'string', Password::defaults()],
        ];
    }
}
