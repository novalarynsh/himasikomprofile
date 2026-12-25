<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('banners')) {
            if (DB::getDriverName() === 'mysql') {
                DB::statement('ALTER TABLE banners MODIFY image_path VARCHAR(191) NULL');
            }

            if (!Schema::hasColumn('banners', 'portal_id')) {
                Schema::table('banners', function (Blueprint $table) {
                    $table->unsignedBigInteger('portal_id')->nullable()->after('order')->index();
                });
            }
        }

        if (Schema::hasTable('statistics') && !Schema::hasColumn('statistics', 'portal_id')) {
            Schema::table('statistics', function (Blueprint $table) {
                $table->unsignedBigInteger('portal_id')->nullable()->after('order')->index();
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('banners') && Schema::hasColumn('banners', 'portal_id')) {
            Schema::table('banners', function (Blueprint $table) {
                $table->dropColumn('portal_id');
            });
        }

        if (Schema::hasTable('statistics') && Schema::hasColumn('statistics', 'portal_id')) {
            Schema::table('statistics', function (Blueprint $table) {
                $table->dropColumn('portal_id');
            });
        }
    }
};
