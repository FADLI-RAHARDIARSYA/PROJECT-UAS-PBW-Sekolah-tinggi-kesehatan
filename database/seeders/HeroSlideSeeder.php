<?php

namespace Database\Seeders;

use App\Models\HeroSlide;
use Illuminate\Database\Seeder;

class HeroSlideSeeder extends Seeder
{
    public function run(): void
    {
        $slides = [
            [
                'title' => 'Mencetak Tenaga Kesehatan Unggul, Humanis, dan Berdaya Saing Klinis',
                'badge' => 'Pendidikan Tinggi Kesehatan Terakreditasi',
                'description' => 'STIKes Banua Sehat menyelenggarakan pendidikan tinggi kesehatan terakreditasi dengan dukungan jejaring rumah sakit pendidikan dan fasilitas laboratorium simulasi modern.',
                'image' => 'images/hero_kampus_crop.jpg',
                'is_active' => true,
                'sort_order' => 1,
            ],
            [
                'title' => 'Pembelajaran Klinik Berbasis Bukti dan Pengabdian Masyarakat',
                'badge' => 'Kampus Kesehatan Kalimantan Selatan',
                'description' => 'Mahasiswa didampingi pembimbing klinik bersertifikat di rumah sakit, puskesmas, dan klinik mitra untuk mengasah kompetensi praktik nyata.',
                'image' => 'images/fasilitas_lab.jpg',
                'is_active' => false,
                'sort_order' => 2,
            ],
        ];

        foreach ($slides as $slide) {
            HeroSlide::updateOrCreate(
                ['title' => $slide['title']],
                $slide,
            );
        }
    }
}
