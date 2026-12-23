<?php

namespace Database\Seeders;

use App\Models\PracticeSite;
use App\Models\StudyProgram;
use Illuminate\Database\Seeder;

class PracticeSiteSeeder extends Seeder
{
    public function run(): void
    {
        $programs = StudyProgram::query()->pluck('id', 'slug');

        $sites = [
            [
                'study_program' => 's1-ilmu-keperawatan',
                'slug' => 'rsud-ulin-banjarmasin',
                'name' => 'RSUD Ulin Banjarmasin',
                'type' => 'Rumah Sakit Pendidikan Tipe A',
                'address' => 'Jl. A. Yani Km. 2,5',
                'city' => 'Banjarmasin',
                'contact' => '(0511) 3252180',
                'capacity' => 45,
                'description' => 'RSUD Ulin Banjarmasin merupakan rumah sakit rujukan tersier dan lahan praktik klinik utama bagi mahasiswa STIKes Banua Sehat. Mahasiswa mendapatkan pengalaman langsung di instalasi gawat darurat, ruang rawat intensif, kamar bedah, serta poli kebidanan dan penyakit dalam di bawah supervisi pembimbing klinik bersertifikat.',
                'image' => 'images/lahan_rsud.jpg',
                'is_active' => true,
            ],
            [
                'study_program' => 'profesi-ners',
                'slug' => 'rsud-dr-h-moch-ansari-saleh',
                'name' => 'RSUD Dr. H. Moch. Ansari Saleh',
                'type' => 'Rumah Sakit Pendidikan Tipe B',
                'address' => 'Jl. Brigjen H. Hasan Basri',
                'city' => 'Banjarmasin',
                'contact' => '(0511) 3301734',
                'capacity' => 36,
                'description' => 'Rumah sakit pendidikan tipe B dengan layanan rawat inap, rawat jalan, dan instalasi farmasi. Mahasiswa menjalani praktik keperawatan medikal bedah, keperawatan jiwa, dan pelayanan kefarmasian klinik.',
                'image' => 'images/lahan_rsud.jpg',
                'is_active' => true,
            ],
            [
                'study_program' => 'd3-kebidanan',
                'slug' => 'puskesmas-sungai-jingah',
                'name' => 'Puskesmas Sungai Jingah',
                'type' => 'Puskesmas Rawat Jalan & KIA',
                'address' => 'Jl. Sungai Jingah',
                'city' => 'Banjarmasin',
                'contact' => '(0511) 3304271',
                'capacity' => 18,
                'description' => 'Puskesmas dengan layanan rawat jalan, kesehatan ibu dan anak, serta program kesehatan komunitas. Mahasiswa belajar asuhan keperawatan komunitas dan kebidanan di tingkat layanan primer.',
                'image' => 'images/fasilitas_lab.jpg',
                'is_active' => true,
            ],
            [
                'study_program' => 'd3-kebidanan',
                'slug' => 'rsud-ratu-zalecha-martapura',
                'name' => 'RSUD Ratu Zalecha Martapura',
                'type' => 'Rumah Sakit Pendidikan Tipe B',
                'address' => 'Jl. Sekumpul No. 66',
                'city' => 'Martapura',
                'contact' => '(0511) 4721000',
                'capacity' => 30,
                'description' => 'Rumah sakit daerah di Kabupaten Banjar dengan layanan maternal, anak, dan penyakit dalam. Mahasiswa memperoleh pengalaman rotasi klinik di bangsal rawat inap dan kamar bersalin.',
                'image' => 'images/lahan_rsud.jpg',
                'is_active' => true,
            ],
            [
                'study_program' => 's1-farmasi-klinik',
                'slug' => 'klinik-pratama-banua-sehat',
                'name' => 'Klinik Pratama Banua Sehat',
                'type' => 'Klinik Pratama',
                'address' => 'Jl. Ahmad Yani Km. 14',
                'city' => 'Kabupaten Banjar',
                'contact' => '(0511) 4220819',
                'capacity' => 20,
                'description' => 'Klinik pratama mitra dengan layanan rawat jalan, pemeriksaan dasar, dan manajemen obat. Cocok untuk praktik keperawatan komunitas dan pelayanan kefarmasian.',
                'image' => 'images/fasilitas_lab.jpg',
                'is_active' => true,
            ],
            [
                'study_program' => 's1-ilmu-keperawatan',
                'slug' => 'puskesmas-gambut',
                'name' => 'Puskesmas Gambut',
                'type' => 'Puskesmas Rawat Inap',
                'address' => 'Jl. Ahmad Yani Km. 14, Gambut',
                'city' => 'Kabupaten Banjar',
                'contact' => '(0511) 4233560',
                'capacity' => 24,
                'description' => 'Puskesmas rawat inap yang menjadi lahan praktik keperawatan komunitas dan kebidanan. Mahasiswa terlibat dalam pelayanan ibu dan anak serta program kesehatan masyarakat.',
                'image' => 'images/hero_kampus_crop.jpg',
                'is_active' => true,
            ],
            [
                'study_program' => 'profesi-ners',
                'slug' => 'rsud-h-damanhuri-barabai',
                'name' => 'RSUD H. Damanhuri Barabai',
                'type' => 'Rumah Sakit Pendidikan Tipe B',
                'address' => 'Jl. Murakata No. 1',
                'city' => 'Barabai',
                'contact' => '(0517) 41001',
                'capacity' => 28,
                'description' => 'Rumah sakit daerah di Kabupaten Hulu Sungai Tengah yang sedang dalam proses pembaruan perjanjian kerja sama praktik klinik.',
                'image' => 'images/lahan_rsud.jpg',
                'is_active' => false,
            ],
            [
                'study_program' => 's1-farmasi-klinik',
                'slug' => 'klinik-mitra-farmasi-sehat',
                'name' => 'Klinik Mitra Farmasi Sehat',
                'type' => 'Klinik Pratama',
                'address' => 'Jl. Trans Kalimantan No. 12',
                'city' => 'Banjarbaru',
                'contact' => '(0511) 4771122',
                'capacity' => 16,
                'description' => 'Klinik mitra dengan layanan konseling obat dan manajemen persediaan farmasi. Mahasiswa S1 Farmasi Klinik berlatih pelayanan resep dan edukasi pasien.',
                'image' => 'images/fasilitas_lab.jpg',
                'is_active' => true,
            ],
        ];

        foreach ($sites as $site) {
            PracticeSite::updateOrCreate(
                ['slug' => $site['slug']],
                [
                    'study_program_id' => $programs[$site['study_program']],
                    'name' => $site['name'],
                    'type' => $site['type'],
                    'address' => $site['address'],
                    'city' => $site['city'],
                    'contact' => $site['contact'],
                    'capacity' => $site['capacity'],
                    'description' => $site['description'],
                    'image' => $site['image'],
                    'is_active' => $site['is_active'],
                ],
            );
        }
    }
}
