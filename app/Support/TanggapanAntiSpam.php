<?php

namespace App\Support;

use App\Models\Comment;
use App\Models\ReportBirokrasiComment;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\RateLimiter;

class TanggapanAntiSpam
{
    public const RATE_LIMIT_SECONDS = 60;
    public const PER_ITEM_COOLDOWN_SECONDS = 300;
    public const PER_ITEM_MAX_PER_WINDOW = 2;
    public const PER_ITEM_WINDOW_DAYS = 3;
    public const DUPLICATE_WINDOW_MINUTES = 30;

    /**
     * Validasi seluruh aturan anti-spam di backend sebelum menyimpan tanggapan.
     *
     * @param  class-string<Comment|ReportBirokrasiComment>  $modelClass
     * @return array{ok: true, body: string}|array{ok: false, response: JsonResponse|RedirectResponse}
     */
    public static function validateAndGuard(
        Request $request,
        User $user,
        string $modelClass,
        string $foreignKey,
        int $targetId,
        string $redirectUrl,
        string $itemLabel = 'berita'
    ): array {
        // 1. Cek apakah akun pengguna sedang dalam masa pembatasan otomatis 3 hari akibat spam
        $blockedUntil = Cache::get('tanggapan-blocked:' . $user->id);
        if ($blockedUntil && (int) $blockedUntil > now()->timestamp) {
            return [
                'ok' => false,
                'response' => self::failResponse(
                    $request,
                    $redirectUrl,
                    'Pengiriman tanggapan tidak dapat diproses karena terdeteksi aktivitas spam. Silakan coba kembali beberapa saat lagi.',
                    429
                ),
            ];
        }

        // 2. Validasi isi tanggapan tidak kosong / hanya spasi
        $rawBody = (string) $request->input('body', '');
        $normalizedBody = trim((string) preg_replace('/\s+/u', ' ', $rawBody));

        if ($normalizedBody === '') {
            return [
                'ok' => false,
                'response' => self::failResponse($request, $redirectUrl, 'Tanggapan wajib diisi dan tidak boleh kosong.', 422),
            ];
        }
        if (mb_strlen($normalizedBody) < 3) {
            return [
                'ok' => false,
                'response' => self::failResponse($request, $redirectUrl, 'Tanggapan minimal 3 karakter.', 422),
            ];
        }
        if (mb_strlen($normalizedBody) > 1000) {
            return [
                'ok' => false,
                'response' => self::failResponse($request, $redirectUrl, 'Tanggapan maksimal 1000 karakter.', 422),
            ];
        }

        // 3. Cek batas maksimal 2x tanggapan per 3 hari pada berita/laporan yang sama
        $sameItemCount = $modelClass::query()
            ->where('user_id', $user->id)
            ->where($foreignKey, $targetId)
            ->where('created_at', '>=', now()->subDays(self::PER_ITEM_WINDOW_DAYS))
            ->count();

        if ($sameItemCount >= self::PER_ITEM_MAX_PER_WINDOW) {
            return self::handleCooldownViolation($request, $user->id, $redirectUrl);
        }

        // 4. Rate Limiting per ID pengguna (maks 1 kali setiap 1 menit)
        $rateKey = 'tanggapan-user:' . $user->id;
        $remainingGlobal = RateLimiter::tooManyAttempts($rateKey, 1)
            ? RateLimiter::availableIn($rateKey)
            : self::remainingSecondsSinceLastUserComment($user->id, self::RATE_LIMIT_SECONDS);

        if ($remainingGlobal > 0) {
            return self::handleCooldownViolation($request, $user->id, $redirectUrl);
        }

        // 5. Cooldown tanggapan per berita/laporan (5 menit untuk item yang sama)
        $latestSameItem = $modelClass::query()
            ->where('user_id', $user->id)
            ->where($foreignKey, $targetId)
            ->where('created_at', '>=', now()->subSeconds(self::PER_ITEM_COOLDOWN_SECONDS))
            ->latest('created_at')
            ->first();

        if ($latestSameItem) {
            return self::handleCooldownViolation($request, $user->id, $redirectUrl);
        }

        // 5. Cegah pengiriman berulang dengan konten identik dalam waktu berdekatan
        if (self::hasRecentIdenticalComment($user->id, $normalizedBody)) {
            $pesan = 'Tanggapan dengan isi yang sama sudah pernah Anda kirimkan baru-baru ini. Harap tulis tanggapan yang berbeda.';

            return [
                'ok' => false,
                'response' => self::failResponse($request, $redirectUrl, $pesan, 422),
            ];
        }

        // 6. Deteksi aktivitas mencurigakan & CAPTCHA Adaptif
        if (self::requiresCaptcha($request, $user, $normalizedBody)) {
            $expected = (string) $request->session()->get('tanggapan_captcha_answer', '');
            $provided = trim((string) $request->input('captcha_answer', ''));

            if ($expected === '' || $provided === '' || !hash_equals($expected, $provided)) {
                $question = self::issueCaptcha($request);
                $pesan = $provided === ''
                    ? 'Aktivitas pengiriman tanggapan terdeteksi cepat/tidak wajar. Silakan selesaikan verifikasi CAPTCHA di bawah ini.'
                    : 'Jawaban CAPTCHA tidak sesuai. Silakan coba lagi.';

                return [
                    'ok' => false,
                    'response' => self::failResponse($request, $redirectUrl, $pesan, 422, [
                        'captcha_required' => true,
                        'captcha_question' => $question,
                    ]),
                ];
            }

            $request->session()->forget(['tanggapan_captcha_required', 'tanggapan_captcha_answer', 'tanggapan_captcha_question']);
        }

        return [
            'ok' => true,
            'body' => $normalizedBody,
        ];
    }

