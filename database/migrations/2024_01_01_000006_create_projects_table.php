<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('projects', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->nullable()->constrained('categories')->nullOnDelete();
            $table->string('title');
            $table->string('slug')->unique();
            $table->text('description');
            $table->longText('detail')->nullable();
            $table->string('thumbnail')->nullable();
            $table->string('banner_image')->nullable();
            $table->json('gallery_images')->nullable(); // array of image paths
            $table->string('tech_stack')->nullable(); // comma-separated technologies
            $table->json('team_members')->nullable(); // array of team member names/roles
            $table->string('project_url')->nullable();
            $table->string('github_url')->nullable();
            $table->string('demo_url')->nullable();
            $table->string('client')->nullable();
            $table->date('start_date')->nullable();
            $table->date('end_date')->nullable();
            $table->enum('status', ['development', 'completed', 'archived'])->default('completed');
            $table->enum('type', ['academic', 'competition', 'social', 'internal', 'commercial'])->default('academic');
            $table->boolean('is_featured')->default(false);
            $table->boolean('is_active')->default(true);
            $table->integer('views')->default(0);
            $table->integer('order')->default(0);

            // Awards/Recognition
            $table->string('award')->nullable();
            $table->string('award_level')->nullable();

            // SEO
            $table->string('meta_title')->nullable();
            $table->text('meta_description')->nullable();
            $table->string('og_image')->nullable();

            // Portal Integration
            $table->unsignedBigInteger('portal_id')->nullable();

            $table->timestamps();
            $table->softDeletes();

            $table->index(['status', 'is_featured', 'is_active']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('projects');
    }
};
