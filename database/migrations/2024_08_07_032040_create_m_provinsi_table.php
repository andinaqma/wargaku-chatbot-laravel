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
        Schema::create('m_provinsi', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('m_provinsi_id');
            $table->string('nm_provinsi');
            $table->timestamps();

            // $table->id('m_provinsi_id'); // Primary key
            // $table->string('nm_provinsi');
            // $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('m_provinsi');
    }
};
