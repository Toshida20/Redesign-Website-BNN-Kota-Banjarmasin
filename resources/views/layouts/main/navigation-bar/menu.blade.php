{{-- Satu menu navbar beranda. Tanpa item di navbar_items menunya jadi tautan polos; begitu editor
     menaruh isi lewat Pengaturan Menu, ia tumbuh jadi dropdown bertingkat. --}}
@php
    $teraktif = collect($menu['aktif'])->contains(fn (string $pola) => request()->is($pola));
    $tujuan = $menu['url'] === null ? '#' : url($menu['url']);
@endphp

@if ($isi === [])
    <a href="{{ $tujuan }}" class="menu-nav-2 {{ $teraktif ? 'active' : '' }}">
        <span>{{ $menu['label'] }}</span>
    </a>
@else
    <div class="nav-item-dropdown">
        <a href="{{ $tujuan }}" class="menu-nav-2 {{ $teraktif ? 'active' : '' }}">
            <span>{{ $menu['label'] }}</span>
        </a>
        <div class="dropdown-content">
            @foreach ($isi as $cabang)
                @php $item = $cabang['item']; @endphp

                @if ($cabang['anak'] === [])
                    <a href="{{ $item->href() }}">{{ $item->labelText() }}</a>
                @else
                    <div class="nav-item-dropdown-2">
                        <a href="{{ $item->href() }}">
                            <span>{{ $item->labelText() }}</span>
                            <img id="icon-dropdown" src="{{ asset('images/assets/public/button/right-arrow-white.png') }}" width="10" height="10">
                        </a>
                        <div class="dropdown-content-2">
                            @foreach ($cabang['anak'] as $anak)
                                <a href="{{ $anak->href() }}">{{ $anak->labelText() }}</a>
                            @endforeach
                        </div>
                    </div>
                @endif
            @endforeach
        </div>
    </div>
@endif
