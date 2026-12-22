<?php

namespace Modules\User\Services\User;

use App\Base\ModelService;
use Modules\User\Models\User;

/**
 * @property User $model
 */
class UserService extends ModelService
{
    public function createNewAccessToken(string $name = 'default'): void
    {
        $token = $this->model
            ->createToken(
                name: $name,
                expiresAt: now()->addDays(3),
            )
            ->plainTextToken;

        $this->model->newAccessToken = "Bearer $token";
    }
}
