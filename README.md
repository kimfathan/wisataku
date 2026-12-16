# WisataKu — Sistem Informasi Pariwisata (Laravel)

Website informasi destinasi wisata dengan pencarian, filter kategori, peta lokasi, dan ulasan pengunjung.
Dibangun dari rancangan UI/UX 5 tampilan: Beranda, Daftar Destinasi, Peta Destinasi, Detail Destinasi, Masuk/Daftar.

Rancangan database lengkapnya ada di [`docs/rancangan-database.md`](docs/rancangan-database.md).

## Syarat
- PHP 8.3+ dan Composer
- Koneksi internet saat membuka website (font, peta OpenStreetMap, dan Leaflet dimuat dari internet)

## Cara menjalankan

Project ini sudah lengkap di folder ini (Laravel 13 + PHP 8.4).

```sh
composer install
cp .env.example .env          # lewati bila .env sudah ada
php artisan key:generate
php artisan migrate --seed     # membuat tabel + data contoh
php artisan serve
```

Buka http://127.0.0.1:8000

Untuk mengulang dari awal (menghapus semua tabel):
```sh
php artisan migrate:fresh --seed
```

### Database

Proyek ini memakai **MySQL** dengan database `db_wisata` (sudah dibuat di MAMP, charset `utf8mb4`).
Pengaturan di `.env`:

```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=8889      # port MySQL MAMP (XAMPP/Laragon = 3306)
DB_DATABASE=db_wisata
DB_USERNAME=root
DB_PASSWORD=root  # password root bawaan MAMP
```

Kalau database belum ada, buat dulu:

```
CREATE DATABASE db_wisata CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

Alternatif: pakai SQLite (bawaan Laravel) dengan mengubah `.env` menjadi
`DB_CONNECTION=sqlite` dan `DB_DATABASE=database/database.sqlite`.

## Akun contoh
- `budi@example.com` / `password`
- `sari@example.com` / `password`
- `andi@example.com` / `password`

Atau daftar akun baru lewat halaman **Daftar**.

## Halaman dan rute

| Halaman | URL | Fungsi |
|---|---|---|
| Beranda | `/` | Pencarian, tombol kategori, destinasi populer |
| Daftar Destinasi | `/destinasi` | Pencarian, filter kategori, urutkan, paginasi |
| Peta Destinasi | `/peta` | Peta dengan pin, pencarian lokasi, daftar destinasi |
| Detail Destinasi | `/destinasi/{slug}` | Info, peta lokasi, petunjuk arah, ulasan |
| Masuk | `/masuk` | Login |
| Daftar | `/daftar` | Registrasi akun |

Ulasan (tambah, ubah, hapus milik sendiri) hanya untuk pengguna yang sudah login.
Satu pengguna hanya punya satu ulasan per destinasi (mengirim lagi akan memperbarui ulasan lama).

## Struktur database

- `categories` (id, name, slug)
- `destinations` (id, category_id, name, slug, description, address, latitude, longitude, ticket_price, open_time, close_time, image)
- `reviews` (id, destination_id, user_id, rating, comment)
- `users` (tabel bawaan Laravel)

Relasi: `categories` 1—N `destinations`, `destinations` 1—N `reviews`, `users` 1—N `reviews`.
Foreign key: `reviews` cascade saat destinations/users dihapus, `destinations.category_id` restrict.

## Struktur folder

```
app/Http/Controllers/   AuthController, DestinationController, HomeController, ReviewController
app/Models/             Category, Destination, Review
database/migrations/    create_categories_table, create_destinations_table, create_reviews_table
database/seeders/       CategorySeeder, DestinationSeeder, DatabaseSeeder
resources/views/        home, destinations/*, auth/*, layouts/app, partials/card
public/css/             wisataku.css
public/images/         foto cadangan                    (destinasi-contoh.jpg)
docs/                   rancangan-database.md
```

## Catatan
- Data pada `DestinationSeeder` adalah **contoh** (koordinat perkiraan). Ganti dengan data sebenarnya.
- Foto destinasi: isi kolom `image` dengan URL gambar, atau jalankan `php artisan storage:link` lalu simpan file di `storage/app/public` dan isi `image` dengan nama path-nya. Jika kosong, dipakai `public/images/destinasi-contoh.jpg`.
- Latar bagian atas Beranda memakai foto `public/images/hero.jpg` (sudah diisi). Ganti file tersebut untuk memakai foto lain; jika file dihapus, dipakai warna biru.
