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
                'content' => Page::formatVisiMisiContent(
                    'Menjadi Sekolah Tinggi Ilmu Kesehatan unggul yang menghasilkan tenaga kesehatan profesional, humanis, dan berdaya saing klinis di tingkat nasional pada tahun 2035.',
                    'Terakreditasi Institusi Baik Sekali — BAN-PT',
                    "Menyelenggarakan pendidikan vokasi, sarjana, dan profesi kesehatan yang terintegrasi dengan standar kompetensi klinis nasional.\nMengembangkan riset terapan dan inovasi pelayanan kesehatan berbasis bukti untuk menjawab kebutuhan fasilitas pelayanan kesehatan.\nMelaksanakan pengabdian masyarakat yang berkesinambungan melalui kemitraan aktif dengan rumah sakit, puskesmas, dan pemerintah daerah.\nMembangun tata kelola institusi yang akuntabel, modern, dan berorientasi pada mutu lulusan.",
                ),
                'image' => null,
            ],
            [
                'slug' => 'sambutan-pimpinan',
                'title' => 'Sambutan Pimpinan',
                'content' => Page::formatWelcomeContent(
                    "Assalamu'alaikum warahmatullahi wabarakatuh. Selamat datang di portal resmi STIKes Banua Sehat. Sebagai perguruan tinggi kesehatan di Kalimantan Selatan, kami berkomitmen menyelaraskan kurikulum akademik dengan kebutuhan nyata di rumah sakit, puskesmas, dan komunitas.\n\nMelalui keterbukaan informasi lahan praktik klinik, bimbingan pembimbing klinik bersertifikat, dan riset terapan, kami memastikan setiap lulusan siap mengabdi dengan integritas tinggi.",
                    'Dr. Hj. Siti Aminah, S.Kep., Ns., M.Kes.',
                    'Ketua STIKes Banua Sehat',
                ),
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
