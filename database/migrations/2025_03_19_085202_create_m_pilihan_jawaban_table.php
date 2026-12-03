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
        Schema::create('m_pilihan_jawaban', function (Blueprint $table) {
            $table->id('id_m_pilihan_jawaban');
            $table->integer('id_m_pertanyaan');
            $table->integer('id_m_jenis_jawaban');
            $table->string('pilihan_jawaban');
            $table->string('nilai_pilihan_jawaban');
            $table->integer('urutan_tampil');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('m_pilihan_jawaban');
    }
};
