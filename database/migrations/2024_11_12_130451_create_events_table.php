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
        Schema::create('events', function (Blueprint $table) {
            $table->uuid('id')->primary(); // id
            $table->string('organizer'); // organizer
            $table->string('address'); // address
            $table->decimal('latitude', 10, 7); // latitude
            $table->decimal('longitude', 10, 7); // longitude
            $table->dateTime('start_date'); // startDate
            $table->dateTime('end_date'); // endDate
            $table->string('name_indonesia'); // nameIndonesia
            $table->string('name_inggris')->nullable(); // nameInggris
            $table->text('description_indonesia'); // descriptionIndonesia
            $table->text('description_inggris')->nullable(); // desctiptionInggris (corrected spelling)
            $table->string('event_thumbnail')->nullable(); // eventThumbnail
            $table->json('id_kategori_event')->nullable(); // idKategoriEvent
            $table->string('link_detail_event')->nullable(); // linkDetailEvent
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('events');
    }
};
