<?php

use App\Helpers\Database\DatabaseMigrationIndexHelper;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Modules\User\Enums\UserTypeEnum;

return new class() extends Migration
{
    public function up()
    {
        Schema::create('user', function (Blueprint $table) {
            $table->id();
            $table->enum('type', UserTypeEnum::values());
            $table->string('username');
            $table->string('password');
            $table->timestamp('created_at')->index();
            $table->timestamp('updated_at');
            $table->softDeletes();
        });

        DatabaseMigrationIndexHelper::createLowerIndex(
            table: 'user',
            field: 'username',
            isUnique: true,
        );
    }

    public function down()
    {
        Schema::dropIfExists('user');
    }
};
