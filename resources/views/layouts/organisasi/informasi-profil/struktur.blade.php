@extends('layouts.master')

@section('title', 'Tugas dan Fungsi BNN Kota Banjarmasin')

@section('content')
@php
    $orgMembers = \App\Models\OrganizationMember::where('kategori', 'struktur')->get()->keyBy('kode');
    $mKepala = $orgMembers['kepala'] ?? null;
    $mKasubbag = $orgMembers['kasubbag-umum'] ?? null;
    $mP2M = $orgMembers['katim-p2m'] ?? null;
    $mPemberantasan = $orgMembers['katim-pemberantasan'] ?? null;
    $mRehabilitasi = $orgMembers['katim-rehabilitasi'] ?? null;
@endphp
<div class="container mt-5 mb-5" style="padding-top: 50px;">
    
    @include('layouts.main.navigation-bar.main-media-social')
    
    <div class="content-sejarah mt-4 text-center">
        <h2 class="fw-bold mb-4" style="color: #444;">Struktur Organisasi</h2>
        <h3 class="fw-bold mb-4" style="color: #444;">Badan Narkotika Nasional Kota Banjarmasin Tahun 2025-2026</h3>
    </div>
</div>

    <div class="background-struktur" id="kegiatanSection">
        <img src="{{ asset('images/background/gedung-bnnk.jpeg') }}" id="bgImage"></img>
        <div class="layer-background-struktur"></div>
        
        <div class="bnn-org-chart" style="position: relative; width: 100%; max-width: 1100px; height: 1000px; margin: 0 auto; padding-top: 40px;">
            <!-- CENTER VERTICAL LINE -->
            <div class="oc-line oc-line-v" style="left: 50%; top: 180px; height: 550px;"></div>

            <!-- KEPALA -->
            <div style="position: absolute; left: 50%; top: 70px; transform: translateX(-50%);">
                <div class="oc-person-card">
                    <div class="oc-person-photo">
                        <img src="{{ asset($mKepala->foto ?? 'images/team-member-default.jpg') }}" alt="Kepala">
                    </div>
                    <div class="oc-person-info">
                        <div class="oc-person-title">{{ $mKepala->jabatan ?? 'KEPALA' }}</div>
                        <div class="oc-person-desc">
                            @if(!empty($mKepala->pangkat))
                                <p>{{ $mKepala->pangkat }}</p>
                            @endif
                            <p>{{ $mKepala->nama ?? 'KOMISARIS BESAR POLISI WURYANTONO, S.I.K.,MH' }}</p>
                            @if(!empty($mKepala->nip_nrp))
                                <p>{{ $mKepala->formatted_nip_nrp ?? $mKepala->nip_nrp }}</p>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <!-- BRANCH TO KASUBBAG -->
            <div class="oc-line oc-line-h" style="left: 550px; top: 325px; width: 210px;"></div>
            <div class="oc-arrow-right" style="left: 758px; top: 325px;"></div>

            <!-- KASUBBAG NODE -->
            <div style="position: absolute; left: 85%; top: 270px; width: 350px; transform: translateX(-50%); display: flex; flex-direction: column; align-items: center;">
                <div class="oc-person-card">
                    <div class="oc-person-photo">
                        <img src="{{ asset($mKasubbag->foto ?? 'images/team-member-default.jpg') }}" alt="Kasubbag Umum">
                    </div>
                    <div class="oc-person-info">
                        <div class="oc-person-title">{{ $mKasubbag->jabatan ?? 'KASUBBAG UMUM' }}</div>
                        <div class="oc-person-desc">
                            @if(!empty($mKasubbag->pangkat))
                                <p>{{ $mKasubbag->pangkat }}</p>
                            @endif
                            <p>{{ $mKasubbag->nama ?? 'AHMAD TIJANI A.MD.KOM' }}</p>
                            @if(!empty($mKasubbag->nip_nrp))
                                <p>{{ $mKasubbag->formatted_nip_nrp ?? $mKasubbag->nip_nrp }}</p>
                            @endif
                        </div>
                    </div>
                </div>

                <div class="oc-simple-card" style="margin-top: 50px; width: 340px;">PELAKSANA</div>
                
                <div class="oc-fungsional-card" style="margin-top: 50px; width: 340px; height: auto;">
                    <div class="oc-fungsional-title">FUNGSIONAL</div>
                    <div class="oc-fungsional-desc">
                        <p>1. PERENCANA AHLI PERTAMA</p>
                        <p>2. ARSIPARIS TERAMPIL</p>
                    </div>
                </div>

                <!-- SIDE LINE FOR KASUBBAG -->
                <div class="oc-line oc-line-h" style="left: 340px; top: 55px; width: 30px;"></div>
                <div class="oc-line oc-line-v" style="left: 370px; top: 55px; height: 250px;"></div>
                <div class="oc-line oc-line-h" style="left: 340px; top: 184px; width: 30px;"></div>
                <div class="oc-line oc-line-h" style="left: 340px; top: 305px; width: 30px;"></div>
            </div>


            <!-- MAIN HORIZONTAL FOR KATIMS -->
            <div class="oc-line oc-line-h" style="left: 15%; top: 690px; width: 70%;"></div>

            <!-- LEFT KATIM (P2M) -->
            <div style="position: absolute; left: 15%; top: 730px; transform: translateX(-50%); width: 350px; display: flex; flex-direction: column; align-items: center;">
                <!-- Small vertical line down -->
                <div class="oc-line oc-line-v" style="left: 50%; top: -41px; height: 65px;"></div>
                <div class="oc-arrow-down" style="left: 50%; top: 23px;"></div>
                
                <div class="oc-person-card" style="margin-top: 30px;">
                    <div class="oc-person-photo">
                        <img src="{{ asset($mP2M->foto ?? 'images/team-member-default.jpg') }}" alt="Katim P2M">
                    </div>
                    <div class="oc-person-info">
                        <div class="oc-person-title">{{ $mP2M->jabatan ?? 'KATIM P2M' }}</div>
                        <div class="oc-person-desc">
                            @if(!empty($mP2M->pangkat))
                                <p>{{ $mP2M->pangkat }}</p>
                            @endif
                            <p>{{ $mP2M->nama ?? 'FARIDA APRIANA, SKM.' }}</p>
                            @if(!empty($mP2M->nip_nrp))
                                <p>{{ $mP2M->formatted_nip_nrp ?? $mP2M->nip_nrp }}</p>
                            @endif
                        </div>
                    </div>
                </div>
                
                <div class="oc-simple-card" style="margin-top: 50px; width: 340px">PELAKSANA</div>
                
                <div class="oc-fungsional-card" style="margin-top: 50px; width: 340px; height: auto;">
                    <div class="oc-fungsional-title">FUNGSIONAL</div>
                    <div class="oc-fungsional-desc">
                        <p>1. PENYULUH NARKOBA AHLI MUDA</p>
                        <p>2. PENYULUH NARKOBA AHLI PERTAMA</p>
                        <p>3. PENGGERAK SWADAYA MASYARAKAT</p>
                    </div>
                </div>

                <!-- SIDE LINE LEFT -->
                <div class="oc-line oc-line-h" style="left: -20px; top: 90px; width: 150px;"></div>
                <div class="oc-line oc-line-v" style="left: -20px; top: 90px; height: 250px;"></div>
                <div class="oc-line oc-line-h" style="left: -20px; top: 214px; width: 150px;"></div>
                <div class="oc-line oc-line-h" style="left: -20px; top: 339px; width: 150px;"></div>
            </div>

            <!-- CENTER KATIM (PEMBERANTASAN) -->
            <div style="position: absolute; left: 50%; top: 730px; transform: translateX(-50%); width: 350px; display: flex; flex-direction: column; align-items: center;">
                <!-- Small vertical line down -->
                <div class="oc-line oc-line-v" style="left: 50%; top: 0; height: 25px;"></div>
                <div class="oc-arrow-down" style="left: 50%; top: 23px;"></div>

                <div class="oc-person-card" style="margin-top: 30px;">
                    <div class="oc-person-photo">
                        <img src="{{ asset($mPemberantasan->foto ?? 'images/team-member-default.jpg') }}" alt="Katim Pemberantasan">
                    </div>
                    <div class="oc-person-info">
                        <div class="oc-person-title">{{ $mPemberantasan->jabatan ?? 'KATIM PEMBERANTASAN' }}</div>
                        <div class="oc-person-desc">
                            @if(!empty($mPemberantasan->pangkat))
                                <p>{{ $mPemberantasan->pangkat }}</p>
                            @endif
                            <p>{{ $mPemberantasan->nama ?? 'HERU COKRO GATI S.' }}</p>
                            @if(!empty($mPemberantasan->nip_nrp))
                                <p>{{ $mPemberantasan->formatted_nip_nrp ?? $mPemberantasan->nip_nrp }}</p>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- Vertical line to Pelaksana -->
                <div class="oc-line oc-line-v" style="left: 50%; top: 140px; height: 55px;"></div>
                <div class="oc-simple-card" style="margin-top: 50px; width: 340px">PELAKSANA</div>
            </div>

            <!-- RIGHT KATIM (REHABILITAS) -->
            <div style="position: absolute; left: 85%; top: 730px; transform: translateX(-50%); width: 350px; display: flex; flex-direction: column; align-items: center;">
                <!-- Small vertical line down -->
                <div class="oc-line oc-line-v" style="left: 50%; top: -41px; height: 65px;"></div>
                <div class="oc-arrow-down" style="left: 50%; top: 23px;"></div>

                <div class="oc-person-card" style="margin-top: 30px;">
                    <div class="oc-person-photo">
                        <img src="{{ asset($mRehabilitasi->foto ?? 'images/team-member-default.jpg') }}" alt="Katim Rehabilitas">
                    </div>
                    <div class="oc-person-info">
                        <div class="oc-person-title">{{ $mRehabilitasi->jabatan ?? 'KATIM REHABILITAS' }}</div>
                        <div class="oc-person-desc">
                            @if(!empty($mRehabilitasi->pangkat))
                                <p>{{ $mRehabilitasi->pangkat }}</p>
                            @endif
                            <p>{{ $mRehabilitasi->nama ?? 'EKA FITRIANA Y.S.R., S.E.' }}</p>
                            @if(!empty($mRehabilitasi->nip_nrp))
                                <p>{{ $mRehabilitasi->formatted_nip_nrp ?? $mRehabilitasi->nip_nrp }}</p>
                            @endif
                        </div>
                    </div>
                </div>

                <div class="oc-simple-card" style="margin-top: 50px; width: 340px">PELAKSANA</div>
                
                <div class="oc-fungsional-card" style="margin-top: 50px; width: 340px; height: auto;">
                    <div class="oc-fungsional-title">FUNGSIONAL</div>
                    <div class="oc-fungsional-desc">
                        <p>1. KONSELOR ADIKSI AHLI MUDA</p>
                        <p>2. KONSELOR ADIKSI AHLI PERTAMA</p>
                        <p>3. DOKTER</p>
                        <p>4. PSIKOLOG</p>
                    </div>
                </div>

                <!-- SIDE LINE RIGHT -->
                <div class="oc-line oc-line-h" style="left: 340px; top: 100px; width: 30px;"></div>
                <div class="oc-line oc-line-v" style="left: 370px; top: 99px; height: 253px;"></div>
                <div class="oc-line oc-line-h" style="left: 340px; top: 214px; width: 30px;"></div>
                <div class="oc-line oc-line-h" style="left: 340px; top: 350px; width: 30px;"></div>
            </div>

        </div>
    </div>

@endsection
