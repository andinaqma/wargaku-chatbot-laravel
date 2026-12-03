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
        Schema::create('m_kategori_lokasi', function (Blueprint $table) {
            $table->id('id_m_kategori_lokasi');
            $table->string('nama_kategori_lokasi');
            // Class ikon Font Awesome, mis. "fas fa-wifi"
            $table->string('favicon')->nullable();
            // Class warna Bootstrap untuk ikon, mis. "text-primary"
            $table->string('kode_warna_kategori_lokasi')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('m_kategori_lokasi');
    }
};
