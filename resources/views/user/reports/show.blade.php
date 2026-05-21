<x-app-layout>
    <x-slot name="header">Detail Laporan</x-slot>
    <x-slot name="subtitle">Informasi lengkap laporan pengaduan</x-slot>

    <x-slot name="sidebar">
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

    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="fas fa-exclamation-circle me-2"></i>{{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="row">
        <div class="col-lg-8">
            <div class="card mb-4">
                <div class="card-header">
                    <i class="fas fa-file-alt me-2"></i>Informasi Laporan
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

                    <!-- Info Meta -->
                    <div class="mb-4">
                        <p class="text-muted mb-2">
                            <i class="fas fa-calendar me-2"></i>
                            Dilaporkan pada: {{ $report->created_at->format('d F Y, H:i') }} WIB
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

                    <!-- Action Buttons -->
                    <div class="d-flex gap-2 mt-4">
                        <a href="{{ route('user.dashboard') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left me-2"></i>Kembali
                        </a>
                        
                        @if($report->status === 'baru')
                            <a href="{{ route('user.reports.edit', $report) }}" class="btn btn-warning">
                                <i class="fas fa-edit me-2"></i>Edit Laporan
                            </a>
                            
                            <form action="{{ route('user.reports.destroy', $report) }}" 
                                  method="POST" 
                                  class="d-inline"
                                  onsubmit="return confirm('Yakin ingin menghapus laporan ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger">
                                    <i class="fas fa-trash me-2"></i>Hapus
                                </button>
                            </form>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <!-- Tanggapan Petugas -->
            @if($report->tanggapan)
                <div class="card">
                    <div class="card-header bg-info text-white">
                        <i class="fas fa-comment-dots me-2"></i>Tanggapan Petugas
                    </div>
                    <div class="card-body">
                        <p class="mb-3" style="white-space: pre-line; line-height: 1.7;">{{ $report->tanggapan }}</p>
                        
                        <hr>
                        
                        <div class="text-muted small">
                            <p class="mb-1">
                                <i class="fas fa-user me-2"></i>
                                <strong>Ditanggapi oleh:</strong><br>
                                {{ $report->admin->name ?? 'Petugas' }}
                            </p>
                            <p class="mb-0">
                                <i class="fas fa-clock me-2"></i>
                                <strong>Waktu:</strong><br>
                                {{ $report->tanggapan_at ? $report->tanggapan_at->format('d F Y, H:i') : '-' }} WIB
                            </p>
                        </div>
                    </div>
                </div>
            @else
                <div class="card">
                    <div class="card-body text-center py-5">
                        <i class="fas fa-hourglass-half fa-3x text-muted mb-3"></i>
                        <h6 class="text-muted">Belum Ada Tanggapan</h6>
                        <p class="text-muted small mb-0">Laporan Anda sedang menunggu ditinjau oleh petugas</p>
                    </div>
                </div>
            @endif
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