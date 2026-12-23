<?php

namespace Database\Seeders;

use App\Models\Facility;
use Illuminate\Database\Seeder;

class FacilitySeeder extends Seeder
{
    public function run(): void
    {
        $facilities = [
            [
                'slug' => 'lab-keperawatan-osce',
                'name' => 'Lab Keperawatan OSCE',
                'category' => 'Laboratorium Klinik',
                'icon' => 'biotech',
                'description' => 'Laboratorium Objective Structured Clinical Examination (OSCE) dengan 12 bilik terstandar untuk simulasi pemeriksaan fisik dan ujian kompetensi mahasiswa.',
                'image' => 'images/fasilitas_lab.jpg',
            ],
            [
                'slug' => 'lab-kebidanan-anc',
                'name' => 'Lab Kebidanan & ANC',
                'category' => 'Laboratorium Klinik',
                'icon' => 'pregnant_woman',
                'description' => 'Ruang praktik asuhan kehamilan, persalinan, dan neonatal dengan phantom persalinan, inkubator, serta peralatan ante natal care lengkap.',
                'image' => 'images/fasilitas_lab.jpg',
            ],
            [
                'slug' => 'lab-farmasetika',
                'name' => 'Lab Farmasetika',
                'category' => 'Laboratorium Klinik',
                'icon' => 'science',
                'description' => 'Laboratorium peracikan sediaan farmasi, teknik steril, dan analisis obat untuk mendukung kompetensi farmasi klinik mahasiswa.',
                'image' => 'images/fasilitas_lab.jpg',
            ],
            [
                'slug' => 'perpustakaan-digital',
                'name' => 'Perpustakaan Digital',
                'category' => 'Sarana Akademik',
                'icon' => 'menu_book',
                'description' => 'Ruang baca dan akses repositori digital dengan jurnal medis terindeks serta koleksi buku referensi kesehatan.',
                'image' => 'images/hero_kampus_crop.jpg',
            ],
            [
                'slug' => 'ruang-simulasi-bangsal',
                'name' => 'Ruang Simulasi Bangsal',
                'category' => 'Laboratorium Klinik',
                'icon' => 'bed',
                'description' => 'Ruang simulasi bangsal yang meniru lingkungan perawatan rumah sakit untuk latihan kolaborasi dan komunikasi klinis.',
                'image' => 'images/hero_kampus_crop.jpg',
            ],
            [
                'slug' => 'auditorium-kampus',
                'name' => 'Auditorium Kampus',
                'category' => 'Sarana Akademik',
                'icon' => 'campaign',
                'description' => 'Auditorium utama untuk kuliah umum, seminar nasional, wisuda, dan kegiatan kemahasiswaan.',
                'image' => 'images/hero_kampus_crop.jpg',
            ],
        ];

        foreach ($facilities as $facility) {
            Facility::updateOrCreate(
                ['slug' => $facility['slug']],
                $facility,
            );
        }
    }
}
