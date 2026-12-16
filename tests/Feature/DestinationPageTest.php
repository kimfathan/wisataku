<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Destination;
use App\Models\Review;
use App\Models\User;
use Database\Seeders\CategorySeeder;
use Database\Seeders\DestinationSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DestinationPageTest extends TestCase
{
    use RefreshDatabase;

    public function test_tamu_diarahkan_ke_login_saat_membuka_halaman_destinasi(): void
    {
        $destination = $this->destination();

        foreach ([
            route('destinations.index'),
            route('destinations.map'),
            route('destinations.show', $destination),
        ] as $url) {
            $this->get($url)
                ->assertRedirect(route('login'))
                ->assertSessionHas('url.intended', $url);
        }
    }

    private function destination(array $attributes = []): Destination
    {
        $category = Category::firstOrCreate(
            ['slug' => 'pantai'],
            ['name' => 'Pantai']
        );

        return Destination::create(array_merge([
            'category_id' => $category->id,
            'name' => 'Pantai Losari',
            'slug' => 'pantai-losari',
            'description' => 'Pantai di tepi Kota Makassar.',
            'address' => 'Jl. Penghibur, Makassar',
            'latitude' => -5.1436,
            'longitude' => 119.4072,
            'ticket_price' => 0,
            'open_time' => '08:00:00',
            'close_time' => '17:00:00',
        ], $attributes));
    }

    public function test_beranda_menampilkan_destinasi_dan_kategori(): void
    {
        $this->destination();

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('WisataKu')
            ->assertSee('Pantai Losari')
            ->assertSee('Pantai');
    }

    public function test_beranda_memakai_foto_asli_untuk_destinasi_contoh(): void
    {
        $this->seed([CategorySeeder::class, DestinationSeeder::class]);

        $response = $this->get(route('home'))->assertOk();

        foreach (['pantai-losari', 'air-terjun-bantimurung', 'benteng-fort-rotterdam', 'rammang-rammang', 'pantai-akkarena', 'kuliner-pisang-epe-losari'] as $slug) {
            $photo = 'images/destinasi/'.$slug.'.jpg';
            $this->assertFileExists(public_path($photo));
            $response->assertSee('src="'.asset($photo).'"', false);
        }
    }

    public function test_foto_yang_diatur_untuk_destinasi_tetap_dipakai(): void
    {
        $destination = $this->destination(['image' => 'foto-pengguna/losari.jpg']);

        $this->actingAs(User::factory()->create())->get(route('destinations.show', $destination))
            ->assertOk()
            ->assertSee('src="'.asset('storage/foto-pengguna/losari.jpg').'"', false)
            ->assertDontSee('Radramboo');
    }

    public function test_filter_kategori_beranda_menampilkan_destinasi_yang_sesuai(): void
    {
        $this->destination();
        $alam = Category::create(['name' => 'Alam', 'slug' => 'alam']);
        $this->destination([
            'category_id' => $alam->id,
            'name' => 'Rammang-Rammang',
            'slug' => 'rammang-rammang',
        ]);

        $this->get(route('home', ['kategori' => 'alam']))
            ->assertOk()
            ->assertSee('Rammang-Rammang')
            ->assertDontSee('Pantai Losari')
            ->assertSee('class="chip active" href="'.route('home', ['kategori' => 'alam']).'"', false)
            ->assertSee('class="chip" href="'.route('home').'"', false);
    }

    public function test_filter_semua_beranda_menampilkan_destinasi_dari_beberapa_kategori(): void
    {
        $this->destination();
        $alam = Category::create(['name' => 'Alam', 'slug' => 'alam']);
        $this->destination([
            'category_id' => $alam->id,
            'name' => 'Rammang-Rammang',
            'slug' => 'rammang-rammang',
        ]);

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('Rammang-Rammang')
            ->assertSee('Pantai Losari')
            ->assertSee('class="chip active" href="'.route('home').'"', false)
            ->assertSee('class="chip" href="'.route('home', ['kategori' => 'alam']).'"', false);
    }

    public function test_filter_kategori_beranda_menampilkan_pesan_jika_kategori_kosong(): void
    {
        $this->destination();
        Category::create(['name' => 'Budaya', 'slug' => 'budaya']);

        $this->get(route('home', ['kategori' => 'budaya']))
            ->assertOk()
            ->assertSee('Belum ada destinasi dalam kategori ini.')
            ->assertDontSee('Pantai Losari');
    }

    public function test_daftar_destinasi_menampilkan_hasil_pencarian(): void
    {
        $this->destination();
        $this->destination([
            'name' => 'Air Terjun Bantimurung',
            'slug' => 'air-terjun-bantimurung',
            'ticket_price' => 25000,
        ]);

        $this->actingAs(User::factory()->create())->get(route('destinations.index', ['q' => 'bantimurung']))
            ->assertOk()
            ->assertSee('Air Terjun Bantimurung')
            ->assertDontSee('Pantai Losari');
    }

    public function test_daftar_destinasi_dapat_difilter_per_kategori(): void
    {
        $this->destination();

        $alam = Category::create(['name' => 'Alam', 'slug' => 'alam']);
        Destination::create([
            'category_id' => $alam->id,
            'name' => 'Rammang-Rammang',
            'slug' => 'rammang-rammang',
            'description' => 'Kawasan karst.',
            'address' => 'Maros',
            'latitude' => -4.8149,
            'longitude' => 119.6309,
            'ticket_price' => 15000,
            'open_time' => '08:00:00',
            'close_time' => '17:00:00',
        ]);

        $this->actingAs(User::factory()->create())->get(route('destinations.index', ['kategori' => ['alam']]))
            ->assertOk()
            ->assertSee('Rammang-Rammang')
            ->assertDontSee('Pantai Losari');
    }

    public function test_halaman_detail_menampilkan_ulasan_dan_harga_tiket(): void
    {
        $destination = $this->destination();

        $user = User::factory()->create(['name' => 'Budi']);
        Review::create([
            'destination_id' => $destination->id,
            'user_id' => $user->id,
            'rating' => 5,
            'comment' => 'Sangat nyaman untuk bersantai.',
        ]);

        $this->actingAs($user)->get(route('destinations.show', $destination))
            ->assertOk()
            ->assertSee('Pantai Losari')
            ->assertSee('Radramboo')
            ->assertSee('CC BY 4.0')
            ->assertSee('Gratis')
            ->assertSee('Budi');
    }

    public function test_destinasi_tidak_dikenal_menghasilkan_404(): void
    {
        $this->actingAs(User::factory()->create())->get('/destinasi/tidak-ada')->assertNotFound();
    }

    public function test_peta_menampilkan_pin_destinasi(): void
    {
        $this->destination();

        $this->actingAs(User::factory()->create())->get(route('destinations.map'))
            ->assertOk()
            ->assertSee('Pantai Losari')
            ->assertSee('L.map', false);
    }
}
