<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('galleries', function (Blueprint $table) {
            $table->id();
            $table->foreignId('program_id')->nullable()->constrained('programs')->nullOnDelete();
            $table->string('title');
            $table->text('caption')->nullable();
            $table->string('image_path');
            $table->string('thumbnail_path')->nullable();
            $table->enum('type', ['photo', 'video'])->default('photo');
            $table->string('video_url')->nullable(); // for YouTube/external video
            $table->string('event_name')->nullable();
            $table->date('event_date')->nullable();
            $table->string('photographer')->nullable();
            $table->boolean('is_active')->default(true);
            $table->boolean('is_featured')->default(false);
            $table->integer('order')->default(0);

            // Portal Integration
            $table->unsignedBigInteger('portal_id')->nullable();

            $table->timestamps();
            $table->softDeletes();

            $table->index(['is_active', 'is_featured', 'order']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('galleries');
    }
};
