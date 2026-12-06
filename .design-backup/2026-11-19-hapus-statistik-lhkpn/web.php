<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EmailVerificationController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\backoffice\BackofficeAuthController;
use App\Http\Controllers\User\ActivityHistoryController;
use App\Http\Controllers\User\ProfileController;
use App\Http\Controllers\BeritaController;
use App\Http\Controllers\ReformasiBirokrasiController;

/* Halaman Public */
Route::get('/', function () {
    $kegiatanList = collect();
    $sliderList = collect();
    $sorotanList = collect();
    try {
        if (\Illuminate\Support\Facades\Schema::hasTable('homepage_sliders')) {
            $sliderList = \App\Models\HomepageSlider::orderBy('order')->get();
        }
        if (\Illuminate\Support\Facades\Schema::hasTable('homepage_kegiatans')) {
            $kegiatanList = \App\Models\HomepageKegiatan::orderBy('order')->get();
        }
        if (\Illuminate\Support\Facades\Schema::hasTable('articles')) {
            $sorotanList = BeritaController::sorotanBeranda();
        }
    } catch (\Throwable $e) {
        $kegiatanList = collect();
        $sliderList = collect();
        $sorotanList = collect();
    }
    return view('layouts.beranda.dashboard', compact('kegiatanList', 'sliderList', 'sorotanList'));
})->name('beranda');

Route::get('/informasi-profil', function () {
    return view('layouts.organisasi.informasi-profil.informasi-profil');
})->name('profil');

Route::get('/kepala-bnn-k-dari-masa-ke-masa', function () {
    return view('layouts.organisasi.kepala-bnnk.kepala-bnnk');
});

// Berita Satker. Setiap kategori terdaftar di jalur URL-nya sendiri (/satker/bidang-rehabilitasi,
// /artikel, dst.) tetapi memakai mesin berita yang sama. Kategori disisipkan lewat closure karena
// Laravel menyebarkan argumen controller secara posisional, sehingga defaults('satker', ...) tidak
// sampai ke parameter pertama.
foreach (BeritaController::jalurKategori() as $kategori => $jalur) {
    Route::get('/' . $jalur, [BeritaController::class, 'showSatkerCategory'])
        ->defaults('slug', $kategori)
        ->name('berita.satker.' . $kategori);

    Route::get('/' . $jalur . '/{slug}', fn (string $slug) => app(BeritaController::class)->show($kategori, $slug));

    Route::middleware('auth')->post('/' . $jalur . '/{slug}/tanggapan',
        fn (\Illuminate\Http\Request $request, string $slug) => app(BeritaController::class)->storeComment($request, $kategori, $slug));

    // URL lama di bawah /berita/satker tetap hidup lewat redirect permanen
    Route::prefix('berita/satker')->group(function () use ($kategori, $jalur) {
        Route::get('/' . $kategori, fn () => redirect('/' . $jalur, 301));
        Route::get('/' . $kategori . '/{slug}', fn (string $slug) => redirect('/' . $jalur . '/' . $slug, 301));
    });
}

// Alias rute lama untuk backward-compatibility
Route::get('/berita-utama', fn() => redirect()->route('berita.satker.utama'))->name('berita.utama');
Route::get('/berita-kegiatan', fn() => redirect()->route('berita.satker.kegiatan'))->name('berita.kegiatan');

// Catatan Pos: catatan revisi internal pada halaman berita terbit. Menulis hanya admin;
// author & editor membuka drawer yang sama dalam mode baca.
Route::middleware(['auth', 'role:admin'])
    ->post('/catatan-pos/{article}', [\App\Http\Controllers\CatatanPosController::class, 'store'])
    ->name('catatan-pos.store');
Route::middleware(['auth', 'role:admin'])
    ->delete('/catatan-pos/{article}/notes/{note}/tanda', [\App\Http\Controllers\CatatanPosController::class, 'destroyTanda'])
    ->name('catatan-pos.tanda.destroy');
