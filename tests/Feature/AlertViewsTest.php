<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use App\Models\User;
use Tests\TestCase;

class AlertViewsTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_page_renders_successfully(): void
    {
        $response = $this->get('/login');
        $response->assertStatus(200);
        $response->assertSee('alert-container');
    }

    public function test_login_failed_displays_circle_exclamation_icon(): void
    {
        $response = $this->from('/login')->post('/login', [
            'email' => 'wrong@email.com',
            'password' => 'wrongpassword',
        ]);

        $response->assertRedirect('/login');
        $response->assertSessionHasErrors();

        $followUp = $this->get('/login');
        $followUp->assertSee('fa-circle-exclamation');
        $followUp->assertSee('Email atau password salah. Silakan coba lagi.');
    }

    public function test_register_failed_displays_circle_exclamation_icon(): void
    {
        $response = $this->from('/register')->post('/register', [
            'name' => '',
            'email' => 'invalid-email',
            'password' => '123',
            'password_confirmation' => '456',
        ]);

        $response->assertRedirect('/register');
        $response->assertSessionHasErrors();

        $followUp = $this->get('/register');
        $followUp->assertSee('fa-circle-exclamation');
    }

    public function test_masuk_staff_failed_displays_circle_exclamation_icon(): void
    {
        $response = $this->from('/masuk')->post('/masuk', [
            'login' => 'unknownstaff',
            'password' => 'wrongpassword',
        ]);

        $response->assertRedirect('/masuk');

        $followUp = $this->get('/masuk');
        $followUp->assertSee('fa-circle-exclamation');
        $followUp->assertSee('Nama pengguna, alamat email, atau kata sandi tidak cocok.');
    }

    public function test_forgot_password_page_renders(): void
    {
        $response = $this->get('/forgot-password');
        $response->assertStatus(200);
        $response->assertSee('alert-container');
    }

    public function test_login_failed_preserves_password_and_keeps_register_card_empty(): void
    {
        $response = $this->from('/login')->post('/login', [
            'email' => '2217051013@student.kampus.ac.id',
            'password' => 'mypassword123',
        ]);

        $response->assertRedirect('/login');
        $response->assertSessionHasErrors();

        $followUp = $this->get('/login');
        // Password retained in login form
        $followUp->assertSee('value="mypassword123"', false);
        // Login email retained in login form
        $followUp->assertSee('value="2217051013@student.kampus.ac.id"', false);

        // Register card email input must be EMPTY and NOT have input-error class
        $followUp->assertDontSee('<input type="email" name="email" autocomplete="off" placeholder="Masukkan Email anda" value="2217051013@student.kampus.ac.id">', false);
    }

    public function test_email_verification_masks_with_start_and_end_chars_unmasked(): void
    {
        $this->seed(\Database\Seeders\RoleSeeder::class);

        $user = User::factory()->create([
            'role_id' => 1,
            'email' => '2217051013@student.kampus.ac.id',
            'email_verified_at' => null,
        ]);

        $response = $this->actingAs($user)->get('/email/verify');
        $response->assertStatus(200);

        // Expected format: '221' (start 3 chars) + '****' + '13' (last 2 chars) + '@student.kampus.ac.id'
        $response->assertSee('221****13@student.kampus.ac.id');

        // Test user's specific case: Ilhamm1979@gmail.com -> Ilh****79@gmail.com
        $user2 = User::factory()->create([
            'role_id' => 1,
            'email' => 'Ilhamm1979@gmail.com',
            'email_verified_at' => null,
        ]);
        $response2 = $this->actingAs($user2)->get('/email/verify');
        $response2->assertStatus(200);
        $response2->assertSee('Ilh****79@gmail.com');
    }
}
