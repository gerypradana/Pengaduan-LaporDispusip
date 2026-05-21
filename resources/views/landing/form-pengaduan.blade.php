<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LaporDispusip - Pengaduan Masyarakat Dinas Perpustakaan dan Kearsipan</title>

    <!-- Favicon -->


    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap"
        rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 40px 20px;
        }

        .form-container {
            max-width: 800px;
            margin: 0 auto;
            animation: fadeInUp 0.6s ease-out;
        }

        .form-card {
            background: white;
            border-radius: 24px;
            padding: 50px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
        }

        .form-header {
            text-align: center;
            margin-bottom: 40px;
        }

        .form-logo {
            width: 80px;
            height: 80px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
            animation: pulse 2s infinite;
        }

        .form-logo i {
            font-size: 40px;
            color: white;
        }

        .form-header h2 {
            font-size: 32px;
            font-weight: 800;
            color: #1a1a1a;
            margin-bottom: 10px;
        }

        .form-header p {
            color: #666;
            font-size: 16px;
        }

        .form-label {
            font-weight: 600;
            color: #1a1a1a;
            margin-bottom: 10px;
            font-size: 15px;
        }

        .form-control,
        .form-select {
            border: 2px solid #e0e0e0;
            border-radius: 12px;
            padding: 14px 18px;
            font-size: 15px;
            transition: all 0.3s ease;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 4px rgba(102, 126, 234, 0.1);
            transform: translateY(-2px);
        }

        textarea.form-control {
            min-height: 150px;
            resize: vertical;
        }

        .btn-submit {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            border-radius: 12px;
            padding: 16px;
            font-weight: 700;
            font-size: 16px;
            color: white;
            transition: all 0.3s ease;
            box-shadow: 0 6px 20px rgba(102, 126, 234, 0.4);
        }

        .btn-submit:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(102, 126, 234, 0.5);
        }

        .btn-back {
            background: white;
            border: 2px solid #e0e0e0;
            border-radius: 12px;
            padding: 16px;
            font-weight: 600;
            font-size: 16px;
            color: #666;
            transition: all 0.3s ease;
        }

        .btn-back:hover {
            border-color: #667eea;
            color: #667eea;
            transform: translateY(-2px);
        }

        .alert {
            border-radius: 12px;
            border: none;
            padding: 16px 20px;
            animation: slideDown 0.4s ease-out;
        }

        .info-box {
            background: #f8f9ff;
            border-left: 4px solid #667eea;
            border-radius: 12px;
            padding: 20px;
            margin-bottom: 30px;
        }

        .info-box i {
            color: #667eea;
            font-size: 24px;
            margin-right: 15px;
        }

        .info-box p {
            margin: 0;
            color: #666;
            line-height: 1.6;
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes slideDown {
            from {
                opacity: 0;
                transform: translateY(-20px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes pulse {

            0%,
            100% {
                transform: scale(1);
            }

            50% {
                transform: scale(1.05);
            }
        }

        .file-input-wrapper {
            position: relative;
            overflow: hidden;
            display: inline-block;
            width: 100%;
        }

        .file-input-wrapper input[type=file] {
            position: absolute;
            left: -9999px;
        }

        .file-input-label {
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 40px 20px;
            border: 2px dashed #e0e0e0;
            border-radius: 12px;
            cursor: pointer;
            transition: all 0.3s ease;
            background: #f8f9fa;
        }

        .file-input-label:hover {
            border-color: #667eea;
            background: #f8f9ff;
        }

        .file-input-label i {
            font-size: 32px;
            color: #667eea;
            margin-right: 15px;
        }

        .file-name {
            margin-top: 10px;
            font-size: 14px;
            color: #666;
            font-style: italic;
        }

        /* New Styles for Added Content */
        .stats-container {
            display: flex;
            justify-content: space-between;
            margin-bottom: 30px;
            gap: 15px;
        }

        .stat-card {
            flex: 1;
            background: linear-gradient(135deg, #f8f9ff 0%, #f0f2ff 100%);
            border-radius: 12px;
            padding: 20px;
            text-align: center;
            transition: all 0.3s ease;
        }

        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(102, 126, 234, 0.1);
        }

        .stat-number {
            font-size: 28px;
            font-weight: 700;
            color: #667eea;
            margin-bottom: 5px;
        }

        .stat-label {
            font-size: 14px;
            color: #666;
        }

        .how-it-works {
            background: #f8f9ff;
            border-radius: 12px;
            padding: 25px;
            margin-bottom: 30px;
        }

        .how-it-works h3 {
            font-size: 20px;
            font-weight: 700;
            color: #1a1a1a;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
        }

        .how-it-works h3 i {
            color: #667eea;
            margin-right: 10px;
        }

        .steps-container {
            display: flex;
            justify-content: space-between;
        }

        .step {
            flex: 1;
            text-align: center;
            position: relative;
            padding: 0 10px;
        }

        .step:not(:last-child)::after {
            content: '';
            position: absolute;
            top: 25px;
            right: -15px;
            width: 30px;
            height: 2px;
            background: #e0e0e0;
        }

        .step-icon {
            width: 50px;
            height: 50px;
            background: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 15px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
        }

        .step-icon i {
            color: #667eea;
            font-size: 20px;
        }

        .step-title {
            font-weight: 600;
            font-size: 14px;
            color: #1a1a1a;
            margin-bottom: 5px;
        }

        .step-desc {
            font-size: 12px;
            color: #666;
        }

        .categories-container {
            margin-bottom: 30px;
        }

        .categories-container h3 {
            font-size: 20px;
            font-weight: 700;
            color: #1a1a1a;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
        }

        .categories-container h3 i {
            color: #667eea;
            margin-right: 10px;
        }

        .category-tags {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
        }

        .category-tag {
            background: #f0f2ff;
            color: #667eea;
            padding: 8px 15px;
            border-radius: 20px;
            font-size: 14px;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .category-tag:hover {
            background: #667eea;
            color: white;
            transform: translateY(-2px);
        }

        @media (max-width: 768px) {
            .form-card {
                padding: 30px 20px;
            }

            .form-header h2 {
                font-size: 24px;
            }

            .stats-container {
                flex-direction: column;
            }

            .steps-container {
                flex-direction: column;
                gap: 20px;
            }

            .step:not(:last-child)::after {
                display: none;
            }
        }
    </style>
</head>

<body>
    <div class="form-container">
        <div class="form-card">
            <div class="form-header">
                <div class="form-logo">
                    <i class="fas fa-file-alt"></i>
                </div>
                <h2>Buat Laporan Pengaduan</h2>
                <p>Sampaikan keluhan Anda, kami akan menindaklanjuti</p>
            </div>

            <!-- Statistics Section -->
            <div class="stats-container">
                <div class="stat-card">
                    <div class="stat-number">1,247</div>
                    <div class="stat-label">Pengaduan Diterima</div>
                </div>
                <div class="stat-card">
                    <div class="stat-number">892</div>
                    <div class="stat-label">Sedang Diproses</div>
                </div>
                <div class="stat-card">
                    <div class="stat-number">1,103</div>
                    <div class="stat-label">Telah Diselesaikan</div>
                </div>
            </div>

            <!-- How It Works Section -->
            <div class="how-it-works">
                <h3><i class="fas fa-question-circle"></i> Cara Kerja Sistem</h3>
                <div class="steps-container">
                    <div class="step">
                        <div class="step-icon">
                            <i class="fas fa-edit"></i>
                        </div>
                        <div class="step-title">Isi Form</div>
                        <div class="step-desc">Lengkapi data pengaduan Anda</div>
                    </div>
                    <div class="step">
                        <div class="step-icon">
                            <i class="fas fa-user-check"></i>
                        </div>
                        <div class="step-title">Login/Daftar</div>
                        <div class="step-desc">Verifikasi identitas Anda</div>
                    </div>
                    <div class="step">
                        <div class="step-icon">
                            <i class="fas fa-paper-plane"></i>
                        </div>
                        <div class="step-title">Kirim Laporan</div>
                        <div class="step-desc">Laporan akan diproses tim kami</div>
                    </div>
                    <div class="step">
                        <div class="step-icon">
                            <i class="fas fa-check-circle"></i>
                        </div>
                        <div class="step-title">Dapatkan Update</div>
                        <div class="step-desc">Pantau status laporan Anda</div>
                    </div>
                </div>
            </div>

            <!-- Categories Section -->
            <div class="categories-container">
                <h3><i class="fas fa-tags"></i> Kategori Populer</h3>
                <div class="category-tags">
                    <div class="category-tag" onclick="addCategoryToTitle('Jalan Rusak')">Jalan Rusak</div>
                    <div class="category-tag" onclick="addCategoryToTitle('Sampah')">Sampah</div>
                    <div class="category-tag" onclick="addCategoryToTitle('Penerangan Jalan')">Penerangan Jalan</div>
                    <div class="category-tag" onclick="addCategoryToTitle('Drainase')">Drainase</div>
                    <div class="category-tag" onclick="addCategoryToTitle('Parkir Liar')">Parkir Liar</div>
                    <div class="category-tag" onclick="addCategoryToTitle('Kebisingan')">Kebisingan</div>
                    <div class="category-tag" onclick="addCategoryToTitle('Fasilitas Umum')">Fasilitas Umum</div>
                    <div class="category-tag" onclick="addCategoryToTitle('Lainnya')">Lainnya</div>
                </div>
            </div>

            <!-- Info Box -->
            <div class="info-box">
                <div class="d-flex align-items-start">
                    <i class="fas fa-info-circle"></i>
                    <div>
                        <p><strong>Informasi:</strong> Anda akan diminta untuk login/daftar setelah mengisi form ini.
                            Data yang Anda isi akan tersimpan dan otomatis terkirim setelah Anda login.</p>
                    </div>
                </div>
            </div>

            @if (session('error'))
                <div class="alert alert-danger mb-4">
                    <i class="fas fa-exclamation-circle me-2"></i>{{ session('error') }}
                </div>
            @endif

            <form action="{{ route('pengaduan.store-temp') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <!-- Judul Laporan -->
                <div class="mb-4">
                    <label for="judul" class="form-label">
                        <i class="fas fa-heading me-2"></i>Judul Laporan
                    </label>
                    <input type="text" class="form-control @error('judul') is-invalid @enderror" id="judul" name="judul"
                        value="{{ old('judul') }}" placeholder="Isi Judul Laporan Anda" maxlength="200" required>
                    @error('judul')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Isi Laporan -->
                <div class="mb-4">
                    <label for="isi" class="form-label">
                        <i class="fas fa-align-left me-2"></i>Isi Laporan
                    </label>
                    <textarea class="form-control @error('isi') is-invalid @enderror" id="isi" name="isi" rows="6"
                        placeholder="Jelaskan masalah yang Anda adukan secara detail (minimal 20 karakter)"
                        required>{{ old('isi') }}</textarea>
                    <small class="text-muted d-block mt-2">
                        <i class="fas fa-info-circle me-1"></i>Jelaskan kronologi kejadian dengan lengkap dan jelas
                    </small>
                    @error('isi')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Lokasi Kejadian -->
                <div class="mb-4">
                    <label for="lokasi" class="form-label">
                        <i class="fas fa-map-marker-alt me-2"></i>Lokasi Kejadian
                    </label>
                    <input type="text" class="form-control @error('lokasi') is-invalid @enderror" id="lokasi"
                        name="lokasi" value="{{ old('lokasi') }}"
                        placeholder="Contoh: Jl. Merdeka No. 123, Jakarta Pusat" maxlength="255" required>
                    <small class="text-muted d-block mt-2">
                        <i class="fas fa-info-circle me-1"></i>Tuliskan alamat lengkap lokasi kejadian
                    </small>
                    @error('lokasi')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Upload Bukti Foto -->
                <div class="mb-4">
                    <label class="form-label">
                        <i class="fas fa-camera me-2"></i>Bukti Foto <span class="text-muted">(Opsional)</span>
                    </label>
                    <div class="file-input-wrapper">
                        <input type="file" id="bukti_foto" name="bukti_foto"
                            accept="image/jpeg,image/png,image/jpg,image/webp" onchange="displayFileName(this)">
                        <label for="bukti_foto" class="file-input-label">
                            <i class="fas fa-cloud-upload-alt"></i>
                            <div>
                                <strong>Klik untuk upload foto</strong>
                                <p class="mb-0 text-muted">JPG, PNG, WEBP (Max. 2MB)</p>
                            </div>
                        </label>
                    </div>
                    <div id="fileName" class="file-name"></div>
                    @error('bukti_foto')
                        <div class="text-danger mt-2" style="font-size: 14px;">
                            <i class="fas fa-exclamation-circle me-1"></i>{{ $message }}
                        </div>
                    @enderror
                </div>

                <!-- Buttons -->
                <div class="row g-3 mt-4">
                    <div class="col-md-6">
                        <a href="{{ route('home') }}" class="btn btn-back w-100">
                            <i class="fas fa-arrow-left me-2"></i>Kembali
                        </a>
                    </div>
                    <div class="col-md-6">
                        <button type="submit" class="btn btn-submit w-100">
                            <i class="fas fa-paper-plane me-2"></i>Lanjutkan
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        // ========================================
        // CHARACTER COUNTER
        // ========================================
        const isiTextarea = document.getElementById('isi');

        // Create character counter element
        const charInfo = document.createElement('small');
        charInfo.className = 'text-muted d-block mt-2';
        charInfo.innerHTML = '<i class="fas fa-keyboard me-1"></i>0 karakter (minimal 20)';

        // Insert after textarea's next sibling (the small info text)
        const nextEl = isiTextarea.nextElementSibling;
        if (nextEl && nextEl.classList.contains('text-muted')) {
            nextEl.parentNode.insertBefore(charInfo, nextEl.nextSibling);
        }

        isiTextarea.addEventListener('input', function () {
            const length = this.value.length;
            charInfo.innerHTML = `<i class="fas fa-keyboard me-1"></i>${length} karakter (minimal 20)`;

            if (length >= 20) {
                charInfo.classList.remove('text-muted');
                charInfo.classList.add('text-success');
            } else {
                charInfo.classList.remove('text-success');
                charInfo.classList.add('text-muted');
            }
        });

        // ========================================
        // FILE UPLOAD WITH PREVIEW
        // ========================================
        const fileInput = document.getElementById('bukti_foto');
        const fileNameDisplay = document.getElementById('fileName');

        function formatFileSize(bytes) {
            if (bytes === 0) return '0 Bytes';
            const k = 1024;
            const sizes = ['Bytes', 'KB', 'MB'];
            const i = Math.floor(Math.log(bytes) / Math.log(k));
            return Math.round(bytes / Math.pow(k, i) * 100) / 100 + ' ' + sizes[i];
        }

        function displayFileName(input) {
            if (input.files && input.files[0]) {
                const file = input.files[0];

                // Validate file type
                const validTypes = ['image/jpeg', 'image/png', 'image/jpg', 'image/webp', 'image/gif'];
                if (!validTypes.includes(file.type)) {
                    alert('Format file tidak didukung. Gunakan JPEG, PNG, JPG, WEBP, atau GIF');
                    input.value = '';
                    fileNameDisplay.innerHTML = '';
                    return;
                }

                // Validate file size (5MB)
                const maxSize = 5 * 1024 * 1024;
                if (file.size > maxSize) {
                    alert('Ukuran file terlalu besar. Maksimal 5MB');
                    input.value = '';
                    fileNameDisplay.innerHTML = '';
                    return;
                }

                fileNameDisplay.innerHTML = `<i class="fas fa-check-circle text-success me-2"></i>File terpilih: <strong>${file.name}</strong> (${formatFileSize(file.size)})`;
            } else {
                fileNameDisplay.innerHTML = '';
            }
        }

        // Add event listener to file input
        fileInput.addEventListener('change', function () {
            displayFileName(this);
        });

        // ========================================
        // CATEGORY SELECTION FUNCTION
        // ========================================
        function addCategoryToTitle(category) {
            const judulInput = document.getElementById('judul');

            // If the input is empty or only contains placeholder text
            if (!judulInput.value || judulInput.value === '') {
                judulInput.value = category + ' - ';
            } else {
                // If there's already content, just add the category at the beginning
                judulInput.value = category + ' - ' + judulInput.value;
            }

            // Focus on the input field after adding the category
            judulInput.focus();

            // Move cursor to the end of the text
            judulInput.setSelectionRange(judulInput.value.length, judulInput.value.length);
        }
    </script>
</body>

</html>