Route::middleware(['auth', 'role:admin'])
    ->delete('/catatan-pos/{article}/notes/{note}', [\App\Http\Controllers\CatatanPosController::class, 'destroy'])
    ->name('catatan-pos.destroy');
// Hanya author yang mengonfirmasi revisi selesai; status dibaca semua peran.
Route::middleware(['auth', 'role:author'])
    ->post('/catatan-pos/{article}/notes/{note}/selesai', [\App\Http\Controllers\CatatanPosController::class, 'selesai'])
    ->name('catatan-pos.selesai');

// Catatan revisi internal pada laporan LHKPN: meniru sistem Catatan Pos berita.
Route::middleware(['auth', 'role:admin'])
    ->post('/catatan-lhkpn/{report}', [\App\Http\Controllers\CatatanLhkpnController::class, 'store'])
    ->name('catatan-lhkpn.store');
Route::middleware(['auth', 'role:admin'])
    ->delete('/catatan-lhkpn/{report}/notes/{note}', [\App\Http\Controllers\CatatanLhkpnController::class, 'destroy'])
    ->name('catatan-lhkpn.destroy');
Route::middleware(['auth', 'role:author'])
    ->post('/catatan-lhkpn/{report}/notes/{note}/selesai', [\App\Http\Controllers\CatatanLhkpnController::class, 'selesai'])
    ->name('catatan-lhkpn.selesai');

Route::middleware(['auth', 'role:admin'])
    ->post('/catatan-ppid/{report}', [\App\Http\Controllers\CatatanPpidController::class, 'store'])
    ->name('catatan-ppid.store');
Route::middleware(['auth', 'role:admin'])
    ->delete('/catatan-ppid/{report}/notes/{note}', [\App\Http\Controllers\CatatanPpidController::class, 'destroy'])
    ->name('catatan-ppid.destroy');
Route::middleware(['auth', 'role:author'])
    ->post('/catatan-ppid/{report}/notes/{note}/selesai', [\App\Http\Controllers\CatatanPpidController::class, 'selesai'])
    ->name('catatan-ppid.selesai');

// Ejaan kunci satker dulu salah ketik (kassubag-umum) dan sempat tayang di bawah /berita/satker.
Route::get('/berita/satker/kassubag-umum', fn () => redirect('/' . BeritaController::basePath('kasubbag-umum'), 301));
Route::get('/berita/satker/kassubag-umum/{slug}', fn (string $slug) => redirect('/' . BeritaController::basePath('kasubbag-umum') . '/' . $slug, 301));

Route::get('/struktur', function () {
    return view('layouts.organisasi.informasi-profil.struktur');
});

Route::get('/kontak', [App\Http\Controllers\KontakController::class, 'index'])->name('kontak');
Route::post('/kontak', [App\Http\Controllers\KontakController::class, 'store'])->name('kontak.store');

// Satuan Kerja (Organisasi)
Route::prefix('satuan-kerja')->group(function () {
    Route::get('/alamat-kantor-bnnp-bnnk', function () {
        return view('layouts.organisasi.satuan-kerja.alamat-kantor-bnnp-bnnk');
    });

    Route::get('/katim-bidang-pemberantasan', function () {
        return view('layouts.organisasi.satuan-kerja.katim-bidang-pemberantasan');
    });

    Route::get('/kasubbag-umum', function () {
        return view('layouts.organisasi.satuan-kerja.kasubbag-umum');
    });

    Route::get('/katim-bidang-pencegahan-dan-pemberdayaan-masyarakat', function () {
        return view('layouts.organisasi.satuan-kerja.katim-bidang-pencegahan-dan-pemberdayaan-masyarakat');
    });

    Route::get('/katim-bidang-rehabilitasi', function () {
        return view('layouts.organisasi.satuan-kerja.katim-bidang-rehabilitasi');
    });
});

