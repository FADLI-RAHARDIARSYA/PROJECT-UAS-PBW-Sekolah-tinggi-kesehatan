# Design System — Portal STIKes Banua Sehat

Sumber: Proyek Stitch **portal-stikes** (ID: `16888674957922904897`).
Gaya: Resmi, modern, bersih (*Corporate / Modern*) dengan nuansa hijau tosca tua dan aksen biru muda.
Konfigurasi Tailwind referensi: [tailwind.config.js](./tailwind.config.js).

---

## 1. Warna (Color Palette)

Palet utama memakai **Hijau Tosca Tua** (`#004343` & `#0D5C5C`) untuk identitas institusi, tombol utama, hero, dan sidebar admin. **Biru Muda** (`#38BDF8` & `#006398`) dipakai sebagai aksen interaktif, penanda tab/menu aktif, dan lencana informasi.

### Warna Aksen & Status Semantik

| Token | Hex | Kegunaan |
| :--- | :--- | :--- |
| `accent` | `#38BDF8` | CTA di atas hero gelap, indikator menu/tab aktif, titik notifikasi, focus ring |
| `on-accent` | `#002B40` | Teks/ikon di atas `accent` |
| `success` | `#15803D` | Status aktif / tersedia (mis. lahan praktik aktif) |
| `on-success` | `#FFFFFF` | Teks di atas `success` |
| `warning` | `#B45309` | Peringatan / kuota terbatas |
| `on-warning` | `#FFFFFF` | Teks di atas `warning` |

### Palet Mode Terang (`light-*`, default)

| Token | Hex | Kegunaan |
| :--- | :--- | :--- |
| `light-primary` | `#004343` | Warna merek utama, tombol primer, latar hero & sidebar admin |
| `light-on-primary` | `#FFFFFF` | Teks/ikon di atas `light-primary` |
| `light-primary-container` | `#0D5C5C` | Hover tombol primer, item sidebar aktif, badge di hero |
| `light-on-primary-container` | `#8FD2D1` | Teks pendukung di atas permukaan hijau tosca |
| `light-secondary` | `#006398` | Tautan sekunder, aksen teks, label akreditasi/kuota |
| `light-on-secondary` | `#FFFFFF` | Teks di atas `light-secondary` |
| `light-secondary-container` | `#5BB8FE` | Hover tombol aksen biru muda |
| `light-on-secondary-container` | `#00476E` | Teks di atas `light-secondary-container` |
| `light-tertiary` | `#5E2F15` | Aksen tersier (jarang dipakai) |
| `light-on-tertiary` | `#FFFFFF` | Teks di atas `light-tertiary` |
| `light-tertiary-container` | `#7A4529` | Kontainer aksen tersier |
| `light-on-tertiary-container` | `#FFB692` | Teks di atas `light-tertiary-container` |
| `light-error` | `#BA1A1A` | Status gagal / hapus / validasi error |
| `light-on-error` | `#FFFFFF` | Teks di atas `light-error` |
| `light-error-container` | `#FFDAD6` | Latar pesan/lencana error |
| `light-on-error-container` | `#93000A` | Teks di atas `light-error-container` |
| `light-background` / `light-surface` | `#F8FAF9` | Latar utama halaman (putih kehijauan lembut) |
| `light-on-background` / `light-on-surface` | `#191C1C` | Teks utama |
| `light-surface-container-lowest` | `#FFFFFF` | Latar kartu, navbar, header tabel, form |
| `light-surface-container-low` | `#F2F4F3` | Latar header tabel, hover baris & tombol sekunder |
| `light-surface-container` | `#ECEEED` | Lapisan kontainer netral |
| `light-surface-container-high` | `#E6E9E8` | Latar tombol disabled / elemen nonaktif |
| `light-surface-container-highest` | `#E1E3E2` | Lapisan kontainer tertinggi |
| `light-surface-variant` | `#DAE4E4` | Latar badge status & baris tabel terpilih |
| `light-on-surface-variant` | `#3F4948` | Teks sekunder, subjudul, ikon netral, label tabel |
| `light-outline` | `#6F7978` | Garis tegas bila diperlukan |
| `light-outline-variant` | `#BEC8C8` | Garis tepi kartu, divider, input field (`1px`) |
| `light-inverse-surface` | `#2E3131` | Permukaan gelap/kontras (mis. toast/tooltip) |
| `light-inverse-on-surface` | `#EFF1F0` | Teks di atas `light-inverse-surface` |
| `light-inverse-primary` | `#8FD2D1` | Aksen primer di atas permukaan gelap |
| `light-surface-dim` | `#D8DADA` | Permukaan redup |
| `light-shadow` / `light-scrim` | `#000000` | Warna dasar bayangan / overlay modal |

