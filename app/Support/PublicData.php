<?php

namespace App\Support;

use Carbon\Carbon;
use Illuminate\Support\Collection;

class PublicData
{
    public static function formatDate(string $date, bool $short = false): string
    {
        return Carbon::parse($date)
            ->locale('id')
            ->translatedFormat($short ? 'j M Y' : 'j F Y');
    }

    public static function heroSlides(): array
    {
        return [
            [
                'id' => 1,
                'badge' => 'Pendidikan Tinggi Kesehatan Terakreditasi',
                'title' => 'Mencetak Tenaga Kesehatan Unggul, Humanis, dan Berdaya Saing Klinis',
                'description' => 'STIKes Banua Sehat menyelenggarakan pendidikan tinggi kesehatan terakreditasi dengan dukungan jejaring rumah sakit pendidikan dan fasilitas laboratorium simulasi modern.',
                'image' => 'images/hero_kampus_crop.jpg',
                'image_alt' => 'Gedung Kampus Utama STIKes Banua Sehat',
            ],
        ];
    }

    public static function stats(): array
    {
        return [
            ['value' => '4', 'label' => 'Program Studi Terakreditasi'],
            ['value' => '28', 'label' => 'Lahan Praktik Klinik Mitra'],
            ['value' => '1.840', 'label' => 'Mahasiswa Aktif'],
            ['value' => '96%', 'label' => 'Serapan Lulusan di Fasyankes'],
        ];
    }

    public static function welcome(): array
    {
        return [
            'label' => 'Sambutan Pimpinan',
            'title' => 'Menjawab Tantangan Layanan Kesehatan Melalui Pendidikan Berbasis Bukti',
            'paragraphs' => [
                "Assalamu'alaikum warahmatullahi wabarakatuh. Selamat datang di portal resmi STIKes Banua Sehat. Sebagai perguruan tinggi kesehatan di Kalimantan Selatan, kami berkomitmen menyelaraskan kurikulum akademik dengan kebutuhan nyata di rumah sakit, puskesmas, dan komunitas.",
                'Melalui keterbukaan informasi lahan praktik klinik, bimbingan pembimbing klinik bersertifikat, dan riset terapan, kami memastikan setiap lulusan siap mengabdi dengan integritas tinggi.',
            ],
            'name' => 'Dr. Hj. Siti Aminah, S.Kep., Ns., M.Kes.',
            'role' => 'Ketua STIKes Banua Sehat',
            'image' => 'images/pimpinan_ketua.jpg',
            'image_alt' => 'Dr. Hj. Siti Aminah, S.Kep., Ns., M.Kes. — Ketua STIKes Banua Sehat',
        ];
    }

    public static function vision(): array
    {
        return [
            'label' => 'Visi Institusi',
            'text' => 'Menjadi Sekolah Tinggi Ilmu Kesehatan unggul yang menghasilkan tenaga kesehatan profesional, humanis, dan berdaya saing klinis di tingkat nasional pada tahun 2035.',
            'footer' => 'Berlandaskan etika profesi, praktik berbasis bukti, dan pengabdian masyarakat.',
        ];
    }

    public static function missions(): array
    {
        return [
            'Menyelenggarakan pendidikan vokasi, sarjana, dan profesi kesehatan yang terintegrasi dengan standar kompetensi klinis nasional.',
            'Mengembangkan riset terapan dan inovasi pelayanan kesehatan berbasis bukti untuk menjawab kebutuhan fasilitas pelayanan kesehatan.',
            'Melaksanakan pengabdian masyarakat yang berkesinambungan melalui kemitraan aktif dengan rumah sakit, puskesmas, dan pemerintah daerah.',
            'Membangun tata kelola institusi yang akuntabel, modern, dan berorientasi pada mutu lulusan.',
        ];
    }

    public static function programs(): Collection
    {
        return collect([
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
        ]);
    }

