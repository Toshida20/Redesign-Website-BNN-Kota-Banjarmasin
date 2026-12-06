<?php

namespace App\Http\Controllers\Editor;

use App\Http\Controllers\Controller;
use App\Models\NavbarItem;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

/**
 * Pengaturan Menu navbar beranda: builder susunan, bukan lagi daftar centang.
 *
 * Penulis bebas menambah kategori berita maupun submenu Reformasi Birokrasi; setiap kategori baru
 * otomatis masuk sidebar "Menu yang tersedia" di halaman ini. Editor yang memutuskan item mana
 * masuk menu apa, dan urutan di dalam tiap menu. Susunan dikirim sekali kirim sebagai JSON, jadi
 * satu tombol Simpan menyimpan seluruh navbar.
 */
class MenuController extends Controller
{
    public function index()
    {
        // BERANDA tidak ikut: menunya hanya tautan kembali ke halaman utama, jadi tidak pernah
        // menampung isi dropdown.
        $menus = array_values(array_filter(config('navbar.menus'), fn (array $menu) => $this->bisaDiisi($menu)));
        $isi = [];

        foreach ($menus as $menu) {
            // Builder menampilkan grup kosong dan kategori nonaktif sekalipun; navbar tidak.
            $isi[$menu['kunci']] = NavbarItem::pohon($menu['kunci'], hanyaTampil: false);
        }

        return view('editor.menu.index', [
            'menus' => $menus,
            'isi' => $isi,
            'pool' => NavbarItem::pool(),
        ]);
    }

    /**
     * Menyimpan seluruh susunan navbar. Bentuk payload:
     * [{"menu":"berita","id":12,"anak":[3,4]}, ...] — baris yang tidak disebut dikembalikan ke
     * sidebar. Semua item selalu berada di satu tempat saja, jadi daftar yang dikirim editor
     * diperiksa dulu sebelum ada satu baris pun yang berubah.
     */
    public function update(Request $request)
    {
        $request->validate(
            ['struktur' => 'required|string'],
            ['struktur.required' => 'Susunan menu tidak terbaca. Muat ulang halaman ini, lalu simpan lagi.']
        );

        $susunan = json_decode($request->input('struktur'), true);

        if (! is_array($susunan)) {
            return $this->tolak('Susunan menu tidak terbaca. Muat ulang halaman ini, lalu simpan lagi.');
        }

        if (($pesan = $this->periksa($susunan)) !== null) {
            return $this->tolak($pesan);
        }

        DB::transaction(function () use ($susunan) {
            DB::table('navbar_items')->update(['menu' => null, 'parent_id' => null, 'urutan' => 0]);

            foreach ($susunan as $indeks => $bagian) {
                DB::table('navbar_items')->where('id', $bagian['id'])->update([
                    'menu' => $bagian['menu'],
                    'parent_id' => null,
                    'urutan' => $indeks + 1,
                ]);

                foreach ($bagian['anak'] ?? [] as $urutan => $anakId) {
                    DB::table('navbar_items')->where('id', $anakId)->update([
                        'menu' => $bagian['menu'],
                        'parent_id' => $bagian['id'],
                        'urutan' => $urutan + 1,
                    ]);
                }
            }
        });

        return redirect()
            ->route('editor.menu.index')
            ->with('success', 'Susunan menu navbar beranda berhasil disimpan.');
    }

    /**
     * Memeriksa susunan kiriman browser. Mengembalikan pesan kesalahan untuk editor, atau null
     * bila susunannya sah.
     */
    private function periksa(array $susunan): ?string
    {
        $kunciMenu = array_column(
            array_filter(config('navbar.menus'), fn (array $menu) => $this->bisaDiisi($menu)),
            'kunci'
        );
        $idTersedia = DB::table('navbar_items')->pluck('is_group', 'id')->all();

        foreach ($susunan as $bagian) {
            $id = $bagian['id'] ?? null;
            $menu = $bagian['menu'] ?? null;
            $anak = $bagian['anak'] ?? [];

            if (! is_int($id) || ! array_key_exists($id, $idTersedia)) {
                return 'Ada item yang sudah tidak ada di daftar. Muat ulang halaman ini, lalu simpan lagi.';
            }

            if (! in_array($menu, $kunciMenu, true)) {
                return 'Menu "' . e((string) $menu) . '" tidak bisa diisi lewat Pengaturan Menu.';
            }

            if (! is_array($anak)) {
                return 'Isi grup "' . $id . '" tidak terbaca.';
            }

            if ($anak !== [] && ! $idTersedia[$id]) {
                return 'Hanya item bertanda grup yang bisa punya anak.';
            }

            foreach ($anak as $anakId) {
                if (! is_int($anakId) || ! array_key_exists($anakId, $idTersedia)) {
                    return 'Ada anak grup yang sudah tidak ada di daftar. Muat ulang halaman ini, lalu simpan lagi.';
                }

                if ($idTersedia[$anakId]) {
                    return 'Grup tidak boleh masuk ke dalam grup lain.';
                }
            }
        }

        $semua = [];

        foreach ($susunan as $bagian) {
            $semua[] = $bagian['id'];
            $semua = array_merge($semua, $bagian['anak'] ?? []);
        }

        if (count($semua) !== count(array_unique($semua))) {
            return 'Ada item yang masuk ke dua tempat sekaligus. Setiap item hanya boleh dipakai satu kali.';
        }

        return null;
    }

    /**
     * Menu dengan `dropdown` false di config/navbar.php hanya berupa tautan, jadi tidak pernah
     * punya kotak tujuan dan tidak bisa menampung item.
     */
    private function bisaDiisi(array $menu): bool
    {
        return ($menu['dropdown'] ?? true) !== false;
    }

    private function tolak(string $pesan): RedirectResponse
    {
        return redirect()
            ->route('editor.menu.index')
            ->withErrors(['struktur' => $pesan]);
    }
}
