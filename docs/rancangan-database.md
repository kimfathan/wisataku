# Rancangan Database — Sistem Informasi Pariwisata "WisataKu"

Dokumen ini adalah implementasi rancangan database yang dipakai pada proyek ini.

## 1. Kebutuhan Data

Rancangan database disusun dari lima tampilan yang telah dibuat pada tugas UI/UX.

| Tampilan | Data yang ditampilkan atau disimpan | Tabel |
|---|---|---|
| Beranda | Kategori (tombol filter); destinasi populer (foto, nama, rating, harga tiket) | `categories`, `destinations`, `reviews` |
| Detail Destinasi | Deskripsi, jam buka, harga tiket, alamat, koordinat peta; ulasan pengunjung | `destinations`, `reviews`, `users` |
| Daftar Destinasi | Pencarian, filter kategori, urutan (populer, rating, harga), kartu destinasi | `destinations`, `categories`, `reviews` |
| Peta Destinasi | Koordinat (latitude, longitude) dan ringkasan tiap destinasi untuk pin peta | `destinations`, `reviews` |
| Masuk/Daftar | Data akun pengguna (nama, email, password) untuk menulis ulasan | `users` |

## 2. Relasi Antar Tabel

Tabel `reviews` menghubungkan `users` dan `destinations` (relasi banyak ke banyak).
Satu pengguna hanya dapat menulis satu ulasan untuk setiap destinasi
(unique `destination_id` + `user_id`).

| Tabel induk | Relasi | Tabel anak | Foreign key | Keterangan |
|---|---|---|---|---|
| `categories` | 1 : N | `destinations` | `destinations.category_id` | Satu kategori memiliki banyak destinasi |
| `destinations` | 1 : N | `reviews` | `reviews.destination_id` | Satu destinasi menerima banyak ulasan |
| `users` | 1 : N | `reviews` | `reviews.user_id` | Satu pengguna dapat menulis banyak ulasan |

## 3. Struktur Tabel

### 3.1 Tabel `categories`

| Kolom | Tipe data | Key | Null | Keterangan |
|---|---|---|---|---|
| id | BIGINT UNSIGNED | PK | Tidak | Identitas kategori (auto increment) |
| name | VARCHAR(50) | | Tidak | Nama kategori (Alam, Pantai, Budaya, Kuliner) |
| slug | VARCHAR(60) | Unique | Tidak | Nama kategori untuk URL dan filter |
| created_at, updated_at | TIMESTAMP | | Ya | Waktu dibuat dan diubah |

### 3.2 Tabel `destinations`

| Kolom | Tipe data | Key | Null | Keterangan |
|---|---|---|---|---|
| id | BIGINT UNSIGNED | PK | Tidak | Identifikasi destinasi (auto increment) |
| category_id | BIGINT UNSIGNED | FK | Tidak | Mengacu ke `categories.id` |
| name | VARCHAR(150) | | Tidak | Nama destinasi |
| slug | VARCHAR(170) | Unique | Tidak | Nama untuk URL, misalnya `pantai-losari` |
| description | TEXT | | Tidak | Deskripsi destinasi |
| address | VARCHAR(255) | | Tidak | Alamat destinasi |
| latitude | DECIMAL(10,7) | | Tidak | Koordinat lintang untuk peta |
| longitude | DECIMAL(10,7) | | Tidak | Koordinat bujur untuk peta |
| ticket_price | INT UNSIGNED | | Tidak | Harga tiket dalam rupiah (0 = gratis) |
| open_time | TIME | | Tidak | Jam buka (bawaan 08:00) |
| close_time | TIME | | Tidak | Jam tutup (bawaan 17:00) |
| image | VARCHAR(255) | | Ya | URL atau path foto destinasi |
| created_at, updated_at | TIMESTAMP | | Ya | Waktu dibuat dan diubah |

### 3.3 Tabel `reviews`

| Kolom | Tipe data | Key | Null | Keterangan |
|---|---|---|---|---|
| id | BIGINT UNSIGNED | PK | Tidak | Identitas ulasan (auto increment) |
| destination_id | BIGINT UNSIGNED | FK | Tidak | Mengacu ke `destinations.id` |
| user_id | BIGINT UNSIGNED | FK | Tidak | Mengacu ke `users.id` |
| rating | TINYINT UNSIGNED | | Tidak | Rating bintang 1 sampai 5 (divalidasi pada aplikasi) |
| comment | TEXT | | Ya | Komentar pengunjung |
| created_at, updated_at | TIMESTAMP | | Ya | Waktu dibuat dan diubah |

Unique: (`destination_id`, `user_id`)

### 3.4 Tabel `users`

| Kolom | Tipe data | Key | Null | Keterangan |
|---|---|---|---|---|
| id | BIGINT UNSIGNED | PK | Tidak | Identitas pengguna (auto increment) |
| name | VARCHAR(255) | | Tidak | Nama pengguna |
| email | VARCHAR(255) | Unique | Tidak | Email untuk login |
| email_verified_at | TIMESTAMP | | Ya | Waktu verifikasi email (bawaan Laravel) |
| password | VARCHAR(255) | | Tidak | Password yang sudah di-hash |
| remember_token | VARCHAR(100) | | Ya | Token fitur "Ingat saya" |
| created_at, updated_at | TIMESTAMP | | Ya | Waktu dibuat dan diubah |

## 4. Aturan dan Alasan Perancangan

- Kategori dipisah dari destinasi agar nama kategori tidak berulang di setiap baris destinasi (normalisasi).
- Rating rata-rata tidak disimpan di tabel `destinations`, tetapi dihitung dari tabel `reviews`, sehingga selalu sesuai dengan ulasan terbaru dan tidak terjadi data ganda.
- Kolom `slug` memakai unique agar alamat halaman detail mudah dibaca dan tidak kembar.
- Latitude dan longitude disimpan terpisah dengan presisi 7 desimal untuk menampilkan pin pada peta.
- Kombinasi `destination_id` dan `user_id` dibuat unique agar satu pengguna hanya punya satu ulasan per destinasi.
- Ulasan ikut terhapus jika destinasi atau pengguna dihapus (cascade); kategori yang masih dipakai destinasi tidak dapat dihapus (restrict).

## 5. Implementasi di Laravel

Perintah untuk membuat tabel dan mengisi data contoh:

```sh
php artisan migrate --seed
```

| Komponen | File |
|---|---|
| Migration | `create_categories_table`, `create_destinations_table`, `create_reviews_table` |
| Model | `Category`, `Destination`, `Review` (relasi hasMany dan belongsTo) |
| Seeder | `CategorySeeder`, `DestinationSeeder`, `DatabaseSeeder` |
| Controller | `HomeController`, `DestinationController`, `ReviewController`, `AuthController` |
| View (Blade) | `home`, `destinations/index`, `destinations/map`, `destinations/show`, `auth/login`, `auth/register` |
| Route | `routes/web.php` |