    public static function facilities(): Collection
    {
        return collect([
            [
                'slug' => 'lab-keperawatan-osce',
                'name' => 'Lab Keperawatan OSCE',
                'category' => 'Laboratorium Klinik',
                'icon' => 'biotech',
                'short_description' => '12 bilik ujian klinis terstandar.',
                'description' => 'Laboratorium Objective Structured Clinical Examination (OSCE) dengan 12 bilik terstandar untuk simulasi pemeriksaan fisik, prosedur keperawatan, dan ujian kompetensi mahasiswa.',
                'image' => 'images/fasilitas_lab.jpg',
            ],
            [
                'slug' => 'lab-kebidanan-anc',
                'name' => 'Lab Kebidanan & ANC',
                'category' => 'Laboratorium Klinik',
                'icon' => 'pregnant_woman',
                'short_description' => 'Phantom persalinan & inkubator.',
                'description' => 'Ruang praktik asuhan kehamilan, persalinan, dan neonatal dengan phantom persalinan, inkubator, serta peralatan ante natal care lengkap.',
                'image' => 'images/fasilitas_lab.jpg',
            ],
            [
                'slug' => 'lab-farmasetika',
                'name' => 'Lab Farmasetika',
                'category' => 'Laboratorium Klinik',
                'icon' => 'science',
                'short_description' => 'Peracikan steril & analisis obat.',
                'description' => 'Laboratorium peracikan sediaan farmasi, teknik steril, dan analisis obat untuk mendukung kompetensi farmasi klinik mahasiswa.',
                'image' => 'images/fasilitas_lab.jpg',
            ],
            [
                'slug' => 'perpustakaan-digital',
                'name' => 'Perpustakaan Digital',
                'category' => 'Sarana Akademik',
                'icon' => 'menu_book',
                'short_description' => 'Akses jurnal medis terindeks.',
                'description' => 'Ruang baca dan akses repositori digital dengan jurnal medis terindeks serta koleksi buku referensi kesehatan.',
                'image' => 'images/hero_kampus.jpg',
            ],
            [
                'slug' => 'ruang-simulasi-bangsal',
                'name' => 'Ruang Simulasi Bangsal',
                'category' => 'Laboratorium Klinik',
                'icon' => 'bed',
                'short_description' => 'Tata ruang bangsal rumah sakit.',
                'description' => 'Ruang simulasi bangsal yang meniru lingkungan perawatan rumah sakit untuk latihan kolaborasi dan komunikasi klinis.',
                'image' => 'images/hero_kampus.jpg',
            ],
            [
                'slug' => 'auditorium-kampus',
                'name' => 'Auditorium Kampus',
                'category' => 'Sarana Akademik',
                'icon' => 'campaign',
                'short_description' => 'Kegiatan akademik dan seminar.',
                'description' => 'Auditorium utama untuk kuliah umum, seminar nasional, wisuda, dan kegiatan kemahasiswaan.',
                'image' => 'images/hero_kampus.jpg',
            ],
        ]);
    }