// PPID & LHKPN Publik
Route::get('/ppid', [App\Http\Controllers\PpidPublikController::class, 'index'])->name('ppid');
Route::middleware(['auth', 'role:admin,editor,author'])
    ->get('/ppid/{report}/lihat', [App\Http\Controllers\PpidPublikController::class, 'lihat'])
    ->name('ppid.lihat');

Route::get('/lhkpn', [App\Http\Controllers\LaporanStatistikController::class, 'index'])->name('lhkpn');

// Halaman wadah laporan: isinya section dari basis data (statistic_sections), bukan lagi hardcode.
Route::get('/lhkpn-report', [App\Http\Controllers\LaporanStatistikController::class, 'terbaru'])
    ->name('lhkpn.report');

Route::get('/lhkpn-report/{slug}', [App\Http\Controllers\LaporanStatistikController::class, 'show'])
    ->name('lhkpn.report.show');

// Laporan LHKPN berbasis tabel dokumen (lhkpn_tables + lhkpn_documents).
Route::get('/lhkpn/laporan/{slug}', [App\Http\Controllers\LhkpnLaporanController::class, 'show'])
    ->name('lhkpn.laporan');

// Reformasi Birokrasi. Enam submenu navbar = enam halaman kategori, satu mesin seperti Berita
// Satker: daftar berpaginasi, detail dengan Terkini/Populer/Tanggapan. Kategori diambil dari
// registry controller, bukan dari tabel categories milik berita.
Route::get('/' . ReformasiBirokrasiController::BASE, [ReformasiBirokrasiController::class, 'induk'])
    ->name('birokrasi.induk');

foreach (ReformasiBirokrasiController::jalurKategori() as $kunci => $jalur) {
    Route::get('/' . $jalur, [ReformasiBirokrasiController::class, 'index'])
        ->defaults('kategori', $kunci)
        ->name('birokrasi.kategori.' . $kunci);

    Route::get('/' . $jalur . '/{slug}', fn (string $slug) => app(ReformasiBirokrasiController::class)->show($kunci, $slug));

    Route::middleware('auth')->post('/' . $jalur . '/{slug}/tanggapan',
        fn (\Illuminate\Http\Request $request, string $slug) => app(ReformasiBirokrasiController::class)->storeComment($request, $kunci, $slug));
}

Route::middleware('guest')->group(function () {
    // Login User Publik
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login']);

    // Register User Publik
    Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
    Route::post('/register', [RegisterController::class, 'register']);

    // Lupa Password (OTP 5 digit via email, tanpa tautan)
    Route::get('/forgot-password', [ForgotPasswordController::class, 'showEmailForm'])->name('password.request');
    Route::post('/forgot-password', [ForgotPasswordController::class, 'sendResetOtp'])->middleware('throttle:5,1')->name('password.email');
    Route::get('/reset-password/verify', [ForgotPasswordController::class, 'showVerifyForm'])->name('password.verify');
    Route::post('/reset-password/verify-code', [ForgotPasswordController::class, 'verifyOtp'])->middleware('throttle:10,1')->name('password.verify.code');
    Route::post('/reset-password/resend-otp', [ForgotPasswordController::class, 'resendOtp'])->middleware('throttle:3,1')->name('password.resend');
    Route::get('/reset-password/verify-success', [ForgotPasswordController::class, 'showVerifySuccess'])->name('password.verify.success');
    Route::get('/reset-password', [ForgotPasswordController::class, 'showResetForm'])->name('password.change');
    Route::post('/reset-password', [ForgotPasswordController::class, 'resetPassword'])->name('password.update');
    Route::get('/reset-password-success', [ForgotPasswordController::class, 'showResetSuccess'])->name('password.reset.success');
});

// Logout
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

