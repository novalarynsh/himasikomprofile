<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('news', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->nullable()->constrained('categories')->nullOnDelete();
            $table->string('title');
            $table->string('slug')->unique();
            $table->text('excerpt')->nullable();
            $table->longText('content');
            $table->string('thumbnail')->nullable();
            $table->string('banner_image')->nullable();
            $table->string('author_name')->nullable();
            $table->string('author_avatar')->nullable();
            $table->enum('status', ['draft', 'published', 'archived'])->default('draft');
            $table->boolean('is_featured')->default(false);
            $table->boolean('is_pinned')->default(false);
            $table->integer('views')->default(0);
            $table->timestamp('published_at')->nullable();

            // SEO Fields
            $table->string('meta_title')->nullable();
            $table->text('meta_description')->nullable();
            $table->text('meta_keywords')->nullable();
            $table->string('og_image')->nullable();

            // Portal Integration
            $table->unsignedBigInteger('portal_id')->nullable()->comment('ID from portal admin system');
            $table->string('portal_source')->nullable()->comment('Source identifier from portal');

            $table->timestamps();
            $table->softDeletes();

            $table->index(['status', 'is_featured', 'published_at']);
            $table->index(['slug']);
            $table->index(['portal_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('news');
    }
};
