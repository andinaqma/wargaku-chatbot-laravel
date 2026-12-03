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
        Schema::create('t_lokasi', function (Blueprint $table) {
            $table->id('id_t_lokasi');
            $table->unsignedBigInteger('id_m_kategori_lokasi');
            $table->unsignedBigInteger('id_m_jenis_lokasi');
            $table->string('nama_lokasi');
            $table->decimal('latitude', 10, 7);
            $table->decimal('longitude', 10, 7);
            $table->timestamps();

            $table->foreign('id_m_kategori_lokasi')
                ->references('id_m_kategori_lokasi')->on('m_kategori_lokasi')
                ->onDelete('cascade');

            $table->foreign('id_m_jenis_lokasi')
                ->references('id_m_jenis_lokasi')->on('m_jenis_lokasi')
                ->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('t_lokasi');
    }
};
