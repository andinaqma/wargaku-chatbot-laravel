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
        Schema::create('m_jenis_lokasi', function (Blueprint $table) {
            $table->id('id_m_jenis_lokasi');
            $table->unsignedBigInteger('id_m_kategori_lokasi');
            $table->string('nama_jenis_lokasi');
            // Slug unik, dipakai untuk filter/lookup (PetaController::lokasi_peta)
            $table->string('id_name')->unique();
            // Class CSS untuk marker di peta (dipakai frontend, boleh kosong dulu)
            $table->string('class_name')->nullable();
            // Ikon/gambar custom marker, opsional
            $table->string('marker')->nullable();
            $table->timestamps();

            $table->foreign('id_m_kategori_lokasi')
                ->references('id_m_kategori_lokasi')->on('m_kategori_lokasi')
                ->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('m_jenis_lokasi');
    }
};
