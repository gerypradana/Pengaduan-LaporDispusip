<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>LaporDispusip - Pengaduan Masyarakat Dinas Perpustakaan dan Kearsipan</title>

    <!-- Favicon -->
    <link rel="icon" type="image/png" href="{{ asset('image/logodispusip.png') }}">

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
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            min-height: 100vh;
        }

        /* Sidebar */
        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            height: 100vh;
            width: 280px;
            background: linear-gradient(180deg, #1a1a1a 0%, #2d2d2d 100%);
            padding: 30px 0;
            box-shadow: 4px 0 20px rgba(0, 0, 0, 0.1);
            z-index: 1000;
            transition: all 0.3s ease;
        }

        .sidebar-brand {
            padding: 0 30px 30px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            margin-bottom: 30px;
        }

        .sidebar-brand h3 {
            color: white;
            font-size: 22px;
            font-weight: 700;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .sidebar-brand .icon {
            width: 45px;
            height: 45px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 22px;
        }

        .sidebar-menu {
            list-style: none;
            padding: 0 15px;
        }

        .sidebar-menu li {
            margin-bottom: 8px;
        }

        .sidebar-menu a {
            display: flex;
            align-items: center;
            padding: 14px 20px;
            color: rgba(255, 255, 255, 0.7);
            text-decoration: none;
            border-radius: 12px;
            transition: all 0.3s ease;
            font-weight: 500;
            gap: 12px;
        }

        .sidebar-menu a i {
            width: 22px;
            font-size: 18px;
        }

        .sidebar-menu a:hover {
            background: rgba(255, 255, 255, 0.1);
            color: white;
            transform: translateX(5px);
        }

        .sidebar-menu a.active {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            box-shadow: 0 4px 15px rgba(102, 126, 234, 0.4);
        }

        /* Main Content */
        .main-content {
            margin-left: 280px;
            padding: 30px;
            min-height: 100vh;
            animation: fadeIn 0.5s ease-out;
        }

        /* Topbar */
        .topbar {
            background: white;
            border-radius: 16px;
            padding: 20px 30px;
            margin-bottom: 30px;
            box-shadow: 0 2px 20px rgba(0, 0, 0, 0.05);
            display: flex;
            justify-content: space-between;
            align-items: center;
            animation: slideDown 0.4s ease-out;
        }

        .topbar-left h4 {
            margin: 0;
            font-size: 24px;
            font-weight: 700;
            color: #1a1a1a;
        }

        .topbar-left p {
            margin: 4px 0 0;
            color: #666;
            font-size: 14px;
        }

        .topbar-right {
            display: flex;
            align-items: center;
            gap: 20px;
        }

        /* MODIFIKASI: Ganti user-info dan user-avatar dengan dropdown Bootstrap */
        .user-dropdown .dropdown-toggle {
            display: flex;
            align-items: center;
            gap: 12px;
            background: none;
            border: none;
            color: #1a1a1a;
        }

        .user-dropdown .dropdown-toggle:hover {
            color: #667eea;
        }

        .user-dropdown .dropdown-toggle::after {
            display: none;
            /* Sembunyikan panah default Bootstrap */
        }

        .user-info {
            text-align: right;
        }

        .user-info .name {
            font-weight: 600;
            color: #1a1a1a;
            font-size: 15px;
        }

        .user-info .role {
            font-size: 12px;
            color: #666;
            background: #f0f0f0;
            padding: 3px 10px;
            border-radius: 20px;
            display: inline-block;
            margin-top: 4px;
        }

        .user-avatar {
            width: 45px;
            height: 45px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 700;
            font-size: 18px;
        }

        /* Cards */
        .card {
            border: none;
            border-radius: 16px;
            box-shadow: 0 2px 20px rgba(0, 0, 0, 0.05);
            transition: box-shadow 0.3s ease;
            background: white;
        }

        .card:hover {
            box-shadow: 0 8px 30px rgba(0, 0, 0, 0.1);
        }

        /* Prevent modal content cards from hover effects */
        .modal .card,
        .modal .card:hover {
            box-shadow: none;
            transform: none;
        }

        .card-header {
            background: transparent;
            border-bottom: 1px solid #f0f0f0;
            padding: 20px 25px;
            font-weight: 600;
            font-size: 18px;
            color: #1a1a1a;
        }

        .card-body {
            padding: 25px;
        }

        /* Stats Cards */
        .stats-card {
            padding: 25px;
            border-radius: 16px;
            color: white;
            position: relative;
            overflow: hidden;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .stats-card::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -50%;
            width: 200px;
            height: 200px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
        }

        .stats-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
        }

        .stats-card .icon {
            width: 60px;
            height: 60px;
            background: rgba(255, 255, 255, 0.2);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 28px;
            margin-bottom: 15px;
        }

        .stats-card h3 {
            font-size: 36px;
            font-weight: 800;
            margin-bottom: 8px;
        }

        .stats-card p {
            opacity: 0.9;
            font-size: 15px;
            margin: 0;
        }

        /* Badges */
        .badge {
            padding: 6px 14px;
            border-radius: 20px;
            font-weight: 500;
            font-size: 12px;
        }

        /* Buttons */
        .btn {
            border-radius: 10px;
            padding: 10px 20px;
            font-weight: 500;
            transition: all 0.3s ease;
        }

        .btn-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(102, 126, 234, 0.4);
        }

        .btn-sm {
            padding: 6px 16px;
            font-size: 13px;
        }

        /* Table */
        .table {
            margin: 0;
        }

        .table thead th {
            background: #f8f9fa;
            border: none;
            font-weight: 600;
            color: #1a1a1a;
            padding: 15px;
            font-size: 14px;
        }

        .table tbody td {
            padding: 15px;
            vertical-align: middle;
            border-color: #f0f0f0;
            font-size: 14px;
        }

        .table tbody tr {
            transition: all 0.3s ease;
        }

        .table tbody tr:hover {
            background: #f8f9fa;
        }

        /* Alerts */
        .alert {
            border-radius: 12px;
            border: none;
            padding: 16px 20px;
            animation: slideDown 0.4s ease-out;
        }

        /* Animations */
        @keyframes fadeIn {
            from {
                opacity: 0;
            }

            to {
                opacity: 1;
            }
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

        /* Responsive */
        @media (max-width: 991px) {
            .sidebar {
                transform: translateX(-100%);
                z-index: 1050;
            }

            .sidebar.active {
                transform: translateX(0);
            }

            .main-content {
                margin-left: 0;
            }

            /* Sidebar overlay */
            .sidebar-overlay {
                display: none;
                position: fixed;
                inset: 0;
                background: rgba(0,0,0,0.5);
                z-index: 1040;
                backdrop-filter: blur(4px);
            }

            .sidebar-overlay.active {
                display: block;
            }

            /* Stats card adjustments */
            .stats-card h3 {
                font-size: 28px;
            }

            .stats-card .icon {
                width: 50px;
                height: 50px;
                font-size: 22px;
            }
        }

        @media (max-width: 767px) {
            .main-content {
                padding: 15px;
            }

            .topbar {
                padding: 12px 15px;
                border-radius: 12px;
                margin-bottom: 20px;
            }

            .topbar-left {
                flex: 1;
                min-width: 0;
            }

            .topbar-left h4 {
                font-size: 16px;
                white-space: nowrap;
                overflow: hidden;
                text-overflow: ellipsis;
            }

            .topbar-left p {
                font-size: 11px;
                white-space: nowrap;
                overflow: hidden;
                text-overflow: ellipsis;
                margin-bottom: 0;
            }

            .topbar-right {
                flex-shrink: 0;
            }

            /* Hide user name text on mobile, keep avatar only */
            .user-info {
                display: none;
            }

            .user-avatar {
                width: 38px;
                height: 38px;
                font-size: 15px;
            }

            /* Stats */
            .stats-card {
                padding: 18px;
            }

            .stats-card h3 {
                font-size: 24px;
            }

            .stats-card p {
                font-size: 13px;
            }

            .stats-card .icon {
                width: 45px;
                height: 45px;
                font-size: 20px;
                margin-bottom: 10px;
            }

            /* Cards */
            .card-header {
                padding: 15px 18px;
                font-size: 15px;
                flex-wrap: wrap;
                gap: 8px;
            }

            .card-body {
                padding: 15px;
            }

            /* Table adjustments */
            .table thead th {
                font-size: 12px;
                padding: 10px 8px;
                white-space: nowrap;
            }

            .table tbody td {
                font-size: 12px;
                padding: 10px 8px;
            }

            .btn-sm {
                padding: 5px 10px;
                font-size: 11px;
            }

            /* list-group on mobile */
            .list-group-item {
                padding: 12px 15px;
            }

            /* Profile page - Info user card responsive */
            .profile-info-card .user-avatar {
                display: flex;
                width: 80px;
                height: 80px;
                font-size: 36px;
            }

            .profile-info-card .card-body {
                padding: 20px 15px;
            }
        }

        @media (max-width: 576px) {
            .main-content {
                padding: 10px;
            }

            .topbar {
                padding: 10px 12px;
                margin-bottom: 15px;
                border-radius: 10px;
            }

            .topbar-left h4 {
                font-size: 14px;
            }

            .topbar-left p {
                font-size: 10px;
            }

            .sidebar-toggle {
                font-size: 20px;
                margin-right: 8px;
                padding: 4px;
            }

            /* Make stats 2x2 grid on small mobile */
            .stats-card h3 {
                font-size: 20px;
            }

            .stats-card p {
                font-size: 11px;
            }

            .stats-card .icon {
                width: 40px;
                height: 40px;
                font-size: 18px;
                margin-bottom: 8px;
            }

            .stats-card {
                padding: 14px;
            }

            /* Profile page small mobile */
            .profile-info-card .user-avatar {
                width: 70px;
                height: 70px;
                font-size: 32px;
            }

            .profile-info-card h5 {
                font-size: 16px;
            }

            .profile-info-card .badge {
                font-size: 12px !important;
            }
        }

        /* Hamburger toggle button */
        .sidebar-toggle {
            display: none;
            background: none;
            border: none;
            font-size: 22px;
            color: #1a1a1a;
            cursor: pointer;
            padding: 6px;
            border-radius: 8px;
            transition: all 0.2s ease;
            margin-right: 10px;
        }

        .sidebar-toggle:hover {
            background: rgba(102, 126, 234, 0.1);
            color: #667eea;
        }

        @media (max-width: 991px) {
            .sidebar-toggle {
                display: flex;
                align-items: center;
                justify-content: center;
            }
        }

        /* Close btn inside sidebar for mobile */
        .sidebar-close {
            display: none;
            position: absolute;
            top: 15px;
            right: 15px;
            background: rgba(255,255,255,0.1);
            border: none;
            color: rgba(255,255,255,0.7);
            font-size: 20px;
            width: 36px;
            height: 36px;
            border-radius: 10px;
            cursor: pointer;
            align-items: center;
            justify-content: center;
            transition: all 0.2s ease;
        }

        .sidebar-close:hover {
            background: rgba(255,255,255,0.2);
            color: white;
        }

        @media (max-width: 991px) {
            .sidebar-close {
                display: flex;
            }
        }
    </style>

    @stack('styles')
</head>

<body>
    <!-- Sidebar Overlay (for mobile) -->
    <div class="sidebar-overlay" id="sidebarOverlay"></div>

    <!-- Sidebar -->
    <aside class="sidebar" id="sidebar">
        <button class="sidebar-close" id="sidebarClose">
            <i class="fas fa-times"></i>
        </button>
        <div class="sidebar-brand">
            <h3>
                <img src="{{ asset('image/logodispusip.png') }}" alt="Logo"
                    style="width: 50px; height: 50px; object-fit: contain;">
                <span>LaporDispusip</span>
            </h3>
        </div>

        <ul class="sidebar-menu">
            {{ $sidebar }}
        </ul>
    </aside>

    <!-- Main Content -->
    <main class="main-content">
        <!-- Topbar -->
        <div class="topbar">
            <div class="topbar-left d-flex align-items-center">
                <button class="sidebar-toggle" id="sidebarToggle">
                    <i class="fas fa-bars"></i>
                </button>
                <div>
                    <h4>{{ $header ?? 'Dashboard' }}</h4>
                    <p>{{ $subtitle ?? 'Selamat datang di sistem pengaduan masyarakat' }}</p>
                </div>
            </div>
            <div class="topbar-right">
                <!-- MODIFIKASI: Bungkus dalam Dropdown Bootstrap -->
                <div class="dropdown user-dropdown">
                    <button class="dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                        <div class="user-info">
                            <div class="name">{{ auth()->user()->name }}</div>
                            <div class="role">
                                @if(auth()->user()->isAdmin())
                                    Admin
                                @elseif(auth()->user()->isPetugas())
                                    Petugas
                                @else
                                    User
                                @endif
                            </div>
                        </div>
                        <div class="user-avatar">
                            {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                        </div>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li><a class="dropdown-item" href="{{ route('profile.edit') }}"><i class="fas fa-user me-2"></i>
                                Profile</a></li>
                        <li>
                            <hr class="dropdown-divider">
                        </li>
                        <!-- Tombol untuk memicu Modal -->
                        <li><a class="dropdown-item" href="#" data-bs-toggle="modal" data-bs-target="#logoutModal"><i
                                    class="fas fa-sign-out-alt me-2"></i> Log Out</a></li>
                    </ul>
                </div>
            </div>
        </div>

        <!-- Content -->
        {{ $slot }}
    </main>

    <!-- MODIFIKASI: Tambahkan Form Logout Tersembunyi -->
    <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
        @csrf
    </form>

    <!-- MODIFIKASI: Tambahkan Modal Konfirmasi Logout -->
    <div class="modal fade" id="logoutModal" tabindex="-1" aria-labelledby="logoutModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="logoutModalLabel">Konfirmasi Logout</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    Apakah Anda yakin ingin keluar dari sistem?
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <!-- Tombol ini akan submit form logout -->
                    <button type="button" class="btn btn-danger"
                        onclick="document.getElementById('logout-form').submit()">Ya, Keluar</button>
                </div>
            </div>
        </div>
    </div>

    <!-- MODIFIKASI: Pastikan Bootstrap JS sudah ada -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Sidebar Toggle Script -->
    <script>
        (function() {
            const sidebar = document.getElementById('sidebar');
            const overlay = document.getElementById('sidebarOverlay');
            const toggleBtn = document.getElementById('sidebarToggle');
            const closeBtn = document.getElementById('sidebarClose');

            function openSidebar() {
                sidebar.classList.add('active');
                overlay.classList.add('active');
                document.body.style.overflow = 'hidden';
            }

            function closeSidebar() {
                sidebar.classList.remove('active');
                overlay.classList.remove('active');
                document.body.style.overflow = '';
            }

            if (toggleBtn) toggleBtn.addEventListener('click', openSidebar);
            if (closeBtn) closeBtn.addEventListener('click', closeSidebar);
            if (overlay) overlay.addEventListener('click', closeSidebar);

            // Close sidebar on link click (mobile)
            const sidebarLinks = document.querySelectorAll('.sidebar-menu a');
            sidebarLinks.forEach(link => {
                link.addEventListener('click', function() {
                    if (window.innerWidth <= 991) {
                        closeSidebar();
                    }
                });
            });

            // Handle resize
            window.addEventListener('resize', function() {
                if (window.innerWidth > 991) {
                    closeSidebar();
                }
            });
        })();
    </script>
    @stack('scripts')
</body>

</html>