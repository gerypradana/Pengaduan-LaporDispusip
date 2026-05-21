<x-app-layout>
    <x-slot name="header">Buat Laporan Baru</x-slot>
    <x-slot name="subtitle">Sampaikan pengaduan Anda kepada kami</x-slot>

    <x-slot name="sidebar">
        <li>
            <a href="{{ route('user.dashboard') }}">
                <i class="fas fa-home"></i>
                <span>Dashboard</span>
            </a>
        </li>
        <li>
            <a href="{{ route('user.reports.create') }}" class="active">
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
            <form method="POST" action="{{ route('logout') }}" id="logout-form">
                @csrf
                <a href="#" onclick="event.preventDefault(); document.getElementById('logout-form').submit();" style="cursor: pointer;">
                    <i class="fas fa-sign-out-alt"></i>
                    <span>Keluar</span>
                </a>
            </form>
        </li>
    </x-slot>

    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="fas fa-exclamation-circle me-2"></i>{{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card">
                <div class="card-header">
                    <i class="fas fa-file-alt me-2"></i>Form Laporan Pengaduan
                </div>
                <div class="card-body">
                    <form action="{{ route('user.reports.store') }}" method="POST" enctype="multipart/form-data" id="reportForm">
                        @csrf

                        <!-- Judul -->
                        <div class="mb-4">
                            <label for="judul" class="form-label">
                                <i class="fas fa-heading me-2"></i>Judul Laporan <span class="text-danger">*</span>
                            </label>
                            <input type="text"
                                   class="form-control @error('judul') is-invalid @enderror"
                                   id="judul"
                                   name="judul"
                                   value="{{ old('judul') }}"
                                   placeholder="Isi Judul Laporan Anda"
                                   maxlength="200"
                                   required>
                            @error('judul')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Isi Laporan -->
                        <div class="mb-4">
                            <label for="isi" class="form-label">
                                <i class="fas fa-align-left me-2"></i>Isi Laporan <span class="text-danger">*</span>
                            </label>
                            <textarea class="form-control @error('isi') is-invalid @enderror"
                                      id="isi"
                                      name="isi"
                                      rows="8"
                                      placeholder="Jelaskan masalah yang Anda adukan secara detail (minimal 20 karakter)"
                                      required>{{ old('isi') }}</textarea>
                            <small class="text-muted" id="charCounter">
                                <i class="fas fa-keyboard me-1"></i>0 karakter (minimal 20)
                            </small>
                            @error('isi')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Lokasi -->
                        <div class="mb-4">
                            <label for="lokasi" class="form-label">
                                <i class="fas fa-map-marker-alt me-2"></i>Lokasi pengaduan <span class="text-danger">*</span>
                            </label>
                            <input type="text"
                                   class="form-control @error('lokasi') is-invalid @enderror"
                                   id="lokasi"
                                   name="lokasi"
                                   value="{{ old('lokasi') }}"
                                   placeholder="isi tempat keluhan anda"
                                   maxlength="255"
                                   required>
                            <small class="text-muted">
                                <i class="fas fa-info-circle me-1"></i>
                                Tuliskan lengkap lokasi keluhan anda
                            </small>
                            @error('lokasi')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Upload Foto -->
                        <div class="mb-4">
                            <label class="form-label">
                                <i class="fas fa-camera me-2"></i>Bukti Foto <span class="text-muted">(Opsional)</span>
                            </label>

                            <!-- Custom File Upload -->
                            <div class="upload-area" id="uploadArea">
                                <input type="file"
                                       class="form-control d-none @error('bukti_foto') is-invalid @enderror"
                                       id="bukti_foto"
                                       name="bukti_foto"
                                       accept="image/jpeg,image/png,image/jpg,image/webp,image/gif">

                                <label for="bukti_foto" class="upload-label">
                                    <div class="upload-icon">
                                        <i class="fas fa-cloud-upload-alt"></i>
                                    </div>
                                    <div class="upload-text">
                                        <strong>Klik untuk upload atau drag & drop</strong>
                                        <p class="mb-0 text-muted small">JPEG, PNG, JPG, WEBP, GIF (Max. 5MB)</p>
                                    </div>
                                </label>
                            </div>

                            @error('bukti_foto')
                                <div class="text-danger mt-2" style="font-size: 14px;">
                                    <i class="fas fa-exclamation-circle me-1"></i>{{ $message }}
                                </div>
                            @enderror

                            <!-- Image Preview -->
                            <div id="imagePreviewContainer" class="mt-3" style="display: none;">
                                <div class="image-preview-wrapper">
                                    <img id="imagePreview" src="" alt="Preview" class="img-preview">
                                    <button type="button" class="btn-remove-image" onclick="removeImage()">
                                        <i class="fas fa-times"></i>
                                    </button>
                                    <div class="image-info mt-2">
                                        <span id="fileName" class="text-muted"></span>
                                        <span id="fileSize" class="text-muted ms-3"></span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Buttons -->
                        <div class="d-flex gap-3">
                            <a href="{{ route('user.dashboard') }}" class="btn btn-secondary">
                                <i class="fas fa-arrow-left me-2"></i>Kembali
                            </a>
                            <button type="submit" class="btn btn-primary" id="submitBtn">
                                <i class="fas fa-paper-plane me-2"></i>Kirim Laporan
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    @push('styles')
    <style>
        /* Upload Area Styles */
        .upload-area {
            position: relative;
            border: 2px dashed #e0e0e0;
            border-radius: 12px;
            padding: 40px 20px;
            text-align: center;
            transition: all 0.3s ease;
            background: #f8f9fa;
            cursor: pointer;
        }

        .upload-area:hover {
            border-color: #667eea;
            background: #f8f9ff;
        }

        .upload-area.drag-over {
            border-color: #667eea;
            background: #e8eaff;
            transform: scale(1.02);
        }

        .upload-label {
            cursor: pointer;
            display: block;
            margin: 0;
        }

        .upload-icon {
            font-size: 48px;
            color: #667eea;
            margin-bottom: 15px;
        }

        .upload-text strong {
            display: block;
            color: #1a1a1a;
            margin-bottom: 5px;
        }

        /* Image Preview Styles */
        .image-preview-wrapper {
            position: relative;
            display: inline-block;
            max-width: 100%;
        }

        .img-preview {
            max-width: 100%;
            max-height: 400px;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            display: block;
        }

        .btn-remove-image {
            position: absolute;
            top: 10px;
            right: 10px;
            background: rgba(220, 53, 69, 0.9);
            color: white;
            border: none;
            border-radius: 50%;
            width: 35px;
            height: 35px;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 2px 10px rgba(0,0,0,0.2);
        }

        .btn-remove-image:hover {
            background: #dc3545;
            transform: scale(1.1);
        }

        .image-info {
            font-size: 13px;
        }

        /* Loading Animation */
        .btn-primary.loading {
            position: relative;
            pointer-events: none;
            opacity: 0.7;
        }

        .btn-primary.loading::after {
            content: '';
            position: absolute;
            width: 16px;
            height: 16px;
            top: 50%;
            left: 50%;
            margin-left: -8px;
            margin-top: -8px;
            border: 2px solid #ffffff;
            border-radius: 50%;
            border-top-color: transparent;
            animation: spinner 0.6s linear infinite;
        }

        @keyframes spinner {
            to {
                transform: rotate(360deg);
            }
        }
    </style>
    @endpush

@push('scripts')
<script>
    // ========================================
    // CHARACTER COUNTER
    // ========================================
    const isiTextarea = document.getElementById('isi');
    const charCounter = document.getElementById('charCounter');

    isiTextarea.addEventListener('input', function() {
        const length = this.value.length;
        charCounter.innerHTML = `<i class="fas fa-keyboard me-1"></i>${length} karakter (minimal 20)`;

        if (length >= 20) {
            charCounter.classList.remove('text-muted');
            charCounter.classList.add('text-success');
        } else {
            charCounter.classList.remove('text-success');
            charCounter.classList.add('text-muted');
        }
    });

    // ========================================
    // IMAGE UPLOAD & PREVIEW
    // ========================================
    const uploadArea = document.getElementById('uploadArea');
    const fileInput = document.getElementById('bukti_foto');
    const previewContainer = document.getElementById('imagePreviewContainer');
    const imagePreview = document.getElementById('imagePreview');
    const fileName = document.getElementById('fileName');
    const fileSize = document.getElementById('fileSize');

    // Format file size helper
    function formatFileSize(bytes) {
        if (bytes === 0) return '0 Bytes';
        const k = 1024;
        const sizes = ['Bytes', 'KB', 'MB'];
        const i = Math.floor(Math.log(bytes) / Math.log(k));
        return Math.round(bytes / Math.pow(k, i) * 100) / 100 + ' ' + sizes[i];
    }

    // Handle file selection
    function handleFileSelect(event) {
        const file = event.target.files[0];

        if (!file) return;

        // Validate file type
        const validTypes = ['image/jpeg', 'image/png', 'image/jpg', 'image/webp', 'image/gif'];
        if (!validTypes.includes(file.type)) {
            alert('Format file tidak didukung. Gunakan JPEG, PNG, JPG, WEBP, atau GIF');
            fileInput.value = '';
            return;
        }

        // Validate file size (5MB)
        const maxSize = 5 * 1024 * 1024; // 5MB in bytes
        if (file.size > maxSize) {
            alert('Ukuran file terlalu besar. Maksimal 5MB');
            fileInput.value = '';
            return;
        }

        // Show preview
        const reader = new FileReader();
        reader.onload = function(e) {
            imagePreview.src = e.target.result;
            fileName.textContent = file.name;
            fileSize.textContent = formatFileSize(file.size);

            uploadArea.style.display = 'none';
            previewContainer.style.display = 'block';
            previewContainer.style.animation = 'fadeInUp 0.5s ease-out';
        };
        reader.readAsDataURL(file);
    }

    // Remove image
    function removeImage() {
        fileInput.value = '';
        imagePreview.src = '';
        fileName.textContent = '';
        fileSize.textContent = '';

        previewContainer.style.display = 'none';
        uploadArea.style.display = 'block';
    }

    // Prevent default drag behaviors
    function preventDefaults(e) {
        e.preventDefault();
        e.stopPropagation();
    }

    // Handle file drop
    function handleDrop(e) {
        const dt = e.dataTransfer;
        const files = dt.files;

        if (files.length > 0) {
            fileInput.files = files;
            handleFileSelect({ target: fileInput });
        }
    }

    // Add event listeners for file input
    fileInput.addEventListener('change', handleFileSelect);

    // Drag and drop events
    ['dragenter', 'dragover', 'dragleave', 'drop'].forEach(eventName => {
        uploadArea.addEventListener(eventName, preventDefaults, false);
    });

    ['dragenter', 'dragover'].forEach(eventName => {
        uploadArea.addEventListener(eventName, () => {
            uploadArea.classList.add('drag-over');
        }, false);
    });

    ['dragleave', 'drop'].forEach(eventName => {
        uploadArea.addEventListener(eventName, () => {
            uploadArea.classList.remove('drag-over');
        }, false);
    });

    uploadArea.addEventListener('drop', handleDrop, false);

    // ========================================
    // FORM SUBMIT LOADING
    // ========================================
    const form = document.getElementById('reportForm');
    const submitBtn = document.getElementById('submitBtn');

    form.addEventListener('submit', function() {
        submitBtn.classList.add('loading');
        submitBtn.disabled = true;
        submitBtn.innerHTML = '<span class="me-2">Mengirim...</span>';
    });
</script>
@endpush
</x-app-layout>
