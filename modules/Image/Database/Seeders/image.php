<?php

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Modules\Image\Enums\ImageStatusEnum;

return new class() extends Seeder
{
    public function run()
    {
        DB::table('image')->insert([
            [
                'user_id' => 2,
                'status' => ImageStatusEnum::READY->value,
                'hash' => '83d1f4485fd2d4ab1d772d3eb2966a6b544342b5c58b368a9eeef222f22a3e27',
                'path' => 'test_data/images/1.webp',
                'original_name' => '1.png',
                'size' => 3232,
                'width' => 640,
                'height' => 480,
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
            [
                'user_id' => 2,
                'status' => ImageStatusEnum::READY->value,
                'hash' => '21f6c592dffa4f615c9b518d9c7cd34139d10befb73faf3084d8f2c030196ee0',
                'path' => 'test_data/images/2.webp',
                'original_name' => '2.png',
                'size' => 3822,
                'width' => 800,
                'height' => 600,
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
            [
                'user_id' => 3,
                'status' => ImageStatusEnum::READY->value,
                'hash' => '201d712a384b3101d28fbf5f2b9a6d7d525606063fffe4e01fb493df92f3bd27',
                'path' => 'test_data/images/3.webp',
                'original_name' => '3.png',
                'size' => 1562,
                'width' => 320,
                'height' => 240,
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
        ]);
    }
};
