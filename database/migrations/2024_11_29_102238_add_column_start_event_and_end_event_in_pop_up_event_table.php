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
        Schema::table('pop_up_event', function (Blueprint $table) {
            $table->timestamp('start_event')->nullable();
            $table->timestamp('end_event')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('pop_up_event', function (Blueprint $table) {
            $table->dropColumn('start_event');
            $table->dropColumn('end_event');
        });
    }
};