### Palet Mode Gelap (`dark-*`, opsional dari token Stitch)

Token mode gelap tersedia di [tailwind.config.js](./tailwind.config.js) (`darkMode: 'class'`), antara lain: `dark-primary` (`#8FD2D1`), `dark-primary-container` (`#0D5C5C`), `dark-secondary` (`#93CCFF`), `dark-background` / `dark-surface` (`#111414`), `dark-surface-container-lowest` (`#0B0F0F`), `dark-surface-container` (`#1D2020`), `dark-on-surface` (`#E1E3E2`), `dark-outline-variant` (`#3F4948`).

---

## 2. Font & Tipografi

Font dimuat melalui Google Fonts:

1. **Wix Madefor Display** (`font-display`, `font-headline`) — weight `600`, `700` — untuk judul utama, heading section, dan identitas merek.
2. **Instrument Sans** (`font-title`, `font-body`, `font-label`) — weight `400`, `500`, `600` — untuk paragraf, label navigasi, tombol, formulir, dan isi tabel.
3. **Spline Sans Mono** (`font-mono`) — weight `500` — untuk kode lahan praktik, nomor SK, dan angka kuota.
4. **Material Symbols Outlined** — pustaka ikon pada desain Stitch.

### Skala Tipografi

| Token Tailwind | Font Family | Ukuran | Line Height | Letter Spacing | Weight | Kegunaan |
| :--- | :--- | :---: | :---: | :---: | :---: | :--- |
| `display-lg` | Wix Madefor Display | `44px` | `52px` | `-0.5px` | `700` | Judul hero desktop |
| `display-lg-mobile` | Wix Madefor Display | `32px` | `40px` | `-0.25px` | `700` | Judul hero mobile |
| `headline-lg` | Wix Madefor Display | `32px` | `40px` | `-0.25px` | `700` | Judul halaman utama |
| `headline-lg-mobile` | Wix Madefor Display | `26px` | `34px` | `-0.2px` | `700` | Judul halaman mobile |
| `headline-md` | Wix Madefor Display | `24px` | `32px` | `-0.15px` | `600` | Judul section / header admin |
| `headline-sm` | Wix Madefor Display | `20px` | `28px` | `0px` | `600` | Sub-section / judul dialog |
| `title-lg` | Instrument Sans | `18px` | `26px` | `0px` | `600` | Judul kartu & navbar brand |
| `title-md` | Instrument Sans | `16px` | `24px` | `0px` | `600` | Subjudul kartu / item daftar |
| `body-lg` | Instrument Sans | `16px` | `24px` | `0px` | `400` | Lead paragraf / isi artikel |
| `body-md` | Instrument Sans | `14px` | `22px` | `0px` | `400` | Teks isi kartu, tabel, form |
| `label-lg` | Instrument Sans | `14px` | `20px` | `0.1px` | `600` | Label tombol, navigasi, sidebar |
| `label-md` | Instrument Sans | `12px` | `16px` | `0.2px` | `500` | Label input, header tabel, tanggal |
| `label-sm` | Instrument Sans | `12px` | `14px` | `0.3px` | `500` | Teks badge/lencana |
| `mono-sm` | Spline Sans Mono | `12px` | `16px` | `0px` | `500` | Kode lahan (`LPK-2026-01`), angka kuota |

