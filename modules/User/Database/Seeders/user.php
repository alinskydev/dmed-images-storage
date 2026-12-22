<?php

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Modules\User\Enums\UserTypeEnum;

return new class() extends Seeder
{
    public function run()
    {
        DB::table('user')->insert([
            [
                'type' => UserTypeEnum::ADMIN->value,
                'username' => 'admin@local.host',
                'password' => Hash::make('User_1234'),
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
            [
                'type' => UserTypeEnum::CLIENT->value,
                'username' => 'client_1@local.host',
                'password' => Hash::make('User_1234'),
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
            [
                'type' => UserTypeEnum::CLIENT->value,
                'username' => 'client_2@local.host',
                'password' => Hash::make('User_1234'),
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
        ]);
    }
};
