<x-guest-layout>
    <div class="auth-card">
        <div class="auth-header">
            <div class="auth-logo">
                <img src="{{ asset('image/logodispusip.png') }}" alt="Logo LaporDispusip">
            </div>
            <h1 class="auth-title">Selamat Datang</h1>
            <p class="auth-subtitle">Masuk ke Sistem Pengaduan Masyarakat</p>
        </div>

        <!-- Alert Info (dari pending report) -->
        @if (session('info'))
            <div class="alert alert-info mb-4">
                <i class="fas fa-info-circle me-2"></i>{{ session('info') }}
            </div>
        @endif

        <!-- Alert Session Status -->
        @if (session('status'))
            <div class="alert alert-success mb-4">
                <i class="fas fa-check-circle me-2"></i>{{ session('status') }}
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger mb-4">
                <i class="fas fa-exclamation-circle me-2"></i>{{ session('error') }}
            </div>
        @endif

        @if (session('success'))
            <div class="alert alert-success mb-4">
                <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
            </div>
        @endif

        <form method="POST" action="{{ route('login') }}">
            @csrf

            <!-- NIK -->
            <div class="mb-3">
                <label for="nik" class="form-label">
                    <i class="fas fa-id-card me-2"></i>NIK
                </label>
                <input type="text" class="form-control @error('nik') is-invalid @enderror" id="nik" name="nik"
                    value="{{ old('nik') }}" placeholder="Masukkan 16 digit NIK" maxlength="16" required autofocus>
                @error('nik')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <!-- Password -->
            <div class="mb-3">
                <label for="password" class="form-label">
                    <i class="fas fa-lock me-2"></i>Password
                </label>
                <input type="password" class="form-control @error('password') is-invalid @enderror" id="password"
                    name="password" placeholder="Masukkan password" required>
                @error('password')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <!-- Remember Me -->
            <div class="mb-4 form-check">
                <input type="checkbox" class="form-check-input" id="remember" name="remember">
                <label class="form-check-label" for="remember" style="font-size: 14px; color: #666;">
                    Ingat saya
                </label>
            </div>

            <!-- Submit Button -->
            <button type="submit" class="btn btn-primary w-100 mb-3">
                <i class="fas fa-sign-in-alt me-2"></i>Masuk
            </button>

            <!-- Links -->
            <div class="text-center">
                <a href="{{ route('register') }}" class="text-link">
                    Belum punya akun? <strong>Daftar di sini</strong>
                </a>
            </div>
        </form>
    </div>
</x-guest-layout>