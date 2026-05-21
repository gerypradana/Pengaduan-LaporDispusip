<x-app-layout>
    <x-slot name="header">Detail Laporan</x-slot>
    <x-slot name="subtitle">Informasi lengkap laporan pengaduan</x-slot>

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

    <div class="row">
        <!-- Detail Laporan -->
        <div class="col-lg-8">
            <div class="card mb-4">
                <div class="card-header">
                    <i class="fas fa-file-alt me-2"></i>Detail Laporan
                </div>
                <div class="card-body">
                    <!-- Status Badge -->
                    <div class="mb-4">
                        @if($report->status === 'baru')
                            <span class="badge bg-warning text-dark" style="font-size: 14px; padding: 8px 16px;">
                                <i class="fas fa-clock me-1"></i>Status: Baru
                            </span>
                        @elseif($report->status === 'diproses')
                            <span class="badge bg-info" style="font-size: 14px; padding: 8px 16px;">
                                <i class="fas fa-spinner me-1"></i>Status: Sedang Diproses
                            </span>
                        @else
                            <span class="badge bg-success" style="font-size: 14px; padding: 8px 16px;">
                                <i class="fas fa-check-circle me-1"></i>Status: Selesai
                            </span>
                        @endif
                    </div>

                    <!-- Judul -->
                    <h4 class="mb-3">{{ $report->judul }}</h4>

                    <!-- Info Pelapor -->
                    <div class="mb-4 p-3" style="background: #f8f9fa; border-radius: 12px;">
                        <h6 class="fw-bold mb-2">
                            <i class="fas fa-user me-2"></i>Informasi Pelapor
                        </h6>
                        <p class="mb-1"><strong>Nama:</strong> {{ $report->user->name }}</p>
                        <p class="mb-1"><strong>NIK:</strong> {{ $report->user->nik }}</p>
                        @if($report->user->email)
                            <p class="mb-1"><strong>Email:</strong> {{ $report->user->email }}</p>
                        @endif
                        <a href="{{ route('superadmin.users.show', $report->user) }}" class="btn btn-sm btn-primary mt-2">
                            <i class="fas fa-user me-1"></i>Lihat Profil User
                        </a>
                    </div>

                    <!-- Info Meta -->
                    <div class="mb-4">
                        <p class="text-muted mb-2">
                            <i class="fas fa-calendar me-2"></i>
                            Dilaporkan: {{ $report->created_at->format('d F Y, H:i') }} WIB
                        </p>
                        <p class="text-muted mb-2">
                            <i class="fas fa-map-marker-alt me-2"></i>
                            Lokasi: {{ $report->lokasi }}
                        </p>
                    </div>

                    <!-- Isi Laporan -->
                    <div class="mb-4">
                        <h6 class="fw-bold mb-3">Isi Laporan:</h6>
                        <p style="white-space: pre-line; line-height: 1.8;">{{ $report->isi }}</p>
                    </div>

                    <!-- Bukti Foto -->
                    @if($report->bukti_foto)
                        <div class="mb-4">
                            <h6 class="fw-bold mb-3">Bukti Foto:</h6>
                            <img src="{{ Storage::url($report->bukti_foto) }}"
                                 alt="Bukti Foto"
                                 class="img-fluid rounded"
                                 style="max-height: 500px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); cursor: pointer;"
                                 onclick="openImageModal(this.src)">
                        </div>
                    @endif

                    <!-- Tanggapan Admin -->
                    @if($report->tanggapan)
                        <div class="alert alert-info">
                            <h6 class="fw-bold mb-2">
                                <i class="fas fa-comment-dots me-2"></i>Tanggapan Petugas
                            </h6>
                            <p class="mb-2" style="white-space: pre-line;">{{ $report->tanggapan }}</p>
                            <hr>
                            <small>
                                <strong>Ditanggapi oleh:</strong> {{ $report->admin->name ?? 'Petugas' }}<br>
                                <strong>Waktu:</strong> {{ $report->tanggapan_at ? $report->tanggapan_at->format('d F Y, H:i') : '-' }} WIB
                            </small>
                        </div>
                    @endif

                    <!-- Action Buttons -->
                    <div class="d-flex gap-2">
                        <a href="{{ route('superadmin.reports') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left me-2"></i>Kembali
                        </a>

                        <form action="{{ route('superadmin.reports.destroy', $report) }}"
                        method="POST"
                        onsubmit="return confirm('Yakin ingin menghapus laporan ini? Data tidak dapat dikembalikan!')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger">
                            <i class="fas fa-trash me-2"></i> Hapus Laporan
                        </button>
                    </form>
                    </div>
                </div>
            </div>
        </div>

        <!-- Info Card -->
        <div class="col-lg-4">
            <div class="card">
                <div class="card-header bg-dark text-white">
                    <i class="fas fa-info-circle me-2"></i>Informasi Tambahan
                </div>
                <div class="card-body">
                    <table class="table table-sm table-borderless">
                        <tbody>
                            <tr>
                                <td class="fw-bold">ID Laporan</td>
                                <td>#{{ $report->id }}</td>
                            </tr>
                            <tr>
                                <td class="fw-bold">Status</td>
                                <td>
                                    @if($report->status === 'baru')
                                        <span class="badge bg-warning text-dark">Baru</span>
                                    @elseif($report->status === 'diproses')
                                        <span class="badge bg-info">Diproses</span>
                                    @else
                                        <span class="badge bg-success">Selesai</span>
                                    @endif
                                </td>
                            </tr>
                            <tr>
                                <td class="fw-bold">Dibuat</td>
                                <td>{{ $report->created_at->format('d/m/Y H:i') }}</td>
                            </tr>
                            <tr>
                                <td class="fw-bold">Diupdate</td>
                                <td>{{ $report->updated_at->format('d/m/Y H:i') }}</td>
                            </tr>
                            @if($report->tanggapan_at)
                                <tr>
                                    <td class="fw-bold">Ditanggapi</td>
                                    <td>{{ $report->tanggapan_at->format('d/m/Y H:i') }}</td>
                                </tr>
                            @endif
                        </tbody>
                    </table>

                    <hr>

                    <h6 class="fw-bold mb-3">Quick Actions</h6>
                    <div class="d-grid gap-2">
                        <a href="{{ route('superadmin.users.show', $report->user) }}" class="btn btn-sm btn-primary">
                            <i class="fas fa-user me-2"></i>Lihat Profil Pelapor
                        </a>
                        @if($report->admin)
                            <a href="{{ route('superadmin.users.show', $report->admin) }}" class="btn btn-sm btn-info">
                                <i class="fas fa-user-shield me-2"></i>Lihat Profil Petugas
                            </a>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal for Image -->
    <div class="modal fade" id="imageModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content">
                <div class="modal-body p-0">
                    <img id="modalImage" src="" alt="Full Image" style="width: 100%; border-radius: 8px;">
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
    <script>
        function openImageModal(src) {
            document.getElementById('modalImage').src = src;
            const modal = new bootstrap.Modal(document.getElementById('imageModal'));
            modal.show();
        }
    </script>
    @endpush
</x-app-layout>
