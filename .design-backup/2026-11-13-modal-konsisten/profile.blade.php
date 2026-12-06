<!DOCTYPE html>
<html lang="id" class="profile-html">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Kelola Profil - BNN Kota Banjarmasin</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">

    <script>
        if (sessionStorage.getItem('is_internal_nav') === 'true') {
            document.documentElement.classList.add('internal-nav');
        }
    </script>
</head>

<body class="profile-page-body">
    <div class="page-transition {{ $errors->any() ? '' : 'initial-cover' }}">
        <div class="transition-layer layer-1"></div>
        <div class="transition-layer layer-2"></div>
        <div class="transition-layer layer-3"></div>
    </div>

    <div class="profile-bg-wrapper">
        <img src="{{ asset('images/background/gedung-bnnk.jpeg') }}" alt="Gedung BNN Kota Banjarmasin" class="profile-bg-img">
        <div class="profile-bg-overlay"></div>
    </div>

    <div class="top-nav-bar">
        <a href="{{ url('/') }}" class="back-round-btn" id="profileBackBtn" title="Kembali ke Beranda">
            <i class="fa-solid fa-arrow-left"></i>
        </a>

        <div class="brand-header-right">
            <img 
                id="bnn-logo"
                src="{{ asset('images/assets/public/logo/logo-bnn-kota-new.avif') }}" 
                alt="Logo BNN"
                width="230px"
                height="auto"
                class="me-2 logo-transition"
            >
        </div>
    </div>

    <!-- Card Flip Area -->
    <div class="profile-center-container">
        <div class="flip-card-wrapper">
            <div class="flip-card-inner" id="cardFlipper">

                <!-- card depan : profile Form -->
                <div class="card-face card-front">
                    <h2 class="card-title">Kelola Profil Anda</h2>

                    <div class="profile-avatar-wrapper" id="profileAvatarWrapper">
                        <div class="avatar-container" id="avatarPickerBtn" title="Klik untuk opsi foto profil">
                            @if($user->avatar)
                                <img src="{{ asset($user->avatar) }}" alt="Foto Profil" class="avatar-img" id="currentAvatarImg" data-is-default="0" data-default-src="{{ $user->getDefaultAvatarUrl() }}">
                            @else
                                <img src="{{ $user->getDefaultAvatarUrl() }}" alt="Foto Profil" class="avatar-img" id="currentAvatarImg" data-is-default="1" data-default-src="{{ $user->getDefaultAvatarUrl() }}">
                            @endif
                            <div class="avatar-overlay" id="avatarOverlay">
                                <i class="fa-regular fa-image"></i>
                            </div>
                        </div>

                        <!-- Badge Icon Edit Profil (Pajangan Statis) -->
                        <div class="avatar-badge-btn" aria-hidden="true">
                            <img src="{{ asset('images/assets/public/icon/icon-edit-profil.png') }}" alt="" class="avatar-badge-icon">
                        </div>

                        <!-- Dropdown Menu Opsi Foto -->
                        <div class="avatar-dropdown-menu" id="avatarDropdownMenu">
                            <button type="button" class="avatar-dropdown-item" id="btnLihatFoto">
                                <span class="dropdown-item-icon"><i class="fa-regular fa-eye"></i></span>
                                <span class="dropdown-item-text">Lihat Foto</span>
                            </button>
                            <button type="button" class="avatar-dropdown-item" id="btnAmbilFoto">
                                <span class="dropdown-item-icon"><i class="fa-solid fa-camera"></i></span>
                                <span class="dropdown-item-text">Ambil Foto</span>
                            </button>
                            <button type="button" class="avatar-dropdown-item" id="btnUnggahFoto">
                                <span class="dropdown-item-icon"><i class="fa-solid fa-folder"></i></span>
                                <span class="dropdown-item-text">Unggah Foto</span>
                            </button>
                            <div class="avatar-dropdown-divider"></div>
                            <button type="button" class="avatar-dropdown-item" id="btnHapusFoto">
                                <span class="dropdown-item-icon"><i class="fa-regular fa-trash-can"></i></span>
                                <span class="dropdown-item-text">Hapus Foto</span>
                            </button>
                        </div>
                    </div>

                    <form id="profileForm" action="{{ route('user.profile.update') }}" method="POST" enctype="multipart/form-data">
                        @csrf

                        <input type="file" id="fileAvatarInput" name="avatar" accept="image/png, image/jpeg, image/jpg, image/webp" style="display: none;">
                        <input type="hidden" id="cameraAvatarData" name="avatar_data" value="">
                        <input type="hidden" id="deleteAvatarInput" name="delete_avatar" value="0">

                        <label class="field-label">Nama Pengguna</label>
                        <div class="input-wrap">
                            <span class="icon">
                                <i class="fa-solid fa-user"></i>
                            </span>
                            <input type="text" name="name" id="userNameInput" value="{{ old('name', $user->name) }}" placeholder="Nama Pengguna" required>
                        </div>

                        <label class="field-label">Email</label>
                        <div class="input-wrap input-disabled">
                            <span class="icon">
                                <i class="fa-solid fa-envelope"></i>
                            </span>
                            <input type="email" value="{{ $user->email }}" disabled readonly title="Email tidak dapat diubah">
                        </div>

                        <label class="field-label">Password</label>
                        <div class="password-row-group">
                            <div class="input-wrap input-disabled">
                                <span class="icon">
                                    <i class="fa-solid fa-lock"></i>
                                </span>
                                <input type="text" value="************" disabled readonly style="letter-spacing: 2px;">
                            </div>
                            <button type="button" class="btn-outline-ubah" id="btnFlipToReset">Ubah</button>
                        </div>

                        <div id="profileAlert"></div>

                        <button type="button" class="btn-masuk btn-profile-save" id="btnPromptSave">Simpan</button>
                    </form>
                </div>

                <!-- card sisi belakang : reset pass -->
                <div class="card-face card-back">
                    <div class="card-header-row">
                        <h2 class="card-title">Reset Password</h2>
                        <button type="button" class="btn-card-back" id="btnFlipBack" title="Kembali ke Kelola Profil">
                            <i class="fa-solid fa-arrow-left"></i>
                        </button>
                    </div>

                    <form id="passwordForm" action="{{ route('user.profile.password') }}" method="POST" autocomplete="off">
                        @csrf

                        <!-- 1. Password saat ini -->
                        <label class="field-label">Password saat ini</label>
                        <div class="input-wrap">
                            <span class="icon">
                                <i class="fa-solid fa-lock"></i>
                            </span>
                            <input type="password" name="current_password" id="current_password" placeholder="Masukkan password saat ini">
                            <button type="button" class="eye-btn" title="Tampilkan/Sembunyikan Sandi" tabindex="-1">
                                <i class="fa-solid fa-eye"></i>
                            </button>
                        </div>

                        <!-- 2. Password baru -->
                        <label class="field-label">Password baru</label>
                        <div class="input-wrap">
                            <span class="icon">
                                <i class="fa-solid fa-lock"></i>
                            </span>
                            <input type="password" name="password" id="new_password" placeholder="Minimal 8 karakter">
                            <button type="button" class="eye-btn" title="Tampilkan/Sembunyikan Sandi" tabindex="-1">
                                <i class="fa-solid fa-eye"></i>
                            </button>
                        </div>

                        <!-- 3. Konfirmasi password baru -->
                        <label class="field-label">Konfirmasi password baru</label>
                        <div class="input-wrap">
                            <span class="icon">
                                <i class="fa-solid fa-lock"></i>
                            </span>
                            <input type="password" name="password_confirmation" id="password_confirmation" placeholder="Ulangi password baru">
                            <button type="button" class="eye-btn" title="Tampilkan/Sembunyikan Sandi" tabindex="-1">
                                <i class="fa-solid fa-eye"></i>
                            </button>
                        </div>

                        <!-- Posisi Alert: Tepat di bawah kolom konfirmasi & di atas tombol Reset Password -->
                        <div id="passwordAlertContainer">
                            <div id="passwordAlert"></div>
                        </div>

                        <button type="submit" class="btn-masuk btn-reset-submit" id="btnSubmitReset">Reset Password</button>
                    </form>
                </div>

            </div>
        </div>
    </div>

    <!-- modal konfirmasi keluar dengan perubahan belum disimpan -->
    <div class="modal-custom-overlay" id="unsavedChangesModal">
        <div class="modal-custom-box" style="width: 400px; max-width: 92vw;">
            <div style="font-size: 44px; color: #ef4444; margin-bottom: 10px;">
                <i class="fa-solid fa-triangle-exclamation"></i>
            </div>
            <h3 class="modal-title" style="color: #1f2937; margin-bottom: 8px; font-size: 18px; font-weight: 700;">
                Apakah Anda yakin ingin keluar?
            </h3>
            <p class="modal-desc" style="color: #4b5563; font-size: 13.5px; line-height: 1.5; margin-bottom: 24px;">
                Perubahan yang belum disimpan akan hilang jika Anda keluar dari halaman ini. Apakah Anda ingin melanjutkan?
            </p>
            <div style="display: flex; gap: 12px; justify-content: center;">
                <button type="button" class="btn-modal-action btn-discard-changes" id="btnDiscardChanges" onclick="executeDiscardChanges()">Buang Perubahan</button>
                <button type="button" class="btn-modal-action btn-keep-editing" id="btnKeepEditing" onclick="closeUnsavedChangesModal()">Lanjutkan Mengedit</button>
            </div>
        </div>
    </div>

    <!-- modal konfirmasi simpan -->
    <div class="modal-custom-overlay" id="confirmSaveModal">
        <div class="modal-custom-box" style="width: 360px;">
            <div style="font-size: 44px; color: #f59e0b; margin-bottom: 10px;">
                <i class="fa-solid fa-triangle-exclamation"></i>
            </div>
            <h3 class="modal-title" style="color: #1f2937; margin-bottom: 6px;">Konfirmasi Simpan</h3>
            <p class="modal-desc" style="color: #4b5563; font-size: 13.5px; margin-bottom: 22px;">
                Apakah anda yakin ingin menyimpan perubahan data profil?
            </p>
            <div style="display: flex; gap: 12px; justify-content: center;">
                <button type="button" class="btn-modal-action btn-cancel-confirm" onclick="closeConfirmModal()">Tidak</button>
                <button type="button" class="btn-modal-action btn-ok-confirm" onclick="executeSaveProfile()">Ya</button>
            </div>
        </div>
    </div>

    <!-- modal pilih sumber foto -->
    <div class="modal-custom-overlay" id="photoSourceModal">
        <div class="modal-custom-box">
            <button type="button" class="modal-close-btn" onclick="closePhotoModal()">&times;</button>
            <h3 class="modal-title">Ubah Foto Profil</h3>
            <p class="modal-desc">Pilih sumber foto dari perangkat atau kamera langsung</p>

            <div class="source-options">
                <div class="source-card" onclick="chooseFromDevice()">
                    <i class="fa-solid fa-laptop"></i>
                    <span>This Device</span>
                </div>

                <div class="source-card" onclick="openCameraModal()">
                    <i class="fa-solid fa-camera"></i>
                    <span>Camera</span>
                </div>
            </div>
        </div>
    </div>

    <!-- modal lihat foto profil -->
    <div class="modal-custom-overlay" id="viewPhotoModal">
        <div class="modal-custom-box" style="width: 380px; max-width: 90vw; padding: 22px;">
            <button type="button" class="modal-close-btn" onclick="closeViewPhotoModal()">&times;</button>
            <h3 class="modal-title" style="margin-bottom: 4px;">Foto Profil</h3>
            <p class="modal-desc" style="margin-bottom: 16px;">Pratinjau foto profil Anda</p>

            <div class="view-photo-preview-box">
                <img id="fullPhotoPreview" src="{{ $user->getAvatarUrl() }}" alt="Foto Profil Penuh" class="view-photo-img">
            </div>

            <div style="margin-top: 18px; display: flex; justify-content: center;">
                <button type="button" class="btn-masuk" style="width: auto; padding: 8px 24px; font-size: 13.5px;" onclick="closeViewPhotoModal()">Tutup</button>
            </div>
        </div>
    </div>

    <!-- modal konfirmasi hapus foto -->
    <div class="modal-custom-overlay" id="confirmDeletePhotoModal">
        <div class="modal-custom-box" style="width: 360px;">
            <div style="font-size: 40px; color: #ef4444; margin-bottom: 10px;">
                <i class="fa-regular fa-trash-can"></i>
            </div>
            <h3 class="modal-title" style="color: #1f2937; margin-bottom: 6px;">Hapus Foto Profil</h3>
            <p class="modal-desc" style="color: #4b5563; font-size: 13.5px; margin-bottom: 22px;">
                Apakah Anda yakin ingin menghapus foto profil dan kembali menggunakan foto default?
            </p>
            <div style="display: flex; gap: 12px; justify-content: center;">
                <button type="button" class="btn-modal-action btn-cancel-confirm" onclick="closeConfirmDeleteModal()">Batal</button>
                <button type="button" class="btn-modal-action" style="background: #dc2626; color: #ffffff; border: none; font-weight: 600; cursor: pointer; padding: 8px 20px; border-radius: 8px;" onclick="executeDeletePhoto()">Ya, Hapus</button>
            </div>
        </div>
    </div>

    <!-- modal kamera -->
    <div class="modal-custom-overlay" id="cameraModal">
        <div class="modal-custom-box" style="width: 440px;">
            <button type="button" class="modal-close-btn" onclick="closeCameraModal()">&times;</button>
            <h3 class="modal-title">Ambil Foto Profil</h3>
            <p class="modal-desc">Posisikan wajah Anda di tengah bingkai</p>

            <div class="camera-view-box">
                <video id="cameraVideo" class="camera-video" autoplay playsinline></video>
                <canvas id="cameraCanvas" class="camera-canvas" style="display: none;"></canvas>
            </div>

            <div class="camera-actions">
                <button type="button" class="btn-camera btn-capture" id="btnCapturePhoto" onclick="capturePhoto()">
                    <i class="fa-solid fa-camera"></i> Ambil Foto
                </button>
                <button type="button" class="btn-camera btn-retake" id="btnRetakePhoto" onclick="retakePhoto()" style="display: none;">
                    <i class="fa-solid fa-rotate-left"></i> Ulangi
                </button>
                <button type="button" class="btn-camera btn-use-photo" id="btnUsePhoto" onclick="useCapturedPhoto()" style="display: none;">
                    <i class="fa-solid fa-check"></i> Gunakan Foto
                </button>
            </div>
        </div>
    </div>
</body>

</html>