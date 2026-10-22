<?php

namespace App\Http\Controllers;

use App\Models\Role;
use App\Models\User;
use App\Services\OtpService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class EmailVerificationController extends Controller
{
    protected OtpService $otpService;

    public function __construct(OtpService $otpService)
    {
        $this->otpService = $otpService;
    }

    /**
     * Tampilkan halaman verifikasi email (form input OTP).
     */
    public function show()
    {
        $expiresAt = null;

        if (auth()->check()) {
            $user = auth()->user();

            // Jika email sudah terverifikasi, redirect ke home
            if ($user->email_verified_at) {
                return redirect('/');
            }

            $email = $user->email;

            $latestVerification = \App\Models\EmailVerification::where('user_id', $user->id)
                ->where('is_used', false)
                ->latest()
                ->first();
            if ($latestVerification && $latestVerification->expires_at) {
                $expiresAt = $latestVerification->expires_at->timestamp;
            }
        } elseif (session()->has('pending_registration')) {
            $pending = session('pending_registration');
            $email = $pending['email'];
            $expiresAt = $pending['otp_expires_at'] ?? null;
        } else {
            return redirect()->route('register');
        }

        return view('auth.verify-email', compact('email', 'expiresAt'));
    }

    /**
     * Verifikasi kode OTP yang dimasukkan user.
     */
    public function verify(Request $request)
    {
        $request->validate([
            'code'   => 'required|array|size:5',
            'code.*' => 'required|string|size:1',
        ]);

        $code = implode('', $request->input('code'));

        if (auth()->check()) {
            $user = auth()->user();

            if ($this->otpService->verify($user->id, $code)) {
                // Set email_verified_at
                $user->email_verified_at = now();
                $user->save();

                // Logout user
                Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();

                return redirect()->route('verify.success');
            }

            return back()->withErrors(['code' => 'Kode verifikasi tidak valid atau sudah kadaluarsa.']);
        }

        if (session()->has('pending_registration')) {
            $pending = session('pending_registration');

            if (
                isset($pending['otp'], $pending['otp_expires_at']) &&
                $pending['otp'] === $code &&
                now()->timestamp <= $pending['otp_expires_at']
            ) {
                // Pastikan email belum terdaftar oleh pengguna lain
                if (User::where('email', $pending['email'])->exists()) {
                    session()->forget('pending_registration');
                    return redirect()->route('register')->withErrors([
                        'email' => 'Email ini sudah terdaftar. Silakan gunakan email lain atau masuk.',
                    ]);
                }

                $userRole = Role::firstOrCreate(['name' => 'user']);

                User::create([
                    'role_id'           => $pending['role_id'] ?? $userRole->id,
                    'name'              => $pending['name'],
                    'email'             => $pending['email'],
                    'password'          => $pending['password'],
                    'is_active'         => $pending['is_active'] ?? true,
                    'email_verified_at' => now(),
                ]);

                session()->forget('pending_registration');

                return redirect()->route('verify.success');
            }

            return back()->withErrors(['code' => 'Kode verifikasi tidak valid atau sudah kadaluarsa.']);
        }

        return redirect()->route('register');
    }

    /**
     * Kirim ulang kode OTP ke email user.
     */
    public function resend(Request $request)
    {
        if (auth()->check()) {
            $user = auth()->user();

            // Jika email sudah terverifikasi, tidak perlu kirim ulang
            if ($user->email_verified_at) {
                return redirect('/');
            }

            $this->otpService->generateAndSend($user->id, $user->email);

            return back()->with('resent', 'Kode verifikasi baru telah dikirim ke email Anda.');
        }

        if (session()->has('pending_registration')) {
            $pending = session('pending_registration');

            $code = $this->otpService->generateOtp();
            $pending['otp'] = $code;
            $pending['otp_expires_at'] = now()->addMinutes(2)->timestamp;
            session(['pending_registration' => $pending]);

            $this->otpService->sendOtpMail($pending['email'], $code);

            return back()->with('resent', 'Kode verifikasi baru telah dikirim ke email Anda.');
        }

        return redirect()->route('register');
    }
}