// Verifikasi Email (bisa diakses user yang baru mendaftar atau yang sudah login tapi belum terverifikasi)
Route::get('/email/verify', [EmailVerificationController::class, 'show'])->name('email.verify');
Route::post('/email/verify-code', [EmailVerificationController::class, 'verify'])->name('email.verify.code');
Route::post('/email/resend-otp', [EmailVerificationController::class, 'resend'])->name('email.resend.otp');

Route::get('/verify-success', function () {
    return view('auth.verify-success');
})->name('verify.success');

Route::get('/verify-complete', function () {
    return redirect()->route('login')->with('status', 'Registrasi berhasil! Silakan login.');
})->name('verify.complete');

/* AREA USER (Kelola Profil) */
Route::middleware('auth')->prefix('user')->name('user.')->group(function () {
    Route::get('/profil', [ProfileController::class, 'index'])->name('profile');
    Route::post('/profil/update', [ProfileController::class, 'updateProfile'])->name('profile.update');
    Route::post('/profil/password', [ProfileController::class, 'updatePassword'])->name('profile.password');

    Route::get('/riwayat-aktivitas', [ActivityHistoryController::class, 'index'])->name('history');
    Route::delete('/riwayat-aktivitas/{riwayat}', [ActivityHistoryController::class, 'destroy'])->name('history.destroy');
});


/* LOGIN STAFF INTERNAL (Admin, Editor, Author)
Akses via URL: /masuk */

Route::middleware('guest')->group(function () {
    Route::get('/masuk', [BackofficeAuthController::class, 'showLoginForm'])->name('masuk');
    Route::post('/masuk', [BackofficeAuthController::class, 'login'])->name('masuk.submit');
});

Route::post('/masuk/logout', [BackofficeAuthController::class, 'logout'])->name('masuk.logout')->middleware('auth');

// Alias redirect jika staf mengakses URL lama / alternatif
Route::redirect('/masuk.php', '/masuk');
Route::redirect('/backoffice/login', '/masuk');
Route::redirect('/backoffice', '/masuk');

