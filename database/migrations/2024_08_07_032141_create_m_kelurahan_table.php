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
        Schema::create('m_kelurahan', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('m_kelurahan_id');
            $table->unsignedBigInteger('m_kecamatan_id');
            $table->unsignedBigInteger('m_kota_kabupaten_id');
            $table->unsignedBigInteger('m_provinsi_id');
            $table->string('nm_kelurahan');
            $table->unsignedBigInteger('kelurahan_medcen_id')->nullable()->default(null);
            $table->string('nm_kelurahan_medcen')->nullable()->default(null);
            $table->timestamps();

            // $table->id();
            // $table->unsignedBigInteger('m_kecamatan_id');
            // $table->foreign('m_kecamatan_id')->references('id')->on('m_kecamatan')->onDelete('cascade');
            // $table->unsignedBigInteger('m_kota_kabupaten_id');
            // $table->foreign('m_kota_kabupaten_id')->references('id')->on('m_kota_kabupaten')->onDelete('cascade');
            // $table->unsignedBigInteger('m_provinsi_id');
            // $table->foreign('m_provinsi_id')->references('m_provinsi_id')->on('m_provinsi')->onDelete('cascade');
            // $table->string('nm_kelurahan');
            // $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('m_kelurahan');
    }
};
