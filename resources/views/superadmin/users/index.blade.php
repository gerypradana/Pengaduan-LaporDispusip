<x-app-layout>
    <x-slot name="header">Kelola User</x-slot>
    <x-slot name="subtitle">Manajemen akun user dan petugas</x-slot>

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
                <button type="submit"
                    style="background: none; border: none; width: 100%; text-align: left; cursor: pointer;">
                    <span>
                        <i class="fas fa-sign-out-alt"></i>
                        <span>Keluar</span>
                    </span>
                </button>
            </form>
        </li>
    </x-slot>

    <style>
        .action-btn {
            width: 32px;
            height: 32px;
            padding: 0;
            display: flex;
            align-items: center;
            justify-content: center;
        }
    </style>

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

    <!-- Filter & Search -->
    <div class="card mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('superadmin.users') }}" class="row g-3 align-items-end">
                <div class="col-12 col-md-3">
                    <label class="form-label">Filter Role</label>
                    <select name="role" class="form-select">
                        <option value="">Semua Role</option>
                        <option value="user" {{ request('role') == 'user' ? 'selected' : '' }}>User</option>
                        <option value="petugas" {{ request('role') == 'petugas' ? 'selected' : '' }}>Petugas</option>
                        <option value="admin" {{ request('role') == 'admin' ? 'selected' : '' }}>Admin</option>
                    </select>
                </div>
                <div class="col-12 col-md-5">
                    <label class="form-label">Cari User</label>
                    <input type="text" name="search" class="form-control"
                        placeholder="Cari nama, NIK, atau email..."
                        value="{{ request('search') }}">
                </div>
                <div class="col-12 col-md-4 d-flex flex-wrap gap-2">
                    <button type="submit" class="btn btn-primary">
                        Cari
                    </button>
                    <a href="{{ route('superadmin.users') }}" class="btn btn-secondary">
                        Reset
                    </a>
                    <a href="{{ route('superadmin.users.create') }}" class="btn btn-success">
                        Tambah User
                    </a>
                </div>
            </form>
        </div>
    </div>

    <!-- Users Table -->
    <div class="card">
        <div class="card-header">
            Daftar User
        </div>
        <div class="card-body">
            @if($users->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead>
                            <tr>
                                <th width="5%">No</th>
                                <th width="15%">NIK</th>
                                <th width="20%">Nama</th>
                                <th width="20%">Email</th>
                                <th width="12%">Role</th>
                                <th width="13%">Terdaftar</th>
                                <th width="15%" class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($users as $index => $user)
                                <tr>
                                    <td>{{ $users->firstItem() + $index }}</td>
                                    <td>{{ $user->nik }}</td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="user-avatar me-2"
                                                style="width: 35px; height: 35px; font-size: 14px;">
                                                {{ strtoupper(substr($user->name, 0, 1)) }}
                                            </div>
                                            <strong>{{ $user->name }}</strong>
                                        </div>
                                    </td>
                                    <td>{{ $user->email ?? '-' }}</td>
                                    <td>
                                        @if($user->role === 'admin')
                                            <span class="badge bg-danger">Admin</span>
                                        @elseif($user->role === 'petugas')
                                            <span class="badge bg-primary">Petugas</span>
                                        @else
                                            <span class="badge bg-secondary">User</span>
                                        @endif
                                    </td>
                                    <td>
                                        <small class="text-muted">
                                            {{ $user->created_at->format('d M Y') }}
                                        </small>
                                    </td>

                                    <!-- ✅ AKSI SUDAH DIPERBAIKI -->
                                    <td class="text-center">
                                        <div class="d-flex justify-content-center align-items-center gap-1">
                                            <a href="{{ route('superadmin.users.show', $user) }}"
                                                class="btn btn-sm btn-info action-btn"
                                                title="Detail">
                                                <i class="fas fa-eye"></i>
                                            </a>

                                            <a href="{{ route('superadmin.users.edit', $user) }}"
                                                class="btn btn-sm btn-warning action-btn"
                                                title="Edit">
                                                <i class="fas fa-edit"></i>
                                            </a>

                                            @if($user->id !== auth()->id())
                                                <form action="{{ route('superadmin.users.destroy', $user) }}"
                                                    method="POST"
                                                    onsubmit="return confirm('Yakin ingin menghapus user ini?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit"
                                                        class="btn btn-sm btn-danger action-btn"
                                                        title="Hapus">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                </form>
                                            @else
                                                <button class="btn btn-sm btn-secondary action-btn"
                                                    disabled
                                                    title="Tidak bisa hapus diri sendiri">
                                                    <i class="fas fa-lock"></i>
                                                </button>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="mt-4">
                    {{ $users->links() }}
                </div>
            @else
                <div class="text-center py-5">
                    <h5 class="text-muted">Tidak ada user ditemukan</h5>
                    <a href="{{ route('superadmin.users.create') }}" class="btn btn-primary mt-3">
                        Tambah User Baru
                    </a>
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
