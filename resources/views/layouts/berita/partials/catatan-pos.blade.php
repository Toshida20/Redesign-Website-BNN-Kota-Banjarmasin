@php
    use App\Http\Controllers\CatatanPosController;

    $pengguna = auth()->user();
    $peran = strtolower($pengguna->role?->name ?? 'staf');
    $catatan = $catatanPos ?? collect();
    $pratinjau = $pratinjau ?? false;
    // Pratinjau tidak menyediakan composer/pin, tetapi catatan pos tersimpan tetap bisa dibaca.
    $bolehMenulis = $peran === 'super_admin' && !$pratinjau;

    $urlKembali = url()->previous();
    $pathKembali = parse_url($urlKembali, PHP_URL_PATH) ?: '';
    $pathSekarang = parse_url(url()->current(), PHP_URL_PATH) ?: '';
    if ($urlKembali === '' || $pathKembali === $pathSekarang) {
        $urlKembali = match ($peran) {
            'super_admin' => route('admin.statistik.berita'),
            default => route('author.dashboard'),
        };
    }

    $labelSunting = match ($article->jenis ?: 'berita') {
        'video' => 'Sunting Video',
        default => $pratinjau ? 'Sunting Berita' : 'Sunting Pos',
    };

    $payloadCatatan = $catatan->map(fn ($n) => [
        'id' => $n->id,
        'body' => $n->body,
        'quote' => $n->quote,
        'mark_start' => $n->mark_start,
        'mark_end' => $n->mark_end,
        'mark_target' => $n->mark_target ?? 'body',
        'mark_image' => $n->mark_image,
        'mark_active' => $n->tandaAktif($article),
        'time' => $n->created_at?->toIso8601String(),
        'resolved' => $n->resolved_at !== null,
        'author_name' => $n->user?->name,
        'author_label' => CatatanPosController::labelPeran($n->user),
        'avatar_url' => asset('images/assets/public/logo/bnn-250x250.avif'),
    ])->values();
@endphp

<script>document.body.classList.add('has-catatan-bar');</script>

{{-- Bar staf tambahan di atas navbar situs: hanya tampil untuk staf pada berita terbit --}}
<div class="catatan-bar" id="catatanBar">
    <a href="{{ $urlKembali }}" class="catatan-bar-link catatan-bar-link-kembali">
        <i class="fa-solid fa-arrow-left-long" aria-hidden="true"></i>
        <span>Kembali</span>
    </a>

    <div class="catatan-bar-kanan">
        @if($peran === 'admin' && $article->exists)
            <a href="{{ route('author.articles.edit', $article) }}" class="catatan-bar-link">
                <i class="fa-solid fa-pen-to-square" aria-hidden="true"></i>
                <span>{{ $labelSunting }}</span>
            </a>
        @endif
        <button type="button" class="catatan-bar-link" id="catatanBarToggle" aria-controls="catatanDrawer" aria-expanded="false">
            <i class="fa-solid fa-comment-dots" aria-hidden="true"></i>
            <span>Catatan</span>
            <span class="catatan-bar-count" id="catatanBarCount" @if($catatan->isEmpty()) hidden @endif>{{ $catatan->count() }}</span>
        </button>
    </div>
</div>

{{-- Knop biru setengah lingkaran di ujung kanan layar jika panel catatan pos ditutup lewat knob --}}
<button type="button" class="catatan-reopen-knob catatan-reopen-tersembunyi" id="catatanReopenKnob" aria-label="Buka kembali catatan pos" title="Buka Catatan Pos">
    <i class="fa-solid fa-chevron-left" aria-hidden="true"></i>
</button>

{{-- Drawer chat catatan revisi: meluncur dari kanan, halaman tetap bisa ditandai --}}
<div class="catatan-drawer"
     id="catatanDrawer"
     aria-hidden="true"
     data-peran="{{ $peran }}"
     data-csrf="{{ csrf_token() }}"
     data-boleh-menulis="{{ $bolehMenulis ? '1' : '0' }}"
     data-store-url="{{ $article->exists ? route('catatan-pos.store', $article) : '' }}"
     data-notes="{{ $payloadCatatan->toJson() }}">
    <div class="catatan-resize-handle" id="catatanResizeHandle" role="separator" aria-orientation="vertical"
         aria-label="Geser ke kanan atau kiri untuk mengatur lebar panel catatan" tabindex="0">
        <span class="catatan-resize-knob" aria-hidden="true" title="Klik untuk menutup catatan pos, atau geser untuk mengatur lebar">
            <i class="fa-solid fa-chevron-left"></i>
            <i class="fa-solid fa-chevron-right"></i>
        </span>
    </div>
    <div class="catatan-drawer-header">
        <button type="button" class="catatan-drawer-close" id="catatanDrawerClose" aria-label="Tutup catatan pos">
            <i class="fa-solid fa-chevron-left" aria-hidden="true"></i>
        </button>
        <h2 class="catatan-drawer-title">Catatan Pos</h2>
        <span class="catatan-role-pill">{{ $peran === 'super_admin' ? 'Super Admin' : ucfirst($peran) }}</span>
    </div>

    <div class="catatan-drawer-body" id="catatanDrawerBody">
        <p class="catatan-empty" id="catatanEmpty"@if($catatan->isNotEmpty()) hidden @endif>Tidak ada catatan tersedia</p>
        <ul class="catatan-list" id="catatanList"></ul>
    </div>

    @if($bolehMenulis)
        <form class="catatan-composer" id="catatanComposer">
            @csrf
            <p class="catatan-composer-error" id="catatanComposerError" hidden></p>
            <div class="catatan-composer-row">
                <p class="catatan-mode-hint" id="catatanModeHint" hidden>
                    <svg class="catatan-mode-hint-tail" viewBox="0 0 40 26" aria-hidden="true" focusable="false">
                        <path d="M12 0 L34 0 L34 10 C26 18 14 22 0 26 C8 18 12 12 12 10 Z"></path>
                    </svg>
                    <span>Klik &amp; Drag pada teks kalimat berita untuk menandai teks yang direvisi.</span>
                </p>
                <button type="button" class="catatan-pin-btn" id="catatanPinBtn" aria-pressed="false"
                        title="Tandai yang perlu direvisi: klik &amp; drag pada judul, isi, atau tanggal; klik foto/video untuk menandainya, klik ulang untuk membatalkan">
                    <i class="fa-solid fa-thumbtack" aria-hidden="true"></i>
                </button>
                <input type="text" class="catatan-input" id="catatanInput" placeholder="Ketik Pesan Anda..." maxlength="2000" autocomplete="off">
                <button type="submit" class="catatan-send-btn" id="catatanSendBtn">
                    <span>Kirim</span>
                    <i class="fa-solid fa-paper-plane" aria-hidden="true"></i>
                </button>
            </div>
        </form>
    @endif
</div>