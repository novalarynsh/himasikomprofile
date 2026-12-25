<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            // News categories
            ['name' => 'Pengumuman', 'type' => 'news', 'color' => '#1a56db', 'description' => 'Pengumuman resmi organisasi'],
            ['name' => 'Kegiatan', 'type' => 'news', 'color' => '#10b981', 'description' => 'Liputan kegiatan dan event'],
            ['name' => 'Prestasi', 'type' => 'news', 'color' => '#f97316', 'description' => 'Pencapaian dan penghargaan'],
            ['name' => 'Teknologi', 'type' => 'news', 'color' => '#8b5cf6', 'description' => 'Artikel teknologi dan inovasi'],
            ['name' => 'Akademik', 'type' => 'news', 'color' => '#0ea5e9', 'description' => 'Informasi akademik dan pendidikan'],

            // Project categories
            ['name' => 'Web Development', 'type' => 'project', 'color' => '#1a56db', 'description' => 'Project berbasis web'],
            ['name' => 'Mobile App', 'type' => 'project', 'color' => '#10b981', 'description' => 'Aplikasi mobile'],
            ['name' => 'Data Science', 'type' => 'project', 'color' => '#f97316', 'description' => 'Analisis data dan machine learning'],
            ['name' => 'IoT', 'type' => 'project', 'color' => '#8b5cf6', 'description' => 'Internet of Things'],
            ['name' => 'UI/UX Design', 'type' => 'project', 'color' => '#ec4899', 'description' => 'Desain antarmuka'],

            // Program categories
            ['name' => 'Pendidikan', 'type' => 'program', 'color' => '#1a56db', 'description' => 'Program pendidikan dan pelatihan'],
            ['name' => 'Sosial', 'type' => 'program', 'color' => '#10b981', 'description' => 'Pengabdian masyarakat'],
            ['name' => 'Kompetisi', 'type' => 'program', 'color' => '#f97316', 'description' => 'Lomba dan kompetisi'],
            ['name' => 'Workshop', 'type' => 'program', 'color' => '#8b5cf6', 'description' => 'Workshop dan seminar'],
        ];

        foreach ($categories as $index => $cat) {
            $slug = Str::slug($cat['name']);
            DB::table('categories')->updateOrInsert(
                ['slug' => $slug],
                array_merge($cat, [
                    'slug'       => $slug,
                    'order'      => $index + 1,
                    'is_active'  => true,
                    'created_at' => now(),
                    'updated_at' => now(),
                ])
            );
        }
    }
}
