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
        Schema::create('t_kuesioner', function (Blueprint $table) {
            $table->id('id_t_kuesioner');
            $table->integer('id_m_pertanyaan');
            $table->integer('id_m_pilihan_jawaban');
            $table->bigInteger('nik_warga');
            $table->string('pilihan_jawaban');
            $table->timestamp('tanggal_survei');
            $table->integer('created_by');
            $table->integer('updated_by')->nullable();
            $table->integer('deleted_by')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('t_kuesioner');
    }
};
