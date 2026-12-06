<?php

namespace App\Models;

use App\Http\Controllers\BeritaController;
use App\Http\Controllers\ReformasiBirokrasiController;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Satu item dropdown pada navbar beranda.
 *
 * Isi navbar dulu tersebar di tiga tempat: tertulis tangan di Blade, memakai kolom tampil_navbar
 * di tabel categories, dan memakai kolom tampil_navbar di tabel birokrasi_categories. Bentuk
 * ketiganya berbeda-beda sehingga tidak bisa dipindahkan antar menu. Tabel ini menyatukannya:
 * `menu` kosong berarti item belum dipakai dan menunggu di sidebar "Menu yang tersedia".
 *
 * Item bertipe kategori tidak menyimpan label maupun URL. Keduanya diturunkan dari baris
 * aslinya, jadi nama yang diganti penulis langsung terlihat di navbar dan URL-nya tetap
 * mengikuti BeritaController::categoryUrl().
 */
class NavbarItem extends Model
{
    public const SUMBER_LINK = 'link';
    public const SUMBER_KATEGORI = 'kategori';
    public const SUMBER_BIROKRASI = 'birokrasi';

    protected $table = 'navbar_items';

    protected $fillable = [
        'menu',
        'parent_id',
        'source',
        'source_id',
        'label',
        'url',
        'is_group',
        'urutan',
    ];

    protected $casts = [
        'is_group' => 'boolean',
        'urutan' => 'integer',
        'source_id' => 'integer',
    ];

    /**
     * Baris sumber yang sudah ikut dimuat saat satu menu atau sidebar dibaca. Tanpa penitipan
     * ini, label dan URL tiap item memicu query sendiri-sendiri.
     */
    public ?Model $sumberMuat = null;

    public function anak(): HasMany
    {
        return $this->hasMany(self::class, 'parent_id')->orderBy('urutan')->orderBy('id');
    }

    public static function modelSumber(string $source): string
    {
        return $source === self::SUMBER_KATEGORI ? Category::class : BirokrasiCategory::class;
    }

    /**
     * Baris sumber untuk item dinamis; null untuk tautan biasa maupun baris yang sumbernya
     * sudah terhapus.
     */
    public function sumber(): ?Model
    {
        if ($this->source === self::SUMBER_LINK || ! $this->source_id) {
            return null;
        }

        return $this->sumberMuat ??= static::modelSumber($this->source)::find($this->source_id);
    }

    /**
     * Kategori yang dinonaktifkan penulis hilang dari navbar tanpa mengubah susunan editor,
     * dan baris yang sumbernya sudah terhapus tidak meninggalkan tautan rusak.
     */
    public function tampil(): bool
    {
        if ($this->source === self::SUMBER_LINK) {
            return true;
        }

        $sumber = $this->sumber();

        return $sumber !== null && (bool) $sumber->is_active;
    }

    public function labelText(): string
    {
        if ($this->source === self::SUMBER_LINK) {
            return (string) $this->label;
        }

        return (string) ($this->sumber()?->name ?: '—');
    }

    /**
     * Tujuan tautan. Grup boleh punya halaman sendiri — "Berita Satker" menuju /satker dan
     * "Reformasi Birokrasi" menuju daftar submenu — tetapi url kosong berarti ia hanya wadah.
     */
    public function href(): string
    {
        if ($this->source === self::SUMBER_KATEGORI) {
            $kategori = $this->sumber();

            return $kategori ? BeritaController::categoryUrl($kategori->slug) : '#';
        }

        if ($this->source === self::SUMBER_BIROKRASI) {
            $submenu = $this->sumber();

            return $submenu
                ? url(ReformasiBirokrasiController::BASE . '/' . $submenu->slug)
                : '#';
        }

        $url = (string) $this->url;

        if ($url === '') {
            return '#';
        }

        return preg_match('#^https?://#i', $url) ? $url : url($url);
    }

    /**
     * Isi satu menu sebagai daftar ['item' => ..., 'anak' => [...]], urut seperti yang dilihat
     * pengunjung. Grup yang seluruh anaknya tidak tampil dilewatkan supaya navbar tidak
     * menampilkan panah menuju kotak kosong; builder editor mematikan saringan itu karena ia
     * justru perlu melihat grup kosong untuk bisa mengisinya.
     */
    public static function pohon(string $menu, bool $hanyaTampil = true): array
    {
        $tingkat = static::where('menu', $menu)
            ->whereNull('parent_id')
            ->orderBy('urutan')
            ->orderBy('id')
            ->with('anak')
            ->get();

        static::isiSumber($tingkat->concat($tingkat->pluck('anak')->flatten(1)));

        $pohon = [];

        foreach ($tingkat as $item) {
            if ($hanyaTampil && ! $item->tampil()) {
                continue;
            }

            $anak = $item->is_group
                ? collect($item->anak->all())->filter(fn (self $baris) => ! $hanyaTampil || $baris->tampil())->values()->all()
                : [];

            if ($item->is_group && $anak === [] && $hanyaTampil) {
                continue;
            }

            $pohon[] = ['item' => $item, 'anak' => $anak];
        }

        return $pohon;
    }

    /**
     * Item yang belum dipakai, untuk sidebar "Menu yang tersedia". Diurutkan sesuai alphabet
     * supaya editor tidak menyapu seluruh daftar saat mencari satu kategori.
     */
    public static function pool(): array
    {
        $belum = static::whereNull('menu')->whereNull('parent_id')->get();

        static::isiSumber($belum);

        return $belum->sortBy(fn (self $item) => mb_strtolower($item->labelText()))->values()->all();
    }

    /**
     * Menyalin baris categories/birokrasi_categories ke dalam koleksi item: satu query per
     * sumber, berapa pun banyaknya item.
     */
    public static function isiSumber(Collection $items): void
    {
        foreach ($items->groupBy('source') as $source => $baris) {
            if ($source === self::SUMBER_LINK) {
                continue;
            }

            $model = static::modelSumber($source);
            $peta = $model::whereIn('id', $baris->pluck('source_id')->filter()->all())->get()->keyBy('id');

            foreach ($baris as $item) {
                $item->sumberMuat = $peta->get($item->source_id);
            }
        }
    }
}
