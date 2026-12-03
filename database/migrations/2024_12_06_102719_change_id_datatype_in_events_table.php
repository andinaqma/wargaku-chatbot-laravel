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
        Schema::table('events', function (Blueprint $table) {
            $table->dropColumn('id'); // Hapus kolom UUID
        });

        Schema::table('events', function (Blueprint $table) {
            $table->id('id')->after('organizer'); // Tambahkan kolom BIGINT sebagai primary key
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('events', function (Blueprint $table) {
            // $table->uuid('id')->change();
            $table->dropColumn('id');
        });
    }
};
