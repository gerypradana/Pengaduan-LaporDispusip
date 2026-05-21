<section>
    <header>
        <h5 class="mb-1">Informasi Profil</h5>
        <p class="text-muted small mb-4">
            Perbarui informasi profil dan alamat email akun Anda.
        </p>
    </header>

    <form id="send-verification" method="post" action="{{ route('verification.send') }}">
        @csrf
    </form>

    <form method="post" action="{{ route('profile.update') }}">
        @csrf
        @method('patch')

        <!-- NIK (Read Only) -->
        <div class="mb-3">
            <label for="nik" class="form-label">
                <i class="fas fa-id-card me-2"></i>NIK
            </label>
            <input type="text" 
                   class="form-control" 
                   id="nik" 
                   value="{{ auth()->user()->nik }}" 
                   disabled>
            <small class="text-muted">NIK tidak dapat diubah</small>
        </div>

        <!-- Name -->
        <div class="mb-3">
            <label for="name" class="form-label">
                <i class="fas fa-user me-2"></i>Nama Lengkap <span class="text-danger">*</span>
            </label>
            <input type="text" 
                   class="form-control @error('name') is-invalid @enderror" 
                   id="name" 
                   name="name" 
                   value="{{ old('name', $user->name) }}" 
                   required>
            @error('name')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <!-- Email -->
        <div class="mb-3">
            <label for="email" class="form-label">
                <i class="fas fa-envelope me-2"></i>Email <span class="text-muted">(Opsional)</span>
            </label>
            <input type="email" 
                   class="form-control @error('email') is-invalid @enderror" 
                   id="email" 
                   name="email" 
                   value="{{ old('email', $user->email) }}">
            @error('email')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror

            @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
                <div class="mt-2">
                    <p class="text-sm text-muted">
                        Email Anda belum terverifikasi.
                        <button form="send-verification" class="btn btn-link p-0 text-decoration-none">
                            Klik di sini untuk mengirim ulang email verifikasi.
                        </button>
                    </p>

                    @if (session('status') === 'verification-link-sent')
                        <p class="mt-2 text-success small">
                            Link verifikasi baru telah dikirim ke alamat email Anda.
                        </p>
                    @endif
                </div>
            @endif
        </div>

        <div class="d-flex align-items-center gap-3">
            <button type="submit" class="btn btn-primary">
                <i class="fas fa-save me-2"></i>Simpan Perubahan
            </button>

            @if (session('status') === 'profile-updated')
                <p class="text-success mb-0 small" id="save-message">
                    <i class="fas fa-check-circle me-1"></i>Tersimpan
                </p>
            @endif
        </div>
    </form>
</section>

@if (session('status') === 'profile-updated')
    @push('scripts')
    <script>
        setTimeout(() => {
            const msg = document.getElementById('save-message');
            if (msg) {
                msg.style.transition = 'opacity 0.5s';
                msg.style.opacity = '0';
                setTimeout(() => msg.remove(), 500);
            }
        }, 3000);
    </script>
    @endpush
@endif