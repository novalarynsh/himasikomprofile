<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('page_views', function (Blueprint $table) {
            $table->id();
            $table->string('page_type'); // news, project, program, page
            $table->unsignedBigInteger('content_id')->nullable();
            $table->string('url');
            $table->string('ip_address')->nullable();
            $table->string('user_agent')->nullable();
            $table->string('referer')->nullable();
            $table->string('country')->nullable();
            $table->string('device')->nullable(); // desktop, tablet, mobile
            $table->date('visited_date');
            $table->timestamp('created_at');

            $table->index(['page_type', 'content_id', 'visited_date']);
            $table->index(['visited_date']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('page_views');
    }
};
