<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('prestasi', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique();
            $table->text('description')->nullable();
            $table->string('thumbnail')->nullable();
            $table->string('event_name')->nullable();       // nama event/kompetisi
            $table->string('level')->nullable();            // Nasional, Provinsi, Internasional
            $table->string('achievement')->nullable();      // Juara 1, Finalis, dll
            $table->string('organizer')->nullable();        // penyelenggara
            $table->string('participant_name')->nullable(); // nama peserta/tim
            $table->year('year')->nullable();
            $table->date('event_date')->nullable();
            $table->boolean('is_active')->default(true);
            $table->boolean('is_featured')->default(false);
            $table->integer('sort_order')->default(0);
            $table->unsignedBigInteger('portal_id')->nullable()->unique();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('prestasi');
    }
};
