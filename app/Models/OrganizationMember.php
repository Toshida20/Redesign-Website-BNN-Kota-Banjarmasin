<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OrganizationMember extends Model
{
    use HasFactory;

    protected $table = 'organization_members';

    protected $fillable = [
        'kategori',
        'kode',
        'label',
        'nama',
        'pangkat',
        'nip_nrp',
        'jabatan',
        'foto',
        'gambar_struktur',
        'deskripsi',
        'tugas',
        'fungsi',
        'sort_order',
    ];

    protected $casts = [
        'sort_order' => 'integer',
    ];

    /**
     * Accessor untuk nip_nrp terformat dengan spasi standar
     */
    public function getFormattedNipNrpAttribute(): ?string
    {
        return static::formatNipNrp($this->nip_nrp);
    }

    /**
     * Format NIP (18 digit menjadi YYYYMMDD YYYYMM X XXX) dan NRP (NRP. [nomor])
     */
    public static function formatNipNrp(?string $value, ?string $explicitType = null): ?string
    {
        if (empty($value) && empty($explicitType)) {
            return null;
        }

        $val = trim((string) $value);
        $type = $explicitType ? strtoupper(trim($explicitType)) : null;

        if (!$type) {
            if (preg_match('/^NIP/i', $val)) {
                $type = 'NIP';
            } elseif (preg_match('/^NRP/i', $val)) {
                $type = 'NRP';
            }
        }

        $number = preg_replace('/^(NIP|NRP)[\.\s:]*/i', '', $val);
        $digits = preg_replace('/\D/', '', $number);

        if ($type === 'NIP') {
            if (strlen($digits) === 18) {
                $formatted = substr($digits, 0, 8) . ' ' . substr($digits, 8, 6) . ' ' . substr($digits, 14, 1) . ' ' . substr($digits, 15, 3);
                return 'NIP. ' . $formatted;
            } elseif (!empty($digits)) {
                return 'NIP. ' . $digits;
            } elseif (!empty(trim($number))) {
                return 'NIP. ' . trim($number);
            }
            return null;
        }

        if ($type === 'NRP') {
            $nrpClean = !empty($digits) ? $digits : trim($number);
            return !empty($nrpClean) ? 'NRP. ' . $nrpClean : null;
        }

        return !empty($val) ? $val : null;
    }
}
