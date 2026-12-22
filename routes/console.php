<?php

use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Artisan;

if (App::environment() !== 'local') {
    $callback = function () {
        $this->error('Not allowed with non-local ENV. Never launch this command on staging or even on production server.');
    };

    Artisan::command('db:seed', $callback);
    Artisan::command('db:wipe', $callback);

    Artisan::command('migrate', $callback);
    Artisan::command('migrate:fresh', $callback);
    Artisan::command('migrate:refresh', $callback);
    Artisan::command('migrate:reset', $callback);
    Artisan::command('migrate:rollback', $callback);

    Artisan::command('app:migrate', $callback);
    Artisan::command('app:test', $callback);
}
