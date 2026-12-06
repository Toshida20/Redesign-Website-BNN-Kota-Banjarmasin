@extends('layouts.master')

@section('title', 'Kepala-kepala - BNN Kota Banjarmasin')

@section('content')
<div class="container mt-5 mb-5" style="padding-top: 40px;">

    @include('layouts.main.navigation-bar.main-media-social')
    <div class="content-sejarah mt-4 text-center">
        <h2 class="fw-bold mb-4" style="color: #444;">Kepala BNNK dari Masa Ke Masa</h2>
    </div>
</div>

<div class="timeline-container" id="timeline-container">
    <div class="timeline-line-bg"></div>
    <div class="timeline-line-fill" id="timeline-line-fill"></div>

    @php
        $hasAnyLeaderInDb = \App\Models\BnnLeader::exists();
        $dbLeaders = \App\Models\BnnLeader::whereNotNull('nama_lengkap')
            ->where('nama_lengkap', '!=', '')
            ->orderBy('sort_order')
            ->get();
        if ($dbLeaders->isNotEmpty()) {
            $bulanIndo = [
                1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
                5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
                9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember',
            ];
            $kepalaList = $dbLeaders->map(function ($l) use ($bulanIndo) {
                $tglFormatted = null;
                if ($l->tanggal_lahir) {
                    $dt = \Illuminate\Support\Carbon::parse($l->tanggal_lahir);
                    $tglFormatted = $dt->day . ' ' . ($bulanIndo[$dt->month] ?? $dt->format('F')) . ' ' . $dt->year;
                }
                return [
                    'nama'                 => $l->nama_lengkap,
                    'foto'                 => $l->foto ?: 'team-member-default.jpg',
                    'tempat-tanggal-lahir' => ($l->tempat_lahir && $tglFormatted) ? ($l->tempat_lahir . ', ' . $tglFormatted) : ($l->tempat_lahir ?: ($tglFormatted ?: '-')),
                    'agama'                => $l->agama ?: 'Islam',
                    'pendidikan'           => $l->pendidikan_terakhir ?: '-',
                    'mulai-menjabat'       => $l->mulai_menjabat ?: ($l->periode ?: '-'),
                ];
            })->toArray();
        } elseif ($hasAnyLeaderInDb) {
            $kepalaList = [];
        } else {
            $kepalaList = [
                [
                    'nama'                 => 'Komisaris Besar Polisi Wuryantono, S.I.K.,MH',
                    'foto'                 => 'team-member-default.jpg',
                    'tempat-tanggal-lahir' => 'Madiun, 3 September 1977',
                    'agama'                => 'Islam',
                    'pendidikan'           => 'S2 Mangister Hukum',
                    'mulai-menjabat'       => '15 November 2023 s.d Sekarang',
                ],
                [
                    'nama'                 => 'Komisaris Besar Polisi Wuryantono, S.I.K.,MH',
                    'foto'                 => 'team-member-default.jpg',
                    'tempat-tanggal-lahir' => 'Madiun, 3 September 1977',
                    'agama'                => 'Islam',
                    'pendidikan'           => 'S2 Mangister Hukum',
                    'mulai-menjabat'       => '15 November 2023 s.d Sekarang',
                ],
            ];
        }
    @endphp

    @php
        $totalKepala = count($kepalaList);
    @endphp

    @foreach($kepalaList as $index => $kepala)
    @php
        $fotoUrl = (str_starts_with($kepala['foto'], 'images/') || str_starts_with($kepala['foto'], 'storage/'))
            ? asset($kepala['foto'])
            : asset('images/' . $kepala['foto']);
        
        // Pola zig-zag: jika kepala sebelumnya di kanan, maka kepala terbaru di kiri; 
        // jika sebelumnya di kiri, maka yang terbarunya lagi di kanan.
        $posisi = (($totalKepala - 1 - $index) % 2 === 0) ? 'right' : 'left';
    @endphp
    <div class="timeline-item {{ $posisi }}">
        <div class="timeline-checkpoint">
            <div class="checkpoint-border-fill"></div>
        </div>
        <div class="timeline-half">
            <button class="timeline-card card-profile"
            
                data-bs-toggle="modal"
                data-bs-target="#modalKepala"
                data-nama="{{ $kepala['nama'] }}"
                data-foto="{{ $fotoUrl }}"
                data-tempat-tanggal-lahir="{{ $kepala['tempat-tanggal-lahir'] }}"
                data-agama="{{ $kepala['agama'] }}"
                data-pendidikan="{{ $kepala['pendidikan'] }}"
                data-mulai-menjabat="{{ $kepala['mulai-menjabat'] }}">

                <div class="timeline-arrow"></div>
                <div class="timeline-card-inner">
                    <img src="{{ $fotoUrl }}" alt="Kepala">
                    <div class="overlay-gradient"></div>
                    <h3>{{ $kepala['nama'] }}</h3>
                </div>
            </button>
        </div>
    </div>
    @endforeach
</div>

<!-- Modal Detail Biografi -->
<div class="modal fade" id="modalKepala" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-kepala-dialog">
        <div class="admin-modal-card admin-modal-card-lg">
            <div class="admin-modal-header">
                <h3 class="admin-modal-title">
                    <i class="fa-solid fa-id-card me-2 text-primary"></i> Detail Biografi
                </h3>
                <button type="button" class="admin-modal-close-btn modal-kepala-close" data-bs-dismiss="modal" aria-label="Tutup">&times;</button>
            </div>
            <div class="admin-modal-body">
                <div class="modal-kepala-row">
                    <div class="modal-kepala-foto-wrapper">
                        <img id="modal-foto" src="" alt="Foto Kepala" class="modal-kepala-foto">
                    </div>
                    <div class="modal-kepala-info">
                        <table class="modal-kepala-table">
                            <tr>
                                <td class="modal-kepala-label">Nama Lengkap</td>
                                <td class="modal-kepala-colon">:</td>
                                <td id="modal-nama" class="modal-kepala-value"></td>
                            </tr>
                            <tr>
                                <td class="modal-kepala-label">Tempat dan Tanggal Lahir</td>
                                <td class="modal-kepala-colon">:</td>
                                <td id="modal-tempat-tanggal-lahir" class="modal-kepala-value"></td>
                            </tr>
                            <tr>
                                <td class="modal-kepala-label">Agama</td>
                                <td class="modal-kepala-colon">:</td>
                                <td id="modal-agama" class="modal-kepala-value"></td>
                            </tr>
                            <tr>
                                <td class="modal-kepala-label">Pendidikan</td>
                                <td class="modal-kepala-colon">:</td>
                                <td id="modal-pendidikan" class="modal-kepala-value"></td>
                            </tr>
                            <tr>
                                <td class="modal-kepala-label">Mulai Menjabat</td>
                                <td class="modal-kepala-colon">:</td>
                                <td id="modal-mulai-menjabat" class="modal-kepala-value"></td>
                            </tr>
                        </table>
                    </div>
                </div>
            </div>
            <div class="admin-modal-footer">
                <button type="button" class="admin-modal-btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

@endsection
