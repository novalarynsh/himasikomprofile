<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TeamMemberSeeder extends Seeder
{
    public function run(): void
    {
        $members = [
            // Pengurus Inti
            ['name' => 'Ahmad Fauzi Pratama', 'position' => 'Ketua Umum', 'division' => 'inti', 'level' => 1, 'sort_order' => 1, 'order' => 1],
            ['name' => 'Siti Rahayu', 'position' => 'Wakil Ketua', 'division' => 'inti', 'level' => 2, 'sort_order' => 2, 'order' => 2],
            ['name' => 'Muhammad Rizki', 'position' => 'Sekretaris Umum', 'division' => 'inti', 'level' => 2, 'sort_order' => 3, 'order' => 3],
            ['name' => 'Dewi Lestari', 'position' => 'Bendahara Umum', 'division' => 'inti', 'level' => 2, 'sort_order' => 4, 'order' => 4],

            // Divisi
            ['name' => 'Budi Santoso', 'position' => 'Kepala Divisi Pendidikan', 'division' => 'Divisi Pendidikan', 'level' => 3, 'sort_order' => 5, 'order' => 5],
            ['name' => 'Annisa Putri', 'position' => 'Anggota Divisi Pendidikan', 'division' => 'Divisi Pendidikan', 'level' => 4, 'sort_order' => 6, 'order' => 6],
            ['name' => 'Hendra Wijaya', 'position' => 'Anggota Divisi Pendidikan', 'division' => 'Divisi Pendidikan', 'level' => 4, 'sort_order' => 7, 'order' => 7],

            ['name' => 'Rina Kusuma', 'position' => 'Kepala Divisi Humas', 'division' => 'Divisi Humas', 'level' => 3, 'sort_order' => 8, 'order' => 8],
            ['name' => 'Dodi Prasetyo', 'position' => 'Anggota Divisi Humas', 'division' => 'Divisi Humas', 'level' => 4, 'sort_order' => 9, 'order' => 9],

            ['name' => 'Indah Permatasari', 'position' => 'Kepala Divisi Teknologi', 'division' => 'Divisi Teknologi', 'level' => 3, 'sort_order' => 10, 'order' => 10],
            ['name' => 'Fajar Nugroho', 'position' => 'Anggota Divisi Teknologi', 'division' => 'Divisi Teknologi', 'level' => 4, 'sort_order' => 11, 'order' => 11],
            ['name' => 'Laila Fitriani', 'position' => 'Anggota Divisi Teknologi', 'division' => 'Divisi Teknologi', 'level' => 4, 'sort_order' => 12, 'order' => 12],
        ];

        $period = '2024/2025';

        foreach ($members as $member) {
            DB::table('team_members')->updateOrInsert(
                ['name' => $member['name'], 'period' => $period],
                array_merge($member, [
                    'period'        => $period,
                    'photo'         => null,
                    'email'         => null,
                    'instagram_url' => null,
                    'linkedin_url'  => null,
                    'github_url'    => null,
                    'is_active'     => true,
                    'created_at'    => now(),
                    'updated_at'    => now(),
                ])
            );
        }
    }
}
