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
        Schema::create('applications', function (Blueprint $table) {
        $table->id();

        $table->foreignId('application_categories_id')
            ->constrained('application_categories')
            ->onDelete('cascade')
            ->onUpdate('cascade');

        $table->string('oauth_clients_id')->nullable();

        $table->string('name');
        $table->string('slug')->unique();
        $table->string('image')->nullable();
        $table->string('auth_url')->nullable();
        $table->string('auth_method')->nullable();
        $table->string('auth_parameter')->nullable();
        $table->enum('visibility', ['public', 'private'])->default('public');
        $table->enum('status', ['Active', 'Maintenance', 'Inactive'])->default('Active');
        $table->timestamps();
        $table->softDeletes();
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('applications');
    }
};