<x-app-layout>
    <x-slot name="header">Edit Laporan</x-slot>
    <x-slot name="subtitle">Perbarui informasi laporan Anda</x-slot>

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

    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card">
                <div class="card-header">
                    <i class="fas fa-edit me-2"></i>Edit Laporan
                </div>
                <div class="card-body">
                    <form action="{{ route('user.reports.update', $report) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <!-- Judul -->
                        <div class="mb-4">
                            <label for="judul" class="form-label">
                                <i class="fas fa-heading me-2"></i>Judul Laporan
                            </label>
                            <input type="text" 
                                   class="form-control @error('judul') is-invalid @enderror" 
                                   id="judul" 
                                   name="judul" 
                                   value="{{ old('judul', $report->judul) }}"
                                   maxlength="200"
                                   required>
                            @error('judul')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Isi -->
                        <div class="mb-4">
                            <label for="isi" class="form-label">
                                <i class="fas fa-align-left me-2"></i>Isi Laporan
                            </label>
                            <textarea class="form-control @error('isi') is-invalid @enderror" 
                                      id="isi" 
                                      name="isi" 
                                      rows="8"
                                      required>{{ old('isi', $report->isi) }}</textarea>
                            @error('isi')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Lokasi -->
                        <div class="mb-4">
                            <label for="lokasi" class="form-label">
                                <i class="fas fa-map-marker-alt me-2"></i>Lokasi Kejadian
                            </label>
                            <input type="text" 
                                   class="form-control @error('lokasi') is-invalid @enderror" 
                                   id="lokasi" 
                                   name="lokasi" 
                                   value="{{ old('lokasi', $report->lokasi) }}"
                                   maxlength="255"
                                   required>
                            @error('lokasi')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Foto Lama -->
                        @if($report->bukti_foto)
                            <div class="mb-4">
                                <label class="form-label">
                                    <i class="fas fa-image me-2"></i>Foto Saat Ini
                                </label>
                                <div class="current-image-wrapper">
                                    <img src="{{ Storage::url($report->bukti_foto) }}" 
                                         alt="Bukti Foto" 
                                         class="current-image"
                                         onclick="openImageModal(this.src)">
                                </div>
                            </div>
                        @endif

                        <!-- Upload Foto Baru -->
                        <div class="mb-4">
                            <label class="form-label">
                                <i class="fas fa-camera me-2"></i>{{ $report->bukti_foto ? 'Ganti Bukti Foto' : 'Upload Bukti Foto' }} <span class="text-muted">(Opsional)</span>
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

                            <small class="text-muted d-block mt-2">
                                <i class="fas fa-info-circle me-1"></i>
                                Kosongkan jika tidak ingin mengganti foto. Format: JPG, PNG, WEBP, GIF (Max. 5MB)
                            </small>
                            
                            @error('bukti_foto')
                                <div class="text-danger mt-2" style="font-size: 14px;">
                                    <i class="fas fa-exclamation-circle me-1"></i>{{ $message }}
                                </div>
                            @enderror
                            
                            <!-- Preview Foto Baru -->
                            <div id="imagePreviewContainer" class="mt-3" style="display: none;">
                                <label class="form-label">Preview Foto Baru:</label>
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
                            <a href="{{ route('user.reports.show', $report) }}" class="btn btn-secondary">
                                <i class="fas fa-times me-2"></i>Batal
                            </a>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save me-2"></i>Simpan Perubahan
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    @push('styles')
    <style>
        .current-image-wrapper {
            display: inline-block;
            position: relative;
        }

        .current-image {
            max-width: 300px;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            cursor: pointer;
            transition: transform 0.3s ease;
        }

        .current-image:hover {
            transform: scale(1.05);
        }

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

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
    </style>
    @endpush

    @push('scripts')
    <script>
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
            const maxSize = 5 * 1024 * 1024;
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

        // Prevent defaults
        function preventDefaults(e) {
            e.preventDefault();
            e.stopPropagation();
        }

        // Handle drop
        function handleDrop(e) {
            const dt = e.dataTransfer;
            const files = dt.files;
            
            if (files.length > 0) {
                fileInput.files = files;
                handleFileSelect({ target: fileInput });
            }
        }

        // Event listeners
        fileInput.addEventListener('change', handleFileSelect);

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

        // Modal untuk current image
        function openImageModal(src) {
            const modal = document.createElement('div');
            modal.style.cssText = `
                position: fixed;
                top: 0;
                left: 0;
                width: 100%;
                height: 100%;
                background: rgba(0,0,0,0.9);
                display: flex;
                align-items: center;
                justify-content: center;
                z-index: 9999;
                cursor: pointer;
            `;
            
            const img = document.createElement('img');
            img.src = src;
            img.style.cssText = 'max-width: 90%; max-height: 90%; border-radius: 8px;';
            
            modal.appendChild(img);
            modal.onclick = () => modal.remove();
            document.body.appendChild(modal);
        }
    </script>
    @endpush
</x-app-layout>