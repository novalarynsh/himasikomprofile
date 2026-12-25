<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('programs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->nullable()->constrained('categories')->nullOnDelete();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('short_name')->nullable();
            $table->text('description');
            $table->longText('detail')->nullable();
            $table->string('thumbnail')->nullable();
            $table->string('division')->nullable(); // Divisi/Departemen penanggungjawab
            $table->string('pic_name')->nullable(); // Person In Charge
            $table->date('start_date')->nullable();
            $table->date('end_date')->nullable();
            $table->enum('status', ['planned', 'ongoing', 'completed', 'cancelled'])->default('planned');
            $table->enum('frequency', ['once', 'weekly', 'monthly', 'quarterly', 'annual'])->default('once');
            $table->string('period')->nullable(); // e.g., "2024/2025"
            $table->integer('participant_count')->nullable();
            $table->boolean('is_featured')->default(false);
            $table->boolean('is_active')->default(true);
            $table->integer('order')->default(0);

            // SEO
            $table->string('meta_title')->nullable();
            $table->text('meta_description')->nullable();

            // Portal Integration
            $table->unsignedBigInteger('portal_id')->nullable();

            $table->timestamps();
            $table->softDeletes();

            $table->index(['status', 'is_active', 'order']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('programs');
    }
};
