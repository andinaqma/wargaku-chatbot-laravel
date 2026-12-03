<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('tarik_data', function (Blueprint $table) {
            $table->bigIncrements('id'); // id int8
            $table->string('nama'); // nama varchar
            $table->string('api_tarik'); // api_tarik varchar
            $table->timestamp('jam_tarik')->nullable(); // jam_tarik timestamp
            $table->timestamp('jam_selesai')->nullable(); // jam_selesai timestamp
            $table->string('auth_type'); // auth_type varchar
            $table->string('user_auth'); // user_auth varchar
            $table->string('password_auth'); // password_auth varchar
            $table->text('access_token')->nullable(); // access_token text
            $table->decimal('total_data', 15, 2)->nullable(); // total_data numeric
            $table->string('table'); // table varchar
            $table->string('method'); // method varchar
            $table->string('models'); // models varchar
            $table->string('status'); // status varchar
            $table->string('function_name'); // function_name varchar
            $table->smallInteger('periode')->nullable(); // periode int2
            $table->timestamps(); // created_at & updated_at (timestamp)
            $table->softDeletes(); // deleted_at timestamp
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tarik_data');
    }
};
