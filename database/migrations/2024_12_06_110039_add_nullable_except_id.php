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
        // organizer
        // address
        // latitude
        // longitude
        // start_date
        // end_date
        // name_indonesia
        // description_indonesia
        Schema::table('events', function (Blueprint $table) {
            $table->string('organizer')->nullable()->change();
            $table->string('address')->nullable()->change();
            $table->decimal('latitude', 10, 7)->nullable()->change();
            $table->decimal('longitude', 10, 7)->nullable()->change();
            $table->timestamp('start_date')->nullable()->change();
            $table->timestamp('end_date')->nullable()->change();
            $table->string('name_indonesia')->nullable()->change();
            $table->text('description_indonesia')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('events', function (Blueprint $table) {
            $table->string('organizer')->change();
            $table->string('address')->change();
            $table->decimal('latitude', 10, 7)->change();
            $table->decimal('longitude', 10, 7)->change();
            $table->timestamp('start_date')->change();
            $table->timestamp('end_date')->change();
            $table->string('name_indonesia')->change();
            $table->text('description_indonesia')->change();
        });
    }
};