    /**
     * Catat hit rate limiter setelah tanggapan berhasil disimpan.
     */
    public static function recordSubmission(User $user): void
    {
        RateLimiter::hit('tanggapan-user:' . $user->id, self::RATE_LIMIT_SECONDS);
        Cache::forget('tanggapan-warned:' . $user->id);
    }

    private static function handleCooldownViolation(Request $request, int $userId, string $redirectUrl): array
    {
        $warnKey = 'tanggapan-warned:' . $userId;
        $violations = ((int) Cache::get($warnKey, 0)) + 1;

        // Percobaan ke-2, ke-3, dan ke-4 (pelanggaran ke-1 s/d ke-3) hanya memberi pesan tunggu biasa.
        // Pada percobaan ke-5 (pelanggaran ke-4), akun otomatis dibatasi 3 hari sebagai aktivitas spam.
        if ($violations >= 4) {
            self::blockUserForThreeDays($userId);

            return [
                'ok' => false,
                'response' => self::failResponse(
                    $request,
                    $redirectUrl,
                    'Pengiriman tanggapan tidak dapat diproses karena terdeteksi aktivitas spam. Silakan coba kembali beberapa saat lagi.',
                    429
                ),
            ];
        }

        Cache::put($warnKey, $violations, now()->addMinutes(10));

        return [
            'ok' => false,
            'response' => self::failResponse(
                $request,
                $redirectUrl,
                'Anda baru saja mengirimkan tanggapan. Silakan tunggu beberapa saat sebelum mengirimkan tanggapan berikutnya.',
                429
            ),
        ];
    }

    private static function blockUserForThreeDays(int $userId): void
    {
        $until = now()->addDays(self::PER_ITEM_WINDOW_DAYS);
        Cache::put('tanggapan-blocked:' . $userId, $until->timestamp, $until);
        Cache::forget('tanggapan-warned:' . $userId);
    }

    /**
     * Ambil pertanyaan CAPTCHA aktif dari session jika pengguna sedang wajib verifikasi.
     */
    public static function currentCaptchaPrompt(Request $request, ?User $user): ?string
    {
        if (!$user) {
            return null;
        }

        if ($request->session()->get('tanggapan_captcha_required')) {
            return (string) ($request->session()->get('tanggapan_captcha_question') ?: self::issueCaptcha($request));
        }

        if (self::recentUserCommentCount($user->id, 15) >= 2 || self::recentFlaggedCount($user->id, 24) >= 1) {
            return self::issueCaptcha($request);
        }

        return null;
    }

