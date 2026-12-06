{{-- Satu pil builder menu. Grup membawa kotak anaknya sendiri, dan anaknya tidak bisa grup lagi,
     sama seperti yang boleh muncul di navbar beranda. --}}
<div class="menu-item" data-id="{{ $item->id }}" @if ($item->is_group) data-grup="1" @endif>
    <div
        class="menu-pill {{ $item->is_group ? 'menu-pill--grup' : '' }} {{ $item->tampil() ? '' : 'is-off' }}"
        draggable="true"
        @if (! $item->tampil())
            title="Kategorinya sedang dinonaktifkan penulis, jadi belum tampil di navbar."
        @endif
    >
        <i class="fa-solid fa-grip-vertical menu-pill-gagang" aria-hidden="true"></i>
        <span class="menu-pill-nama">{{ $item->labelText() }}</span>
        @if ($item->is_group)
            <i class="fa-solid fa-sitemap menu-pill-tanda" aria-hidden="true"></i>
        @endif
    </div>

    @if ($item->is_group)
        <div class="menu-drop-box menu-drop-box--anak" data-anak="{{ $item->id }}" data-kosong="Anak grup ini masih kosong — pil di dalam kotak ini masuk ke dropdown keduanya.">
            @foreach ($anak as $baris)
                @include('editor.menu.item', ['item' => $baris, 'anak' => []])
            @endforeach
        </div>
    @endif
</div>