    public static function news(): Collection
    {
        return collect([
            [
                'slug' => 'wisuda-angkatan-xii-kukuhkan-312-tenaga-kesehatan-profesional',
                'title' => 'Wisuda Angkatan XII STIKes Banua Sehat Kukuhkan 312 Tenaga Kesehatan Profesional',
                'category' => 'Akademik',
                'date' => '2026-12-18',
                'author' => 'Humas STIKes Banua Sehat',
                'image' => 'images/berita_wisuda.jpg',
                'image_alt' => 'Wisuda Angkatan XII STIKes Banua Sehat',
                'caption' => 'Suasana pengukuhan lulusan Program Studi Keperawatan, Profesi Ners, Kebidanan, dan Farmasi Klinik di Auditorium Utama.',
                'excerpt' => 'Rapat senat terbuka mengukuhkan lulusan Keperawatan, Ners, Kebidanan, dan Farmasi Klinik dengan tingkat kelulusan uji kompetensi 98,4%.',
                'body' => [
                    'BANJAR — Sekolah Tinggi Ilmu Kesehatan (STIKes) Banua Sehat resmi mengukuhkan sebanyak 312 lulusan baru dalam Rapat Senat Terbuka Wisuda Angkatan XII yang digelar di Auditorium Utama Kampus Gambut, Jumat (18/12).',
                    'Para wisudawan terdiri atas 118 lulusan S1 Ilmu Keperawatan, 84 lulusan Profesi Ners, 62 lulusan D3 Kebidanan, serta 48 lulusan S1 Farmasi Klinik. Pada periode ini, tingkat kelulusan Uji Kompetensi Nasional mencapai 98,4 persen pada percobaan pertama.',
                    'Ketua STIKes Banua Sehat, Dr. Hj. Siti Aminah, S.Kep., Ns., M.Kes., menyampaikan bahwa capaian tersebut merupakan buah dari penguatan jam praktik klinik dan pendampingan intensif oleh pembimbing klinik di 28 rumah sakit dan puskesmas mitra.',
                    'Acara turut dihadiri perwakilan Dinas Kesehatan Provinsi Kalimantan Selatan serta pimpinan RSUD Ulin Banjarmasin yang sekaligus menyerahkan sertifikat penghargaan bagi sepuluh lulusan dengan indeks prestasi tertinggi.',
                ],
            ],
            [
                'slug' => 'simposium-nasional-kegawatdaruratan-maternal-neonatal',
                'title' => 'Simposium Nasional Manajemen Kegawatdaruratan Maternal & Neonatal',
                'category' => 'Klinik & Kemitraan',
                'date' => '2026-12-12',
                'author' => 'Humas STIKes Banua Sehat',
                'image' => 'images/berita_seminar.jpg',
                'image_alt' => 'Pelatihan Kegawatdaruratan Maternal',
                'caption' => 'Peserta mengikuti simulasi kegawatdaruratan maternal dan neonatal bersama pembimbing klinik rumah sakit mitra.',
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
                'author' => 'Humas STIKes Banua Sehat',
                'image' => 'images/lahan_rsud.jpg',
                'image_alt' => 'Penandatanganan MoU RSUD Ulin',
                'caption' => 'Penandatanganan perpanjangan kerja sama praktik klinik bersama RSUD Ulin Banjarmasin.',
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
                'author' => 'Humas STIKes Banua Sehat',
                'image' => 'images/fasilitas_lab.jpg',
                'image_alt' => 'Audit Mutu Laboratorium OSCE',
                'caption' => 'Tim verifikator meninjau bilik dan peralatan Laboratorium OSCE STIKes Banua Sehat.',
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
                'author' => 'Humas STIKes Banua Sehat',
                'image' => 'images/hero_kampus.jpg',
                'image_alt' => 'Kampus STIKes Banua Sehat',
                'caption' => 'Tim mahasiswa STIKes Banua Sehat berfoto bersama pembimbing setelah kompetisi nasional.',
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
                'author' => 'Humas STIKes Banua Sehat',
                'image' => 'images/berita_seminar.jpg',
                'image_alt' => 'Seminar Riset Terapan Kesehatan',
                'caption' => 'Dosen dan mahasiswa memaparkan hasil riset terapan kesehatan masyarakat pesisir.',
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
                'author' => 'Humas STIKes Banua Sehat',
                'image' => 'images/hero_kampus.jpg',
                'image_alt' => 'Kegiatan Hari Kesehatan Nasional di Kampus',
                'caption' => 'Mahasiswa mengikuti rangkaian kegiatan Hari Kesehatan Nasional di lingkungan kampus.',
                'excerpt' => 'Rangkaian kegiatan meliputi penyuluhan kesehatan, donor darah, dan senam bersama warga sekitar kampus.',
                'body' => [
                    'GAMBUT — STIKes Banua Sehat memperingati Hari Kesehatan Nasional 2026 dengan rangkaian kegiatan penyuluhan kesehatan, donor darah, dan senam bersama warga sekitar kampus.',
                    'Kegiatan ini melibatkan mahasiswa dari seluruh program studi serta didukung oleh puskesmas dan palang merah setempat.',
                    'Peringatan Hari Kesehatan Nasional menjadi momentum bagi civitas akademika untuk memperkuat peran tenaga kesehatan dalam pelayanan kepada masyarakat.',
                ],
            ],
        ]);
    }

    public static function announcements(): Collection
    {
        return collect([
            [
                'date' => '2026-12-21',
                'title' => 'Jadwal Pembekalan Praktik Klinik Gelombang II TA 2026/2027',
                'excerpt' => 'Wajib diikuti mahasiswa semester VI S1 Keperawatan dan D3 Kebidanan.',
            ],
            [
                'date' => '2026-12-15',
                'title' => 'Pendaftaran Uji Kompetensi Nasional Periode Januari 2027',
                'excerpt' => 'Batas unggah berkas verifikasi ijazah hingga 5 Januari 2027.',
            ],
            [
                'date' => '2026-12-09',
                'title' => 'Libur Akademik Natal & Tahun Baru Layanan Administrasi',
                'excerpt' => 'Layanan BAAK dan perpustakaan kembali beroperasi 4 Januari 2027.',
            ],
        ]);
    }

