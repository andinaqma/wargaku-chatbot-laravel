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
        Schema::create('event_ikp', function (Blueprint $table) {
            $table->id(); // id
            $table->string('organizer')->nullable(); // organizer
            $table->string('address')->nullable(); // address
            $table->decimal('latitude', 10, 7)->nullable(); // latitude
            $table->decimal('longitude', 10, 7)->nullable(); // longitude
            $table->timestamp('start_date')->nullable(); // startDate
            $table->timestamp('end_date')->nullable(); // endDate
            $table->string('name_indonesia')->nullable(); // nameIndonesia
            $table->string('name_inggris')->nullable(); // nameInggris
            $table->text('description_indonesia')->nullable(); // descriptionIndonesia
            $table->text('description_inggris')->nullable(); // desctiptionInggris (corrected spelling)
            $table->string('event_thumbnail')->nullable(); // eventThumbnail
            $table->json('id_kategori_event')->nullable(); // idKategoriEvent
            $table->string('link_detail_event')->nullable(); // linkDetailEvent
            $table->string('color')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('event_ikp');
    }
};
