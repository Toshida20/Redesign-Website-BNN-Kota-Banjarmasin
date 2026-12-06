<div class="admin-profile-dropdown-wrapper" id="adminProfileDropdownWrapper">
    <button type="button"
            class="admin-profile-badge admin-profile-trigger"
            id="adminProfileTrigger"
            aria-expanded="false"
            aria-haspopup="true">
        <div class="admin-profile-avatar">
            <img src="{{ asset($avatarIcon ?? 'images/assets/public/icon/icon-manager.png') }}"
                 alt="{{ $fallbackName ?? 'Petugas BNNK' }}"
                 class="admin-profile-img">
        </div>
        <div class="admin-profile-text">
            <span class="admin-greeting">Selamat datang kembali,</span>
            <span class="admin-username">{{ Auth::user()->name ?? ($fallbackName ?? 'Petugas BNNK') }}</span>
        </div>
        <i class="fa-solid fa-chevron-down admin-profile-caret" aria-hidden="true"></i>
    </button>

    <div class="admin-profile-dropdown-menu" id="adminProfileDropdownMenu" role="menu">
        <a href="{{ route('user.profile') }}" class="admin-profile-dropdown-item" role="menuitem">
            <i class="fa-regular fa-circle-user" aria-hidden="true"></i>
            <span>Informasi Profil</span>
        </a>
        <form action="{{ route('masuk.logout') }}" method="POST" class="admin-profile-dropdown-logout-form">
            @csrf
            <button type="submit" class="admin-profile-dropdown-item is-logout" role="menuitem">
                <i class="fa-solid fa-arrow-right-from-bracket" aria-hidden="true"></i>
                <span>Keluar</span>
            </button>
        </form>
    </div>
</div>

<script>
    (function() {
        const wrapper = document.getElementById('adminProfileDropdownWrapper');
        const trigger = document.getElementById('adminProfileTrigger');
        const menu = document.getElementById('adminProfileDropdownMenu');
        if (!wrapper || !trigger || !menu) return;

        function closeMenu() {
            menu.classList.remove('is-open');
            trigger.setAttribute('aria-expanded', 'false');
        }

        trigger.addEventListener('click', function(e) {
            e.stopPropagation();
            const isOpen = menu.classList.toggle('is-open');
            trigger.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
        });

        document.addEventListener('click', function(e) {
            if (!wrapper.contains(e.target)) {
                closeMenu();
            }
        });

        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                closeMenu();
            }
        });
    })();
</script>
