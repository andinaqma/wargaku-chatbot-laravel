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
        Schema::table('m_kategori_lokasi', function (Blueprint $table) {
            // Label singkat untuk tab ikon, mis. "Umum", "Transport" (nama_kategori_lokasi tetap dipakai di tempat lain)
            $table->string('label_pendek')->nullable()->after('nama_kategori_lokasi');
        });

        Schema::table('t_lokasi', function (Blueprint $table) {
            $table->string('alamat')->nullable()->after('nama_lokasi');
            $table->text('deskripsi')->nullable()->after('alamat');
            // Teks bebas, mis. "24 Jam" atau "08.00 - 16.00 WIB"
            $table->string('jam_operasional')->nullable()->after('deskripsi');
            $table->string('gambar')->nullable()->after('jam_operasional');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('m_kategori_lokasi', function (Blueprint $table) {
            $table->dropColumn('label_pendek');
        });

        Schema::table('t_lokasi', function (Blueprint $table) {
            $table->dropColumn(['alamat', 'deskripsi', 'jam_operasional', 'gambar']);
        });
    }
};
