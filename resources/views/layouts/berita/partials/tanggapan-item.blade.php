<li class="tanggapan-item">
    <img src="{{ $comment->user?->getAvatarUrl() ?? asset('images/assets/public/logo/photo-profile-default-user.avif') }}"
         alt="Foto {{ $comment->user?->name ?? 'Pengguna' }}"
         class="tanggapan-avatar">
    <div class="tanggapan-content">
        <div class="tanggapan-head">
            <span class="tanggapan-author">{{ $comment->user?->name ?? 'Pengguna' }}</span>
            <span class="tanggapan-date">{{ \App\Http\Controllers\BeritaController::formatTanggal($comment->created_at) }}</span>
            @if(!$comment->is_approved)
                <span class="tanggapan-pending-badge">
                    <i class="fa-solid fa-clock"></i> Menunggu persetujuan admin
                </span>
            @endif
        </div>
        <p class="tanggapan-body">{{ $comment->body }}</p>
    </div>
</li>