// Role Author (Menulis & Mengelola Berita) — khusus author, admin tidak menambah berita
// Tanpa middleware auth: RoleMiddleware lebih dulu tersortir dan sudah menangani tamu,
// sehingga staf yang belum masuk diarahkan ke portal /masuk, bukan /login milik user publik.
Route::middleware(['role:author'])->prefix('author')->name('author.')->group(function () {
    Route::get('/', function () {
        return redirect()->route('author.dashboard');
    });
    Route::get('/dashboard', [\App\Http\Controllers\Author\DashboardController::class, 'index'])->name('dashboard');
    Route::get('/articles/create', [\App\Http\Controllers\Author\DashboardController::class, 'create'])->name('articles.create');
    Route::get('/articles/{article}/edit', [\App\Http\Controllers\Author\DashboardController::class, 'edit'])->name('articles.edit');
    Route::post('/articles', [\App\Http\Controllers\Author\DashboardController::class, 'store'])->name('articles.store');
    Route::post('/articles/preview', [\App\Http\Controllers\Author\DashboardController::class, 'preview'])->name('articles.preview');
    Route::get('/articles/{article}/preview', [\App\Http\Controllers\Author\DashboardController::class, 'previewSaved'])->name('articles.preview.saved');
    Route::put('/articles/{article}', [\App\Http\Controllers\Author\DashboardController::class, 'update'])->name('articles.update');
    Route::post('/articles/{article}/duplicate', [\App\Http\Controllers\Author\DashboardController::class, 'duplicate'])->name('articles.duplicate');
    Route::delete('/articles/{article}', [\App\Http\Controllers\Author\DashboardController::class, 'destroy'])->name('articles.destroy');
    Route::delete('/articles/{article}/image', [\App\Http\Controllers\Author\DashboardController::class, 'removeFeaturedImage'])->name('articles.image.destroy');
    Route::get('/media', [\App\Http\Controllers\Author\DashboardController::class, 'mediaList'])->name('media.list');
    Route::post('/media/upload', [\App\Http\Controllers\Author\DashboardController::class, 'uploadMedia'])->name('media.upload');
    Route::delete('/media/{media}', [\App\Http\Controllers\Author\DashboardController::class, 'hapusMedia'])->name('media.delete');

    // Postingan LHKPN (Author)
    Route::get('/lhkpn', [\App\Http\Controllers\Author\LhkpnController::class, 'index'])->name('lhkpn.index');
    Route::get('/lhkpn/create', [\App\Http\Controllers\Author\LhkpnController::class, 'create'])->name('lhkpn.create');
    Route::post('/lhkpn', [\App\Http\Controllers\Author\LhkpnController::class, 'store'])->name('lhkpn.store');
    Route::post('/lhkpn/preview', [\App\Http\Controllers\Author\LhkpnController::class, 'preview'])->name('lhkpn.preview');
    Route::get('/lhkpn/{report}/edit', [\App\Http\Controllers\Author\LhkpnController::class, 'edit'])->name('lhkpn.edit');
    Route::put('/lhkpn/{report}', [\App\Http\Controllers\Author\LhkpnController::class, 'update'])->name('lhkpn.update');
    Route::post('/lhkpn/{report}/duplicate', [\App\Http\Controllers\Author\LhkpnController::class, 'duplicate'])->name('lhkpn.duplicate');
    Route::delete('/lhkpn/{report}', [\App\Http\Controllers\Author\LhkpnController::class, 'destroy'])->name('lhkpn.destroy');
    Route::get('/lhkpn/{report}/preview', [\App\Http\Controllers\Author\LhkpnController::class, 'previewSaved'])->name('lhkpn.preview.saved');
    Route::get('/lhkpn-media', [\App\Http\Controllers\Author\LhkpnController::class, 'mediaList'])->name('lhkpn.media.list');
    Route::post('/lhkpn-media/upload', [\App\Http\Controllers\Author\LhkpnController::class, 'uploadMedia'])->name('lhkpn.media.upload');
    Route::delete('/lhkpn-media/{media}', [\App\Http\Controllers\Author\LhkpnController::class, 'hapusMedia'])->name('lhkpn.media.delete');

    // Postingan PPID (Author) — mengikuti wadah halaman publik /ppid
    Route::get('/ppid', [\App\Http\Controllers\Author\PpidController::class, 'index'])->name('ppid.index');
    Route::post('/ppid/preview', [\App\Http\Controllers\Author\PpidController::class, 'preview'])->name('ppid.preview');
    Route::get('/ppid/kategori/{category}/edit', [\App\Http\Controllers\Author\PpidController::class, 'edit'])->name('ppid.edit');
    Route::put('/ppid/kategori/{category}', [\App\Http\Controllers\Author\PpidController::class, 'update'])->name('ppid.update');
    Route::get('/ppid/kategori/{category}/preview', [\App\Http\Controllers\Author\PpidController::class, 'previewCategory'])->name('ppid.category.preview');
    Route::get('/ppid/{report}/preview', [\App\Http\Controllers\Author\PpidController::class, 'previewSaved'])->name('ppid.preview.saved');
    Route::get('/ppid-media', [\App\Http\Controllers\Author\PpidController::class, 'mediaList'])->name('ppid.media.list');
    Route::post('/ppid-media/upload', [\App\Http\Controllers\Author\PpidController::class, 'uploadMedia'])->name('ppid.media.upload');
    Route::delete('/ppid-media/{media}', [\App\Http\Controllers\Author\PpidController::class, 'hapusMedia'])->name('ppid.media.delete');

    // Laporan Reformasi Birokrasi (Author) — wadahnya terpisah dari berita, mesinnya sama
    Route::get('/birokrasi', [\App\Http\Controllers\Author\BirokrasiController::class, 'index'])->name('birokrasi.index');
    Route::get('/birokrasi/create', [\App\Http\Controllers\Author\BirokrasiController::class, 'create'])->name('birokrasi.create');
    Route::post('/birokrasi', [\App\Http\Controllers\Author\BirokrasiController::class, 'store'])->name('birokrasi.store');
    Route::post('/birokrasi/preview', [\App\Http\Controllers\Author\BirokrasiController::class, 'preview'])->name('birokrasi.preview');
    Route::get('/birokrasi/{laporan}/edit', [\App\Http\Controllers\Author\BirokrasiController::class, 'edit'])->name('birokrasi.edit');
    Route::put('/birokrasi/{laporan}', [\App\Http\Controllers\Author\BirokrasiController::class, 'update'])->name('birokrasi.update');
    Route::post('/birokrasi/{laporan}/duplicate', [\App\Http\Controllers\Author\BirokrasiController::class, 'duplicate'])->name('birokrasi.duplicate');
    Route::delete('/birokrasi/{laporan}', [\App\Http\Controllers\Author\BirokrasiController::class, 'destroy'])->name('birokrasi.destroy');
    Route::delete('/birokrasi/{laporan}/image', [\App\Http\Controllers\Author\BirokrasiController::class, 'removeFeaturedImage'])->name('birokrasi.image.destroy');
    Route::get('/birokrasi/{laporan}/preview', [\App\Http\Controllers\Author\BirokrasiController::class, 'previewSaved'])->name('birokrasi.preview.saved');
    Route::get('/birokrasi-media', [\App\Http\Controllers\Author\BirokrasiController::class, 'mediaList'])->name('birokrasi.media.list');
    Route::post('/birokrasi-media/upload', [\App\Http\Controllers\Author\BirokrasiController::class, 'uploadMedia'])->name('birokrasi.media.upload');
    Route::delete('/birokrasi-media/{media}', [\App\Http\Controllers\Author\BirokrasiController::class, 'hapusMedia'])->name('birokrasi.media.delete');

    Route::get('/pengaturan/theme-color', [\App\Http\Controllers\Author\DashboardController::class, 'themeColor'])->name('pengaturan.theme');
    Route::get('/pengaturan', function () {
        return redirect()->route('author.pengaturan.theme');
    })->name('pengaturan.index');
});

