<x-app-layout>
    <x-slot name="header">Pengaturan Profil</x-slot>
    <x-slot name="subtitle">Kelola informasi akun Anda</x-slot>

    <x-slot name="sidebar">
        @if(auth()->user()->isAdmin())
            <li>
                <a href="{{ route('superadmin.dashboard') }}">
                    <i class="fas fa-home"></i>
                    <span>Dashboard</span>
                </a>
            </li>
            <li>
                <a href="{{ route('superadmin.users') }}">
                    <i class="fas fa-users"></i>
                    <span>Kelola User</span>
                </a>
            </li>
            <li>
                <a href="{{ route('superadmin.reports') }}">
                    <i class="fas fa-folder-open"></i>
                    <span>Kelola Laporan</span>
                </a>
            </li>
            <li>
                <a href="{{ route('profile.edit') }}" class="active">
                    <i class="fas fa-user-cog"></i>
                    <span>Pengaturan Profil</span>
                </a>
            </li>
        @elseif(auth()->user()->isPetugas())
            <li>
                <a href="{{ route('admin.dashboard') }}">
                    <i class="fas fa-home"></i>
                    <span>Dashboard</span>
                </a>
            </li>
            <li>
                <a href="{{ route('admin.reports.index') }}">
                    <i class="fas fa-folder-open"></i>
                    <span>Semua Laporan</span>
                </a>
            </li>
            <li>
                <a href="{{ route('profile.edit') }}" class="active">
                    <i class="fas fa-user-cog"></i>
                    <span>Pengaturan Profil</span>
                </a>
            </li>
        @else
            <li>
                <a href="{{ route('user.dashboard') }}">
                    <i class="fas fa-home"></i>
                    <span>Dashboard</span>
                </a>
            </li>
            <li>
                <a href="{{ route('user.reports.create') }}">
                    <i class="fas fa-plus-circle"></i>
                    <span>Buat Laporan Baru</span>
                </a>
            </li>
            <li>
                <a href="{{ route('profile.edit') }}" class="active">
                    <i class="fas fa-user-cog"></i>
                    <span>Pengaturan Profil</span>
                </a>
            </li>
        @endif
        <li>
            <form method="POST" action="{{ route('logout') }}" id="logout-form-profile">
                @csrf
                <a href="#" onclick="event.preventDefault(); document.getElementById('logout-form-profile').submit();" style="cursor: pointer;">
                    <i class="fas fa-sign-out-alt"></i>
                    <span>Keluar</span>
                </a>
            </form>
        </li>
    </x-slot>

    <div class="row">
        <!-- Info Card — tampil pertama di mobile, terakhir di desktop -->
        <div class="col-lg-4 order-first order-lg-last mb-4 mb-lg-0">
            <div class="card profile-info-card">
                <div class="card-body text-center">
                    <div class="user-avatar mx-auto mb-3" style="width: 100px; height: 100px; font-size: 48px;">
                        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                    </div>
                    <h5 class="mb-2">{{ auth()->user()->name }}</h5>
                    @if(auth()->user()->isAdmin())
                        <span class="badge bg-danger mb-3" style="font-size: 14px;">
                            <i class="fas fa-crown me-1"></i>Admin
                        </span>
                    @elseif(auth()->user()->isPetugas())
                        <span class="badge bg-primary mb-3" style="font-size: 14px;">
                            <i class="fas fa-user-shield me-1"></i>Petugas
                        </span>
                    @else
                        <span class="badge bg-secondary mb-3" style="font-size: 14px;">
                            <i class="fas fa-user me-1"></i>User
                        </span>
                    @endif

                    <hr>

                    <div class="text-start">
                        <p class="mb-2" style="word-break: break-all;">
                            <strong><i class="fas fa-id-card me-2 text-muted"></i>NIK:</strong><br>
                            <span class="text-muted">{{ auth()->user()->nik }}</span>
                        </p>
                        <p class="mb-2" style="word-break: break-all;">
                            <strong><i class="fas fa-envelope me-2 text-muted"></i>Email:</strong><br>
                            <span class="text-muted">{{ auth()->user()->email ?? '-' }}</span>
                        </p>
                        <p class="mb-0">
                            <strong><i class="fas fa-calendar me-2 text-muted"></i>Terdaftar:</strong><br>
                            <span class="text-muted">{{ auth()->user()->created_at->format('d M Y') }}</span>
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Form Section -->
        <div class="col-lg-8 order-last order-lg-first">
            <!-- Update Profile Information -->
            <div class="card mb-4">
                <div class="card-header">
                    <i class="fas fa-user-edit me-2"></i>Informasi Profil
                </div>
                <div class="card-body">
                    @include('profile.partials.update-profile-information-form')
                </div>
            </div>

            <!-- Update Password -->
            <div class="card mb-4">
                <div class="card-header">
                    <i class="fas fa-lock me-2"></i>Ubah Password
                </div>
                <div class="card-body">
                    @include('profile.partials.update-password-form')
                </div>
            </div>

            <!-- Delete Account -->
            <div class="card">
                <div class="card-header bg-danger text-white">
                    <i class="fas fa-trash me-2"></i>Hapus Akun
                </div>
                <div class="card-body">
                    @include('profile.partials.delete-user-form')
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
