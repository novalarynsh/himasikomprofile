<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class PrestasiSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            [
                'title'            => 'Final Lomba UI/UX, Nasional, Insevent, 2023',
                'event_name'       => 'INSEVENT 2023',
                'level'            => 'Nasional',
                'achievement'      => 'Finalis',
                'organizer'        => 'Universitas XYZ',
                'participant_name' => 'Tim HIMASIKOM',
                'year'             => 2023,
                'is_featured'      => true,
                'sort_order'       => 1,
            ],
            [
                'title'            => 'Juara 3 Lomba Poster Digital, Provinsi, Festival Teknologi, 2024',
                'event_name'       => 'Festival Teknologi 2024',
                'level'            => 'Provinsi',
                'achievement'      => 'Juara 3',
                'organizer'        => 'PERMIKOMNAS Wilayah IV',
                'participant_name' => 'Tim Desain HIMASIKOM',
                'year'             => 2024,
                'is_featured'      => true,
                'sort_order'       => 2,
            ],
            [
                'title'            => 'Semifinalis Lomba Network Engineer, Nasional, E-TIME 2023',
                'event_name'       => 'National Competition E-TIME 2023',
                'level'            => 'Nasional',
                'achievement'      => 'Semifinalis',
                'organizer'        => 'Politeknik Negeri Jakarta',
                'participant_name' => 'Tim HIMASIKOM',
                'year'             => 2023,
                'is_featured'      => true,
                'sort_order'       => 3,
            ],
            [
                'title'            => 'Certificate of Appreciation, Workshop CODE UI/UX, Internasional, 2023',
                'event_name'       => 'Computer Multi-Challenge Day 2023',
                'level'            => 'Internasional',
                'achievement'      => 'Peserta Terbaik',
                'organizer'        => 'Universitas Syiah Kuala',
                'participant_name' => 'Anggota HIMASIKOM',
                'year'             => 2023,
                'is_featured'      => true,
                'sort_order'       => 4,
            ],
            [
                'title'            => 'Juara 1 Hackathon Regional, Kategori Web Development, 2024',
                'event_name'       => 'Hackathon Regional 2024',
                'level'            => 'Regional',
                'achievement'      => 'Juara 1',
                'organizer'        => 'Dinas Komunikasi dan Informatika',
                'participant_name' => 'Tim Dev HIMASIKOM',
                'year'             => 2024,
                'is_featured'      => true,
                'sort_order'       => 5,
            ],
            [
                'title'            => 'Best Paper Award, Konferensi Mahasiswa Informatika Nasional, 2024',
                'event_name'       => 'KOMIN 2024',
                'level'            => 'Nasional',
                'achievement'      => 'Best Paper',
                'organizer'        => 'Asosiasi Pendidikan Tinggi Informatika',
                'participant_name' => 'Tim Riset HIMASIKOM',
                'year'             => 2024,
                'is_featured'      => false,
                'sort_order'       => 6,
            ],
        ];

        foreach ($data as $item) {
            $slug = Str::slug($item['title']) . '-' . $item['year'];
            DB::table('prestasi')->updateOrInsert(
                ['slug' => $slug],
                array_merge($item, [
                    'slug'        => $slug,
                    'description' => null,
                    'thumbnail'   => null,
                    'is_active'   => true,
                    'portal_id'   => null,
                    'created_at'  => now(),
                    'updated_at'  => now(),
                ])
            );
        }
    }
}
