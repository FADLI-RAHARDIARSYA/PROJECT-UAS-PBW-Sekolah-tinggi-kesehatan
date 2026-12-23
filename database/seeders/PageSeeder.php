<?php

namespace Database\Seeders;

use App\Models\Page;
use Illuminate\Database\Seeder;

class PageSeeder extends Seeder
{
    public function run(): void
    {
        $pages = [
            [
                'slug' => 'visi-misi',
                'title' => 'Visi dan Misi STIKes Banua Sehat',
                'content' => "Visi:\nMenjadi Sekolah Tinggi Ilmu Kesehatan unggul yang menghasilkan tenaga kesehatan profesional, humanis, dan berdaya saing klinis di tingkat nasional pada tahun 2035.\n\nMisi:\n1. Menyelenggarakan pendidikan vokasi, sarjana, dan profesi kesehatan yang terintegrasi dengan standar kompetensi klinis nasional.\n2. Mengembangkan riset terapan dan inovasi pelayanan kesehatan berbasis bukti untuk menjawab kebutuhan fasilitas pelayanan kesehatan.\n3. Melaksanakan pengabdian masyarakat yang berkesinambungan melalui kemitraan aktif dengan rumah sakit, puskesmas, dan pemerintah daerah.\n4. Membangun tata kelola institusi yang akuntabel, modern, dan berorientasi pada mutu lulusan.",
                'image' => null,
            ],
            [
                'slug' => 'sambutan-pimpinan',
                'title' => 'Sambutan Pimpinan',
                'content' => "Assalamu'alaikum warahmatullahi wabarakatuh. Selamat datang di portal resmi STIKes Banua Sehat. Sebagai perguruan tinggi kesehatan di Kalimantan Selatan, kami berkomitmen menyelaraskan kurikulum akademik dengan kebutuhan nyata di rumah sakit, puskesmas, dan komunitas.\n\nMelalui keterbukaan informasi lahan praktik klinik, bimbingan pembimbing klinik bersertifikat, dan riset terapan, kami memastikan setiap lulusan siap mengabdi dengan integritas tinggi.\n\nDr. Hj. Siti Aminah, S.Kep., Ns., M.Kes.\nKetua STIKes Banua Sehat",
                'image' => 'images/pimpinan_ketua.jpg',
            ],
        ];

        foreach ($pages as $page) {
            Page::updateOrCreate(
                ['slug' => $page['slug']],
                $page,
            );
        }
    }
}
