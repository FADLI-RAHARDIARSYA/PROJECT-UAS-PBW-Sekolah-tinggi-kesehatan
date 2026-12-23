Tahap 1. Berdasarkan docs/PRD.md, buat migration, model, relasi, factory,
dan seeder dengan data fiktif. Buat akun admin dan editor dari
ADMIN_EMAIL, ADMIN_PASSWORD, EDITOR_EMAIL, EDITOR_PASSWORD di .env.
Kode harus jalan di MySQL dan PostgreSQL. Jangan buat login atau CRUD dulu.
Tampilkan rencana dulu.

Tahap 2. Buat login, logout, dan role admin/editor dengan middleware dan
Policy, memakai tampilan design/05-login-admin.html. Tanpa registrasi publik.
Batasi percobaan login. Buat dashboard sederhana dan halaman daftar pengguna
khusus admin. Buat feature test: editor mendapat 403 pada manajemen pengguna.
Pastikan test memakai database terpisah, bukan portal_institusi.
Tampilkan rencana dulu.

Tahap 3. Buat CRUD admin untuk semua modul di docs/PRD.md sesuai design/,
dengan Form Request, Policy, paginasi, slug unik, dan pencarian whereLike.
Modul utama: lahan praktik (practice_sites) dengan pilihan prodi.
Editor hanya boleh mengelola berita dan pengumuman.
Unggah gambar lewat Storage dengan disk dari konfigurasi, maksimal 2 MB.
Ganti data contoh di halaman publik dengan data database.
Tambahkan feature test: admin menambah lahan praktik, validasi menolak data
kosong, filter prodi benar, lahan nonaktif tidak tampil.
Tampilkan rencana dulu.