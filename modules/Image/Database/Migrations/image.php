<?php

use App\Helpers\Database\DatabaseMigrationPartitionHelper;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Modules\Image\Enums\ImageStatusEnum;

return new class() extends Migration
{
    public function up()
    {
        DatabaseMigrationPartitionHelper::createTableWithPartitionsByHash(
            table: 'image',
            fields: 'user_id',
            tableCallback: function ($table) {
                Schema::create($table, function (Blueprint $table) {
                    $table->id();
                    $table->bigInteger('user_id')->index();
                    $table->enum('status', ImageStatusEnum::values());
                    $table->string('hash', 64);
                    $table->string('path');
                    $table->string('original_name');
                    $table->integer('size')->nullable();
                    $table->integer('width');
                    $table->integer('height');
                    $table->timestamp('created_at')->index();
                    $table->timestamp('updated_at');

                    $table->unique(['user_id', 'hash']);
                });
            },
            partitionsCount: 16,
        );
    }

    public function down()
    {
        Schema::dropIfExists('image');
    }
};
