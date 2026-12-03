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
        Schema::create('m_pertanyaan', function (Blueprint $table) {
            $table->id('id_m_pertanyaan');
            $table->string('pertanyaan');
            $table->string('ket_pertanyaan')->nullable();
            $table->integer('urutan_tampil');
            $table->boolean('is_required')->nullable();
            $table->boolean('status_nonaktif')->nullable();
            $table->timestamp('tanggal_nonaktif')->nullable();
            $table->string('alasan_nonaktif')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('m_pertanyaan');
    }
};
