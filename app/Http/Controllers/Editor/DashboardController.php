<?php

namespace App\Http\Controllers\Editor;

use App\Http\Controllers\Controller;
use App\Models\HomepageKegiatan;
use App\Models\HomepageSlider;
use App\Models\MediaLibrary;
use App\Support\MediaPath;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        return view('editor.dashboard');
    }

    public function berandaIndex()
    {
        // 1. Data Slider Highlight Beranda
        $sliders = HomepageSlider::orderBy('order')->get();

        if ($sliders->isEmpty()) {
            $defaultSliders = [
                [
                    'order' => 1,
                    'image' => 'storage/slider/bawaan/content-1-slideshow.avif',
                    'title' => 'Konten Slider 1',
                    'has_visit_button' => false,
                    'link_url' => null,
                ],
                [
                    'order' => 2,
                    'image' => 'storage/slider/bawaan/content-2-slideshow.avif',
                    'title' => 'Konten Slider 2 - Tolak Narkoba',
                    'has_visit_button' => false,
                    'link_url' => null,
                ],
                [
                    'order' => 3,
                    'image' => 'storage/slider/bawaan/content-3-slideshow.avif',
                    'title' => 'Konten Slider 3 - Alur Pengaduan',
                    'has_visit_button' => false,
                    'link_url' => null,
                ],
            ];

            foreach ($defaultSliders as $item) {
                HomepageSlider::create($item);
            }

            $sliders = HomepageSlider::orderBy('order')->get();
        }

        // 2. Data Kegiatan Kami
        $kegiatans = HomepageKegiatan::orderBy('order')->get();

        if ($kegiatans->isEmpty()) {
            $defaultKegiatans = [
                [
                    'order' => 1,
                    'image' => 'storage/kegiatan/bawaan/deteksi-dini-supir.jpeg',
                    'title' => 'Deteksi Dini Sopir Angkutan Dalam Rangka Arus Mudik',
                    'description' => 'Kegiatan Deteksi Dini Sopir Angkutan dalam Rangka Arus Mudik merupakan pemeriksaan kesehatan bagi sopir angkutan umum menjelang masa mudik, meliputi cek tekanan darah, gula darah, dan kondisi fisik lainnya. Kegiatan ini bertujuan memastikan sopir dalam keadaan sehat dan siap mengemudi, guna mencegah kecelakaan akibat kelelahan atau gangguan kesehatan selama perjalanan mudik.',
                ],
                [
                    'order' => 2,
                    'image' => 'storage/kegiatan/bawaan/jumat-bersinar-smpn3.jpg',
                    'title' => 'Jumat Bersinar di SMPN 3 Banjarmasin',
                    'description' => 'Kegiatan edukasi dan sosialisasi bahaya narkoba kepada para siswa SMPN 3 Banjarmasin. Diharapkan dengan kegiatan ini, para pelajar dapat menjauhi narkoba dan fokus pada pendidikan mereka untuk masa depan yang lebih baik.',
                ],
                [
                    'order' => 3,
                    'image' => 'storage/kegiatan/bawaan/rapat.jpeg',
                    'title' => 'Rapat Koordinasi BNN Kota Banjarmasin',
                    'description' => 'Rapat koordinasi rutin yang diselenggarakan oleh BNN Kota Banjarmasin guna membahas strategi dan evaluasi program Pencegahan dan Pemberantasan Penyalahgunaan dan Peredaran Gelap Narkotika (P4GN) di wilayah Kota Banjarmasin.',
                ],
                [
                    'order' => 4,
                    'image' => 'storage/kegiatan/bawaan/jumat-bersinar-smpn3-foto2.jpeg',
                    'title' => 'Pelayanan Terpadu Keliling',
                    'description' => 'Pelayanan Terpadu Keliling Mobil Bungas BNN Kota Banjarmasin dalam rangka memberikan layanan informasi dan konsultasi kepada masyarakat luas secara langsung dan mudah dijangkau.',
                ],
            ];

            foreach ($defaultKegiatans as $item) {
                HomepageKegiatan::create($item);
            }

            $kegiatans = HomepageKegiatan::orderBy('order')->get();
        }

        // Pastikan semua gambar slider aktif terdaftar di MediaLibrary (kategori 'slider')
        foreach ($sliders as $s) {
            $path = ltrim($s->image, '/');
            if (!empty($path)) {
                MediaLibrary::firstOrCreate(
                    ['file_path' => $path, 'category' => 'slider'],
                    [
                        'file_name' => basename($path),
                        'file_size' => '250 KB',
                        'file_type' => 'image/' . (pathinfo($path, PATHINFO_EXTENSION) ?: 'jpeg'),
                    ]
                );
            }
        }

        // Pastikan semua gambar kegiatan aktif terdaftar di MediaLibrary (kategori 'kegiatan')
        foreach ($kegiatans as $k) {
            $path = ltrim($k->image, '/');
            if (!empty($path)) {
                MediaLibrary::firstOrCreate(
                    ['file_path' => $path, 'category' => 'kegiatan'],
                    [
                        'file_name' => basename($path),
                        'file_size' => '250 KB',
                        'file_type' => 'image/' . (pathinfo($path, PATHINFO_EXTENSION) ?: 'jpeg'),
                    ]
                );
            }
        }

        // 3. Data News Sections Beranda
        $sections = \App\Models\HomepageNewsSection::orderBy('order')->with('category')->get();
        if ($sections->isEmpty()) {
            $artikelCat = \App\Models\Category::where('slug', 'berita-artikel')->first();
            $kegiatanCat = \App\Models\Category::where('slug', 'berita-kegiatan')->first();
            $order = 1;
            if ($artikelCat) {
                \App\Models\HomepageNewsSection::create(['category_id' => $artikelCat->id, 'order' => $order++, 'is_active' => true]);
            }
            if ($kegiatanCat) {
                \App\Models\HomepageNewsSection::create(['category_id' => $kegiatanCat->id, 'order' => $order++, 'is_active' => true]);
            }
            $sections = \App\Models\HomepageNewsSection::orderBy('order')->with('category')->get();
        }

        $selectedNewsCategories = $sections->pluck('category')->filter()->values();
        $selectedCategoryIds = $selectedNewsCategories->pluck('id')->all();
        $availableNewsCategories = \App\Models\Category::where('is_active', true)
            ->whereNotIn('id', $selectedCategoryIds)
            ->orderBy('name')
            ->get();

        return view('editor.beranda.index', compact('sliders', 'kegiatans', 'selectedNewsCategories', 'availableNewsCategories'));
    }

    /**
     * Memperbarui susunan dan daftar kategori berita yang ditampilkan pada dashboard publik (news-section)
     */
    public function updateNewsSections(Request $request)
    {
        $categoriesInput = $request->input('categories');
        $categoryIds = is_array($categoriesInput)
            ? $categoriesInput
            : (json_decode($categoriesInput, true) ?: []);

        \Illuminate\Support\Facades\DB::transaction(function () use ($categoryIds) {
            \App\Models\HomepageNewsSection::truncate();

            foreach ($categoryIds as $index => $catId) {
                $catId = (int) $catId;
                if ($catId > 0 && \App\Models\Category::where('id', $catId)->exists()) {
                    \App\Models\HomepageNewsSection::create([
                        'category_id' => $catId,
                        'order' => $index + 1,
                        'is_active' => true,
                    ]);
                }
            }
        });

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Pengaturan tampilan berita berhasil disimpan.',
            ]);
        }

        return redirect()->back()->with('success', 'Pengaturan tampilan berita berhasil disimpan.');
    }

    /**
     * Mengambil daftar berkas pada Pustaka Media Kegiatan Kami (AJAX) beserta filter tanggal/bulan/tahun
     */
    public function getMediaKegiatanList(Request $request)
    {
        $query = MediaLibrary::where('category', 'kegiatan')->orderBy('created_at', 'desc');

        if ($request->filled('tanggal') && $request->tanggal !== 'semua') {
            $query->whereDay('created_at', $request->tanggal);
        }

        if ($request->filled('bulan') && $request->bulan !== 'semua') {
            $query->whereMonth('created_at', $request->bulan);
        }

        if ($request->filled('tahun') && $request->tahun !== 'semua') {
            $query->whereYear('created_at', $request->tahun);
        }

        $mediaItems = $query->get();

        // Ambil peta kegiatan yang sedang aktif menggunakan path gambar
        $activeKegiatans = HomepageKegiatan::orderBy('order')->get();
        $kegiatanUsageMap = [];
        foreach ($activeKegiatans as $idx => $k) {
            $normalizedPath = ltrim($k->image, '/');
            $kegiatanUsageMap[$normalizedPath] = 'Sedang Digunakan Slide ke ' . ($idx + 1);
        }

        $formatted = $mediaItems->map(function ($item) use ($kegiatanUsageMap) {
            $normalized = ltrim($item->file_path, '/');
            return [
                'id' => $item->id,
                'file_name' => $item->file_name,
                'file_path' => $item->file_path,
                'file_url' => asset($item->file_path),
                'file_size' => $item->file_size,
                'created_at' => $item->created_at ? $item->created_at->format('d M Y') : '-',
                'used_in_kegiatan' => $kegiatanUsageMap[$normalized] ?? null,
            ];
        });

        return response()->json([
            'success' => true,
            'data' => $formatted,
        ]);
    }

    /**
     * Buang satu baris dari Pustaka Media Kegiatan. Berkasnya tetap ada di disk public.
     */
    public function hapusMediaKegiatan(MediaLibrary $media)
    {
        abort_unless($media->category === 'kegiatan', 404);

        $media->delete();

        return response()->json([
            'success' => true,
            'message' => 'Berkas berhasil dihapus dari pustaka media kegiatan.',
        ]);
    }

    /**
     * Unggah berkas gambar baru ke Pustaka Media Kegiatan (AJAX, max 3 berkas, max 20MB per berkas)
     */
    public function uploadMediaKegiatan(Request $request)
    {
        $request->validate([
            'files' => 'required|array|max:3',
            'files.*' => 'required|image|mimes:jpeg,png,jpg,webp,avif|max:20480',
        ]);

        $uploaded = [];

        foreach ($request->file('files') as $file) {
            $originalName = $file->getClientOriginalName();
            $mimeType = $file->getClientMimeType();
            $fileSizeBytes = (int) $file->getSize();

            $filePath = MediaPath::simpan($file, MediaPath::KEGIATAN);
            $fileName = basename($filePath);

            if ($fileSizeBytes >= 1048576) {
                $formattedSize = round($fileSizeBytes / 1048576, 1) . ' MB';
            } else {
                $formattedSize = round($fileSizeBytes / 1024, 0) . ' KB';
            }

            $media = MediaLibrary::create([
                'file_path' => $filePath,
                'file_name' => $originalName ?: $fileName,
                'file_size' => $formattedSize,
                'file_type' => $mimeType ?: 'image/' . pathinfo($fileName, PATHINFO_EXTENSION),
                'category' => 'kegiatan',
            ]);

            $uploaded[] = [
                'id' => $media->id,
                'file_name' => $media->file_name,
                'file_path' => $media->file_path,
                'file_url' => asset($media->file_path),
                'file_size' => $media->file_size,
                'created_at' => $media->created_at->format('d M Y'),
                'used_in_kegiatan' => null,
            ];
        }

        return response()->json([
            'success' => true,
            'message' => count($uploaded) . ' berkas gambar berhasil diunggah ke Pustaka Media Kegiatan!',
            'data' => $uploaded,
        ]);
    }

    /**
     * Mengambil daftar berkas pada Pustaka Media (AJAX) beserta filter tanggal/bulan/tahun
     */
    public function getMediaList(Request $request)
    {
        $query = MediaLibrary::where('category', 'slider')->orderBy('created_at', 'desc');

        if ($request->filled('tanggal') && $request->tanggal !== 'semua') {
            $query->whereDay('created_at', $request->tanggal);
        }

        if ($request->filled('bulan') && $request->bulan !== 'semua') {
            $query->whereMonth('created_at', $request->bulan);
        }

        if ($request->filled('tahun') && $request->tahun !== 'semua') {
            $query->whereYear('created_at', $request->tahun);
        }

        $mediaItems = $query->get();

        // Ambil peta slider yang sedang aktif menggunakan path gambar
        $activeSliders = HomepageSlider::orderBy('order')->get();
        $sliderUsageMap = [];
        foreach ($activeSliders as $idx => $s) {
            $normalizedPath = ltrim($s->image, '/');
            $sliderUsageMap[$normalizedPath] = 'Sedang Digunakan Slide ke ' . ($idx + 1);
        }

        $formatted = $mediaItems->map(function ($item) use ($sliderUsageMap) {
            $normalized = ltrim($item->file_path, '/');
            return [
                'id' => $item->id,
                'file_name' => $item->file_name,
                'file_path' => $item->file_path,
                'file_url' => asset($item->file_path),
                'file_size' => $item->file_size,
                'created_at' => $item->created_at ? $item->created_at->format('d M Y') : '-',
                'used_in_slider' => $sliderUsageMap[$normalized] ?? null,
            ];
        });

        return response()->json([
            'success' => true,
            'data' => $formatted,
        ]);
    }

    /**
     * Buang satu baris dari Pustaka Media. Berkasnya tetap ada di disk public karena
     * masih bisa dipakai slider/kegiatan yang tayang dan gambar proyek tidak boleh
     * dihapus otomatis.
     */
    public function hapusMedia(MediaLibrary $media)
    {
        abort_unless($media->category === 'slider', 404);

        $media->delete();

        return response()->json([
            'success' => true,
            'message' => 'Berkas berhasil dihapus dari pustaka media.',
        ]);
    }

    /**
     * Unggah berkas gambar baru ke Pustaka Media (AJAX, max 3 berkas, max 20MB per berkas)
     */
    public function uploadMedia(Request $request)
    {
        $request->validate([
            'files' => 'required|array|max:3',
            'files.*' => 'required|image|mimes:jpeg,png,jpg,webp,avif|max:20480',
        ]);

        $uploaded = [];

        foreach ($request->file('files') as $file) {
            $originalName = $file->getClientOriginalName();
            $mimeType = $file->getClientMimeType();
            $fileSizeBytes = (int) $file->getSize();

            $filePath = MediaPath::simpan($file, MediaPath::SLIDER);
            $fileName = basename($filePath);

            // Format ukuran berkas
            if ($fileSizeBytes >= 1048576) {
                $formattedSize = round($fileSizeBytes / 1048576, 1) . ' MB';
            } else {
                $formattedSize = round($fileSizeBytes / 1024, 0) . ' KB';
            }

            $media = MediaLibrary::create([
                'file_path' => $filePath,
                'file_name' => $originalName ?: $fileName,
                'file_size' => $formattedSize,
                'file_type' => $mimeType ?: 'image/' . pathinfo($fileName, PATHINFO_EXTENSION),
                'category' => 'slider',
            ]);

            $uploaded[] = [
                'id' => $media->id,
                'file_name' => $media->file_name,
                'file_path' => $media->file_path,
                'file_url' => asset($media->file_path),
                'file_size' => $media->file_size,
                'created_at' => $media->created_at->format('d M Y'),
                'used_in_slider' => null,
            ];
        }

        return response()->json([
            'success' => true,
            'message' => count($uploaded) . ' berkas gambar berhasil diunggah ke Pustaka Media!',
            'data' => $uploaded,
        ]);
    }

    /**
     * Tambah konten slider baru dari berkas Pustaka Media
     */
    public function storeSlider(Request $request)
    {
        $validated = $request->validate([
            'image' => 'required|string',
            'title' => 'nullable|string|max:255',
            'has_visit_button' => 'nullable|boolean',
            'link_url' => 'nullable|string|max:500',
        ]);

        $nextOrder = (HomepageSlider::max('order') ?? 0) + 1;

        $slider = HomepageSlider::create([
            'order' => $nextOrder,
            'image' => $validated['image'],
            'title' => $validated['title'] ?? ('Konten Slider ' . $nextOrder),
            'has_visit_button' => $request->boolean('has_visit_button'),
            'link_url' => $validated['link_url'] ?? null,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Konten slider highlight baru berhasil ditambahkan!',
            'data' => [
                'id' => $slider->id,
                'order' => $slider->order,
                'image' => $slider->image,
                'image_url' => asset($slider->image),
                'title' => $slider->title,
                'has_visit_button' => $slider->has_visit_button,
                'link_url' => $slider->link_url,
            ],
        ]);
    }

    /**
     * Perbarui konten slider (gambar, tombol kunjungi, dan link tujuan)
     */
    public function updateSlider(Request $request, $id)
    {
        $validated = $request->validate([
            'image' => 'nullable|string',
            'title' => 'nullable|string|max:255',
            'has_visit_button' => 'nullable|boolean',
            'link_url' => 'nullable|string|max:500',
        ]);

        $slider = HomepageSlider::findOrFail($id);

        $updateData = [
            'has_visit_button' => $request->boolean('has_visit_button'),
            'link_url' => $validated['link_url'] ?? null,
        ];

        if (!empty($validated['image'])) {
            $updateData['image'] = $validated['image'];
        }

        if (!empty($validated['title'])) {
            $updateData['title'] = $validated['title'];
        }

        $slider->update($updateData);

        return response()->json([
            'success' => true,
            'message' => 'Pengaturan unggahan slider berhasil diperbarui!',
            'data' => [
                'id' => $slider->id,
                'order' => $slider->order,
                'image' => $slider->image,
                'image_url' => asset($slider->image),
                'title' => $slider->title,
                'has_visit_button' => $slider->has_visit_button,
                'link_url' => $slider->link_url,
            ],
        ]);
    }

    /**
     * Ganti gambar slider langsung dari tombol "Atur Ulang Gambar" (bisa dari Pustaka Media atau berkas upload)
     */
    public function updateSliderImage(Request $request, $id)
    {
        $request->validate([
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp,avif|max:20480',
            'image_path' => 'nullable|string|max:500',
        ]);

        $slider = HomepageSlider::findOrFail($id);

        if ($request->filled('image_path')) {
            $filePath = ltrim($request->image_path, '/');
            $slider->image = $filePath;
            $slider->save();

            return response()->json([
                'success' => true,
                'image_url' => asset($filePath),
                'image_path' => $filePath,
                'message' => 'Gambar konten slider highlight berhasil diatur ulang!',
            ]);
        }

        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $bytes = (int) $file->getSize();
            $gambarLama = $slider->image;

            $filePath = MediaPath::simpan($file, MediaPath::SLIDER);

            $slider->image = $filePath;
            $slider->save();

            // Berkas lama hanya dibuang bila memang hasil unggahan, bukan aset statis.
            MediaPath::hapus($gambarLama);

            // Masukkan juga ke Pustaka Media
            MediaLibrary::firstOrCreate(
                ['file_path' => $filePath, 'category' => 'slider'],
                [
                    'file_name' => $file->getClientOriginalName() ?: basename($filePath),
                    'file_size' => round($bytes / 1024) . ' KB',
                    'file_type' => $file->getClientMimeType() ?: 'image/jpeg',
                ]
            );

            return response()->json([
                'success' => true,
                'image_url' => asset($filePath),
                'image_path' => $filePath,
                'message' => 'Gambar konten slider highlight berhasil diatur ulang!',
            ]);
        }

        return response()->json(['success' => false, 'message' => 'Tidak ada gambar yang dipilih.'], 422);
    }

    /**
     * Hapus konten slider
     */
    public function deleteSlider($id)
    {
        $slider = HomepageSlider::findOrFail($id);
        $slider->delete();

        // Re-order slider yang tersisa
        $remaining = HomepageSlider::orderBy('order')->get();
        foreach ($remaining as $idx => $s) {
            $s->update(['order' => $idx + 1]);
        }

        return response()->json([
            'success' => true,
            'message' => 'Konten slider berhasil dihapus!',
        ]);
    }

    /**
     * Memperbarui judul & deskripsi data informasi kegiatan
     */
    public function updateKegiatan(Request $request, $id)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
        ]);

        $kegiatan = HomepageKegiatan::findOrFail($id);
        $kegiatan->update([
            'title' => $validated['title'],
            'description' => $validated['description'],
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Data informasi kegiatan berhasil diperbarui!',
            'data' => $kegiatan,
        ]);
    }

    /**
     * Tambah konten kegiatan baru dari berkas Pustaka Media Kegiatan
     */
    public function storeKegiatan(Request $request)
    {
        $validated = $request->validate([
            'image' => 'required|string',
            'title' => 'required|string|max:255',
            'description' => 'required|string',
        ]);

        $nextOrder = (HomepageKegiatan::max('order') ?? 0) + 1;

        $kegiatan = HomepageKegiatan::create([
            'order' => $nextOrder,
            'image' => $validated['image'],
            'title' => $validated['title'],
            'description' => $validated['description'],
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Gambar kegiatan kami baru berhasil ditambahkan!',
            'data' => [
                'id' => $kegiatan->id,
                'order' => $kegiatan->order,
                'image' => $kegiatan->image,
                'image_url' => asset($kegiatan->image),
                'title' => $kegiatan->title,
                'description' => $kegiatan->description,
            ],
        ]);
    }

    /**
     * Hapus konten kegiatan kami
     */
    public function deleteKegiatan($id)
    {
        $kegiatan = HomepageKegiatan::findOrFail($id);
        $kegiatan->delete();

        // Re-order kegiatan yang tersisa
        $remaining = HomepageKegiatan::orderBy('order')->get();
        foreach ($remaining as $idx => $item) {
            $item->order = $idx + 1;
            $item->save();
        }

        return response()->json([
            'success' => true,
            'message' => 'Konten kegiatan berhasil dihapus!',
        ]);
    }

    /**
     * Memperbarui gambar kegiatan saat "Atur Ulang Gambar" digunakan (bisa dari Pustaka Media atau berkas upload)
     */
    public function updateKegiatanImage(Request $request, $id)
    {
        $request->validate([
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp,avif|max:20480',
            'image_path' => 'nullable|string|max:500',
        ]);

        $kegiatan = HomepageKegiatan::findOrFail($id);

        if ($request->filled('image_path')) {
            $filePath = ltrim($request->image_path, '/');
            $kegiatan->image = $filePath;
            $kegiatan->save();

            return response()->json([
                'success' => true,
                'image_url' => asset($filePath),
                'image_path' => $filePath,
                'message' => 'Gambar kegiatan kami berhasil diatur ulang!',
            ]);
        }

        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $bytes = (int) $file->getSize();
            $gambarLama = $kegiatan->image;

            $filePath = MediaPath::simpan($file, MediaPath::KEGIATAN);
            $kegiatan->image = $filePath;
            $kegiatan->save();

            MediaPath::hapus($gambarLama);

            // Masukkan juga ke Pustaka Media Kegiatan
            MediaLibrary::firstOrCreate(
                ['file_path' => $filePath, 'category' => 'kegiatan'],
                [
                    'file_name' => $file->getClientOriginalName() ?: basename($filePath),
                    'file_size' => round($bytes / 1024) . ' KB',
                    'file_type' => $file->getClientMimeType() ?: 'image/jpeg',
                ]
            );

            return response()->json([
                'success' => true,
                'image_url' => asset($filePath),
                'image_path' => $filePath,
                'message' => 'Gambar kegiatan kami berhasil diatur ulang!',
            ]);
        }

        return response()->json(['success' => false, 'message' => 'Tidak ada gambar yang dipilih.'], 422);
    }
}
