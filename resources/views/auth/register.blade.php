<x-guest-layout>
    <div class="auth-card">
        <div class="auth-header">
            <div class="auth-logo">
                <img src="{{ asset('image/logodispusip.png') }}" alt="Logo LaporDispusip">
            </div>
            <h1 class="auth-title">Daftar Akun Baru</h1>
            <p class="auth-subtitle">Buat akun untuk membuat laporan pengaduan</p>
        </div>

        <!-- Alert Info -->
        @if (session('info'))
            <div class="alert alert-info mb-4">
                <i class="fas fa-info-circle me-2"></i>{{ session('info') }}
            </div>
        @endif

        <form method="POST" action="{{ route('register') }}">
            @csrf

            <!-- NIK -->
            <div class="mb-3">
                <label for="nik" class="form-label">
                    <i class="fas fa-id-card me-2"></i>NIK
                </label>
                <input type="text" class="form-control @error('nik') is-invalid @enderror" id="nik" name="nik"
                    value="{{ old('nik') }}" placeholder="Masukkan 16 digit NIK" maxlength="16" required autofocus>
                <div class="form-text">
                    <i class="fas fa-info-circle me-1"></i>NIK akan digunakan untuk login
                </div>
                @error('nik')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <!-- Nama -->
            <div class="mb-3">
                <label for="name" class="form-label">
                    <i class="fas fa-user me-2"></i>Nama Lengkap
                </label>
                <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name"
                    value="{{ old('name') }}" placeholder="Nama sesuai KTP" required>
                @error('name')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <!-- Email -->
            <div class="mb-3">
                <label for="email" class="form-label">
                    <i class="fas fa-envelope me-2"></i>Email <span class="text-muted">(Opsional)</span>
                </label>
                <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email"
                    value="{{ old('email') }}" placeholder="contoh@email.com">
                <div class="form-text">
                    <i class="fas fa-info-circle me-1"></i>Email untuk notifikasi (bisa dikosongkan)
                </div>
                @error('email')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <!-- Password -->
            <div class="mb-3">
                <label for="password" class="form-label">
                    <i class="fas fa-lock me-2"></i>Password
                </label>
                <input type="password" class="form-control @error('password') is-invalid @enderror" id="password"
                    name="password" placeholder="Minimal 8 karakter" required>
                @error('password')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <!-- Confirm Password -->
            <div class="mb-4">
                <label for="password_confirmation" class="form-label">
                    <i class="fas fa-lock me-2"></i>Konfirmasi Password
                </label>
                <input type="password" class="form-control @error('password_confirmation') is-invalid @enderror"
                    id="password_confirmation" name="password_confirmation" placeholder="Ketik ulang password" required>
                @error('password_confirmation')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <!-- Submit Button -->
            <button type="submit" class="btn btn-primary w-100 mb-3">
                <i class="fas fa-user-check me-2"></i>Daftar Sekarang
            </button>

            <!-- Link -->
            <div class="text-center">
                <a href="{{ route('login') }}" class="text-link">
                    Sudah punya akun? <strong>Masuk di sini</strong>
                </a>
            </div>
        </form>
    </div>
</x-guest-layout>
