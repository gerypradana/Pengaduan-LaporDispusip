<section>
    <header>
        <h5 class="mb-1">Ubah Password</h5>
        <p class="text-muted small mb-4">
            Pastikan akun Anda menggunakan password yang panjang dan acak agar tetap aman.
        </p>
    </header>

    <form method="post" action="{{ route('password.update') }}">
        @csrf
        @method('put')

        <!-- Current Password -->
        <div class="mb-3">
            <label for="update_password_current_password" class="form-label">
                <i class="fas fa-lock me-2"></i>Password Saat Ini <span class="text-danger">*</span>
            </label>
            <input type="password" 
                   class="form-control @error('current_password', 'updatePassword') is-invalid @enderror" 
                   id="update_password_current_password" 
                   name="current_password" 
                   autocomplete="current-password">
            @error('current_password', 'updatePassword')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <!-- New Password -->
        <div class="mb-3">
            <label for="update_password_password" class="form-label">
                <i class="fas fa-key me-2"></i>Password Baru <span class="text-danger">*</span>
            </label>
            <input type="password" 
                   class="form-control @error('password', 'updatePassword') is-invalid @enderror" 
                   id="update_password_password" 
                   name="password" 
                   autocomplete="new-password">
            @error('password', 'updatePassword')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <!-- Confirm Password -->
        <div class="mb-3">
            <label for="update_password_password_confirmation" class="form-label">
                <i class="fas fa-key me-2"></i>Konfirmasi Password Baru <span class="text-danger">*</span>
            </label>
            <input type="password" 
                   class="form-control @error('password_confirmation', 'updatePassword') is-invalid @enderror" 
                   id="update_password_password_confirmation" 
                   name="password_confirmation" 
                   autocomplete="new-password">
            @error('password_confirmation', 'updatePassword')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="d-flex align-items-center gap-3">
            <button type="submit" class="btn btn-primary">
                <i class="fas fa-save me-2"></i>Simpan Password
            </button>

            @if (session('status') === 'password-updated')
                <p class="text-success mb-0 small" id="password-message">
                    <i class="fas fa-check-circle me-1"></i>Password berhasil diubah
                </p>
            @endif
        </div>
    </form>
</section>

@if (session('status') === 'password-updated')
    @push('scripts')
    <script>
        setTimeout(() => {
            const msg = document.getElementById('password-message');
            if (msg) {
                msg.style.transition = 'opacity 0.5s';
                msg.style.opacity = '0';
                setTimeout(() => msg.remove(), 500);
            }
        }, 3000);
    </script>
    @endpush
@endif