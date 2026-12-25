<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class EventSeeder extends Seeder
{
    public function run(): void
    {
        $events = [
            [
                'title'               => 'Workshop N8N Workflow Automation',
                'type'                => 'workshop',
                'status'              => 'open',
                'description'         => '<p>Workshop intensif mengenai otomasi workflow menggunakan N8N. Peserta akan belajar membuat automation pipeline untuk berbagai kebutuhan bisnis dan personal.</p><p>Materi yang akan dibahas:</p><ul><li>Pengenalan N8N dan konsep workflow automation</li><li>Integrasi dengan berbagai platform (Google Sheets, WhatsApp, Email)</li><li>Membuat chatbot otomatis</li><li>Deploy dan monitoring workflow</li></ul>',
                'requirements'        => "1. Laptop dengan RAM minimal 8GB\n2. Sudah terinstall Node.js\n3. Akun Google aktif\n4. Semangat belajar tinggi",
                'location'            => 'Lab Komputer Gedung A, Lantai 3',
                'start_date'          => now()->addDays(14)->setTime(8, 0),
                'end_date'            => now()->addDays(14)->setTime(17, 0),
                'registration_open'   => now()->subDays(2),
                'registration_close'  => now()->addDays(10),
                'max_participants'    => 40,
                'is_free'             => true,
                'contact_person'      => 'Divisi Teknologi HIMASIKOM',
                'contact_wa'          => '6281234567890',
                'is_featured'         => true,
                'sort_order'          => 1,
            ],
            [
                'title'               => 'Seminar IoT Integration & Smart Home',
                'type'                => 'seminar',
                'status'              => 'open',
                'description'         => '<p>Seminar tentang Internet of Things (IoT) dan implementasinya dalam kehidupan sehari-hari. Dipandu oleh praktisi industri berpengalaman.</p>',
                'requirements'        => "1. Mahasiswa aktif\n2. Membawa laptop",
                'location'            => 'Aula Utama Gedung Rektorat',
                'start_date'          => now()->addDays(21)->setTime(9, 0),
                'end_date'            => now()->addDays(21)->setTime(15, 0),
                'registration_open'   => now(),
                'registration_close'  => now()->addDays(18),
                'max_participants'    => 100,
                'is_free'             => true,
                'contact_person'      => 'Divisi Pendidikan HIMASIKOM',
                'contact_wa'          => '6281234567891',
                'is_featured'         => false,
                'sort_order'          => 2,
            ],
            [
                'title'               => 'Hands On Session: Web Development dengan Laravel',
                'type'                => 'workshop',
                'status'              => 'upcoming',
                'description'         => '<p>Sesi praktek langsung membangun aplikasi web menggunakan framework Laravel. Cocok untuk pemula yang ingin belajar web development.</p>',
                'requirements'        => "1. Laptop dengan XAMPP/Laragon\n2. PHP 8.3+\n3. Composer terinstall",
                'location'            => 'Lab Komputer Gedung B',
                'start_date'          => now()->addDays(30)->setTime(8, 0),
                'end_date'            => now()->addDays(30)->setTime(16, 0),
                'registration_open'   => now()->addDays(7),
                'registration_close'  => now()->addDays(27),
                'max_participants'    => 30,
                'is_free'             => true,
                'contact_person'      => 'Divisi Teknologi HIMASIKOM',
                'contact_wa'          => '6281234567890',
                'is_featured'         => false,
                'sort_order'          => 3,
            ],
            [
                'title'               => 'Lomba UI/UX Design Competition 2025',
                'type'                => 'lomba',
                'status'              => 'done',
                'description'         => '<p>Kompetisi desain UI/UX tingkat mahasiswa se-Provinsi. Peserta mendesain aplikasi mobile dengan tema "Teknologi untuk Pendidikan".</p>',
                'requirements'        => "1. Tim 2-3 orang\n2. Mahasiswa aktif\n3. Membawa laptop + software desain",
                'location'            => 'Gedung Serba Guna Kampus',
                'start_date'          => now()->subDays(30)->setTime(8, 0),
                'end_date'            => now()->subDays(30)->setTime(17, 0),
                'registration_open'   => now()->subDays(60),
                'registration_close'  => now()->subDays(35),
                'max_participants'    => 50,
                'is_free'             => false,
                'price'               => 50000,
                'contact_person'      => 'Panitia HIMASIKOM',
                'contact_wa'          => '6281234567892',
                'is_featured'         => false,
                'sort_order'          => 4,
            ],
            [
                'title'               => 'Webinar: Karir di Bidang Data Science',
                'type'                => 'webinar',
                'status'              => 'done',
                'description'         => '<p>Webinar bersama praktisi data science dari perusahaan teknologi terkemuka. Membahas peluang karir dan skill yang dibutuhkan di industri.</p>',
                'requirements'        => "1. Koneksi internet stabil\n2. Zoom terinstall",
                'location'            => 'Online via Zoom',
                'start_date'          => now()->subDays(14)->setTime(13, 0),
                'end_date'            => now()->subDays(14)->setTime(16, 0),
                'registration_open'   => now()->subDays(30),
                'registration_close'  => now()->subDays(15),
                'max_participants'    => 200,
                'is_free'             => true,
                'contact_person'      => 'Divisi Humas HIMASIKOM',
                'contact_wa'          => '6281234567893',
                'is_featured'         => false,
                'sort_order'          => 5,
            ],
        ];

        foreach ($events as $event) {
            $slug = Str::slug($event['title']) . '-' . now()->year;
            DB::table('events')->updateOrInsert(
                ['slug' => $slug],
                array_merge($event, [
                    'slug'       => $slug,
                    'is_active'  => true,
                    'portal_id'  => null,
                    'created_at' => now(),
                    'updated_at' => now(),
                ])
            );
        }
    }
}
