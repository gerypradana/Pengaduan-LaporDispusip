<x-app-layout>
    <x-slot name="header">Detail & Tanggapi Laporan</x-slot>
    <x-slot name="subtitle">Tinjau dan berikan tanggapan terhadap laporan</x-slot>

    <x-slot name="sidebar">
        <li>
            <a href="{{ route('admin.dashboard') }}">
                <i class="fas fa-home"></i>
                <span>Dashboard</span>
            </a>
        </li>
        <li>
            <a href="{{ route('admin.reports.index') }}" class="active">
                <i class="fas fa-folder-open"></i>
                <span>Semua Laporan</span>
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
                            <p class="mb-0"><strong>Email:</strong> {{ $report->user->email }}</p>
                        @endif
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

                    <!-- Tanggapan Sebelumnya -->
                    @if($report->tanggapan)
                        <div class="alert alert-info">
                            <h6 class="fw-bold mb-2">
                                <i class="fas fa-comment-dots me-2"></i>Tanggapan Sebelumnya
                            </h6>
                            <p class="mb-2" style="white-space: pre-line;">{{ $report->tanggapan }}</p>
                            <hr>
                            <small>
                                <strong>Ditanggapi oleh:</strong> {{ $report->admin->name ?? 'Petugas' }}<br>
                                <strong>Waktu:</strong> {{ $report->tanggapan_at ? $report->tanggapan_at->format('d F Y, H:i') : '-' }} WIB
                            </small>
                        </div>
                    @endif

                    <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-left me-2"></i>Kembali
                    </a>
                </div>
            </div>
        </div>

        <!-- Form Tanggapan -->
        <div class="col-lg-4">
            <div class="card sticky-top" style="top: 100px;">
                <div class="card-header bg-primary text-white">
                    <i class="fas fa-reply me-2"></i>Form Tanggapan
                </div>
                <div class="card-body">
                    <form action="{{ route('admin.reports.update', $report) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <!-- Status -->
                        <div class="mb-3">
                            <label for="status" class="form-label">
                                <i class="fas fa-flag me-2"></i>Ubah Status
                            </label>
                            <select name="status" 
                                    id="status" 
                                    class="form-select @error('status') is-invalid @enderror" 
                                    required>
                                <option value="baru" {{ $report->status == 'baru' ? 'selected' : '' }}>Baru</option>
                                <option value="diproses" {{ $report->status == 'diproses' ? 'selected' : '' }}>Diproses</option>
                                <option value="selesai" {{ $report->status == 'selesai' ? 'selected' : '' }}>Selesai</option>
                            </select>
                            @error('status')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Tanggapan -->
                        <div class="mb-3">
                            <label for="tanggapan" class="form-label">
                                <i class="fas fa-comment me-2"></i>Tanggapan
                            </label>
                            <textarea name="tanggapan" 
                                      id="tanggapan" 
                                      class="form-control @error('tanggapan') is-invalid @enderror" 
                                      rows="8" 
                                      placeholder="Berikan tanggapan terhadap laporan ini..."
                                      required>{{ old('tanggapan', $report->tanggapan) }}</textarea>
                            @error('tanggapan')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Submit Button -->
                        <button type="submit" class="btn btn-primary w-100">
                            <i class="fas fa-paper-plane me-2"></i>Kirim Tanggapan
                        </button>
                    </form>

                    <!-- Quick Actions -->
                    <hr class="my-4">
                    
                    <div class="d-grid gap-2">
                        <form action="{{ route('admin.reports.destroy', $report) }}" 
                              method="POST"
                              onsubmit="return confirm('Yakin ingin menghapus laporan ini? Data tidak dapat dikembalikan!')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger w-100">
                                <i class="fas fa-trash me-2"></i>Hapus Laporan
                            </button>
                        </form>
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