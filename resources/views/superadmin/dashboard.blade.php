<x-app-layout>
    <x-slot name="header">Dashboard Admin</x-slot>
    <x-slot name="subtitle">Panel kontrol sistem pengaduan masyarakat</x-slot>

    <x-slot name="sidebar">
        <li>
            <a href="{{ route('superadmin.dashboard') }}" class="active">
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
            <a href="{{ route('profile.edit') }}">
                <i class="fas fa-user-cog"></i>
                <span>Pengaturan Profil</span>
            </a>
        </li>
        <li>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" style="background: none; border: none; width: 100%; text-align: left; cursor: pointer;">
                    <a style="pointer-events: none;">
                        <i class="fas fa-sign-out-alt"></i>
                        <span>Keluar</span>
                    </a>
                </button>
            </form>
        </li>
    </x-slot>

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <!-- Stats Cards -->
    <div class="row g-4 mb-4">
        <div class="col-6 col-md-3">
            <div class="stats-card" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                <div class="icon">
                    <i class="fas fa-users"></i>
                </div>
                <h3>{{ $stats['total_users'] }}</h3>
                <p>Total User</p>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="stats-card" style="background: linear-gradient(135deg, #fa709a 0%, #fee140 100%);">
                <div class="icon">
                    <i class="fas fa-user-shield"></i>
                </div>
                <h3>{{ $stats['total_admins'] }}</h3>
                <p>Total Petugas</p>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="stats-card" style="background: linear-gradient(135deg, #30cfd0 0%, #330867 100%);">
                <div class="icon">
                    <i class="fas fa-file-alt"></i>
                </div>
                <h3>{{ $stats['total_reports'] }}</h3>
                <p>Total Laporan</p>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="stats-card" style="background: linear-gradient(135deg, #a8edea 0%, #fed6e3 100%);">
                <div class="icon">
                    <i class="fas fa-exclamation-circle"></i>
                </div>
                <h3>{{ $stats['reports_baru'] }}</h3>
                <p>Laporan Baru</p>
            </div>
        </div>
    </div>

    <!-- Status Laporan -->
    <div class="row g-4 mb-4">
        <div class="col-md-4">
            <div class="card" style="border-left: 4px solid #ffc107;">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-muted mb-2">Laporan Baru</h6>
                            <h3 class="mb-0">{{ $stats['reports_baru'] }}</h3>
                        </div>
                        <div class="text-warning" style="font-size: 40px;">
                            <i class="fas fa-clock"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card" style="border-left: 4px solid #17a2b8;">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-muted mb-2">Sedang Diproses</h6>
                            <h3 class="mb-0">{{ $stats['reports_diproses'] }}</h3>
                        </div>
                        <div class="text-info" style="font-size: 40px;">
                            <i class="fas fa-spinner"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card" style="border-left: 4px solid #28a745;">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-muted mb-2">Selesai</h6>
                            <h3 class="mb-0">{{ $stats['reports_selesai'] }}</h3>
                        </div>
                        <div class="text-success" style="font-size: 40px;">
                            <i class="fas fa-check-circle"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <!-- Laporan Terbaru -->
        <div class="col-lg-7">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <span><i class="fas fa-list me-2"></i>Laporan Terbaru</span>
                    <a href="{{ route('superadmin.reports') }}" class="btn btn-sm btn-primary">
                        Lihat Semua <i class="fas fa-arrow-right ms-1"></i>
                    </a>
                </div>
                <div class="card-body">
                    @if($latestReports->count() > 0)
                        <div class="list-group list-group-flush">
                            @foreach($latestReports as $report)
                                <a href="{{ route('superadmin.reports.show', $report) }}" 
                                   class="list-group-item list-group-item-action">
                                    <div class="d-flex justify-content-between align-items-start">
                                        <div class="flex-grow-1">
                                            <h6 class="mb-1">{{ Str::limit($report->judul, 40) }}</h6>
                                            <p class="mb-1 text-muted small">
                                                <i class="fas fa-user me-1"></i>{{ $report->user->name }}
                                            </p>
                                            <small class="text-muted">
                                                <i class="fas fa-clock me-1"></i>{{ $report->created_at->diffForHumans() }}
                                            </small>
                                        </div>
                                        <div>
                                            @if($report->status === 'baru')
                                                <span class="badge bg-warning text-dark">Baru</span>
                                            @elseif($report->status === 'diproses')
                                                <span class="badge bg-info">Diproses</span>
                                            @else
                                                <span class="badge bg-success">Selesai</span>
                                            @endif
                                        </div>
                                    </div>
                                </a>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center py-4">
                            <i class="fas fa-inbox fa-3x text-muted mb-2"></i>
                            <p class="text-muted">Belum ada laporan</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- User Terbaru -->
        <div class="col-lg-5">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <span><i class="fas fa-user-plus me-2"></i>User Terbaru</span>
                    <a href="{{ route('superadmin.users') }}" class="btn btn-sm btn-primary">
                        Lihat Semua <i class="fas fa-arrow-right ms-1"></i>
                    </a>
                </div>
                <div class="card-body">
                    @if($latestUsers->count() > 0)
                        <div class="list-group list-group-flush">
                            @foreach($latestUsers as $user)
                                <a href="{{ route('superadmin.users.show', $user) }}" 
                                   class="list-group-item list-group-item-action">
                                    <div class="d-flex align-items-center">
                                        <div class="flex-shrink-0">
                                            <div class="user-avatar" style="width: 40px; height: 40px; font-size: 16px;">
                                                {{ strtoupper(substr($user->name, 0, 1)) }}
                                            </div>
                                        </div>
                                        <div class="flex-grow-1 ms-3">
                                            <h6 class="mb-0">{{ $user->name }}</h6>
                                            <small class="text-muted">NIK: {{ $user->nik }}</small>
                                        </div>
                                        <div>
                                            <small class="text-muted">
                                                {{ $user->created_at->diffForHumans() }}
                                            </small>
                                        </div>
                                    </div>
                                </a>
                            @endforeach
                                        </div>
                    @else
                        <div class="text-center py-4">
                            <i class="fas fa-users fa-3x text-muted mb-2"></i>
                            <p class="text-muted">Belum ada user</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>