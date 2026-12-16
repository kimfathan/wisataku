<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Password;
use Tests\TestCase;

class PasswordResetTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_pengguna_bisa_masuk_dengan_password_baru_setelah_membuka_tautan_email(): void
    {
        $user = User::factory()->create();
        $originalRememberToken = $user->getRememberToken();
        Notification::fake();

        $this->get(route('login'))->assertOk()->assertSee(route('password.request'));
        $this->get(route('password.request'))->assertOk()->assertSee(route('password.email'));

        $this->post(route('password.email'), ['email' => $user->email])
            ->assertRedirect(route('password.request'))
            ->assertSessionHas('status');

        Notification::assertSentTo($user, ResetPassword::class);
        $notification = Notification::sent($user, ResetPassword::class)->first();
        $resetUrl = $notification->toMail($user)->actionUrl;

        $this->get($resetUrl)->assertOk()
            ->assertSee(route('password.update'))
            ->assertSee($user->email);

        $credentials = [
            'email' => $user->email,
            'token' => $notification->token,
            'password' => 'password-baru123',
            'password_confirmation' => 'password-baru123',
        ];

        $this->from($resetUrl)->post(route('password.update'), $credentials)
            ->assertRedirect(route('login'))
            ->assertSessionHas('status');

        $this->assertNotSame($originalRememberToken, $user->fresh()->getRememberToken());

        $this->from($resetUrl)->post(route('password.update'), $credentials)
            ->assertRedirect($resetUrl)
            ->assertSessionHasErrors('token');

        $this->post(route('login.attempt'), [
            'email' => $user->email,
            'password' => 'password-baru123',
        ])->assertRedirect(route('home'));

        $this->assertAuthenticatedAs($user);
    }

    public function test_permintaan_untuk_email_tidak_terdaftar_tidak_mengungkap_status_akun(): void
    {
        Notification::fake();

        $this->post(route('password.email'), ['email' => 'tidak-terdaftar@example.com'])
            ->assertRedirect(route('password.request'))
            ->assertSessionHas('status', 'Jika email itu terdaftar, tautan reset password akan dikirim ke alamat tersebut.');

        Notification::assertNothingSent();
    }

    public function test_permintaan_tautan_reset_menolak_format_email_yang_salah(): void
    {
        $this->from(route('password.request'))
            ->post(route('password.email'), ['email' => 'bukan-email'])
            ->assertRedirect(route('password.request'))
            ->assertSessionHasErrors(['email' => 'Format email tidak valid.']);
    }

    public function test_tautan_yang_kedaluwarsa_tidak_bisa_mengubah_password(): void
    {
        $this->freezeTime();
        $user = User::factory()->create(['password' => Hash::make('password-lama123')]);
        $token = Password::createToken($user);
        $resetUrl = route('password.reset', ['token' => $token, 'email' => $user->email]);

        $this->travel(61)->minutes();

        $this->from($resetUrl)->post(route('password.update'), [
            'email' => $user->email,
            'token' => $token,
            'password' => 'password-baru123',
            'password_confirmation' => 'password-baru123',
        ])->assertRedirect($resetUrl)->assertSessionHasErrors('token');

        $this->assertSame($user->password, $user->fresh()->password);
    }
}
