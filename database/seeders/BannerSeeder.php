<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BannerSeeder extends Seeder
{
    public function run(): void
    {
        $banners = [
            [
                'title'           => 'Selamat Datang di HIMASIKOM',
                'subtitle'        => 'Himpunan Mahasiswa Sistem Komputer',
                'description'     => 'Bersama kami, kembangkan potensi terbaik Anda di bidang teknologi informasi dan komputer.',
                'image_path'      => null,
                'button_text'     => 'Pelajari Lebih Lanjut',
                'button_url'      => '/tentang',
                'button_style'    => 'primary',
                'text_position'   => 'center',
                'overlay_color'   => '#1a2e5a',
                'overlay_opacity' => 0.85,
                'is_active'       => true,
                'order'           => 1,
            ],
            [
                'title'           => 'Inovasi & Teknologi',
                'subtitle'        => 'Mengembangkan Generasi Tech Leader',
                'description'     => 'Program unggulan kami dirancang untuk mempersiapkan Anda menjadi profesional teknologi yang kompeten.',
                'image_path'      => null,
                'button_text'     => 'Lihat Program Kerja',
                'button_url'      => '/program-kerja',
                'button_style'    => 'primary',
                'text_position'   => 'center',
                'overlay_color'   => '#0ea5e9',
                'overlay_opacity' => 0.85,
                'is_active'       => true,
                'order'           => 2,
            ],
            [
                'title'           => 'Karya Terbaik Kami',
                'subtitle'        => 'Project & Inovasi Digital HIMASIKOM',
                'description'     => 'Temukan berbagai hasil project dan karya inovatif dari anggota HIMASIKOM.',
                'image_path'      => null,
                'button_text'     => 'Lihat Project',
                'button_url'      => '/hasil-project',
                'button_style'    => 'primary',
                'text_position'   => 'center',
                'overlay_color'   => '#f97316',
                'overlay_opacity' => 0.85,
                'is_active'       => true,
                'order'           => 3,
            ],
        ];

        foreach ($banners as $banner) {
            DB::table('banners')->updateOrInsert(
                ['title' => $banner['title']],
                array_merge($banner, [
                    'created_at' => now(),
                    'updated_at' => now(),
                ])
            );
        }
    }
}
