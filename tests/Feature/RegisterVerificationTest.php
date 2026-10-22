<?php

namespace Tests\Feature;

use App\Mail\OtpMail;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class RegisterVerificationTest extends TestCase
{
    use RefreshDatabase;

    public function test_register_does_not_create_user_in_database_and_does_not_login(): void
    {
        Mail::fake();

        $response = $this->post('/register', [
            'name'                  => 'Junet',
            'email'                 => 'junet@example.com',
            'password'              => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $response->assertRedirect('/email/verify');
        $this->assertGuest();
        $this->assertDatabaseMissing('users', [
            'email' => 'junet@example.com',
        ]);
        $this->assertTrue(session()->has('pending_registration'));

        Mail::assertSent(OtpMail::class, function ($mail) {
            return $mail->hasTo('junet@example.com');
        });
    }

    public function test_navigating_to_homepage_after_register_does_not_show_logged_in_and_no_account_created(): void
    {
        Mail::fake();

        $this->post('/register', [
            'name'                  => 'Junet',
            'email'                 => 'junet@example.com',
            'password'              => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $this->assertDatabaseMissing('users', [
            'email' => 'junet@example.com',
        ]);
        $this->assertGuest();

        $homeResponse = $this->get('/');
        $homeResponse->assertStatus(200);
        $homeResponse->assertSee('Masuk');
        $homeResponse->assertDontSee('Login Sebagai');
        $homeResponse->assertDontSee('Junet');
    }

    public function test_direct_access_to_verify_email_without_pending_registration_redirects_to_register(): void
    {
        $response = $this->get('/email/verify');
        $response->assertRedirect('/register');
    }

    public function test_verify_email_page_displays_obfuscated_email_from_pending_registration(): void
    {
        Mail::fake();

        $this->post('/register', [
            'name'                  => 'Junet',
            'email'                 => 'ilhamilham93514@gmail.com',
            'password'              => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $response = $this->get('/email/verify');
        $response->assertStatus(200);
        $response->assertSee('ilh****14@gmail.com');
    }

    public function test_submitting_incorrect_otp_does_not_create_user(): void
    {
        Mail::fake();

        $this->post('/register', [
            'name'                  => 'Junet',
            'email'                 => 'junet@example.com',
            'password'              => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $response = $this->post('/email/verify-code', [
            'code' => ['9', '9', '9', '9', '9'],
        ]);

        $response->assertSessionHasErrors('code');
        $this->assertDatabaseMissing('users', [
            'email' => 'junet@example.com',
        ]);
        $this->assertGuest();
    }

    public function test_submitting_correct_otp_creates_user_with_verified_email(): void
    {
        $this->seed(\Database\Seeders\RoleSeeder::class);
        Mail::fake();

        $this->post('/register', [
            'name'                  => 'Junet',
            'email'                 => 'junet@example.com',
            'password'              => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $pending = session('pending_registration');
        $this->assertNotNull($pending);
        $otp = $pending['otp'];
        $otpArray = str_split($otp);

        $response = $this->post('/email/verify-code', [
            'code' => $otpArray,
        ]);

        $response->assertRedirect('/verify-success');
        $this->assertFalse(session()->has('pending_registration'));

        $this->assertDatabaseHas('users', [
            'name'  => 'Junet',
            'email' => 'junet@example.com',
        ]);

        $user = User::where('email', 'junet@example.com')->first();
        $this->assertNotNull($user->email_verified_at);
    }
}
