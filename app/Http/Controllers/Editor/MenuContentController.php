<?php

namespace App\Http\Controllers\Editor;

use App\Http\Controllers\Controller;
use App\Models\BnnLeader;
use App\Models\MediaLibrary;
use App\Models\OrganizationMember;
use App\Support\MediaPath;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MenuContentController extends Controller
{
    /**
     * Tampilkan halaman Pengaturan Konten Menu
     */
    public function index(Request $request)
    {
        $menu = $request->query('menu', 'organisasi');
        $submenu = $request->query('submenu', 'semua');

        // 1. Data Struktur Organisasi
        $strukturMembers = OrganizationMember::where('kategori', 'struktur')
            ->orderBy('sort_order')
            ->get();

        // 2. Data Satuan Kerja (Semua bidang satuan kerja)
        $satkerMembers = OrganizationMember::where('kategori', 'satker')
            ->orderBy('sort_order')
            ->get();

        // 3. Data Kepala BNNK dari masa ke masa
        $leaders = BnnLeader::orderBy('sort_order')->get();

        // Variabel kompatibilitas
        $boxTitle = 'Pengaturan Struktur Organisasi';
        $previewUrl = url('/struktur');
        $type = 'semua';
        $items = $strukturMembers;

        $mediaCategory = MediaPath::ORGANISASI_STRUKTUR;
        $mediaTitle = 'Pustaka Media - Organisasi';

        // Ambil pustaka media kategori awal
        $mediaList = MediaLibrary::where('category', $mediaCategory)->latest()->get();

        $bulanList = [
            1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
            5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
            9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
        ];
        $currentYear = (int) date('Y');
        $tahunList = range($currentYear, $currentYear - 5);

        return view('editor.konten-menu.index', compact(
            'menu',
            'submenu',
            'boxTitle',
            'previewUrl',
            'type',
            'items',
            'strukturMembers',
            'satkerMembers',
            'leaders',
            'mediaList',
            'mediaCategory',
            'mediaTitle',
            'bulanList',
            'tahunList'
        ));
    }

    /**
     * Update data teks anggota organisasi (struktur atau satker)
     */
    public function updateMember(Request $request, $id)
    {
        $member = OrganizationMember::findOrFail($id);

        $request->validate([
            'nama' => 'required|string|max:255',
            'pangkat' => 'nullable|string|max:255',
            'nip_nrp' => 'nullable|string|max:255',
            'nip_type' => 'nullable|string|max:10',
            'nip_nomor' => 'nullable|string|max:255',
            'jabatan' => 'nullable|string|max:255',
            'deskripsi' => 'nullable|string',
        ]);

        $member->nama = $request->input('nama');
        if ($request->has('pangkat')) {
            $member->pangkat = $request->input('pangkat');
        }
        if ($request->filled('nip_type') && $request->filled('nip_nomor')) {
            $member->nip_nrp = OrganizationMember::formatNipNrp($request->input('nip_nomor'), $request->input('nip_type'));
        } elseif ($request->has('nip_nrp')) {
            $member->nip_nrp = OrganizationMember::formatNipNrp($request->input('nip_nrp'));
        } elseif ($request->has('nip_type') && empty($request->input('nip_type'))) {
            $member->nip_nrp = null;
        }
        if ($request->has('jabatan')) {
            $member->jabatan = $request->input('jabatan');
        }
        if ($request->has('deskripsi')) {
            $member->deskripsi = $request->input('deskripsi');
        }

        $member->save();

        return response()->json([
            'success' => true,
            'message' => 'Data informasi berhasil diperbarui!',
            'data' => $member,
        ]);
    }

    /**
     * Update foto atau gambar struktur anggota organisasi
     */
    public function updateMemberImage(Request $request, $id)
    {
        $member = OrganizationMember::findOrFail($id);
        $fieldType = $request->input('field_type', 'foto'); // 'foto' atau 'gambar_struktur'
        if ($request->filled('category')) {
            $category = $request->input('category');
        } elseif ($member->kategori === 'struktur') {
            $category = 'organisasi-struktur-' . $member->kode;
        } else {
            $category = 'organisasi-satker-' . $member->kode . ($fieldType === 'gambar_struktur' ? '-diagram' : '-pejabat');
        }

        $filePath = null;

        if ($request->hasFile('image_file')) {
            $request->validate([
                'image_file' => 'required|image|mimes:jpeg,png,jpg,webp,avif|max:5120',
            ]);

            $file = $request->file('image_file');
            $filePath = MediaPath::simpan($file, $category);

            // Masukkan ke MediaLibrary dengan kategori khusus
            MediaLibrary::firstOrCreate(
                ['file_path' => $filePath, 'category' => $category],
                [
                    'file_name' => $file->getClientOriginalName(),
                    'file_type' => $file->getClientMimeType(),
                    'file_size' => $file->getSize(),
                    'category' => $category,
                ]
            );
        } elseif ($request->filled('image_path')) {
            $filePath = $request->input('image_path');
        }

        if (!$filePath) {
            return response()->json([
                'success' => false,
                'message' => 'Tidak ada gambar yang dipilih atau diunggah.',
            ], 422);
        }

        if ($fieldType === 'gambar_struktur') {
            $member->gambar_struktur = $filePath;
        } else {
            $member->foto = $filePath;
        }

        $member->save();

        return response()->json([
            'success' => true,
            'message' => 'Gambar berhasil diperbarui!',
            'image_url' => asset($filePath),
            'image_path' => $filePath,
            'field_type' => $fieldType,
        ]);
    }

    /**
     * Reset foto atau gambar struktur anggota ke default
     */
    public function resetMember(Request $request, $id)
    {
        $member = OrganizationMember::findOrFail($id);
        $fieldType = $request->input('field_type', 'foto');

        if ($fieldType === 'gambar_struktur') {
            if ($member->kode === 'satker-pemberantasan') {
                $member->gambar_struktur = 'images/organisasi/satuan-kerja/Struktur Seksi PEMBERANTASAN.png';
            } elseif ($member->kode === 'satker-rehabilitasi') {
                $member->gambar_struktur = 'images/organisasi/satuan-kerja/Struktur Seksi REHABILITASI.png';
            } elseif ($member->kode === 'satker-p2m') {
                $member->gambar_struktur = 'images/organisasi/satuan-kerja/Struktur-Seksi-P2M.png';
            } else {
                $member->gambar_struktur = 'images/organisasi/satuan-kerja/Struktur-Seksi-SUBBAG-UMUM.png';
            }
        } else {
            $member->foto = null;
        }

        $member->save();

        $imageUrl = ($fieldType === 'gambar_struktur') ? asset($member->gambar_struktur) : asset($member->foto ?: 'images/team-member-default.jpg');

        return response()->json([
            'success' => true,
            'message' => 'Gambar berhasil diatur ulang ke default!',
            'image_url' => $imageUrl,
            'field_type' => $fieldType,
        ]);
    }

    /**
     * Simpan data Kepala BNNK baru
     */
    public function storeLeader(Request $request)
    {
        $request->validate([
            'nama_lengkap' => 'nullable|string|max:255',
            'periode' => 'nullable|string|max:255',
            'tempat_lahir' => 'nullable|string|max:255',
            'tanggal_lahir' => 'nullable|string|max:255',
            'agama' => 'nullable|string|max:255',
            'pendidikan_terakhir' => 'nullable|string|max:255',
            'mulai_menjabat' => 'nullable|string|max:255',
        ]);

        $filePath = 'images/team-member-default.jpg';
        if ($request->hasFile('foto')) {
            $file = $request->file('foto');
            $filePath = MediaPath::simpan($file, MediaPath::ORGANISASI_KEPALA);

            MediaLibrary::firstOrCreate(
                ['file_path' => $filePath, 'category' => MediaPath::ORGANISASI_KEPALA],
                [
                    'file_name' => $file->getClientOriginalName(),
                    'file_type' => $file->getClientMimeType(),
                    'file_size' => $file->getSize(),
                    'category' => MediaPath::ORGANISASI_KEPALA,
                ]
            );
        } elseif ($request->filled('foto_path')) {
            $filePath = $request->input('foto_path');
        }

        // Geser sort order sebelumnya agar yang baru berada di urutan 1 (paling atas)
        BnnLeader::query()->increment('sort_order');

        $namaLengkap = $request->input('nama_lengkap', '') ?? '';
        $periode = $request->input('periode', '') ?? '';

        $leader = BnnLeader::create([
            'user_id' => Auth::id(),
            'nama_lengkap' => $namaLengkap,
            'periode' => $periode,
            'tempat_lahir' => $request->input('tempat_lahir'),
            'tanggal_lahir' => $request->input('tanggal_lahir'),
            'agama' => $request->input('agama'),
            'pendidikan_terakhir' => $request->input('pendidikan_terakhir'),
            'mulai_menjabat' => $request->input('mulai_menjabat'),
            'foto' => $filePath,
            'sort_order' => 1,
            'is_active' => !empty(trim($namaLengkap)),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Foto Kepala BNNK berhasil ditambahkan! Silakan lengkapi data informasinya.',
            'data' => $leader,
        ]);
    }

    /**
     * Update data Kepala BNNK
     */
    public function updateLeader(Request $request, $id)
    {
        $leader = BnnLeader::findOrFail($id);

        $request->validate([
            'nama_lengkap' => 'required|string|max:255',
            'periode' => 'required|string|max:255',
            'tempat_lahir' => 'nullable|string|max:255',
            'tanggal_lahir' => 'nullable|string|max:255',
            'lahir_bulan' => 'nullable|numeric|min:1|max:12',
            'lahir_tanggal' => 'nullable|numeric|min:1|max:31',
            'lahir_tahun' => 'nullable|numeric|min:1900|max:2100',
            'agama' => 'nullable|string|max:255',
            'pendidikan_terakhir' => 'nullable|string|max:255',
            'mulai_menjabat' => 'nullable|string|max:255',
        ]);

        $tanggalLahir = null;
        if ($request->filled('lahir_bulan') && $request->filled('lahir_tanggal') && $request->filled('lahir_tahun')) {
            $bulan = (int) $request->input('lahir_bulan');
            $tgl = (int) $request->input('lahir_tanggal');
            $tahun = (int) $request->input('lahir_tahun');
            if (checkdate($bulan, $tgl, $tahun)) {
                $tanggalLahir = sprintf('%04d-%02d-%02d', $tahun, $bulan, $tgl);
            } else {
                return response()->json([
                    'success' => false,
                    'message' => 'Tanggal lahir tidak valid.',
                ], 422);
            }
        } elseif ($request->filled('tanggal_lahir')) {
            $rawTgl = trim((string) $request->input('tanggal_lahir'));
            try {
                $tanggalLahir = \Illuminate\Support\Carbon::parse($rawTgl)->format('Y-m-d');
            } catch (\Throwable $e) {
                $tanggalLahir = null;
            }
        }

        $leader->nama_lengkap = $request->input('nama_lengkap');
        $leader->periode = $request->input('periode');
        $leader->tempat_lahir = $request->input('tempat_lahir');
        $leader->tanggal_lahir = $tanggalLahir;
        $leader->agama = $request->input('agama');
        $leader->pendidikan_terakhir = $request->input('pendidikan_terakhir');
        $leader->mulai_menjabat = $request->input('mulai_menjabat');
        $leader->is_active = true;
        $leader->save();

        return response()->json([
            'success' => true,
            'message' => 'Data Kepala BNNK berhasil diperbarui!',
            'data' => [
                'id' => $leader->id,
                'nama_lengkap' => $leader->nama_lengkap,
                'periode' => $leader->periode,
                'tempat_lahir' => $leader->tempat_lahir,
                'tanggal_lahir' => $leader->tanggal_lahir ? $leader->tanggal_lahir->format('Y-m-d') : null,
                'agama' => $leader->agama,
                'pendidikan_terakhir' => $leader->pendidikan_terakhir,
                'mulai_menjabat' => $leader->mulai_menjabat,
            ],
        ]);
    }

    /**
     * Update foto Kepala BNNK
     */
    public function updateLeaderImage(Request $request, $id)
    {
        $leader = BnnLeader::findOrFail($id);
        $filePath = null;

        if ($request->hasFile('image_file')) {
            $request->validate([
                'image_file' => 'required|image|mimes:jpeg,png,jpg,webp,avif|max:5120',
            ]);

            $file = $request->file('image_file');
            $filePath = MediaPath::simpan($file, MediaPath::ORGANISASI_KEPALA);

            MediaLibrary::firstOrCreate(
                ['file_path' => $filePath, 'category' => MediaPath::ORGANISASI_KEPALA],
                [
                    'file_name' => $file->getClientOriginalName(),
                    'file_type' => $file->getClientMimeType(),
                    'file_size' => $file->getSize(),
                    'category' => MediaPath::ORGANISASI_KEPALA,
                ]
            );
        } elseif ($request->filled('image_path')) {
            $filePath = $request->input('image_path');
        }

        if (!$filePath) {
            return response()->json([
                'success' => false,
                'message' => 'Tidak ada gambar yang dipilih atau diunggah.',
            ], 422);
        }

        $leader->foto = $filePath;
        $leader->save();

        return response()->json([
            'success' => true,
            'message' => 'Foto Kepala BNNK berhasil diperbarui!',
            'image_url' => asset($filePath),
            'image_path' => $filePath,
        ]);
    }

    /**
     * Hapus Kepala BNNK
     */
    public function deleteLeader($id)
    {
        $leader = BnnLeader::findOrFail($id);
        $leader->delete();

        // Normalisasi ulang sort_order
        $remaining = BnnLeader::orderBy('sort_order')->get();
        foreach ($remaining as $idx => $item) {
            $item->sort_order = $idx + 1;
            $item->save();
        }

        return response()->json([
            'success' => true,
            'message' => 'Data Kepala BNNK berhasil dihapus!',
        ]);
    }

    /**
     * Ambil daftar berkas pustaka media via AJAX dengan filter tanggal, bulan, tahun
     */
    public function getMediaList(Request $request)
    {
        $category = $request->input('category', MediaPath::ORGANISASI_STRUKTUR);
        $query = MediaLibrary::where('category', $category);

        if ($request->filled('tanggal') && $request->input('tanggal') !== 'semua') {
            $query->whereDay('created_at', (int) $request->input('tanggal'));
        }
        if ($request->filled('bulan') && $request->input('bulan') !== 'semua') {
            $query->whereMonth('created_at', (int) $request->input('bulan'));
        }
        if ($request->filled('tahun') && $request->input('tahun') !== 'semua') {
            $query->whereYear('created_at', (int) $request->input('tahun'));
        }

        $media = $query->latest()->get();

        return response()->json([
            'success' => true,
            'data' => $media->map(function ($item) {
                return [
                    'id' => $item->id,
                    'file_name' => $item->file_name ?? basename($item->file_path),
                    'file_path' => $item->file_path,
                    'file_url' => asset($item->file_path),
                    'file_size' => $item->file_size ? number_format($item->file_size / 1024, 1) . ' KB' : null,
                    'created_at' => $item->created_at ? $item->created_at->format('d M Y') : '-',
                ];
            }),
        ]);
    }

    /**
     * Upload berkas baru ke pustaka media khusus
     */
    public function uploadMedia(Request $request)
    {
        $category = $request->input('category', MediaPath::ORGANISASI_STRUKTUR);

        // Dukung berkas tunggal ('file') atau banyak berkas ('files')
        $uploadedFiles = [];
        if ($request->hasFile('files')) {
            $files = $request->file('files');
        } elseif ($request->hasFile('file')) {
            $files = [$request->file('file')];
        } else {
            return response()->json([
                'success' => false,
                'message' => 'Tidak ada berkas yang diunggah.',
            ], 422);
        }

        $lastItem = null;
        foreach ($files as $file) {
            $filePath = MediaPath::simpan($file, $category);
            $media = MediaLibrary::create([
                'file_name' => $file->getClientOriginalName(),
                'file_path' => $filePath,
                'file_type' => $file->getClientMimeType(),
                'file_size' => $file->getSize(),
                'category' => $category,
            ]);

            $lastItem = [
                'id' => $media->id,
                'file_name' => $media->file_name,
                'file_path' => $media->file_path,
                'file_url' => asset($media->file_path),
                'file_size' => number_format($media->file_size / 1024, 1) . ' KB',
                'created_at' => $media->created_at ? $media->created_at->format('d M Y') : '-',
            ];
            $uploadedFiles[] = $lastItem;
        }

        return response()->json([
            'success' => true,
            'message' => 'Berkas berhasil diunggah ke Pustaka Media!',
            'data' => $lastItem,
            'all' => $uploadedFiles,
        ]);
    }

    /**
     * Hapus berkas dari pustaka media khusus
     */
    public function deleteMedia($id)
    {
        $media = MediaLibrary::findOrFail($id);
        $rawPath = (string) ($media->file_path ?? '');
        $normalizedPath = ltrim($rawPath, '/');
        $defaultFoto = 'images/team-member-default.jpg';

        if ($normalizedPath !== '') {
            $pathVariants = array_values(array_unique([$rawPath, $normalizedPath, '/' . $normalizedPath]));

            OrganizationMember::whereIn('foto', $pathVariants)
                ->update(['foto' => $defaultFoto]);

            BnnLeader::whereIn('foto', $pathVariants)
                ->update(['foto' => $defaultFoto]);

            OrganizationMember::whereIn('gambar_struktur', $pathVariants)
                ->get()
                ->each(function (OrganizationMember $member) {
                    if ($member->slug === 'pemberantasan') {
                        $member->gambar_struktur = 'images/organisasi/satuan-kerja/Struktur Seksi PEMBERANTASAN.png';
                    } elseif ($member->slug === 'rehabilitasi') {
                        $member->gambar_struktur = 'images/organisasi/satuan-kerja/Struktur Seksi REHABILITASI.png';
                    } elseif ($member->slug === 'p2m') {
                        $member->gambar_struktur = 'images/organisasi/satuan-kerja/Struktur-Seksi-P2M.png';
                    } elseif ($member->slug === 'sub-bagian-umum') {
                        $member->gambar_struktur = 'images/organisasi/satuan-kerja/Struktur-Seksi-SUBBAG-UMUM.png';
                    } else {
                        $member->gambar_struktur = 'images/team-member-default.jpg';
                    }
                    $member->save();
                });
        }

        // Hapus fisik berkas jika tersimpan di public
        if ($media->file_path && file_exists(public_path($media->file_path))) {
            @unlink(public_path($media->file_path));
        }

        $media->delete();

        return response()->json([
            'success' => true,
            'message' => 'Berkas berhasil dihapus dari Pustaka Media!',
            'deleted_path' => $normalizedPath,
            'fallback_image_url' => asset($defaultFoto),
        ]);
    }
}
