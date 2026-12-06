<?php

namespace App\Support;

use Illuminate\Support\Facades\Hash;

/**
 * Satu aturan password untuk seluruh aplikasi: huruf besar/kecil tidak dibedakan.
 *
 * Hash selalu dibuat dari versi lowercase supaya "Password123", "PASSWORD123",
 * dan "password123" cocok dengan hash yang sama. Cek login menormalkan input ke
 * lowercase; fallback cek apa adanya menampung hash lama yang terlanjur dibuat
 * dari password berkapitalisasi campuran.
 */
class Password
{
    public static function hash(string $plain): string
    {
        return Hash::make(strtolower($plain));
    }

    public static function check(string $plain, string $hash): bool
    {
        return Hash::check(strtolower($plain), $hash) || Hash::check($plain, $hash);
    }
}
