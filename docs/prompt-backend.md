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