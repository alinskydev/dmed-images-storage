<?php

namespace App\Observers;

use App\Base\Model;

class UserIdObserver
{
    public function creating(Model $model): void
    {
        $model->user_id ??= user()?->id;
    }
}
