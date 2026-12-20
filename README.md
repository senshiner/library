<div align="center">

# Perpustakaan Digital

**Katalog buku Indonesia dengan rak kategori, status eksemplar, dan sirkulasi peminjaman.**

Metadata ISBN dari Buku Indonesia API, antarmuka Blade mobile-first, dan demo SQLite yang siap dibuka.

[![Live Demo](https://img.shields.io/badge/demo-live-brightgreen)](https://libraryys-zeta.vercel.app/)
![PHP](https://img.shields.io/badge/PHP-8.2%2B-777BB4?logo=php&logoColor=white)
![Laravel](https://img.shields.io/badge/Laravel-11-FF2D20?logo=laravel&logoColor=white)
![License](https://img.shields.io/badge/License-MIT-blue.svg)

[Demo live](https://libraryys-zeta.vercel.app/) ·
[Fitur](#fitur) ·
[Data dan API](#data-dan-api) ·
[Menjalankan lokal](#menjalankan-lokal) ·
[Deploy demo](#deploy-demo)

</div>

## Fitur

- **Katalog digital** berisi 53 judul demo: cover 2:3, buku unggulan, terbit terbaru, rak kategori, dan status bisa dipinjam atau habis.
- **Pencarian dan filter** berdasarkan judul, penulis, penerbit, ISBN, kategori, ketersediaan, dan urutan judul/penulis/tahun/stok.
- **Detail buku** dengan penulis, penerbit, tahun, ISBN, kategori, jumlah eksemplar, deskripsi bila tersedia, dan buku terkait.
- **Autofill ISBN** dari Buku Indonesia API melalui endpoint internal yang terproteksi login dan rate limit. Form tetap dapat diisi manual bila API mati atau data tidak ditemukan.
- **Sirkulasi** untuk mencatat pinjaman dari katalog/detail buku, melihat jatuh tempo dan keterlambatan, lalu mengembalikan buku termasuk yang sudah terlambat.
- **Admin katalog dan anggota** untuk CRUD buku, upload cover, anggota aktif/nonaktif, pencarian, dan pagination.
- **Integritas riwayat**: buku dan anggota yang sudah memiliki riwayat peminjaman tidak dapat dihapus diam-diam.
- **Navigasi mobile** melayang untuk Beranda, Katalog, Pinjaman, dan Profil.

Aplikasi ini mengelola metadata dan eksemplar fisik. API yang dipakai tidak menyediakan isi ebook, jadi katalog tidak mengklaim fitur membaca atau pratinjau isi buku.

## Data dan API

Sumber metadata utama adalah [Buku Indonesia API](https://khrlanamm.github.io/buku-indonesia/api/v1/), API publik tanpa key dengan endpoint ISBN seperti:

```text
GET https://khrlanamm.github.io/buku-indonesia/api/v1/isbn/{isbn}.json
```

Integrasinya berada di `app/Services/BukuIndonesiaClient.php`:

- ISBN dinormalisasi dan divalidasi checksum ISBN-10/ISBN-13 sebelum request.
- Request memakai timeout 5 detik. Metadata yang berhasil diambil di-cache satu hari; kegagalan API tidak di-cache agar lookup berikutnya bisa dicoba lagi.
- Respons divalidasi field demi field. Judul atau penulis kosong dianggap tidak lengkap.
- Cover eksternal hanya diterima dari `https://covers.openlibrary.org/b/...`.
- Kegagalan jaringan, 404, dan data tidak lengkap menghasilkan pesan aman; form manual tetap bekerja.
- Endpoint browser `GET /books/lookup-isbn` hanya untuk user login dan dibatasi 30 request per menit.

### Snapshot demo

Deploy tidak bergantung pada jaringan untuk mengisi katalog. Snapshot lokal berada di:

```text
database/seeders/data/buku-indonesia-demo.json
```

Snapshot diambil pada 20 Desember 2026 dan berisi 43 buku `reviewed=true` yang covernya merespons HTTP 200 saat pemeriksaan. Tiga judul yang sudah ada sebagai data lokal tidak diduplikasi. Bersama 10 buku lokal, katalog demo berisi 53 judul.

Data katalog Buku Indonesia berlisensi CC0. Cover tetap milik pemilik hak masing-masing dan dimuat dari Open Library; aplikasi tidak mengunduh atau mengklaim kepemilikan cover tersebut.

Untuk memperbarui snapshot, ambil ulang record ISBN terpilih dari API, periksa `reviewed`, metadata, dan cover, lalu ganti file JSON beserta tanggal `retrieved_at`. Seeder bersifat idempotent untuk metadata dan tidak mereset stok buku yang sudah ada.

## Menjalankan lokal

Prasyarat: PHP 8.2+, Composer, Node.js 20+, dan SQLite/MySQL/PostgreSQL.

```bash
git clone https://github.com/senshiner/library.git
cd library
composer install
npm install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan storage:link
npm run build
php artisan serve
```

Buka `http://localhost:8000`.

Akun demo dari seeder:

```text
Email: demo@example.com
Password: password123
```

Untuk pengembangan asset:

```bash
npm run dev
php artisan serve
```

Tes memakai SQLite in-memory:

```bash
php artisan test
```

## Environment penting

| Key | Keterangan |
|---|---|
| `APP_KEY` | Kunci aplikasi Laravel |
| `APP_URL` | URL publik; skema HTTPS dipaksa hanya bila URL ini HTTPS |
| `DB_CONNECTION` | `sqlite`, `mysql`, atau `pgsql` |
| `DEMO_AUTO_LOGIN` | `true` hanya untuk hosting demo; pengunjung masuk sebagai akun demo |
| `BUKU_INDONESIA_API_URL` | Base URL API, default endpoint publik Buku Indonesia |

Jangan aktifkan `DEMO_AUTO_LOGIN` pada instalasi produksi biasa.

## Deploy demo

Branch `main` dideploy ke Vercel memakai `vercel.json` dan runtime `vercel-php@0.7.3`. Demo memakai `database/database.sqlite` yang ikut repo, session cookie, cache array, dan auto-login demo.

Karena filesystem demo bersifat read-only, perubahan data dan upload cover pada demo live tidak persisten. Instalasi lokal atau server dengan database dan storage persisten diperlukan untuk pemakaian nyata.

Asset hasil Vite di `public/build` ikut repo karena route Vercel menyajikan `/build/*` dari direktori tersebut. Jalankan `npm run build` sebelum commit perubahan CSS/JS.

## Struktur

```text
app/
├── Http/Controllers/       Katalog, anggota, sirkulasi, profil
├── Models/                 Book, Category, Member, Borrow, User
├── Services/               BukuIndonesiaClient
└── Support/                Validasi dan normalisasi ISBN
database/
├── database.sqlite         Database demo yang ikut deploy
├── seeders/                Data lokal, snapshot API, pinjaman demo
└── seeders/data/           Snapshot Buku Indonesia
resources/
├── css/app.css             Satu sistem visual katalog
├── js/app.js               Lookup ISBN dan konfirmasi form
└── views/                  Blade catalog-first dan admin
routes/
├── web.php                 Katalog, sirkulasi, profil
└── auth.php                Autentikasi Breeze
```

## Tech stack

Laravel 11, PHP 8.2, Blade, CSS custom, JavaScript vanilla, Vite, SQLite untuk demo, Pest untuk tes.

## License

MIT
