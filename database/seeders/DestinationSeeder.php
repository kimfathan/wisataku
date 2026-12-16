<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Destination;
use App\Models\Review;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * DATA CONTOH. Ganti nama, alamat, koordinat, harga tiket, dan jam buka
 * dengan data yang sebenarnya (koordinat di bawah hanya perkiraan).
 */
class DestinationSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            ['Pantai Losari', 'pantai', 'Jl. Penghibur, Kota Makassar', -5.1436, 119.4072, 0, '08:00', '17:00',
                'Pantai di tepi Kota Makassar dengan anjungan yang ramai dikunjungi, terutama saat sore hari untuk menikmati matahari terbenam.'],
            ['Air Terjun Bantimurung', 'alam', 'Kabupaten Maros, Sulawesi Selatan', -4.9941, 119.6847, 25000, '08:00', '17:00',
                'Kawasan air terjun di Kabupaten Maros yang dikenal sebagai tempat wisata alam dan habitat berbagai jenis kupu-kupu.'],
            ['Benteng Fort Rotterdam', 'budaya', 'Jl. Ujung Pandang, Kota Makassar', -5.1341, 119.4058, 10000, '08:00', '17:00',
                'Benteng peninggalan masa kerajaan Gowa-Tallo yang kemudian dikuasai Belanda, kini menjadi kawasan wisata sejarah dan budaya.'],
            ['Rammang-Rammang', 'alam', 'Kabupaten Maros, Sulawesi Selatan', -4.8149, 119.6309, 15000, '08:00', '17:00',
                'Kawasan karst di Kabupaten Maros dengan tebing batu kapur dan sungai yang dapat dijelajahi menggunakan perahu.'],
            ['Pantai Akkarena', 'pantai', 'Kawasan Tanjung Bunga, Kota Makassar', -5.1683, 119.3911, 10000, '08:00', '18:00',
                'Pantai di kawasan Tanjung Bunga, Makassar, yang cocok untuk bersantai dan menikmati suasana tepi laut.'],
            ['Kuliner Pisang Epe Losari', 'kuliner', 'Jl. Penghibur, Kota Makassar', -5.1426, 119.4076, 0, '15:00', '23:00',
                'Deretan pedagang pisang epe, makanan khas Makassar, di sepanjang tepi Pantai Losari.'],
        ];

        foreach ($data as [$name, $catSlug, $address, $lat, $lng, $price, $open, $close, $desc]) {
            Destination::updateOrCreate(
                ['slug' => Str::slug($name)],
                [
                    'category_id' => Category::where('slug', $catSlug)->value('id'),
                    'name' => $name,
                    'description' => $desc,
                    'address' => $address,
                    'latitude' => $lat,
                    'longitude' => $lng,
                    'ticket_price' => $price,
                    'open_time' => $open.':00',
                    'close_time' => $close.':00',
                ]
            );
        }

        // Pengguna contoh (password: password)
        $users = [];
        foreach ([['Budi', 'budi@example.com'], ['Sari', 'sari@example.com'], ['Andi', 'andi@example.com']] as [$n, $email]) {
            $users[] = User::firstOrCreate(
                ['email' => $email],
                ['name' => $n, 'password' => Hash::make('password')]
            );
        }

        // Ulasan contoh: [slug, indeks pengguna, rating, komentar]
        $reviews = [
            ['pantai-losari', 0, 5, 'Contoh ulasan: suasana sore harinya enak untuk bersantai.'],
            ['pantai-losari', 1, 4, 'Contoh ulasan: ramai saat akhir pekan, sebaiknya datang lebih awal.'],
            ['air-terjun-bantimurung', 0, 5, 'Contoh ulasan: tempatnya sejuk dan mudah dijangkau.'],
            ['air-terjun-bantimurung', 2, 4, 'Contoh ulasan: cocok untuk wisata keluarga.'],
            ['benteng-fort-rotterdam', 1, 5, 'Contoh ulasan: bangunannya terawat dan banyak informasi sejarah.'],
            ['rammang-rammang', 2, 5, 'Contoh ulasan: pemandangannya indah, perjalanan dengan perahu menyenangkan.'],
            ['pantai-akkarena', 0, 4, 'Contoh ulasan: pantainya tenang dan bersih.'],
            ['kuliner-pisang-epe-losari', 1, 4, 'Contoh ulasan: pilihan rasanya banyak dan harganya terjangkau.'],
        ];

        foreach ($reviews as [$slug, $i, $rating, $comment]) {
            $destinationId = Destination::where('slug', $slug)->value('id');

            Review::updateOrCreate(
                ['destination_id' => $destinationId, 'user_id' => $users[$i]->id],
                ['rating' => $rating, 'comment' => $comment]
            );
        }
    }
}