    private static function remainingSecondsSinceLastUserComment(int $userId, int $windowSeconds): int
    {
        $cutoff = now()->subSeconds($windowSeconds);

        $latestArticle = Comment::query()
            ->where('user_id', $userId)
            ->where('created_at', '>=', $cutoff)
            ->latest('created_at')
            ->value('created_at');

        $latestLaporan = ReportBirokrasiComment::query()
            ->where('user_id', $userId)
            ->where('created_at', '>=', $cutoff)
            ->latest('created_at')
            ->value('created_at');

        $latest = collect([$latestArticle, $latestLaporan])
            ->filter()
            ->map(fn ($ts) => Carbon::parse($ts))
            ->sortDesc()
            ->first();

        if (!$latest) {
            return 0;
        }

        $elapsed = max(0, (int) $latest->diffInSeconds(now()));

        return max(0, $windowSeconds - $elapsed);
    }

    private static function hasRecentIdenticalComment(int $userId, string $normalizedBody): bool
    {
        $cutoff = now()->subMinutes(self::DUPLICATE_WINDOW_MINUTES);
        $target = mb_strtolower($normalizedBody);

        $articleBodies = Comment::query()
            ->where('user_id', $userId)
            ->where('created_at', '>=', $cutoff)
            ->pluck('body');

        $laporanBodies = ReportBirokrasiComment::query()
            ->where('user_id', $userId)
            ->where('created_at', '>=', $cutoff)
            ->pluck('body');

        foreach ($articleBodies->merge($laporanBodies) as $body) {
            $clean = mb_strtolower(trim((string) preg_replace('/\s+/u', ' ', (string) $body)));
            if ($clean === $target) {
                return true;
            }
        }

        return false;
    }

    private static function requiresCaptcha(Request $request, User $user, string $normalizedBody): bool
    {
        if ($request->session()->get('tanggapan_captcha_required')) {
            return true;
        }

        if (self::recentUserCommentCount($user->id, 15) >= 2) {
            return true;
        }

        if (self::recentFlaggedCount($user->id, 24) >= 1) {
            return true;
        }

        // Pola spam umum: banyak tautan atau karakter berulang berlebihan
        if (preg_match_all('/https?:\/\/\S+/i', $normalizedBody) >= 2) {
            return true;
        }

        if (preg_match('/(.)\1{7,}/u', $normalizedBody)) {
            return true;
        }

        return false;
    }

    private static function recentUserCommentCount(int $userId, int $minutes): int
    {
        $cutoff = now()->subMinutes($minutes);

        return Comment::where('user_id', $userId)->where('created_at', '>=', $cutoff)->count()
            + ReportBirokrasiComment::where('user_id', $userId)->where('created_at', '>=', $cutoff)->count();
    }

    private static function recentFlaggedCount(int $userId, int $hours): int
    {
        $cutoff = now()->subHours($hours);
        $flagged = [Comment::PERMISSION_SPAM, Comment::PERMISSION_REJECTED];

        return Comment::where('user_id', $userId)
            ->whereIn('permission_status', $flagged)
            ->where('created_at', '>=', $cutoff)
            ->count()
            + ReportBirokrasiComment::where('user_id', $userId)
                ->whereIn('permission_status', $flagged)
                ->where('created_at', '>=', $cutoff)
                ->count();
    }

    private static function issueCaptcha(Request $request): string
    {
        $a = random_int(2, 9);
        $b = random_int(2, 9);
        $question = "Berapa hasil dari {$a} + {$b}?";

        $request->session()->put([
            'tanggapan_captcha_required' => true,
            'tanggapan_captcha_answer' => (string) ($a + $b),
            'tanggapan_captcha_question' => $question,
        ]);

        return $question;
    }

    private static function failResponse(
        Request $request,
        string $redirectUrl,
        string $message,
        int $status,
        array $extra = []
    ): JsonResponse|RedirectResponse {
        if ($request->expectsJson()) {
            return response()->json(array_merge([
                'sukses' => false,
                'message' => $message,
                'errors' => ['body' => [$message]],
            ], $extra), $status);
        }

        return redirect($redirectUrl)
            ->withInput($request->only('body'))
            ->withErrors(['body' => $message])
            ->with($extra);
    }
}
