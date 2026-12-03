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
        Schema::create('category_events', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('id_category_event')->unique(); // ID kategori event
            $table->uuid('uuid_category_event')->unique(); // UUID kategori event
            $table->string('nama_category_event', 255); // Nama kategori event
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('category_events');
    }
};
