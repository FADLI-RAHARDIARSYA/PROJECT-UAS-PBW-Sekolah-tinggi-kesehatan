# PRD Portal STIKes Banua Sehat

## 1. Tujuan
Portal resmi sekolah tinggi kesehatan yang kontennya dikelola admin.

## 2. Pengguna
Pengunjung, Editor, Admin.

## 3. Fitur publik
Beranda (hero, sambutan, berita, pengumuman), visi-misi, program studi,
fasilitas, detail dan pencarian berita, footer.
Lahan praktik klinik: daftar, filter per prodi, pencarian, halaman detail.

## 4. Fitur admin
Login, dashboard, kelola: hero, sambutan, visi-misi, berita, pengumuman,
program studi, fasilitas, lahan praktik, pengguna.

## 5. Hak akses
Admin: semua. Editor: hanya berita dan pengumuman. Tanpa registrasi publik.

## 6. Data
users, posts, pages, hero_slides, study_programs, facilities,
practice_sites (prodi, nama, slug, jenis, alamat, kota, kontak,
kapasitas, deskripsi, gambar, status aktif).
Satu prodi punya banyak lahan praktik.

## 7. Kebutuhan lain
Responsif, validasi di server, CSRF, hash password, paginasi, slug unik.

## 8. Teknologi
Laravel 13, Blade, Tailwind CSS, Alpine.js, MySQL (nanti PostgreSQL).

## 9. Di luar lingkup
Pendaftaran mahasiswa baru, SIAKAD, pembayaran.

## 10. Kriteria selesai
- Konten dari admin tampil di halaman publik
- Lahan praktik bisa difilter per prodi, yang nonaktif tidak tampil
- Editor ditolak (403) di manajemen pengguna
- Rapi pada lebar 360 px dan 1366 px