Catatan tipografi:
- Gunakan `tabular-nums` pada kuota, statistik, tanggal, dan kolom numerik tabel.
- Gunakan *Title Case* untuk judul halaman, nama program studi, dan nama institusi; *Sentence case* untuk paragraf, label form, dan deskripsi.
- Format tanggal Indonesia baku: `22 Desember 2026`.

---

## 3. Jarak, Grid, Bentuk & Gerak

### Skala Jarak (`spacing`)

Mengikuti kelipatan dasar `4px` / `8px`:

| Token | Nilai | Kegunaan Umum |
| :--- | :---: | :--- |
| `gutter-xs` | `4px` | Jarak mikro antar elemen kecil |
| `gutter-sm` | `8px` | Jarak ikon–teks, gap label–input |
| `gutter-md` | `16px` | Padding sel tabel, gap elemen dalam kartu |
| `gutter-lg` | `24px` | Padding kartu (`p-6`), gap antar kartu grid |
| `gutter-xl` | `32px` | Margin horizontal halaman desktop (`px-8`), gap antar blok admin |
| `section` | `64px` | Jarak vertikal antar section portal publik (`py-16`) |
| `page-margin` | `32px` | Margin tepi konten desktop |

### Layout & Grid

- **Portal publik (Desktop):** Fixed-max-width grid 12 kolom (`max-w-7xl` / `1280px`), margin horizontal `32px` (`px-8`), sticky navbar tinggi `80px` (`h-20`).
- **Portal publik (Mobile):** Acuan `390px` (dan harus rapi sampai `360px` sesuai PRD), layout 1 kolom dengan padding horizontal nyaman dan navigasi mobile.
- **Halaman Admin:** Sidebar tetap kiri selebar `256px`–`260px` (`w-64` di HTML Stitch, latar `light-primary`) + area konten fleksibel dengan topbar `80px` (`h-20`) dan area kerja `p-8`.
- **Login Admin:** Kartu tunggal terpusat (`max-w-md`) di atas latar `light-surface`.

### Sudut Membulat (`borderRadius`)

| Token | Nilai | Kegunaan |
| :--- | :---: | :--- |
| `sm` | `4px` | Elemen kecil / checkbox |
| `DEFAULT` | `8px` | Tombol, kolom input, wadah ikon brand |
| `md` | `12px` | Kartu berita, lahan praktik, tabel, kartu login |
| `lg` | `16px` | Panel besar / modal |
| `xl` | `24px` | Wadah hero/featured |
| `full` | `9999px` | Badge status, filter chip, avatar, titik notifikasi |

### Kedalaman (Elevation & Depth)

- Hierarki dibangun melalui **tonal layers** (`#F8FAF9` → `#FFFFFF`) dan **border tipis 1px** (`border-light-outline-variant`).
- Bayangan sangat halus (`shadow-sm`) hanya dipakai pada kartu terangkat / kartu login dan kondisi hover/dropdown.

### Transisi & Gerak (`motion`)

| Token | Durasi | Timing Function | Kegunaan |
| :--- | :---: | :--- | :--- |
| `state-change` | `120ms` | `ease-out` | Perubahan warna tombol, hover kartu & baris tabel |
| `surface-enter` | `200ms` | `cubic-bezier(0.2, 0, 0, 1)` | Munculnya dropdown/panel/modal |
| `surface-exit` | `150ms` | `cubic-bezier(0.3, 0, 1, 1)` | Menutupnya dropdown/panel/modal |

Hormati preferensi `prefers-reduced-motion`.

---

## 4. Komponen

File sticker-sheet kanonik tersimpan di folder [components/](./components/).

### Komponen Inti

