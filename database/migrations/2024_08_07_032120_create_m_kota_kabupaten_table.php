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
        Schema::create('m_kota_kabupaten', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('m_kota_kabupaten_id');
            $table->unsignedBigInteger('m_provinsi_id');
            $table->string('nm_kota_kabupaten');
            $table->timestamps();

            // $table->id();
            // $table->unsignedBigInteger('m_provinsi_id');
            // $table->foreign('m_provinsi_id')->references('m_provinsi_id')->on('m_provinsi')->onDelete('cascade');
            // $table->string('nm_kota_kabupaten');
            // $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('m_kota_kabupaten');
    }
};
