<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Destination;
use App\Models\Review;
use App\Models\User;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthAndReviewTest extends TestCase
{
    use RefreshDatabase;

    private function destination(): Destination
    {
        $category = Category::firstOrCreate(['slug' => 'pantai'], ['name' => 'Pantai']);

        return Destination::create([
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
        ]);
    }

    public function test_pengguna_bisa_mendaftar_dan_masuk(): void
    {
        $this->post(route('register.store'), [
            'name' => 'Sari',
            'email' => 'sari@example.com',
            'password' => 'rahasia123',
            'password_confirmation' => 'rahasia123',
        ])->assertRedirect(route('home'));

        $this->assertAuthenticated();

        $this->post(route('logout'))->assertRedirect(route('home'));
        $this->assertGuest();

        $this->post(route('login.attempt'), [
            'email' => 'sari@example.com',
            'password' => 'rahasia123',
        ])->assertRedirect(route('home'));

        $this->assertAuthenticated();
    }

    public function test_login_dengan_password_salah_ditolak(): void
    {
        User::factory()->create([
            'email' => 'budi@example.com',
            'password' => Hash::make('rahasia123'),
        ]);

        $this->post(route('login.attempt'), [
            'email' => 'budi@example.com',
            'password' => 'salah',
        ])->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_pengguna_kembali_ke_daftar_destinasi_yang_dipilih_setelah_login(): void
    {
        $user = User::factory()->create(['password' => Hash::make('rahasia123')]);
        $destinationUrl = route('destinations.index', ['q' => 'pantai']);

        $this->get($destinationUrl)->assertRedirect(route('login'));

        $this->post(route('login.attempt'), [
            'email' => $user->email,
            'password' => 'rahasia123',
        ])->assertRedirect($destinationUrl);

        $this->assertAuthenticatedAs($user);
    }

    public function test_pengguna_kembali_ke_detail_yang_dipilih_setelah_mendaftar(): void
    {
        $detailUrl = route('destinations.show', $this->destination());

        $this->get($detailUrl)->assertRedirect(route('login'));
        $this->get(route('login'))->assertOk()->assertSee(route('register'));
        $this->get(route('register'))->assertOk();

        $this->post(route('register.store'), [
            'name' => 'Sari',
            'email' => 'sari@example.com',
            'password' => 'rahasia123',
            'password_confirmation' => 'rahasia123',
        ])->assertRedirect($detailUrl);

        $this->assertAuthenticated();
    }

    public function test_tamu_tidak_bisa_mengirim_ulasan(): void
    {
        $destination = $this->destination();

        $this->post(route('reviews.store', $destination), ['rating' => 5])
            ->assertRedirect(route('login'));
    }

    public function test_pengguna_login_dapat_menulis_dan_memperbarui_ulasan(): void
    {
        $destination = $this->destination();
        $user = User::factory()->create();

        $this->actingAs($user)
            ->post(route('reviews.store', $destination), [
                'rating' => 4,
                'comment' => 'Pantai bersih.',
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('reviews', [
            'destination_id' => $destination->id,
            'user_id' => $user->id,
            'rating' => 4,
        ]);

        // ulasan kedua untuk destinasi yang sama memperbarui ulasan lama
        $this->actingAs($user)
            ->post(route('reviews.store', $destination), [
                'rating' => 2,
                'comment' => 'Ramai sekali.',
            ]);

        $this->assertSame(1, Review::count());
        $this->assertDatabaseHas('reviews', ['rating' => 2]);
    }

    public function test_rating_tidak_boleh_di_luar_rentang_satu_lima(): void
    {
        $destination = $this->destination();
        $user = User::factory()->create();

        $this->actingAs($user)
            ->post(route('reviews.store', $destination), ['rating' => 9])
            ->assertSessionHasErrors('rating');

        $this->assertDatabaseCount('reviews', 0);
    }

    public function test_pengguna_hanya_bisa_menghapus_ulasan_miliknya(): void
    {
        $destination = $this->destination();
        $owner = User::factory()->create();
        $other = User::factory()->create();

        $review = Review::create([
            'destination_id' => $destination->id,
            'user_id' => $owner->id,
            'rating' => 5,
            'comment' => 'Mantap.',
        ]);

        $this->actingAs($other)
            ->delete(route('reviews.destroy', $review))
            ->assertForbidden();

        $this->assertDatabaseHas('reviews', ['id' => $review->id]);

        $this->actingAs($owner)
            ->delete(route('reviews.destroy', $review))
            ->assertRedirect();

        $this->assertDatabaseMissing('reviews', ['id' => $review->id]);
    }

    public function test_ulasan_ikut_terhapus_bila_destinasi_dihapus(): void
    {
        $destination = $this->destination();
        $user = User::factory()->create();

        Review::create([
            'destination_id' => $destination->id,
            'user_id' => $user->id,
            'rating' => 5,
        ]);

        $destination->delete();

        $this->assertDatabaseCount('reviews', 0);
    }

    public function test_kategori_yang_masih_dipakai_destinasi_tidak_bisa_dihapus(): void
    {
        $this->destination();

        $this->expectException(QueryException::class);

        Category::where('slug', 'pantai')->first()->delete();
    }
}
