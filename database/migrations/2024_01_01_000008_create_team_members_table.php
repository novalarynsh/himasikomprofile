<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('team_members', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('position'); // e.g., "Ketua Umum", "Sekretaris"
            $table->string('division')->nullable(); // e.g., "Divisi Teknologi"
            $table->string('nim')->nullable(); // Nomor Induk Mahasiswa
            $table->string('email')->nullable();
            $table->string('phone')->nullable();
            $table->string('photo')->nullable();
            $table->text('bio')->nullable();
            $table->string('linkedin_url')->nullable();
            $table->string('github_url')->nullable();
            $table->string('instagram_url')->nullable();
            $table->string('period')->default('2024/2025'); // Kepengurusan period
            $table->integer('level')->default(1); // 1=Ketua, 2=Wakil, 3=Kepala Divisi, 4=Anggota
            $table->boolean('is_active')->default(true);
            $table->integer('order')->default(0);

            // Portal Integration
            $table->unsignedBigInteger('portal_id')->nullable();

            $table->timestamps();
            $table->softDeletes();

            $table->index(['period', 'level', 'is_active', 'order']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('team_members');
    }
};
