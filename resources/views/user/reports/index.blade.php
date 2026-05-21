<x-app-layout>
    <x-slot name="header">Dashboard User</x-slot>
    <x-slot name="subtitle">Kelola laporan pengaduan Anda</x-slot>

    <x-slot name="sidebar">
        <li>
            <a href="{{ route('user.dashboard') }}" class="active">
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

    <!-- Alert Messages -->
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="fas fa-exclamation-circle me-2"></i>{{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif
    <!-- Stats Cards -->
    <div class="row g-4 mb-4">
        <div class="col-6 col-md-3">
            <div class="stats-card" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                <div class="icon">
                    <i class="fas fa-file-alt"></i>
                </div>
                <h3>{{ $stats['total'] }}</h3>
                <p>Total Laporan</p>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="stats-card" style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);">
                <div class="icon">
                    <i class="fas fa-clock"></i>
                </div>
                <h3>{{ $stats['baru'] }}</h3>
                <p>Laporan Baru</p>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="stats-card" style="background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);">
                <div class="icon">
                    <i class="fas fa-spinner"></i>
                </div>
                <h3>{{ $stats['diproses'] }}</h3>
                <p>Sedang Diproses</p>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="stats-card" style="background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%);">
                <div class="icon">
                    <i class="fas fa-check-circle"></i>
                </div>
                <h3>{{ $stats['selesai'] }}</h3>
                <p>Selesai</p>
            </div>
        </div>
    </div>

    <!-- Action Button -->
    <div class="mb-4">
        <a href="{{ route('user.reports.create') }}" class="btn btn-primary btn-lg">
            <i class="fas fa-plus-circle me-2"></i>Buat Laporan Baru
        </a>
    </div>

    <!-- Reports Table -->
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <span><i class="fas fa-list me-2"></i>Daftar Laporan Saya</span>
        </div>
        <div class="card-body">
            @if($reports->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th width="5%">No</th>
                                <th width="25%">Judul</th>
                                <th width="20%">Lokasi</th>
                                <th width="15%">Status</th>
                                <th width="15%">Tanggal</th>
                                <th width="20%">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($reports as $index => $report)
                                <tr>
                                    <td>{{ $reports->firstItem() + $index }}</td>
                                    <td>
                                        <strong>{{ Str::limit($report->judul, 40) }}</strong>
                                    </td>
                                    <td>
                                        <i class="fas fa-map-marker-alt text-muted me-1"></i>
                                        {{ Str::limit($report->lokasi, 30) }}
                                    </td>
                                    <td>
                                        @if($report->status === 'baru')
                                            <span class="badge bg-warning text-dark">
                                                <i class="fas fa-clock me-1"></i>Baru
                                            </span>
                                        @elseif($report->status === 'diproses')
                                            <span class="badge bg-info">
                                                <i class="fas fa-spinner me-1"></i>Diproses
                                            </span>
                                        @else
                                            <span class="badge bg-success">
                                                <i class="fas fa-check-circle me-1"></i>Selesai
                                            </span>
                                        @endif
                                    </td>
                                    <td>
                                        <small class="text-muted">
                                            {{ $report->created_at->format('d M Y') }}
                                        </small>
                                    </td>
                                    <td>
                                        <a href="{{ route('user.reports.show', $report) }}" 
                                           class="btn btn-sm btn-info" 
                                           title="Detail">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        
                                        @if($report->status === 'baru')
                                            <a href="{{ route('user.reports.edit', $report) }}" 
                                               class="btn btn-sm btn-warning" 
                                               title="Edit">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            
                                            <form action="{{ route('user.reports.destroy', $report) }}" 
                                                  method="POST" 
                                                  class="d-inline"
                                                  onsubmit="return confirm('Yakin ingin menghapus laporan ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-danger" title="Hapus">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </form>
                                        @else
                                            <span class="badge bg-secondary">
                                                <i class="fas fa-lock me-1"></i>Tidak bisa diubah
                                            </span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <div class="mt-4">
                    {{ $reports->links() }}
                </div>
            @else
                <div class="text-center py-5">
                    <i class="fas fa-inbox fa-4x text-muted mb-3"></i>
                    <h5 class="text-muted">Belum ada laporan</h5>
                    <p class="text-muted">Mulai buat laporan pengaduan Anda sekarang</p>
                    <a href="{{ route('user.reports.create') }}" class="btn btn-primary mt-3">
                        <i class="fas fa-plus-circle me-2"></i>Buat Laporan
                    </a>
                </div>
            @endif
        </div>
    </div>
</x-app-layout>