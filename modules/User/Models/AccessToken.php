<?php

namespace Modules\User\Models;

use Laravel\Sanctum\PersonalAccessToken;

class AccessToken extends PersonalAccessToken
{
    protected $table = 'user_access_token';
}
