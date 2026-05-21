<x-app-layout>
    <x-slot name="header">Kelola Laporan</x-slot>
    <x-slot name="subtitle">Manajemen semua laporan pengaduan</x-slot>

    <x-slot name="sidebar">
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
            <a href="{{ route('superadmin.reports') }}" class="active">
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
                    <i class="fas fa-file-alt"></i>
                </div>
                <h3>{{ $stats['total'] }}</h3>
                <p>Total Laporan</p>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="stats-card" style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);">
                <div class="icon">
                    <i class="fas fa-exclamation-circle"></i>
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

    <!-- Filter & Search -->
    <div class="card mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('superadmin.reports') }}" class="row g-3 align-items-end">
                <div class="col-12 col-md-3">
                    <label class="form-label">
                        <i class="fas fa-filter me-2"></i>Filter Status
                    </label>
                    <select name="status" class="form-select">
                        <option value="">Semua Status</option>
                        <option value="baru" {{ request('status') == 'baru' ? 'selected' : '' }}>Baru</option>
                        <option value="diproses" {{ request('status') == 'diproses' ? 'selected' : '' }}>Diproses</option>
                        <option value="selesai" {{ request('status') == 'selesai' ? 'selected' : '' }}>Selesai</option>
                    </select>
                </div>
                <div class="col-12 col-md-5">
                    <label class="form-label">
                        <i class="fas fa-search me-2"></i>Cari Laporan
                    </label>
                    <input type="text"
                           name="search"
                           class="form-control"
                           placeholder="Cari judul atau lokasi..."
                           value="{{ request('search') }}">
                </div>
                <div class="col-12 col-md-4 d-flex flex-wrap gap-2">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-search me-2"></i>Cari
                    </button>
                    <a href="{{ route('superadmin.reports') }}" class="btn btn-secondary">
                        <i class="fas fa-redo me-2"></i>Reset
                    </a>
                </div>
            </form>
        </div>
    </div>

    <!-- Reports Table -->
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <span><i class="fas fa-list me-2"></i>Daftar Semua Laporan</span>
            <a href="{{ route('laporan.pdf') }}" class="btn btn-danger">
                Export PDF
            </a>
        </div>
        <div class="card-body">
            @if($reports->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th width="5%">No</th>
                                <th width="18%">Pelapor</th>
                                <th width="22%">Judul</th>
                                <th width="18%">Lokasi</th>
                                <th width="12%">Status</th>
                                <th width="13%">Tanggal</th>
                                <th width="12%">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($reports as $index => $report)
                                <tr>
                                    <td>{{ $reports->firstItem() + $index }}</td>
                                    <td>
                                        <div>
                                            <strong>{{ $report->user->name }}</strong>
                                            <br>
                                            <small class="text-muted">{{ $report->user->nik }}</small>
                                        </div>
                                    </td>
                                    <td>
                                        <strong>{{ Str::limit($report->judul, 35) }}</strong>
                                    </td>
                                    <td>
                                        <i class="fas fa-map-marker-alt text-muted me-1"></i>
                                        {{ Str::limit($report->lokasi, 25) }}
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
                                        <a href="{{ route('superadmin.reports.show', $report) }}"
                                           class="btn btn-sm btn-info"
                                           title="Detail">
                                            <i class="fas fa-eye"></i>
                                        </a>

                                        <form action="{{ route('superadmin.reports.destroy', $report) }}"
                                              method="POST"
                                              class="d-inline"
                                              onsubmit="return confirm('Yakin ingin menghapus laporan ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger" title="Hapus">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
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
                    <h5 class="text-muted">Tidak ada laporan ditemukan</h5>
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
