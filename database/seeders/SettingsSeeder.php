<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SettingsSeeder extends Seeder
{
    public function run(): void
    {
        $settings = [
            // Organization Identity
            ['key' => 'site_name', 'value' => 'HIMASIKOM', 'type' => 'string', 'group' => 'identity', 'label' => 'Nama Website', 'is_public' => true],
            ['key' => 'org_name', 'value' => 'Himpunan Mahasiswa Sistem Komputer', 'type' => 'string', 'group' => 'identity', 'label' => 'Nama Organisasi', 'is_public' => true],
            ['key' => 'org_acronym', 'value' => 'HIMASIKOM', 'type' => 'string', 'group' => 'identity', 'label' => 'Singkatan', 'is_public' => true],
            ['key' => 'founded_year', 'value' => '2002', 'type' => 'string', 'group' => 'identity', 'label' => 'Tahun Berdiri', 'is_public' => true],
            ['key' => 'active_period', 'value' => '2024/2025', 'type' => 'string', 'group' => 'identity', 'label' => 'Periode Aktif', 'is_public' => true],
            ['key' => 'total_members', 'value' => '250+', 'type' => 'string', 'group' => 'identity', 'label' => 'Total Anggota', 'is_public' => true],

            // Contact
            ['key' => 'contact_email', 'value' => 'raharja.himasikom@gmail.com', 'type' => 'string', 'group' => 'contact', 'label' => 'Email Kontak', 'is_public' => true],
            ['key' => 'contact_phone', 'value' => '+62 812-3456-7890', 'type' => 'string', 'group' => 'contact', 'label' => 'Nomor Telepon', 'is_public' => true],
            ['key' => 'contact_address', 'value' => 'Modern, Jl. Jenderal Sudirman No.40, Cikokol, Kec. Tangerang, Kota Tangerang, Banten 15117', 'type' => 'text', 'group' => 'contact', 'label' => 'Alamat', 'is_public' => true],
            ['key' => 'address_city', 'value' => 'Kota Tangerang, Provinsi Banten', 'type' => 'string', 'group' => 'contact', 'label' => 'Kota', 'is_public' => true],

            // Social Media
            ['key' => 'social_instagram', 'value' => 'https://www.instagram.com/himasikom_rhj/', 'type' => 'string', 'group' => 'social', 'label' => 'Instagram', 'is_public' => true],
            ['key' => 'social_tiktok', 'value' => 'https://www.tiktok.com/@himasikom.raharja?is_from_webapp=1&sender_device=pc', 'type' => 'string', 'group' => 'social', 'label' => 'Tiktok', 'is_public' => true],
            ['key' => 'social_facebook', 'value' => 'https://facebook.com/himasikom', 'type' => 'string', 'group' => 'social', 'label' => 'Facebook', 'is_public' => true],
            ['key' => 'social_youtube', 'value' => 'https://youtube.com/@himasikom', 'type' => 'string', 'group' => 'social', 'label' => 'YouTube', 'is_public' => true],
            ['key' => 'social_linkedin', 'value' => '', 'type' => 'string', 'group' => 'social', 'label' => 'LinkedIn', 'is_public' => true],

            // SEO
            ['key' => 'meta_title', 'value' => 'HIMASIKOM - Himpunan Mahasiswa Sistem Informasi dan Komputer', 'type' => 'string', 'group' => 'seo', 'label' => 'Meta Title', 'is_public' => false],
            ['key' => 'meta_description', 'value' => 'Website resmi HIMASIKOM - Himpunan Mahasiswa Sistem Informasi dan Komputer. Temukan informasi kegiatan, berita, dan program kerja terbaru.', 'type' => 'text', 'group' => 'seo', 'label' => 'Meta Description', 'is_public' => false],
            ['key' => 'google_analytics_id', 'value' => '', 'type' => 'string', 'group' => 'seo', 'label' => 'Google Analytics ID', 'is_public' => false],

            // About Content
            ['key' => 'about_tagline', 'value' => 'Bersama membangun generasi teknologi yang kompeten, inovatif, dan berdaya saing global.', 'type' => 'text', 'group' => 'about', 'label' => 'Tagline', 'is_public' => true],
            ['key' => 'about_description', 'value' => "HIMASIKOM adalah organisasi kemahasiswaan yang menaungi mahasiswa program studi Sistem Informasi dan Ilmu Komputer. Didirikan sejak tahun 2002, kami berkomitmen untuk menjadi wadah pengembangan diri, pengetahuan, dan keterampilan mahasiswa dalam bidang teknologi informasi dan komunikasi.\n\nDengan semangat kolaborasi dan inovasi, HIMASIKOM terus bergerak maju menghadirkan berbagai program unggulan yang memberikan manfaat nyata bagi anggota dan masyarakat luas.", 'type' => 'text', 'group' => 'about', 'label' => 'Deskripsi Tentang', 'is_public' => true],
            ['key' => 'visi', 'value' => 'Menjadi himpunan mahasiswa yang unggul, inovatif, dan berdampak dalam pengembangan ilmu pengetahuan dan teknologi informasi demi kemajuan bangsa.', 'type' => 'text', 'group' => 'about', 'label' => 'Visi', 'is_public' => true],
        ];

        foreach ($settings as $setting) {
            DB::table('settings')->updateOrInsert(
                ['key' => $setting['key']],
                array_merge($setting, ['created_at' => now(), 'updated_at' => now()])
            );
        }
    }
}
