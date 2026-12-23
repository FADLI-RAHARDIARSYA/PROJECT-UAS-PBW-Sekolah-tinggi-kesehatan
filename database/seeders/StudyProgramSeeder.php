<?php

namespace Database\Seeders;

use App\Models\StudyProgram;
use Illuminate\Database\Seeder;

class StudyProgramSeeder extends Seeder
{
    public function run(): void
    {
        $programs = [
            [
                'slug' => 's1-ilmu-keperawatan',
                'name' => 'S1 Ilmu Keperawatan',
                'degree' => 'S.Kep',
                'accreditation' => 'Akreditasi Unggul',
                'duration' => '8 Semester',
                'icon' => 'medical_services',
                'description' => 'Pendidikan sarjana keperawatan dengan fokus asuhan klinis, manajemen bangsal, dan riset keperawatan.',
            ],
            [
                'slug' => 'profesi-ners',
                'name' => 'Profesi Ners',
                'degree' => 'Ns.',
                'accreditation' => 'Akreditasi Unggul',
                'duration' => '2 Semester',
                'icon' => 'stethoscope',
                'description' => 'Program profesi rotasi klinik intensif di rumah sakit tipe A dan B serta puskesmas binaan.',
            ],
            [
                'slug' => 'd3-kebidanan',
                'name' => 'D3 Kebidanan',
                'degree' => 'A.Md.Keb',
                'accreditation' => 'Akreditasi Baik Sekali',
                'duration' => '6 Semester',
                'icon' => 'child_care',
                'description' => 'Membekali bidan vokasi dengan keterampilan asuhan persalinan normal, nifas, dan kesehatan reproduksi.',
            ],
            [
                'slug' => 's1-farmasi-klinik',
                'name' => 'S1 Farmasi Klinik',
                'degree' => 'S.Farm',
                'accreditation' => 'Akreditasi Baik Sekali',
                'duration' => '8 Semester',
                'icon' => 'medication',
                'description' => 'Menguasai pelayanan kefarmasian rumah sakit, farmakoterapi rasional, dan teknologi sediaan obat.',
            ],
        ];

        foreach ($programs as $program) {
            StudyProgram::updateOrCreate(
                ['slug' => $program['slug']],
                $program,
            );
        }
    }
}