    public static function practiceSites(): Collection
    {
        return collect([
            [
                'slug' => 'rsud-ulin-banjarmasin',
                'code' => 'LPK-01',
                'name' => 'RSUD Ulin Banjarmasin',
                'type' => 'Rumah Sakit Pendidikan Tipe A',
                'address' => 'Jl. A. Yani Km. 2,5',
                'city' => 'Banjarmasin',
                'contact' => '(0511) 3252180',
                'capacity' => 45,
                'prodi' => ['s1-ilmu-keperawatan', 'profesi-ners', 'd3-kebidanan'],
                'description' => 'RSUD Ulin Banjarmasin merupakan rumah sakit rujukan tersier dan lahan praktik klinik utama bagi mahasiswa STIKes Banua Sehat. Mahasiswa mendapatkan pengalaman langsung di instalasi gawat darurat, ruang rawat intensif, kamar bedah, serta poli kebidanan dan penyakit dalam di bawah supervisi pembimbing klinik bersertifikat.',
                'image' => 'images/lahan_rsud.jpg',
                'active' => true,
            ],
            [
                'slug' => 'rsud-dr-h-moch-ansari-saleh',
                'code' => 'LPK-02',
                'name' => 'RSUD Dr. H. Moch. Ansari Saleh',
                'type' => 'Rumah Sakit Pendidikan Tipe B',
                'address' => 'Jl. Brigjen H. Hasan Basri',
                'city' => 'Banjarmasin',
                'contact' => '(0511) 3301734',
                'capacity' => 36,
                'prodi' => ['s1-ilmu-keperawatan', 'profesi-ners', 's1-farmasi-klinik'],
                'description' => 'Rumah sakit pendidikan tipe B dengan layanan rawat inap, rawat jalan, dan instalasi farmasi. Mahasiswa menjalani praktik keperawatan medikal bedah, keperawatan jiwa, dan pelayanan kefarmasian klinik.',
                'image' => 'images/lahan_rsud.jpg',
                'active' => true,
            ],
            [
                'slug' => 'puskesmas-sungai-jingah',
                'code' => 'LPK-03',
                'name' => 'Puskesmas Sungai Jingah',
                'type' => 'Puskesmas Rawat Jalan & KIA',
                'address' => 'Jl. Sungai Jingah',
                'city' => 'Banjarmasin',
                'contact' => '(0511) 3304271',
                'capacity' => 18,
                'prodi' => ['s1-ilmu-keperawatan', 'd3-kebidanan'],
                'description' => 'Puskesmas dengan layanan rawat jalan, kesehatan ibu dan anak, serta program kesehatan komunitas. Mahasiswa belajar asuhan keperawatan komunitas dan kebidanan di tingkat layanan primer.',
                'image' => 'images/fasilitas_lab.jpg',
                'active' => true,
            ],
            [
                'slug' => 'rsud-ratu-zalecha-martapura',
                'code' => 'LPK-04',
                'name' => 'RSUD Ratu Zalecha Martapura',
                'type' => 'Rumah Sakit Pendidikan Tipe B',
                'address' => 'Jl. Sekumpul No. 66',
                'city' => 'Martapura',
                'contact' => '(0511) 4721000',
                'capacity' => 30,
                'prodi' => ['profesi-ners', 'd3-kebidanan'],
                'description' => 'Rumah sakit daerah di Kabupaten Banjar dengan layanan maternal, anak, dan penyakit dalam. Mahasiswa memperoleh pengalaman rotasi klinik di bangsal rawat inap dan kamar bersalin.',
                'image' => 'images/lahan_rsud.jpg',
                'active' => true,
            ],
            [
                'slug' => 'klinik-pratama-banua-sehat',
                'code' => 'LPK-05',
                'name' => 'Klinik Pratama Banua Sehat',
                'type' => 'Klinik Pratama',
                'address' => 'Jl. Ahmad Yani Km. 14',
                'city' => 'Kabupaten Banjar',
                'contact' => '(0511) 4220819',
                'capacity' => 20,
                'prodi' => ['s1-ilmu-keperawatan', 's1-farmasi-klinik'],
                'description' => 'Klinik pratama mitra dengan layanan rawat jalan, pemeriksaan dasar, dan manajemen obat. Cocok untuk praktik keperawatan komunitas dan pelayanan kefarmasian.',
                'image' => 'images/fasilitas_lab.jpg',
                'active' => true,
            ],
            [
                'slug' => 'puskesmas-gambut',
                'code' => 'LPK-06',
                'name' => 'Puskesmas Gambut',
                'type' => 'Puskesmas Rawat Inap',
                'address' => 'Jl. Ahmad Yani Km. 14, Gambut',
                'city' => 'Kabupaten Banjar',
                'contact' => '(0511) 4233560',
                'capacity' => 24,
                'prodi' => ['s1-ilmu-keperawatan', 'd3-kebidanan'],
                'description' => 'Puskesmas rawat inap yang menjadi lahan praktik keperawatan komunitas dan kebidanan. Mahasiswa terlibat dalam pelayanan ibu dan anak serta program kesehatan masyarakat.',
                'image' => 'images/hero_kampus.jpg',
                'active' => true,
            ],
            [
                'slug' => 'rsud-h-damanhuri-barabai',
                'code' => 'LPK-07',
                'name' => 'RSUD H. Damanhuri Barabai',
                'type' => 'Rumah Sakit Pendidikan Tipe B',
                'address' => 'Jl. Murakata No. 1',
                'city' => 'Barabai',
                'contact' => '(0517) 41001',
                'capacity' => 28,
                'prodi' => ['profesi-ners', 's1-farmasi-klinik'],
                'description' => 'Rumah sakit daerah di Kabupaten Hulu Sungai Tengah yang sedang dalam proses pembaruan perjanjian kerja sama praktik klinik.',
                'image' => 'images/lahan_rsud.jpg',
                'active' => false,
            ],
        ]);
    }
}
