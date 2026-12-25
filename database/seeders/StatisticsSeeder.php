<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class StatisticsSeeder extends Seeder
{
    public function run(): void
    {
        $statistics = [
            [
                'key'         => 'active_members',
                'label'       => 'Anggota Aktif',
                'value'       => '250',
                'unit'        => '+',
                'icon'        => 'bi-people-fill',
                'color'       => '#1a2e5a',
                'description' => 'Mahasiswa aktif tergabung dalam HIMASIKOM',
                'order'       => 1,
                'is_active'   => true,
            ],
            [
                'key'         => 'work_programs',
                'label'       => 'Program Kerja',
                'value'       => '24',
                'unit'        => '',
                'icon'        => 'bi-calendar-check-fill',
                'color'       => '#0ea5e9',
                'description' => 'Program kerja tahunan lintas divisi',
                'order'       => 2,
                'is_active'   => true,
            ],
            [
                'key'         => 'completed_projects',
                'label'       => 'Project Dikerjakan',
                'value'       => '48',
                'unit'        => '+',
                'icon'        => 'bi-folder-fill',
                'color'       => '#f97316',
                'description' => 'Karya dan solusi teknologi anggota',
                'order'       => 3,
                'is_active'   => true,
            ],
            [
                'key'         => 'years_experience',
                'label'       => 'Tahun Berkiprah',
                'value'       => '22',
                'unit'        => '+',
                'icon'        => 'bi-award-fill',
                'color'       => '#10b981',
                'description' => 'Dedikasi sejak berdiri tahun 2002',
                'order'       => 4,
                'is_active'   => true,
            ],
        ];

        foreach ($statistics as $stat) {
            DB::table('statistics')->updateOrInsert(
                ['key' => $stat['key']],
                array_merge($stat, [
                    'created_at' => now(),
                    'updated_at' => now(),
                ])
            );
        }
    }
}