1. **Badge** ([components/badge.html](./components/badge.html))
   - `badge-numeric`: lingkaran/pill numerik (`min-w-6 h-6 px-2 rounded-full bg-light-primary text-light-on-primary tabular-nums`).
   - `badge-dot`: titik penanda kecil (`w-2.5 h-2.5 rounded-full bg-accent`).
   - `badge-status`: lencana info/akreditasi (`px-3 py-1 rounded-full bg-light-surface-variant text-light-primary`).
   - `badge-success`: status aktif (`bg-success text-on-success`).
   - `badge-warning`: kuota terbatas / perhatian (`bg-warning text-on-warning`).
   - Di halaman hero juga digunakan varian badge gelap (`bg-light-primary-container text-light-on-primary` dengan dot `bg-accent`).

2. **Button** ([components/button.html](./components/button.html))
   - `button-primary`: `px-5 py-2.5 rounded bg-light-primary text-light-on-primary hover:bg-light-primary-container`.
   - `button-secondary`: `bg-light-surface-container-lowest text-light-primary border border-light-outline-variant hover:bg-light-surface-container-low`.
   - `button-accent` (dipakai di hero): `bg-accent text-on-accent hover:bg-light-secondary-container`.
   - `button-primary-disabled`: `bg-light-surface-container-high text-light-on-surface-variant opacity-60 cursor-not-allowed`.
   - `button-icon`: kotak `w-10 h-10 rounded border border-light-outline-variant` untuk tombol tutup/aksi baris.
   - `button-with-icon`: tombol primer/sekunder dengan ikon Material Symbols di depan (`gap-2`).
   - Focus state: `focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-light-secondary`.

3. **Card** ([components/card.html](./components/card.html))
   - `card-elevated`: kartu putih statis (`p-6 rounded-md bg-light-surface-container-lowest border border-light-outline-variant shadow-sm`) — untuk fasilitas & ringkasan.
   - `card-action`: kartu dengan footer pemisah (`border-t`) berisi metadata kuota dan tautan aksi *"Lihat Detail Lahan"*.
   - `card-interactive`: kartu tautan penuh (`<a>` atau `role="button"`) dengan hover `border-light-secondary` — untuk berita dan program studi.

4. **Input Field** ([components/input-field.html](./components/input-field.html))
   - `input-field-text`: label `label-md` + input `px-3.5 py-2.5 rounded border border-light-outline-variant` + teks bantuan opsional.
   - `input-field-icon`: input dengan ikon di kiri (`pl-10`) untuk email/pencarian, dan varian password dengan tombol toggle visibilitas di kanan (`pr-10`).
   - Focus state: `focus:border-light-primary focus:ring-2 focus:ring-accent focus:outline-none`.

5. **Table** ([components/table.html](./components/table.html))
   - `table-standard`: tabel baca-saja dengan wrapper `overflow-x-auto rounded-md border border-light-outline-variant`, header `bg-light-surface-container-low`, baris `divide-y`, angka kanan `font-mono tabular-nums`.
   - `table-interactive`: tabel admin dengan header dapat diurutkan (`aria-sort`) dan kolom aksi per baris.
   - `table-selectable`: tabel dengan kolom checkbox dan baris terpilih `bg-light-surface-variant`.

### Pola Komponen Halaman

- **Navbar Publik:** sticky top `h-20`, logo (`health_and_safety` dalam kotak `w-10 h-10 bg-light-primary`) + judul **STIKes Banua Sehat**, 5 tautan navigasi (link aktif bergaris bawah `border-b-2 border-accent`), dan tombol sekunder *"Portal Admin"*.
- **Hero Section:** latar penuh `bg-light-primary`, grid 12 kolom (6 kolom teks + CTA aksen biru muda, 6 kolom foto kampus `hero_kampus.jpg`).
- **Sidebar Admin:** lebar tetap `w-64`, latar `bg-light-primary`, item aktif dengan `bg-light-primary-container border-l-4 border-accent`, profil pengguna dan tautan *"Keluar dari Sesi"* di bagian bawah.
- **Top Bar Admin:** tinggi `h-20`, judul & subjudul di kiri, tanggal (`tabular-nums`) dan tombol aksi utama di kanan.

