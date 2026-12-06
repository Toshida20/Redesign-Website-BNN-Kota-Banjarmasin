@extends('layouts.master')

@section('title', 'Laporan LHKPN BNN Kota Banjarmasin')

@section('content')
<div class="container mt-5 mb-5" style="padding-top: 110px;">

    @php
        $gambarLaporan = $report->thumbnail
            ? asset(ltrim($report->thumbnail, '/'))
            : asset('images/bnn-featured-thumbnail.jpg');
    @endphp

    <div class="text-center mt-5 mb-4">
        <div class="article-tags">
            @foreach($report->categories as $kategori)
                <span class="article-tag">{{ $kategori->name }}</span>
            @endforeach
        </div>

        <h2 class="article-title px-md-4">{{ $report->title }}</h2>
        <div class="article-meta">
            <span class="meta-author">Oleh {{ $penulis }}</span>
            <span class="meta-separator">|</span>
            <span class="meta-date">{{ $tanggal }}</span>
        </div>
    </div>

    <div class="row">
        <!-- Main Content: Article and Table -->
        <div class="col-lg-8 mb-4 text-center">

            <img src="{{ $gambarLaporan }}" alt="{{ \App\Support\AltText::dari($report->title) }}" class="article-main-img mb-3">

            <div class="article-share mb-5">
                <div class="hashtags mb-2">#BNN #StopNarkoba #CegahNarkoba</div>
                <div class="media-social">
                    <a href="https://www.facebook.com/" target="_blank" rel="noopener noreferrer" aria-label="Facebook">
                        <i class="fa-brands fa-facebook-f"></i>
                    </a>
                    <a href="https://www.twitter.com/" target="_blank" rel="noopener noreferrer" aria-label="Twitter" class="twitter">
                        <i class="fa-brands fa-twitter"></i>
                    </a>
                    <a href="https://www.whatsapp.com/" target="_blank" rel="noopener noreferrer" aria-label="Whatsapp" class="whatsapp">
                        <i class="fa-brands fa-whatsapp"></i>
                    </a>
                    <a href="https://www.telegram.com/" target="_blank" rel="noopener noreferrer" aria-label="Telegram" class="telegram">
                        <i class="fa-brands fa-telegram"></i>
                    </a>
                </div>
            </div>

            @foreach($tables as $table)
            <div class="text-start table-header-title d-flex">
                <div class="me-2">{{ $table->table_number }}.</div>
                <div>{{ $table->title }}</div>
            </div>

            <div class="table-responsive text-start mb-4">
                <table class="custom-report-table">
                    <thead>
                        <tr>
                            <th class="text-center" style="width: 40px;">NO</th>
                            <th class="text-center" style="width: 60%;">NAMA DOKUMEN</th>
                            <th class="text-center" style="width: 100px;">FILE</th>
                            <th class="text-center">KETERANGAN</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($table->documents as $index => $document)
                            <tr>
                                <td class="text-center fw-medium">{{ $index + 1 }}.</td>
                                <td>{{ $document->nama_dokumen }}</td>
                                <td class="text-center">
                                    @if($document->file_pdf)
                                        <a href="{{ asset(ltrim($document->file_pdf, '/')) }}" class="text-primary text-decoration-none">Unduh di sini</a>
                                    @endif
                                </td>
                                <td>{{ $document->keterangan }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @endforeach

        </div>

        @include('layouts.ppid.lhkpn.sidebar-laporan')
    </div>
</div>
@endsection
