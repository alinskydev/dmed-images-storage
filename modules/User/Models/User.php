<?php

namespace Modules\User\Models;

use App\Base\Model;
use App\Base\Model\ModelSoftDeleteTrait;
use Illuminate\Auth\Authenticatable;
use Illuminate\Contracts\Auth\Access\Authorizable as AuthorizableContract;
use Illuminate\Contracts\Auth\Authenticatable as AuthenticatableContract;
use Illuminate\Foundation\Auth\Access\Authorizable;
use Laravel\Sanctum\HasApiTokens;
use Modules\User\Services\User\UserService;

/**
 * @property int $id
 * @property string $type
 * @property string $username
 * @property string $password
 * @property string $created_at
 * @property string $updated_at
 */
class User extends Model implements AuthenticatableContract, AuthorizableContract
{
    use Authenticatable;
    use Authorizable;
    use HasApiTokens;

    use ModelSoftDeleteTrait;

    protected $table = 'user';

    protected $hidden = [
        'password',
    ];

    protected $casts = [
        'password' => 'hashed',
    ];

    public string $newAccessToken;

    public function getService(): UserService
    {
        return new UserService($this);
    }
}