// Role Editor (Hanya LHKPN & PPID)
Route::middleware(['role:editor,admin'])->prefix('editor')->name('editor.')->group(function () {
    Route::get('/', function () {
        return redirect()->route('editor.dashboard');
    });
    Route::get('/dashboard', [App\Http\Controllers\Editor\DashboardController::class, 'index'])->name('dashboard');
    Route::get('/pengaturan', [App\Http\Controllers\Editor\DashboardController::class, 'index'])->name('pengaturan.theme');

    // Pengaturan Beranda (Slider, Kegiatan & Pustaka Media)
    Route::get('/beranda', [App\Http\Controllers\Editor\DashboardController::class, 'berandaIndex'])->name('beranda.index');
    Route::get('/beranda/media', [App\Http\Controllers\Editor\DashboardController::class, 'getMediaList'])->name('beranda.media.list');
    Route::post('/beranda/media/upload', [App\Http\Controllers\Editor\DashboardController::class, 'uploadMedia'])->name('beranda.media.upload');
    Route::delete('/beranda/media/{media}', [App\Http\Controllers\Editor\DashboardController::class, 'hapusMedia'])->name('beranda.media.delete');
    Route::post('/beranda/slider', [App\Http\Controllers\Editor\DashboardController::class, 'storeSlider'])->name('beranda.slider.store');
    Route::put('/beranda/slider/{id}', [App\Http\Controllers\Editor\DashboardController::class, 'updateSlider'])->name('beranda.slider.update');
    Route::post('/beranda/slider/{id}/image', [App\Http\Controllers\Editor\DashboardController::class, 'updateSliderImage'])->name('beranda.slider.image');
    Route::delete('/beranda/slider/{id}', [App\Http\Controllers\Editor\DashboardController::class, 'deleteSlider'])->name('beranda.slider.destroy');

    Route::put('/beranda/kegiatan/{id}', [App\Http\Controllers\Editor\DashboardController::class, 'updateKegiatan'])->name('beranda.kegiatan.update');
    Route::post('/beranda/kegiatan/{id}/image', [App\Http\Controllers\Editor\DashboardController::class, 'updateKegiatanImage'])->name('beranda.kegiatan.image');

    Route::resource('lhkpn', App\Http\Controllers\Editor\LhkpnManageController::class);
    Route::resource('ppid', App\Http\Controllers\Editor\PpidManageController::class);
});