---

## 5. Daftar Halaman & Screenshot

| No | Halaman | File HTML | Screenshot | Ukuran Viewport |
| :--- | :--- | :--- | :--- | :---: |
| 1 | Beranda Portal (Desktop) | [01-beranda.html](./01-beranda.html) | [01-beranda.png](./01-beranda.png) | `1280 × 4368` |
| 1m | Beranda Portal (Mobile) | [01-beranda-mobile.html](./01-beranda-mobile.html) | [01-beranda-mobile.png](./01-beranda-mobile.png) | `390 × 7945` |
| 2a | Daftar Berita | [02a-daftar-berita.html](./02a-daftar-berita.html) | [02a-daftar-berita.png](./02a-daftar-berita.png) | `1280 × 1578` |
| 2b | Detail Berita | [02b-detail-berita.html](./02b-detail-berita.html) | [02b-detail-berita.png](./02b-detail-berita.png) | `1280 × 1515` |
| 3 | Daftar Lahan Praktik Klinik | [03-daftar-lahan-praktik.html](./03-daftar-lahan-praktik.html) | [03-daftar-lahan-praktik.png](./03-daftar-lahan-praktik.png) | `1280 × 1295` |
| 4 | Detail Lahan Praktik | [04-detail-lahan-praktik.html](./04-detail-lahan-praktik.html) | [04-detail-lahan-praktik.png](./04-detail-lahan-praktik.png) | `1280 × 1419` |
| 5 | Login Admin | [05-login-admin.html](./05-login-admin.html) | [05-login-admin.png](./05-login-admin.png) | `1280 × 1024` |
| 6 | Dashboard Admin | [06-dashboard-admin.html](./06-dashboard-admin.html) | [06-dashboard-admin.png](./06-dashboard-admin.png) | `1280 × 1024` |
| 7 | Kelola Lahan Praktik | [07-kelola-lahan-praktik.html](./07-kelola-lahan-praktik.html) | [07-kelola-lahan-praktik.png](./07-kelola-lahan-praktik.png) | `1280 × 1024` |

### Aset Gambar Lokal (`design/images/`)

- `hero_kampus.jpg` — foto utama hero beranda
- `pimpinan_ketua.jpg` — foto sambutan pimpinan
- `berita_wisuda.jpg` — gambar berita wisuda
- `berita_seminar.jpg` — gambar berita seminar
- `fasilitas_lab.jpg` — gambar fasilitas laboratorium
- `lahan_rsud.jpg` — gambar lahan praktik RSUD

---

## 6. Catatan Keselarasan dengan `docs/PRD.md`

Saat nanti masuk tahap implementasi Laravel (belum dikerjakan pada tahap ini):
- Teks badge *"Penerimaan Mahasiswa Baru TA 2026/2027"* pada hero beranda di Stitch perlu disesuaikan agar tidak mengarah ke alur pendaftaran mahasiswa baru (karena PMB berada di luar lingkup PRD).
- Menu sidebar admin pada desain Stitch hanya menampilkan contoh 5 item (`Dashboard`, `Lahan Praktik`, `Berita & Pengumuman`, `Program Studi`, `Pengaturan`). Pada implementasi nanti, sesuaikan menu dengan PRD: Hero, Sambutan, Visi-Misi, Berita, Pengumuman, Program Studi, Fasilitas, Lahan Praktik, dan Pengguna (dengan pembatasan peran Editor: hanya berita dan pengumuman).
- Halaman detail lahan praktik pada Stitch menampilkan contoh tabel distribusi stase per ruangan; pastikan field yang diimplementasikan tetap mengikuti skema data PRD (`prodi, nama, slug, jenis, alamat, kota, kontak, kapasitas, deskripsi, gambar, status aktif`).
