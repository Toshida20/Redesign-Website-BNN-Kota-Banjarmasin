<form method="POST" autocomplete="off" action="{{ route('password.update') }}" id="resetPasswordForm">
    @csrf

    <label class="field-label">Kata Sandi Baru</label>
    <div class="input-wrap {{ $errors->has('password') ? 'input-error' : '' }}">
        <span class="icon">
            <i class="fa-solid fa-lock"></i>
        </span>
        <input type="password" id="new_password" name="password" autocomplete="new-password" placeholder="Minimal 8 karakter" autofocus required>
        <button type="button" class="eye-btn">
            <i class="fa-solid fa-eye"></i>
        </button>
    </div>

    <label class="field-label" style="margin-top: 10px;">Konfirmasi Kata Sandi Baru</label>
    <div class="input-wrap {{ $errors->has('password_confirmation') ? 'input-error' : '' }}">
        <span class="icon">
            <i class="fa-solid fa-lock"></i>
        </span>
        <input type="password" id="password_confirmation" name="password_confirmation" autocomplete="new-password" placeholder="Ulangi kata sandi baru" required>
        <button type="button" class="eye-btn">
            <i class="fa-solid fa-eye"></i>
        </button>
    </div>

    <div id="alert-container">
        @if (session('status'))
            <div class="alert-success alert-visible" id="success-alert">
                <i class="fa-solid fa-circle-check"></i>
                <span>{{ session('status') }}</span>
            </div>
        @endif
        @if ($errors->any())
            <div class="alert-error alert-visible" id="server-alert">
                <i class="fa-solid fa-circle-exclamation"></i>
                <span>{{ $errors->first() }}</span>
            </div>
        @endif
    </div>

    <button type="submit" class="btn-masuk" style="margin-top: 18px; padding: 8px 22px; width: auto; font-size: 13px; white-space: nowrap;">Reset Password</button>

    <div class="register-link" style="margin-top: 18px;">
        <a href="{{ route('login') }}">Batal dan Kembali ke Login</a>
    </div>
</form>