// Role Admin (User, Pegawai Divisi, Landing Poster, dll)
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', function () {
        return redirect()->route('admin.dashboard');
    });
    Route::get('/dashboard', [App\Http\Controllers\Admin\DashboardController::class, 'index'])->name('dashboard');
    Route::resource('users', App\Http\Controllers\Admin\UserManageController::class);
    Route::resource('pegawai', App\Http\Controllers\Admin\PegawaiController::class);
    Route::resource('landing-poster', App\Http\Controllers\Admin\LandingPosterController::class);

    // Statistik Unggahan: Berita Satuan Kerja & LHKPN
    Route::get('/statistik/berita', [App\Http\Controllers\Admin\StatisticController::class, 'berita'])->name('statistik.berita');
    Route::get('/statistik/berita/{article}/tanggapan', [App\Http\Controllers\Admin\StatisticController::class, 'tanggapan'])->name('statistik.berita.tanggapan');
    Route::delete('/statistik/tanggapan/{comment}', [App\Http\Controllers\Admin\StatisticController::class, 'destroyComment'])->name('statistik.tanggapan.destroy');
    Route::patch('/statistik/tanggapan/{comment}/terima', [App\Http\Controllers\Admin\StatisticController::class, 'acceptComment'])->name('statistik.tanggapan.accept');
    Route::patch('/statistik/tanggapan/{comment}/tolak', [App\Http\Controllers\Admin\StatisticController::class, 'rejectComment'])->name('statistik.tanggapan.reject');
    Route::delete('/statistik/berita/{article}', [App\Http\Controllers\Admin\StatisticController::class, 'destroyBerita'])->name('statistik.berita.destroy');
    Route::get('/statistik/lhkpn', [App\Http\Controllers\Admin\StatisticController::class, 'lhkpn'])->name('statistik.lhkpn');
    Route::delete('/statistik/lhkpn/{lhkpn}', [App\Http\Controllers\Admin\StatisticController::class, 'destroyLhkpn'])->name('statistik.lhkpn.destroy');

    // Statistik Perkembangan: Pie/Donut Chart & Bar Chart (Berita, Pembaca, LHKPN)
    Route::get('/statistik/perkembangan', [App\Http\Controllers\Admin\StatisticController::class, 'perkembangan'])->name('statistik.perkembangan');

    // Pengaturan: Tema Warna Dashboard Admin
    Route::get('/pengaturan/theme-color', [App\Http\Controllers\Admin\PengaturanController::class, 'themeColor'])->name('pengaturan.theme');
    Route::get('/pengaturan', function () {
        return redirect()->route('admin.pengaturan.theme');
    })->name('pengaturan.index');

    // Layanan Kontak
    Route::get('/layanan-kontak', [App\Http\Controllers\Admin\LayananKontakController::class, 'index'])->name('layanan-kontak.index');
    Route::delete('/layanan-kontak/{contact}', [App\Http\Controllers\Admin\LayananKontakController::class, 'destroy'])->name('layanan-kontak.destroy');
});

// Fallback route untuk menangani semua URL yang tidak terdaftar (Halaman 404 Not Found)
Route::fallback(function () {
    return response()->view('errors.404', [], 404);
});