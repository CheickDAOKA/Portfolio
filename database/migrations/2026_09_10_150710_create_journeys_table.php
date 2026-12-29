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
        Schema::create('journeys', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('period'); // ex: 'En cours (2026)', '2025'
            $table->string('organization')->nullable(); // ex: 'FORCE-N / 10000 Codeurs'
            $table->text('description');
            $table->string('color')->default('blue'); // blue, indigo, teal, gray, etc.
            $table->string('icon')->default('briefcase'); // briefcase, bolt, academic
            $table->integer('sort_order')->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('journeys');
    }
};
