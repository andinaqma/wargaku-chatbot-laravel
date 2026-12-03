<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('m_menus', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('parent_id')->nullable();
            $table->integer('order')->default(0);
            $table->string('title');
            $table->string('icon')->nullable();
            $table->string('href')->nullable();
            $table->string('permission')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::table('m_menus', function (Blueprint $table) {
            $table->foreign('parent_id')->references('id')->on('m_menus')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('m_menus');
    }
};