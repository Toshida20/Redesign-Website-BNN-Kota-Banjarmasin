<?php

namespace Tests\Feature;

use App\Mail\ResetPasswordOtpMail;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class PasswordResetFlowTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(\Database\Seeders\RoleSeeder::class);
    }

    protected function mulaiReset(string $email = 'warga@bnnk.go.id'): string
    {
        Mail::fake();

        User::factory()->create([
            'email' => $email,
            'role_id' => 4,
        ]);

        $this->post(route('password.email'), ['email' => $email])
            ->assertRedirect(route('password.verify'));

        return session('pending_password_reset.otp');
    }

    public function test_forgot_password_page_renders_successfully(): void
    {
        $response = $this->get(route('password.request'));

        $response->assertStatus(200);
        $response->assertSee('Lupa Kata Sandi');
        $response->assertSee('id="forgotPasswordForm"', false);
        $response->assertSee('name="email"', false);
        $response->assertSee('Kirim Kode OTP');
    }

    public function test_forgot_password_sends_otp_email_not_a_link(): void
    {
        $otp = $this->mulaiReset();

        $this->assertSame(5, strlen($otp));
        $this->assertTrue(session()->has('pending_password_reset'));

        Mail::assertSent(ResetPasswordOtpMail::class, function ($mail) use ($otp) {
            $this->assertTrue($mail->hasTo('warga@bnnk.go.id'));

            $rendered = $mail->render();
            $this->assertStringContainsString('Kode Reset Password Anda', $rendered);
            $this->assertStringContainsString($otp, $rendered);
            $this->assertStringContainsString('2 menit', $rendered);
            $this->assertStringNotContainsString('reset-password/', $rendered);

            return true;
        });
    }

    public function test_verify_page_shows_obfuscated_email_and_five_code_boxes(): void
    {
        $this->mulaiReset();

        $response = $this->get(route('password.verify'));

        $response->assertStatus(200);
        $response->assertSee('Verifikasi Reset');
        $response->assertSee('wa****a@bnnk.go.id');
        $response->assertSee('id="countdown"', false);
        $this->assertSame(5, substr_count($response->getContent(), 'name="code[]"'));
    }

    public function test_verify_page_without_pending_session_redirects_to_email_form(): void
    {
        $this->get(route('password.verify'))->assertRedirect(route('password.request'));
    }

    public function test_wrong_otp_is_rejected(): void
    {
        $otp = $this->mulaiReset();
        $salah = $otp === '00000' ? '11111' : '00000';

        $this->from(route('password.verify'))->post(route('password.verify.code'), [
            'code' => str_split($salah),
        ])->assertSessionHasErrors('code');

        $this->assertTrue(session()->has('pending_password_reset'));
        $this->assertFalse(session()->has('password_reset_verified'));
    }

    public function test_expired_otp_is_rejected(): void
    {
        $otp = $this->mulaiReset();

        $pending = session('pending_password_reset');
        $pending['otp_expires_at'] = now()->subMinute()->timestamp;
        session(['pending_password_reset' => $pending]);

        $this->from(route('password.verify'))->post(route('password.verify.code'), [
            'code' => str_split($otp),
        ])->assertSessionHasErrors('code');
    }

    public function test_valid_otp_redirects_to_verify_success(): void
    {
        $otp = $this->mulaiReset();

        $this->post(route('password.verify.code'), ['code' => str_split($otp)])
            ->assertRedirect(route('password.verify.success'));

        $this->assertTrue(session()->has('password_reset_verified'));
        $this->assertFalse(session()->has('pending_password_reset'));
    }

    public function test_resend_generates_a_new_otp(): void
    {
        $otpAwal = $this->mulaiReset();

        $this->from(route('password.verify'))->post(route('password.resend'))
            ->assertRedirect(route('password.verify'))
            ->assertSessionHas('resent');

        $otpBaru = session('pending_password_reset.otp');
        $this->assertNotSame($otpAwal, $otpBaru);

        Mail::assertSent(ResetPasswordOtpMail::class, 2);
    }

    public function test_verify_success_page_auto_redirects_to_change_password(): void
    {
        $otp = $this->mulaiReset();
        $this->post(route('password.verify.code'), ['code' => str_split($otp)]);

        $response = $this->get(route('password.verify.success'));

        $response->assertStatus(200);
        $response->assertSee('Verifikasi Berhasil');
        $response->assertSee('success-icon-circle');
        $response->assertSee(route('password.change'));
        $response->assertSee('setTimeout');
    }

    public function test_change_password_page_requires_verified_session(): void
    {
        $this->get(route('password.change'))->assertRedirect(route('password.request'));

        $otp = $this->mulaiReset();
        $this->post(route('password.verify.code'), ['code' => str_split($otp)]);

        $response = $this->get(route('password.change'));

        $response->assertStatus(200);
        $response->assertSee('id="resetPasswordForm"', false);
        $response->assertSee('Kata Sandi Baru');
        $response->assertSee('Konfirmasi Kata Sandi Baru');
        $response->assertDontSee('name="token"', false);
        $response->assertDontSee('name="email"', false);
    }

    public function test_submitting_new_password_updates_password_and_redirects_to_success(): void
    {
        $otp = $this->mulaiReset();
        $this->post(route('password.verify.code'), ['code' => str_split($otp)]);

        $response = $this->post(route('password.update'), [
            'password' => 'NewPassword123',
            'password_confirmation' => 'NewPassword123',
        ]);

        $response->assertRedirect(route('password.reset.success'));

        $user = User::where('email', 'warga@bnnk.go.id')->first();
        $this->assertTrue(Hash::check('newpassword123', $user->password));
        $this->assertFalse(session()->has('password_reset_verified'));
    }

    public function test_submitting_new_password_without_verified_session_is_blocked(): void
    {
        $user = User::factory()->create([
            'email' => 'warga@bnnk.go.id',
            'password' => Hash::make('oldpassword123'),
            'role_id' => 4,
        ]);

        $this->post(route('password.update'), [
            'password' => 'newpassword123',
            'password_confirmation' => 'newpassword123',
        ])->assertRedirect(route('password.request'));

        $this->assertTrue(Hash::check('oldpassword123', $user->refresh()->password));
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
