<?php

namespace Tests\Feature;

use App\Mail\ResetPasswordMail;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Password;
use Tests\TestCase;

class PasswordResetFlowTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(\Database\Seeders\RoleSeeder::class);
    }

    public function test_forgot_password_page_renders_successfully(): void
    {
        $response = $this->get(route('password.request'));

        $response->assertStatus(200);
        $response->assertSee('Lupa Kata Sandi');
        $response->assertSee('id="forgotPasswordForm"', false);
        $response->assertSee('name="email"', false);
    }

    public function test_forgot_password_sends_custom_reset_email_with_confidentiality_warning(): void
    {
        Mail::fake();

        $user = User::factory()->create([
            'email' => 'warga@bnnk.go.id',
            'role_id' => 4,
        ]);

        $response = $this->post(route('password.email'), [
            'email' => 'warga@bnnk.go.id',
        ]);

        $response->assertRedirect();
        $response->assertSessionHas('status');

        Mail::assertSent(ResetPasswordMail::class, function ($mail) use ($user) {
            $this->assertTrue($mail->hasTo('warga@bnnk.go.id'));

            // Render email blade template and verify privacy warning & button
            $rendered = $mail->render();
            $this->assertStringContainsString('Tautan ini bersifat', $rendered);
            $this->assertStringContainsString('pribadi dan rahasia', $rendered);
            $this->assertStringContainsString('jangan sampai diberikan atau dibagikan kepada orang lain', $rendered);
            $this->assertStringContainsString('Atur Ulang Kata Sandi', $rendered);

            return true;
        });
    }

    public function test_reset_password_page_renders_with_hidden_email_and_reset_button(): void
    {
        $user = User::factory()->create([
            'email' => 'warga@bnnk.go.id',
            'role_id' => 4,
        ]);

        $token = Password::createToken($user);

        $response = $this->get(route('password.reset', [
            'token' => $token,
            'email' => $user->email,
        ]));

        $response->assertStatus(200);
        // Form ID
        $response->assertSee('id="resetPasswordForm"', false);
        // Hidden inputs
        $response->assertSee('<input type="hidden" name="token" value="' . $token . '">', false);
        $response->assertSee('<input type="hidden" name="email" value="' . $user->email . '">', false);
        // Visible password fields
        $response->assertSee('Kata Sandi Baru');
        $response->assertSee('Konfirmasi Kata Sandi Baru');
        $response->assertSee('Reset Password');
        // Email should NOT be a visible input field
        $response->assertDontSee('<input type="email" name="email"', false);
    }

    public function test_submitting_valid_reset_password_updates_password_and_redirects_to_success(): void
    {
        $user = User::factory()->create([
            'email' => 'warga@bnnk.go.id',
            'password' => Hash::make('oldpassword123'),
            'role_id' => 4,
        ]);

        $token = Password::createToken($user);

        $response = $this->post(route('password.update'), [
            'token' => $token,
            'email' => $user->email,
            'password' => 'newpassword123',
            'password_confirmation' => 'newpassword123',
        ]);

        $response->assertRedirect(route('password.reset.success'));

        $user->refresh();
        $this->assertTrue(Hash::check('newpassword123', $user->password));
    }

    public function test_reset_password_success_page_displays_round_animated_checkmark_and_redirect(): void
    {
        $response = $this->get(route('password.reset.success'));

        $response->assertStatus(200);
        $response->assertSee('Password Sudah Berhasil Direset');
        $response->assertSee('success-icon-circle');
        $response->assertSee('fa-check');
        $response->assertSee(route('login'));
        $response->assertSee('setTimeout');
    }
}
