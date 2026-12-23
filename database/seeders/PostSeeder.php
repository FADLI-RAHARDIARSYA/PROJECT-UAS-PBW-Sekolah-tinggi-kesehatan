<?php

namespace Database\Seeders;

use App\Models\Post;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class PostSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::query()->where('role', User::ROLE_ADMIN)->first() ?? User::query()->firstOrFail();
        $editor = User::query()->where('role', User::ROLE_EDITOR)->first() ?? $admin;

        $news = [
            [
                'slug' => 'wisuda-angkatan-xii-kukuhkan-312-tenaga-kesehatan-profesional',
                'title' => 'Wisuda Angkatan XII STIKes Banua Sehat Kukuhkan 312 Tenaga Kesehatan Profesional',
                'category' => 'Akademik',
                'date' => '2026-12-18',
                'image' => 'images/berita_wisuda.jpg',
                'excerpt' => 'Rapat senat terbuka mengukuhkan lulusan Keperawatan, Ners, Kebidanan, dan Farmasi Klinik dengan tingkat kelulusan uji kompetensi 98,4%.',
                'body' => [
                    'BANJAR — Sekolah Tinggi Ilmu Kesehatan (STIKes) Banua Sehat resmi mengukuhkan sebanyak 312 lulusan baru dalam Rapat Senat Terbuka Wisuda Angkatan XII yang digelar di Auditorium Utama Kampus Gambut, Jumat (18/12).',
                    'Para wisudawan terdiri atas 118 lulusan S1 Ilmu Keperawatan, 84 lulusan Profesi Ners, 62 lulusan D3 Kebidanan, serta 48 lulusan S1 Farmasi Klinik. Pada periode ini, tingkat kelulusan Uji Kompetensi Nasional mencapai 98,4 persen pada percobaan pertama.',
                    'Ketua STIKes Banua Sehat, Dr. Hj. Siti Aminah, S.Kep., Ns., M.Kes., menyampaikan bahwa capaian tersebut merupakan buah dari penguatan jam praktik klinik dan pendampingan intensif oleh pembimbing klinik di 28 rumah sakit dan puskesmas mitra.',
                ],
            ],
            [
                'slug' => 'simposium-nasional-kegawatdaruratan-maternal-neonatal',
                'title' => 'Simposium Nasional Manajemen Kegawatdaruratan Maternal & Neonatal',
                'category' => 'Klinik & Kemitraan',
                'date' => '2026-12-12',
                'image' => 'images/berita_seminar.jpg',
                'excerpt' => 'Diikuti 420 peserta mahasiswa dan pembimbing klinik dari rumah sakit mitra se-Kalimantan Selatan.',
                'body' => [
                    'BANJARMASIN — STIKes Banua Sehat bersama jejaring rumah sakit mitra menyelenggarakan Simposium Nasional Manajemen Kegawatdaruratan Maternal & Neonatal selama dua hari di Banjarmasin.',
                    'Kegiatan ini diikuti 420 peserta yang terdiri atas mahasiswa, dosen, dan pembimbing klinik dari berbagai fasilitas pelayanan kesehatan di Kalimantan Selatan.',
                    'Materi mencakup deteksi dini komplikasi kehamilan, tata laksana perdarahan pascapersalinan, resusitasi neonatal, serta komunikasi efektif antarprofesi dalam situasi kegawatdaruratan.',
                ],
            ],
            [
                'slug' => 'perpanjangan-kerja-sama-lahan-praktik-rsud-ulin-banjarmasin',
                'title' => 'Perpanjangan Kerja Sama Lahan Praktik Klinik RSUD Ulin Banjarmasin',
                'category' => 'Klinik & Kemitraan',
                'date' => '2026-12-08',
                'image' => 'images/lahan_rsud.jpg',
                'excerpt' => 'Penambahan kuota stase gawat darurat dan ruang intensif untuk mahasiswa Profesi Ners.',
                'body' => [
                    'BANJARMASIN — STIKes Banua Sehat dan RSUD Ulin Banjarmasin menandatangani perpanjangan kerja sama lahan praktik klinik bagi mahasiswa Program Studi S1 Ilmu Keperawatan, Profesi Ners, dan D3 Kebidanan.',
                    'Kerja sama ini mencakup penambahan kuota praktik di instalasi gawat darurat, ruang rawat intensif, kamar bedah, serta poli kebidanan dan penyakit dalam.',
                    'Seluruh mahasiswa praktik akan didampingi pembimbing klinik bersertifikat dan dievaluasi secara berkala sesuai capaian pembelajaran program studi.',
                ],
            ],
            [
                'slug' => 'laboratorium-osce-raih-verifikasi-standar-nasional',
                'title' => 'Laboratorium OSCE STIKes Banua Sehat Raih Verifikasi Standar Nasional',
                'category' => 'Akademik',
                'date' => '2026-12-03',
                'image' => 'images/fasilitas_lab.jpg',
                'excerpt' => 'Verifikasi mencakup standar bilik ujian, penguji, peralatan klinis, dan tata kelola keamanan ujian.',
                'body' => [
                    'GAMBUT — Laboratorium OSCE STIKes Banua Sehat memperoleh hasil verifikasi yang memenuhi standar nasional setelah penilaian terhadap 12 bilik ujian, peralatan klinis, dan prosedur pelaksanaan ujian.',
                    'Verifikasi menilai kesiapan sarana, kualitas penguji, keamanan naskah, serta umpan balik bagi mahasiswa setelah ujian.',
                    'Capaian ini menjadi bagian dari penguatan mutu pembelajaran praktik klinik sebelum mahasiswa menjalani rotasi di lahan praktik mitra.',
                ],
            ],
            [
                'slug' => 'mahasiswa-keperawatan-raih-juara-kompetisi-asuhan-keperawatan',
                'title' => 'Mahasiswa Keperawatan Raih Juara Nasional Kompetisi Asuhan Keperawatan',
                'category' => 'Kemahasiswaan',
                'date' => '2026-11-28',
                'image' => 'images/hero_kampus_crop.jpg',
                'excerpt' => 'Tim mahasiswa S1 Ilmu Keperawatan meraih juara kedua dalam kompetisi studi kasus asuhan keperawatan tingkat nasional.',
                'body' => [
                    'SURABAYA — Tim mahasiswa S1 Ilmu Keperawatan STIKes Banua Sehat meraih juara kedua pada kompetisi studi kasus asuhan keperawatan tingkat nasional yang diikuti perguruan tinggi kesehatan dari berbagai provinsi.',
                    'Tim membawakan studi kasus asuhan keperawatan pada pasien dengan gangguan kardiovaskular menggunakan pendekatan berbasis bukti.',
                    'Keberhasilan ini merupakan hasil pendampingan dosen dan pengalaman praktik klinik mahasiswa di rumah sakit mitra.',
                ],
            ],
            [
                'slug' => 'seminar-riset-terapan-kesehatan-masyarakat-pesisir',
                'title' => 'Seminar Riset Terapan Kesehatan Masyarakat Pesisir',
                'category' => 'Penelitian',
                'date' => '2026-11-20',
                'image' => 'images/berita_seminar.jpg',
                'excerpt' => 'Dosen dan mahasiswa memaparkan hasil riset terapan terkait kesehatan ibu, anak, dan sanitasi lingkungan pesisir.',
                'body' => [
                    'BANJARMASIN — Lembaga Penelitian dan Pengabdian kepada Masyarakat STIKes Banua Sehat menyelenggarakan Seminar Riset Terapan Kesehatan Masyarakat Pesisir.',
                    'Sebanyak dua belas hasil riset dosen dan mahasiswa dipaparkan, mencakup kesehatan ibu dan anak, gizi masyarakat, serta sanitasi lingkungan di kawasan pesisir.',
                    'Hasil seminar akan ditindaklanjuti dalam program pengabdian masyarakat bersama pemerintah daerah dan puskesmas setempat.',
                ],
            ],
            [
                'slug' => 'peringatan-hari-kesehatan-nasional-2026',
                'title' => 'Peringatan Hari Kesehatan Nasional 2026 di Kampus STIKes Banua Sehat',
                'category' => 'Kemahasiswaan',
                'date' => '2026-11-12',
                'image' => 'images/hero_kampus_crop.jpg',
                'excerpt' => 'Rangkaian kegiatan meliputi penyuluhan kesehatan, donor darah, dan senam bersama warga sekitar kampus.',
                'body' => [
                    'GAMBUT — STIKes Banua Sehat memperingati Hari Kesehatan Nasional 2026 dengan rangkaian kegiatan penyuluhan kesehatan, donor darah, dan senam bersama warga sekitar kampus.',
                    'Kegiatan ini melibatkan mahasiswa dari seluruh program studi serta didukung oleh puskesmas dan palang merah setempat.',
                    'Peringatan Hari Kesehatan Nasional menjadi momentum bagi civitas akademika untuk memperkuat peran tenaga kesehatan dalam pelayanan kepada masyarakat.',
                ],
            ],
        ];

        foreach ($news as $item) {
            Post::updateOrCreate(
                ['slug' => $item['slug']],
                [
                    'user_id' => $admin->id,
                    'type' => Post::TYPE_BERITA,
                    'title' => $item['title'],
                    'category' => $item['category'],
                    'excerpt' => $item['excerpt'],
                    'body' => implode("\n\n", $item['body']),
                    'image' => $item['image'],
                    'published_at' => Carbon::parse($item['date'])->setTime(9, 0),
                ],
            );
        }

        $announcements = [
            [
                'slug' => 'jadwal-pembekalan-praktik-klinik-gelombang-ii-2026-2027',
                'title' => 'Jadwal Pembekalan Praktik Klinik Gelombang II TA 2026/2027',
                'date' => '2026-12-21',
                'excerpt' => 'Wajib diikuti mahasiswa semester VI S1 Keperawatan dan D3 Kebidanan.',
                'body' => 'Pembekalan praktik klinik gelombang II dilaksanakan pada 5–7 Januari 2027 di Auditorium Kampus. Mahasiswa wajib membawa buku panduan praktik dan kartu peserta.',
            ],
            [
                'slug' => 'pendaftaran-uji-kompetensi-nasional-periode-januari-2027',
                'title' => 'Pendaftaran Uji Kompetensi Nasional Periode Januari 2027',
                'date' => '2026-12-15',
                'excerpt' => 'Batas unggah berkas verifikasi ijazah hingga 5 Januari 2027.',
                'body' => 'Pendaftaran Uji Kompetensi Nasional periode Januari 2027 dibuka sampai 5 Januari 2027. Peserta wajib mengunggah berkas verifikasi ijazah melalui bagian akademik.',
            ],
            [
                'slug' => 'libur-akademik-natal-tahun-baru-layanan-administrasi',
                'title' => 'Libur Akademik Natal & Tahun Baru Layanan Administrasi',
                'date' => '2026-12-09',
                'excerpt' => 'Layanan BAAK dan perpustakaan kembali beroperasi 4 Januari 2027.',
                'body' => 'Layanan administrasi akademik dan perpustakaan diliburkan mulai 24 Desember 2026 sampai 3 Januari 2027. Layanan kembali beroperasi pada 4 Januari 2027.',
            ],
        ];

        foreach ($announcements as $item) {
            Post::updateOrCreate(
                ['slug' => $item['slug']],
                [
                    'user_id' => $editor->id,
                    'type' => Post::TYPE_PENGUMUMAN,
                    'title' => $item['title'],
                    'category' => null,
                    'excerpt' => $item['excerpt'],
                    'body' => $item['body'],
                    'image' => null,
                    'published_at' => Carbon::parse($item['date'])->setTime(8, 0),
                ],
            );
        }
    }
}
