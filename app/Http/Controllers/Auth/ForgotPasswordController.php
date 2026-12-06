<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\OtpService;
use App\Support\Password as PasswordHash;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ForgotPasswordController extends Controller
{
    public function __construct(protected OtpService $otpService)
    {
    }

    /**
     * Tampilkan formulir permintaan reset kata sandi (input email).
     */
    public function showEmailForm()
    {
        return view('auth.forgot-password');
    }

    /**
     * Kirim email berisi kode OTP reset kata sandi (5 digit, berlaku 2 menit).
     */
    public function sendResetOtp(Request $request)
    {
        $request->validate([
            'email' => ['required', 'string', 'email', 'exists:users,email'],
        ], [
            'email.required' => 'Alamat email wajib diisi.',
            'email.email'    => 'Format email tidak valid.',
            'email.exists'   => 'Alamat email ini tidak terdaftar dalam sistem.',
        ]);

        $user = User::where('email', $request->email)->first();
        $code = $this->otpService->generateOtp();

        session([
            'pending_password_reset' => [
                'user_id'        => $user->id,
                'email'          => $user->email,
                'otp'            => $code,
                'otp_expires_at' => now()->addMinutes(2)->timestamp,
            ],
        ]);

        $this->otpService->sendResetOtpMail($user->email, $code);

        return redirect()->route('password.verify')->with('status', 'Kode OTP telah dikirim. Cek kotak masuk atau spam.');
    }

    /**
     * Tampilkan halaman input kode OTP reset kata sandi.
     */
    public function showVerifyForm()
    {
        if (!session()->has('pending_password_reset')) {
            return redirect()->route('password.request');
        }

        $pending = session('pending_password_reset');

        return view('auth.reset-verify', [
            'email'     => $pending['email'],
            'expiresAt' => $pending['otp_expires_at'],
        ]);
    }

    /**
     * Verifikasi kode OTP yang dimasukkan user.
     */
    public function verifyOtp(Request $request)
    {
        $request->validate([
            'code'   => 'required|array|size:5',
            'code.*' => 'required|string|size:1',
        ]);

        if (!session()->has('pending_password_reset')) {
            return redirect()->route('password.request');
        }

        $pending = session('pending_password_reset');
        $code = implode('', $request->input('code'));

        if ($pending['otp'] === $code && now()->timestamp <= $pending['otp_expires_at']) {
            session([
                'password_reset_verified' => [
                    'user_id'    => $pending['user_id'],
                    'expires_at' => now()->addMinutes(10)->timestamp,
                ],
            ]);
            session()->forget('pending_password_reset');

            return redirect()->route('password.verify.success');
        }

        return back()->withErrors(['code' => 'Kode verifikasi tidak valid atau sudah kadaluarsa.']);
    }

    /**
     * Kirim ulang kode OTP reset kata sandi ke email user.
     */
    public function resendOtp(Request $request)
    {
        if (!session()->has('pending_password_reset')) {
            return redirect()->route('password.request');
        }

        $pending = session('pending_password_reset');
        $code = $this->otpService->generateOtp();
        $pending['otp'] = $code;
        $pending['otp_expires_at'] = now()->addMinutes(2)->timestamp;
        session(['pending_password_reset' => $pending]);

        $this->otpService->sendResetOtpMail($pending['email'], $code);

        return back()->with('resent', 'Kode OTP baru telah dikirim ke email Anda.');
    }

    /**
     * Halaman verifikasi berhasil, otomatis lanjut ke halaman ubah kata sandi.
     */
    public function showVerifySuccess()
    {
        if (!$this->verifiedReset()) {
            return redirect()->route('password.request');
        }

        return view('auth.reset-verify-success');
    }

    /**
     * Tampilkan formulir kata sandi baru setelah OTP terverifikasi.
     */
    public function showResetForm()
    {
        if (!$this->verifiedReset()) {
            return redirect()->route('password.request');
        }

        return view('auth.reset-password');
    }

    /**
     * Simpan kata sandi baru dan akhiri sesi reset.
     */
    public function resetPassword(Request $request)
    {
        $verified = $this->verifiedReset();

        if (!$verified) {
            return redirect()->route('password.request');
        }

        $request->validate([
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ], [
            'password.required'  => 'Kata sandi baru wajib diisi.',
            'password.min'       => 'Kata sandi minimal harus 8 karakter.',
            'password.confirmed' => 'Konfirmasi kata sandi baru tidak cocok.',
        ]);

        $user = User::findOrFail($verified['user_id']);
        $user->forceFill([
            'password'       => PasswordHash::hash($request->password),
            'remember_token' => Str::random(60),
        ])->save();

        session()->forget('password_reset_verified');

        return redirect()->route('password.reset.success');
    }

    /**
     * Halaman notifikasi sukses reset password dengan animasi centang.
     */
    public function showResetSuccess()
    {
        return view('auth.reset-password-success');
    }

    protected function verifiedReset(): ?array
    {
        $verified = session('password_reset_verified');

        if (!$verified || now()->timestamp > $verified['expires_at']) {
            return null;
        }

        return $verified;
    }
}