<x-app-layout>
    <x-slot name="header">Detail User</x-slot>
    <x-slot name="subtitle">Informasi lengkap akun user</x-slot>

    <x-slot name="sidebar">
        <li>
            <a href="{{ route('superadmin.dashboard') }}">
                <i class="fas fa-home"></i>
                <span>Dashboard</span>
            </a>
        </li>
        <li>
            <a href="{{ route('superadmin.users') }}" class="active">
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

    <div class="row">
        <div class="col-lg-4">
            <!-- User Profile Card -->
            <div class="card mb-4">
                <div class="card-body text-center">
                    <div class="user-avatar mx-auto mb-3" style="width: 100px; height: 100px; font-size: 48px;">
                        {{ strtoupper(substr($user->name, 0, 1)) }}
                    </div>
                    <h4 class="mb-2">{{ $user->name }}</h4>
                    
                    @if($user->role === 'admin')
                        <span class="badge bg-danger mb-3" style="font-size: 14px; padding: 8px 16px;">
                            <i class="fas fa-crown me-1"></i>Admin
                        </span>
                    @elseif($user->role === 'petugas')
                        <span class="badge bg-primary mb-3" style="font-size: 14px; padding: 8px 16px;">
                            <i class="fas fa-user-shield me-1"></i>Petugas
                        </span>
                    @else
                        <span class="badge bg-secondary mb-3" style="font-size: 14px; padding: 8px 16px;">
                            <i class="fas fa-user me-1"></i>User
                        </span>
                    @endif

                    <p class="text-muted">
                        <i class="fas fa-calendar me-1"></i>
                        Bergabung {{ $user->created_at->format('d M Y') }}
                    </p><hr>

                    <div class="d-grid gap-2">
                        <a href="{{ route('superadmin.users.edit', $user) }}" class="btn btn-warning">
                            <i class="fas fa-edit me-2"></i>Edit User
                        </a>
                        
                        @if($user->id !== auth()->id())
                            <form action="{{ route('superadmin.users.destroy', $user) }}" 
                                  method="POST"
                                  onsubmit="return confirm('Yakin ingin menghapus user ini? Data tidak dapat dikembalikan!')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger w-100">
                                    <i class="fas fa-trash me-2"></i>Hapus User
                                </button>
                            </form>
                        @else
                            <button class="btn btn-secondary" disabled>
                                <i class="fas fa-lock me-2"></i>Tidak bisa hapus diri sendiri
                            </button>
                        @endif

                        <a href="{{ route('superadmin.users') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left me-2"></i>Kembali
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-8">
            <!-- Informasi User -->
            <div class="card mb-4">
                <div class="card-header">
                    <i class="fas fa-info-circle me-2"></i>Informasi User
                </div>
                <div class="card-body">
                    <table class="table table-borderless">
                        <tbody>
                            <tr>
                                <td width="30%" class="fw-bold">
                                    <i class="fas fa-id-card me-2 text-muted"></i>NIK
                                </td>
                                <td>{{ $user->nik }}</td>
                            </tr>
                            <tr>
                                <td class="fw-bold">
                                    <i class="fas fa-user me-2 text-muted"></i>Nama Lengkap
                                </td>
                                <td>{{ $user->name }}</td>
                            </tr>
                            <tr>
                                <td class="fw-bold">
                                    <i class="fas fa-envelope me-2 text-muted"></i>Email
                                </td>
                                <td>{{ $user->email ?? '-' }}</td>
                            </tr>
                            <tr>
                                <td class="fw-bold">
                                    <i class="fas fa-user-tag me-2 text-muted"></i>Role
                                </td>
                                <td>
                                    @if($user->role === 'admin')
                                        <span class="badge bg-danger">Admin</span>
                                    @elseif($user->role === 'petugas')
                                        <span class="badge bg-primary">Petugas</span>
                                    @else
                                        <span class="badge bg-secondary">User</span>
                                    @endif
                                </td>
                            </tr>
                            <tr>
                                <td class="fw-bold">
                                    <i class="fas fa-calendar-plus me-2 text-muted"></i>Terdaftar
                                </td>
                                <td>{{ $user->created_at->format('d F Y, H:i') }} WIB</td>
                            </tr>
                            <tr>
                                <td class="fw-bold">
                                    <i class="fas fa-clock me-2 text-muted"></i>Terakhir Diupdate
                                </td>
                                <td>{{ $user->updated_at->format('d F Y, H:i') }} WIB</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Laporan User (hanya jika role = user) -->
            @if($user->isUser() && $user->reports->count() > 0)
                <div class="card">
                    <div class="card-header">
                        <i class="fas fa-file-alt me-2"></i>Laporan User ({{ $user->reports->count() }})
                    </div>
                    <div class="card-body">
                        <div class="list-group list-group-flush">
                            @foreach($user->reports as $report)
                                <a href="{{ route('superadmin.reports.show', $report) }}" 
                                   class="list-group-item list-group-item-action">
                                    <div class="d-flex justify-content-between align-items-start">
                                        <div class="flex-grow-1">
                                            <h6 class="mb-1">{{ Str::limit($report->judul, 50) }}</h6>
                                            <p class="mb-1 text-muted small">
                                                <i class="fas fa-map-marker-alt me-1"></i>{{ Str::limit($report->lokasi, 40) }}
                                            </p>
                                            <small class="text-muted">
                                                <i class="fas fa-clock me-1"></i>{{ $report->created_at->format('d M Y') }}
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
                    </div>
                </div>
            @elseif($user->isUser())
                <div class="card">
                    <div class="card-body text-center py-5">
                        <i class="fas fa-inbox fa-4x text-muted mb-3"></i>
                        <h5 class="text-muted">Belum Ada Laporan</h5>
                        <p class="text-muted">User ini belum membuat laporan apapun</p>
                    </div>
                </div>
            @endif
        </div>
    </div>
</x-app-layout>