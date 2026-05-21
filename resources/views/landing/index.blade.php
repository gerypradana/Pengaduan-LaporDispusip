<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Portal resmi pengaduan masyarakat Dinas Perpustakaan dan Kearsipan. Sampaikan aspirasi dan keluhan Anda.">
    <title>LaporDispusip - Pengaduan Masyarakat Dinas Perpustakaan dan Kearsipan</title>

    <!-- Favicon -->
    <link rel="icon" type="image/png" href="{{ asset('image/logodispusip.png') }}">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">

    <style>
        :root {
            --purple-dark:  #4c1d95;
            --purple-main:  #667eea;
            --purple-mid:   #764ba2;
            --purple-light: #a78bfa;
            --white:        #ffffff;
            --off-white:    #f5f3ff;
            --text-dark:    #1e1b4b;
            --text-grey:    #6b7280;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }

        html { scroll-behavior: smooth; }

        body {
            font-family: 'Inter', sans-serif;
            overflow-x: hidden;
            color: var(--text-dark);
        }

        /* ===== NAVBAR ===== */
        .navbar {
            padding: 12px 0;
            background: rgba(255, 255, 255, 0.97);
            backdrop-filter: blur(12px);
            box-shadow: 0 2px 24px rgba(102, 126, 234, 0.12);
            position: fixed;
            width: 100%;
            top: 0;
            z-index: 999;
            animation: slideDown 0.5s ease-out;
            transition: all 0.3s ease;
        }

        .navbar.scrolled {
            box-shadow: 0 4px 30px rgba(102, 126, 234, 0.2);
        }

        .navbar-brand {
            font-size: 22px;
            font-weight: 800;
            color: var(--text-dark) !important;
            display: flex;
            align-items: center;
            gap: 12px;
            letter-spacing: -0.5px;
        }

        .navbar-brand img {
            width: 52px;
            height: 52px;
            object-fit: contain;
            border-radius: 10px;
        }

        .brand-text span {
            display: block;
            font-size: 11px;
            font-weight: 400;
            color: var(--text-grey);
            letter-spacing: 0.5px;
        }

        .nav-link {
            color: var(--text-grey) !important;
            font-weight: 500;
            margin: 0 6px;
            padding: 8px 4px !important;
            transition: all 0.3s ease;
            position: relative;
        }

        .nav-link::after {
            content: '';
            position: absolute;
            bottom: 2px;
            left: 0;
            width: 0;
            height: 2px;
            background: linear-gradient(90deg, var(--purple-main), var(--purple-mid));
            border-radius: 2px;
            transition: width 0.3s ease;
        }

        .nav-link:hover, .nav-link.active-link {
            color: var(--purple-main) !important;
        }

        .nav-link:hover::after, .nav-link.active-link::after {
            width: 100%;
        }

        .btn-login {
            padding: 9px 22px;
            border-radius: 10px;
            font-weight: 600;
            font-size: 14px;
            border: 2px solid var(--purple-main);
            color: var(--purple-main);
            background: transparent;
            transition: all 0.3s ease;
        }

        .btn-login:hover {
            background: var(--purple-main);
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 6px 16px rgba(102,126,234,0.3);
        }

        .btn-register {
            padding: 9px 22px;
            border-radius: 10px;
            font-weight: 600;
            font-size: 14px;
            background: linear-gradient(135deg, var(--purple-main) 0%, var(--purple-mid) 100%);
            color: white;
            border: none;
            transition: all 0.3s ease;
        }

        .btn-register:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(118, 75, 162, 0.4);
            color: white;
        }

        /* ===== HERO ===== */
        .hero {
            position: relative;
            min-height: 100vh;
            display: flex;
            align-items: center;
            overflow: hidden;
            padding-top: 80px;
        }

        .hero-bg {
            position: absolute;
            inset: 0;
            background-image: url("{{ asset('image/kantordispusip.jpg') }}");
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
            transform: scale(1.05);
            transition: transform 0.5s ease;
        }

        /* Purple gradient overlay */
        .hero-overlay {
            position: absolute;
            inset: 0;
            background: linear-gradient(
                135deg,
                rgba(76, 29, 149, 0.88) 0%,
                rgba(102, 126, 234, 0.82) 50%,
                rgba(118, 75, 162, 0.88) 100%
            );
        }

        /* Decorative blobs */
        .hero::before {
            content: '';
            position: absolute;
            top: -10%;
            right: -10%;
            width: 550px;
            height: 550px;
            background: radial-gradient(circle, rgba(255,255,255,0.08) 0%, transparent 70%);
            border-radius: 50%;
            z-index: 2;
            animation: float 8s ease-in-out infinite;
        }

        .hero::after {
            content: '';
            position: absolute;
            bottom: -15%;
            left: -10%;
            width: 450px;
            height: 450px;
            background: radial-gradient(circle, rgba(255,255,255,0.06) 0%, transparent 70%);
            border-radius: 50%;
            z-index: 2;
            animation: float 10s ease-in-out infinite reverse;
        }

        .hero-content {
            position: relative;
            z-index: 5;
            color: white;
            animation: fadeInUp 0.9s ease-out;
        }

        .hero-badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: rgba(255,255,255,0.15);
            backdrop-filter: blur(8px);
            border: 1px solid rgba(255,255,255,0.2);
            color: rgba(255,255,255,0.95);
            padding: 8px 20px;
            border-radius: 50px;
            font-size: 13px;
            font-weight: 500;
            margin-bottom: 28px;
        }

        .hero-badge i { color: #fbbf24; }

        .hero h1 {
            font-size: clamp(2.2rem, 5vw, 3.8rem);
            font-weight: 900;
            line-height: 1.15;
            margin-bottom: 20px;
            text-shadow: 0 2px 20px rgba(0,0,0,0.3);
        }

        .hero h1 .highlight {
            background: linear-gradient(135deg, #fbbf24, #f59e0b);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .hero p {
            font-size: 1.1rem;
            color: rgba(255,255,255,0.85);
            line-height: 1.8;
            margin-bottom: 40px;
            max-width: 500px;
        }

        .hero-actions {
            display: flex;
            flex-wrap: wrap;
            gap: 16px;
        }

        .btn-hero-primary {
            padding: 16px 38px;
            border-radius: 12px;
            font-weight: 700;
            font-size: 16px;
            background: white;
            color: var(--purple-main);
            border: none;
            box-shadow: 0 10px 35px rgba(0,0,0,0.25);
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 10px;
        }

        .btn-hero-primary:hover {
            transform: translateY(-4px);
            box-shadow: 0 16px 45px rgba(0,0,0,0.35);
            color: var(--purple-mid);
        }

        .btn-hero-outline {
            padding: 15px 30px;
            border-radius: 12px;
            font-weight: 600;
            font-size: 16px;
            background: transparent;
            color: white;
            border: 2px solid rgba(255,255,255,0.4);
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 10px;
        }

        .btn-hero-outline:hover {
            background: rgba(255,255,255,0.15);
            border-color: rgba(255,255,255,0.7);
            color: white;
            transform: translateY(-4px);
        }

        /* Hero Stat Cards */
        .hero-stats {
            position: relative;
            z-index: 5;
            display: flex;
            flex-direction: column;
            gap: 20px;
            animation: fadeInUp 1.1s ease-out 0.3s both;
        }

        .stat-card-hero {
            background: rgba(255,255,255,0.12);
            backdrop-filter: blur(15px);
            border: 1px solid rgba(255,255,255,0.2);
            border-radius: 18px;
            padding: 24px 28px;
            color: white;
            display: flex;
            align-items: center;
            gap: 18px;
            transition: all 0.3s ease;
        }

        .stat-card-hero:hover {
            background: rgba(255,255,255,0.18);
            transform: translateX(-5px);
        }

        .stat-icon-hero {
            width: 55px;
            height: 55px;
            background: linear-gradient(135deg, rgba(251,191,36,0.8), rgba(245,158,11,0.8));
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            flex-shrink: 0;
        }

        .stat-card-hero .num {
            font-size: 30px;
            font-weight: 900;
            line-height: 1;
        }

        .stat-card-hero .lbl {
            font-size: 13px;
            color: rgba(255,255,255,0.75);
            margin-top: 3px;
        }

        /* Scrolling indicator */
        .scroll-hint {
            position: absolute;
            bottom: 35px;
            left: 50%;
            transform: translateX(-50%);
            z-index: 5;
            text-align: center;
            color: rgba(255,255,255,0.6);
            animation: bounce 2.5s infinite;
        }

        .scroll-hint i { font-size: 22px; }

        /* ===== SECTION BASE ===== */
        .section-header {
            text-align: center;
            margin-bottom: 65px;
        }

        .section-label {
            display: inline-block;
            background: linear-gradient(135deg, rgba(102,126,234,0.1), rgba(118,75,162,0.1));
            color: var(--purple-main);
            font-size: 12px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 2.5px;
            padding: 8px 20px;
            border-radius: 50px;
            border: 1px solid rgba(102,126,234,0.25);
            margin-bottom: 16px;
        }

        .section-header h2 {
            font-size: clamp(1.8rem, 3.5vw, 2.8rem);
            font-weight: 800;
            color: var(--text-dark);
            line-height: 1.2;
            margin-bottom: 14px;
        }

        .section-header p {
            font-size: 17px;
            color: var(--text-grey);
            max-width: 540px;
            margin: 0 auto;
            line-height: 1.7;
        }

        /* ===== TENTANG ===== */
        .tentang {
            padding: 110px 0;
            background: var(--off-white);
        }

        .info-card {
            background: white;
            border-radius: 24px;
            padding: 40px;
            height: 100%;
            box-shadow: 0 8px 40px rgba(102,126,234,0.08);
            border: 1px solid rgba(102,126,234,0.08);
            transition: all 0.3s ease;
        }

        .info-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 16px 50px rgba(102,126,234,0.15);
        }

        .info-icon {
            width: 65px;
            height: 65px;
            background: linear-gradient(135deg, var(--purple-main), var(--purple-mid));
            border-radius: 18px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 28px;
            color: white;
            margin-bottom: 22px;
        }

        .info-card h4 {
            font-size: 20px;
            font-weight: 800;
            color: var(--text-dark);
            margin-bottom: 12px;
        }

        .info-card p {
            color: var(--text-grey);
            line-height: 1.75;
            font-size: 15px;
            margin: 0;
        }

        .about-main-box {
            background: linear-gradient(135deg, var(--purple-dark) 0%, var(--purple-mid) 100%);
            border-radius: 28px;
            padding: 50px 45px;
            color: white;
            position: relative;
            overflow: hidden;
        }

        .about-main-box::before {
            content: '';
            position: absolute;
            top: -40px;
            right: -40px;
            width: 200px;
            height: 200px;
            background: rgba(255,255,255,0.07);
            border-radius: 50%;
        }

        .about-main-box::after {
            content: '';
            position: absolute;
            bottom: -60px;
            left: -30px;
            width: 250px;
            height: 250px;
            background: rgba(255,255,255,0.05);
            border-radius: 50%;
        }

        .about-main-box h3 {
            font-size: 26px;
            font-weight: 800;
            margin-bottom: 16px;
            position: relative;
            z-index: 2;
        }

        .about-main-box p {
            font-size: 15px;
            color: rgba(255,255,255,0.8);
            line-height: 1.8;
            position: relative;
            z-index: 2;
        }

        /* ===== ALUR PELAPORAN ===== */
        .alur {
            padding: 110px 0;
            background: white;
        }

        .step-timeline {
            position: relative;
        }

        /* Horizontal connecting line */
        .step-timeline::before {
            content: '';
            position: absolute;
            top: 55px;
            left: 10%;
            width: 80%;
            height: 3px;
            background: linear-gradient(90deg, var(--purple-main), var(--purple-mid));
            border-radius: 3px;
            opacity: 0.2;
        }

        .step-card {
            background: white;
            border-radius: 22px;
            padding: 38px 28px;
            text-align: center;
            box-shadow: 0 8px 35px rgba(0,0,0,0.06);
            transition: all 0.35s ease;
            position: relative;
            border: 2px solid transparent;
            height: 100%;
        }

        .step-card:hover {
            transform: translateY(-10px);
            border-color: rgba(102,126,234,0.3);
            box-shadow: 0 20px 50px rgba(102,126,234,0.15);
        }

        .step-num-ring {
            width: 70px;
            height: 70px;
            border-radius: 50%;
            margin: 0 auto 28px;
            position: relative;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .step-num-ring::before {
            content: '';
            position: absolute;
            inset: 0;
            border-radius: 50%;
            padding: 3px;
            background: linear-gradient(135deg, var(--purple-main), var(--purple-mid));
            -webkit-mask: linear-gradient(#fff 0 0) content-box, linear-gradient(#fff 0 0);
            mask: linear-gradient(#fff 0 0) content-box, linear-gradient(#fff 0 0);
            -webkit-mask-composite: xor;
            mask-composite: exclude;
        }

        .step-inner {
            width: 100%;
            height: 100%;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--purple-main), var(--purple-mid));
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 26px;
            font-weight: 900;
            color: white;
        }

        .step-badge {
            position: absolute;
            top: -8px;
            right: -8px;
            width: 28px;
            height: 28px;
            background: #fbbf24;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 12px;
            font-weight: 800;
            color: white;
            border: 3px solid white;
            box-shadow: 0 2px 8px rgba(0,0,0,0.15);
        }

        .step-card h4 {
            font-size: 19px;
            font-weight: 800;
            color: var(--text-dark);
            margin-bottom: 12px;
        }

        .step-card p {
            color: var(--text-grey);
            font-size: 14px;
            line-height: 1.7;
            margin: 0;
        }

        .step-icon-area {
            font-size: 30px;
            color: var(--purple-main);
            margin-bottom: 12px;
            transition: all 0.3s;
        }

        .step-card:hover .step-icon-area {
            transform: scale(1.15) rotate(-5deg);
        }

        /* ===== GALERI ===== */
        .galeri {
            padding: 110px 0;
            background: var(--off-white);
        }

        .gallery-card {
            border-radius: 18px;
            overflow: hidden;
            border: 1px solid rgba(0,0,0,0.05);
            background: white;
            box-shadow: 0 8px 30px rgba(102,126,234,0.08);
            transition: all 0.3s ease;
            height: 100%;
            display: flex;
            flex-direction: column;
        }

        .gallery-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 15px 40px rgba(102,126,234,0.2);
        }

        .gallery-img-wrapper {
            position: relative;
            width: 100%;
            padding-top: 65%; /* Tentukan aspect ratio yang seragam */
            overflow: hidden;
        }

        .gallery-img-wrapper img {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            object-fit: cover; /* Memotong gambar agar proporsional tanpa gepeng */
            transition: transform 0.5s ease;
        }

        .gallery-card:hover .gallery-img-wrapper img {
            transform: scale(1.08);
        }

        .gallery-card-body {
            padding: 25px;
            text-align: center;
            flex-grow: 1;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .gallery-card-body h4 {
            font-size: 18px;
            font-weight: 700;
            margin-bottom: 10px;
            color: var(--text-dark);
        }

        .gallery-card-body p {
            font-size: 14px;
            color: var(--text-grey);
            margin: 0;
        }

        /* ===== CTA BOTTOM ===== */
        .cta {
            padding: 100px 0;
            background: linear-gradient(135deg, var(--purple-dark) 0%, var(--purple-mid) 100%);
            text-align: center;
            position: relative;
            overflow: hidden;
        }

        .cta::before {
            content: '';
            position: absolute;
            top: -60%;
            left: -15%;
            width: 500px;
            height: 500px;
            background: rgba(255,255,255,0.06);
            border-radius: 50%;
            animation: float 9s ease-in-out infinite;
        }

        .cta::after {
            content: '';
            position: absolute;
            bottom: -50%;
            right: -10%;
            width: 400px;
            height: 400px;
            background: rgba(255,255,255,0.04);
            border-radius: 50%;
            animation: float 7s ease-in-out infinite reverse;
        }

        .cta-content {
            position: relative;
            z-index: 2;
        }

        .cta h2 {
            font-size: clamp(1.8rem, 3.5vw, 2.8rem);
            font-weight: 900;
            color: white;
            margin-bottom: 16px;
        }

        .cta p {
            font-size: 18px;
            color: rgba(255,255,255,0.8);
            margin-bottom: 40px;
        }

        /* ===== FOOTER ===== */
        .footer {
            background: #0f0a1e;
            color: white;
            padding: 50px 0 30px;
        }

        .footer-brand {
            font-size: 20px;
            font-weight: 800;
            color: white;
            margin-bottom: 10px;
        }

        .footer-desc {
            font-size: 14px;
            color: rgba(255,255,255,0.5);
            line-height: 1.7;
            max-width: 300px;
        }

        .footer-copy {
            font-size: 13px;
            color: rgba(255,255,255,0.35);
            border-top: 1px solid rgba(255,255,255,0.08);
            padding-top: 25px;
            margin-top: 40px;
        }

        /* ===== ANIMATIONS ===== */
        @keyframes slideDown {
            from { opacity: 0; transform: translateY(-30px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(40px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        @keyframes float {
            0%, 100% { transform: translateY(0); }
            50%       { transform: translateY(-28px); }
        }

        @keyframes bounce {
            0%, 100% { transform: translateX(-50%) translateY(0); }
            50%       { transform: translateX(-50%) translateY(10px); }
        }

        /* ===== RESPONSIVE ===== */

        /* — Tablet (max 991px) — */
        @media (max-width: 991px) {
            .hero { min-height: auto; padding: 130px 0 80px; text-align: center; }
            .hero p { margin: 0 auto 36px; }
            .hero-actions { justify-content: center; }
            .hero-stats { flex-direction: row; flex-wrap: wrap; justify-content: center; }
            .stat-card-hero { min-width: 200px; }
            .step-timeline::before { display: none; }

            .navbar .collapse.navbar-collapse {
                background: white;
                border-radius: 0 0 16px 16px;
                box-shadow: 0 8px 30px rgba(0,0,0,0.1);
                padding: 15px 20px;
                margin-top: 10px;
            }

            .navbar-nav {
                gap: 0 !important;
            }

            .navbar-nav .nav-link {
                padding: 12px 10px !important;
                margin: 0;
                border-bottom: 1px solid rgba(0,0,0,0.05);
            }

            .navbar-nav .nav-link::after {
                display: none;
            }

            .navbar-nav.align-items-center {
                flex-direction: column;
                align-items: stretch !important;
                gap: 8px !important;
                margin-top: 12px;
                padding-top: 12px;
                border-top: 1px solid rgba(0,0,0,0.08);
            }

            .navbar-nav .btn-login,
            .navbar-nav .btn-register {
                display: block;
                text-align: center;
                width: 100%;
            }

            .tentang { padding: 70px 0; }
            .alur    { padding: 70px 0; }
            .galeri  { padding: 70px 0; }
            .cta     { padding: 60px 0; }

            .section-header { margin-bottom: 40px; }
        }

        /* — Mobile (max 767px) — */
        @media (max-width: 767px) {
            .hero { padding: 110px 0 60px; }
            .hero h1 { font-size: 1.8rem; }
            .hero p  { font-size: 0.95rem; line-height: 1.7; }
            .hero-bg { background-attachment: scroll; }

            .hero-badge {
                font-size: 12px;
                padding: 6px 14px;
                margin-bottom: 20px;
            }

            .btn-hero-primary,
            .btn-hero-outline {
                padding: 13px 24px;
                font-size: 14px;
                width: 100%;
                justify-content: center;
            }

            .hero-actions {
                flex-direction: column;
                gap: 12px;
            }

            .hero-stats {
                flex-direction: column;
                align-items: center;
                margin-top: 30px;
            }

            .stat-card-hero {
                min-width: 100%;
            }

            .section-header h2 { font-size: 1.5rem; }
            .section-header p  { font-size: 14px; }
            .section-header { margin-bottom: 30px; }

            .tentang { padding: 50px 0; }
            .alur    { padding: 50px 0; }
            .galeri  { padding: 50px 0; }
            .cta     { padding: 50px 0; }

            .info-card {
                padding: 25px;
                border-radius: 18px;
            }

            .about-main-box {
                padding: 30px 25px;
                border-radius: 20px;
                margin-top: 10px;
            }

            .about-main-box h3 { font-size: 22px; }

            .step-card {
                padding: 28px 20px;
            }

            .step-num-ring {
                width: 60px;
                height: 60px;
            }

            .step-inner { font-size: 22px; }

            .cta h2 { font-size: 1.5rem; }
            .cta p  { font-size: 15px; margin-bottom: 25px; }

            .btn-hero-primary,
            .btn-hero-outline {
                width: 100%;
            }

            /* Footer */
            .footer { padding: 40px 0 25px; }
            .footer-brand { font-size: 18px; }
            .footer-desc  { max-width: 100%; }
            .footer-copy  { margin-top: 25px; padding-top: 20px; }

            .scroll-hint { bottom: 20px; }
        }

        /* — Small Mobile (max 576px) — */
        @media (max-width: 576px) {
            .navbar-brand {
                font-size: 18px;
                gap: 8px;
            }

            .navbar-brand img {
                width: 40px;
                height: 40px;
            }

            .brand-text span {
                font-size: 10px;
            }

            .hero h1 { font-size: 1.5rem; }

            .gallery-card-body {
                padding: 18px;
            }

            .gallery-card-body h4 {
                font-size: 16px;
            }

            .gallery-card-body p {
                font-size: 13px;
            }

            .info-card h4 { font-size: 17px; }
            .info-card p  { font-size: 14px; }

            .info-icon {
                width: 55px;
                height: 55px;
                font-size: 24px;
                border-radius: 14px;
            }
        }
    </style>
</head>

<body>

    <!-- ===== NAVBAR ===== -->
    <nav class="navbar navbar-expand-lg" id="mainNav">
        <div class="container">
            <a class="navbar-brand" href="{{ route('home') }}">
                <img src="{{ asset('image/logodispusip.png') }}" alt="Logo Dispusip"
                     onerror="this.style.display='none'">
                <div class="brand-text">
                    LaporDispusip
                    <span>Dinas Perpustakaan &amp; Kearsipan</span>
                </div>
            </a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                    data-bs-target="#navbarNav" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav mx-auto">
                    <li class="nav-item"><a class="nav-link" href="#home">Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="#tentang">Tentang</a></li>
                    <li class="nav-item"><a class="nav-link" href="#alur">Alur Pelaporan</a></li>
                    <li class="nav-item"><a class="nav-link" href="#galeri">Galeri</a></li>
                </ul>
                <ul class="navbar-nav align-items-center gap-2">
                    @auth
                        <li class="nav-item">
                            <a href="{{ auth()->user()->isAdmin() ? route('superadmin.dashboard') : (auth()->user()->isPetugas() ? route('admin.dashboard') : route('user.dashboard')) }}"
                               class="btn btn-register">
                                <i class="fas fa-tachometer-alt me-1"></i> Dashboard
                            </a>
                        </li>
                    @else
                        <li class="nav-item">
                            <a href="{{ route('login') }}" class="btn btn-login" id="btnMasuk">
                                <i class="fas fa-sign-in-alt me-1"></i> Masuk
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('register') }}" class="btn btn-register" id="btnDaftar">
                                <i class="fas fa-user-plus me-1"></i> Daftar
                            </a>
                        </li>
                    @endauth
                </ul>
            </div>
        </div>
    </nav>

    <!-- ===== HERO ===== -->
    <section class="hero" id="home">
        <div class="hero-bg"></div>
        <div class="hero-overlay"></div>

        <div class="container">
            <div class="row align-items-center g-5">
                <!-- Center Content -->
                <div class="col-lg-10 mx-auto text-center hero-content">
                    <div class="hero-badge mx-auto">
                        <i class="fas fa-institution"></i>
                        Portal Resmi Pengaduan Masyarakat
                    </div>
                    <h1>
                        Suara Anda<br>
                        <span class="highlight">Membawa Perubahan</span>
                    </h1>
                    <p class="mx-auto">
                        Sampaikan keluhan, saran, dan aspirasi Anda kepada
                        Dinas Perpustakaan dan Kearsipan. Laporan Anda ditangani
                        secara transparan dan akuntabel.
                    </p>
                    <div class="hero-actions justify-content-center">
                        <a href="{{ route('register') }}" class="btn-hero-primary" id="btnLaporSekarang">
                            <i class="fas fa-paper-plane"></i>
                            Buat Laporan Sekarang
                        </a>
                        <a href="#alur" class="btn-hero-outline">
                            <i class="fas fa-play-circle"></i>
                            Lihat Alurnya
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Scroll hint -->
        <div class="scroll-hint">
            <i class="fas fa-chevron-down"></i>
        </div>
    </section>
    <section class="tentang" id="tentang">
        <div class="container">
            <div class="section-header">
                <div class="section-label">Tentang Sistem</div>
                <h2>Mengapa Menggunakan LaporDispusip?</h2>
                <p>Platform pengaduan resmi yang dirancang untuk mempermudah masyarakat dalam menyampaikan aspirasi dan keluhan.</p>
            </div>

            <div class="row g-4">
                <div class="col-lg-8">
                    <div class="row g-4">
                        <div class="col-sm-6">
                            <div class="info-card">
                                <div class="info-icon"><i class="fas fa-rocket"></i></div>
                                <h4>Cepat & Mudah</h4>
                                <p>Melapor hanya butuh beberapa menit. Form simpel, proses cepat, tanpa antrian panjang.</p>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="info-card">
                                <div class="info-icon"><i class="fas fa-eye"></i></div>
                                <h4>Transparan</h4>
                                <p>Pantau status laporan Anda secara real-time. Tidak ada laporan yang hilang tanpa kabar.</p>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="info-card">
                                <div class="info-icon"><i class="fas fa-shield-alt"></i></div>
                                <h4>Aman & Terpercaya</h4>
                                <p>Data dan identitas Anda terlindungi.</p>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="info-card">
                                <div class="info-icon"><i class="fas fa-bell"></i></div>
                                <h4>Notifikasi Langsung</h4>
                                <p>Terima pemberitahuan setiap ada update dan tanggapan atas laporan Anda.</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="about-main-box h-100">
                        <i class="fas fa-landmark fa-3x mb-4" style="color: rgba(255,255,255,0.5);"></i>
                        <h3>Dinas Perpustakaan &amp; Kearsipan</h3>
                        <p>
                            Kami berkomitmen meningkatkan kualitas layanan literasi dan kearsipan daerah bersama partisipasi aktif masyarakat.
                        </p>
                        <div class="mt-4 pt-4" style="border-top: 1px solid rgba(255,255,255,0.15);">
                            <div class="d-flex align-items-center gap-3 mb-2">
                                <i class="fas fa-check-circle" style="color:#fbbf24;"></i>
                                <span style="font-size:14px; color: rgba(255,255,255,0.8);">website pengaduan resmi</span>
                            </div>
                            <div class="d-flex align-items-center gap-3 mb-2">
                                <i class="fas fa-check-circle" style="color:#fbbf24;"></i>
                                <span style="font-size:14px; color: rgba(255,255,255,0.8);">Ditangani Petugas yang kompoten</span>
                            </div>
                            <div class="d-flex align-items-center gap-3">
                                <i class="fas fa-check-circle" style="color:#fbbf24;"></i>
                                <span style="font-size:14px; color: rgba(255,255,255,0.8);">Layanan jam oprasional</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ===== ALUR PELAPORAN ===== -->
    <section class="alur" id="alur">
        <div class="container">
            <div class="section-header">
                <div class="section-label">Proses Mudah</div>
                <h2>Alur Pelaporan</h2>
                <p>Hanya 4 langkah untuk menyampaikan laporan Anda dan mendapatkan tindak lanjut.</p>
            </div>

            <div class="step-timeline">
                <div class="row g-4">
                    <div class="col-md-6 col-xl-3">
                        <div class="step-card">
                            <div class="step-num-ring">
                                <div class="step-inner">1</div>
                                <div class="step-badge">1</div>
                            </div>
                            <div class="step-icon-area"><i class="fas fa-user-edit"></i></div>
                            <h4>Daftar & Masuk</h4>
                            <p>Buat akun atau masuk dengan akun yang sudah ada untuk mulai membuat laporan.</p>
                        </div>
                    </div>
                    <div class="col-md-6 col-xl-3">
                        <div class="step-card">
                            <div class="step-num-ring">
                                <div class="step-inner">2</div>
                                <div class="step-badge">2</div>
                            </div>
                            <div class="step-icon-area"><i class="fas fa-pen-to-square"></i></div>
                            <h4>Tulis Laporan</h4>
                            <p>Isi formulir laporan dengan lengkap, jelas, dan sertakan bukti pendukung bila ada.</p>
                        </div>
                    </div>
                    <div class="col-md-6 col-xl-3">
                        <div class="step-card">
                            <div class="step-num-ring">
                                <div class="step-inner">3</div>
                                <div class="step-badge">3</div>
                            </div>
                            <div class="step-icon-area"><i class="fas fa-search-plus"></i></div>
                            <h4>Verifikasi & Proses</h4>
                            <p>Tim petugas memverifikasi laporan dan meneruskannya ke unit kerja yang bertanggung jawab.</p>
                        </div>
                    </div>
                    <div class="col-md-6 col-xl-3">
                        <div class="step-card">
                            <div class="step-num-ring">
                                <div class="step-inner">4</div>
                                <div class="step-badge">4</div>
                            </div>
                            <div class="step-icon-area"><i class="fas fa-check-double"></i></div>
                            <h4>Tanggapan & Selesai</h4>
                            <p>Anda menerima tanggapan resmi. Laporan dinyatakan selesai dan tercatat dalam sistem.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ===== GALERI ===== -->
    <section class="galeri" id="galeri">
        <div class="container">
            <div class="section-header">
                <div class="section-label">Kegiatan & Fasilitas</div>
                <h2>Galeri Dispusip</h2>
                <p>Sekilas kegiatan dan fasilitas yang tersedia di Dinas Perpustakaan dan Kearsipan.</p>
            </div>

            <div class="row g-4">
                <!-- Anggota -->
                <div class="col-md-4">
                    <div class="gallery-card">
                        <div class="gallery-img-wrapper">
                            <img src="{{ asset('image/anggota.jpg') }}" alt="Keanggotaan" onerror="this.src='https://placehold.co/600x400/667eea/white?text=Gambar+Tidak+Ditemukan'">
                        </div>
                        <div class="gallery-card-body">
                            <h4>pegawai dinas</h4>
                            <p>Kebersamaan pegawai dinas dalam memperkuat sinergi dan pelayanan terbaik untuk masyarakat.</p>
                        </div>
                    </div>
                </div>

                <!-- Kunjungan -->
                <div class="col-md-4">
                    <div class="gallery-card">
                        <div class="gallery-img-wrapper">
                            <img src="{{ asset('image/kunjungan.jpg') }}" alt="Kunjungan Masyarakat" onerror="this.src='https://placehold.co/600x400/764ba2/white?text=Gambar+Tidak+Ditemukan'">
                        </div>
                        <div class="gallery-card-body">
                            <h4>Kunjungan Masyarakat</h4>
                            <p>kunjungan dari sekolah di daerah kabupaten bangkalan</p>
                        </div>
                    </div>
                </div>

                <!-- Kunjungan 2 -->
                <div class="col-md-4">
                    <div class="gallery-card">
                        <div class="gallery-img-wrapper">
                            <img src="{{ asset('image/kunjungan2.webp') }}" alt="Aktivitas Pengunjung" onerror="this.src='https://placehold.co/600x400/8b5cf6/white?text=Gambar+Tidak+Ditemukan'">
                        </div>
                        <div class="gallery-card-body">
                            <h4>Aktivitas Pengunjung</h4>
                            <p>Pengalaman berkunjung dan berinteraksi yang menyenangkan.</p>
                        </div>
                    </div>
                </div>

                <!-- Perpustakaan Keliling -->
                <div class="col-md-4">
                    <div class="gallery-card">
                        <div class="gallery-img-wrapper">
                            <img src="{{ asset('image/perpustakaan_keliling.jpeg') }}" alt="Perpustakaan Keliling" onerror="this.src='https://placehold.co/600x400/5b21b6/white?text=Gambar+Tidak+Ditemukan'">
                        </div>
                        <div class="gallery-card-body">
                            <h4>Perpustakaan Keliling</h4>
                            <p>Mendekatkan layanan literasi langsung ke tengah masyarakat.</p>
                        </div>
                    </div>
                </div>

                <!-- Ruang Baca -->
                <div class="col-md-4">
                    <div class="gallery-card">
                        <div class="gallery-img-wrapper">
                            <img src="{{ asset('image/ruangbaca.jpg') }}" alt="Ruang Baca" onerror="this.src='https://placehold.co/600x400/7c3aed/white?text=Gambar+Tidak+Ditemukan'">
                        </div>
                        <div class="gallery-card-body">
                            <h4>Ruang Baca Utama</h4>
                            <p>Fasilitas ruang baca yang nyaman, tenang, dan kondusif.</p>
                        </div>
                    </div>
                </div>

                <!-- Taman Baca -->
                <div class="col-md-4">
                    <div class="gallery-card">
                        <div class="gallery-img-wrapper">
                            <img src="{{ asset('image/tamanbaca.jpeg') }}" alt="Taman Baca" onerror="this.src='https://placehold.co/600x400/a78bfa/white?text=Gambar+Tidak+Ditemukan'">
                        </div>
                        <div class="gallery-card-body">
                            <h4>Taman Baca</h4>
                            <p>Area asri untuk menikmati waktu bersantai sambil membaca.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ===== CTA ===== -->
    <section class="cta">
        <div class="container cta-content">
            <h2>Punya Keluhan atau Saran?</h2>
            <p>Jangan ragu, suara Anda adalah kunci perbaikan layanan kami.</p>
            <div class="d-flex gap-3 justify-content-center flex-wrap">
                <a href="{{ route('register') }}" class="btn-hero-primary">
                    <i class="fas fa-paper-plane"></i> Buat Laporan Sekarang
                </a>
                <a href="{{ route('login') }}" class="btn-hero-outline" style="border-color: rgba(255,255,255,0.4);">
                    <i class="fas fa-sign-in-alt"></i> Sudah Punya Akun? Masuk
                </a>
            </div>
        </div>
    </section>

    <!-- ===== FOOTER ===== -->
    <footer class="footer">
        <div class="container">
            <div class="row align-items-start g-4">
                <div class="col-md-5">
                    <div class="footer-brand">🏛️ LaporDispusip</div>
                    <p class="footer-desc">
                        Portal resmi pengaduan masyarakat Dinas Perpustakaan dan Kearsipan. Bersama membangun literasi dan tata kelola arsip yang lebih baik.
                    </p>
                </div>
                <div class="col-md-3">
                    <div style="font-weight:700; color: rgba(255,255,255,0.7); margin-bottom: 15px; font-size:13px; text-transform:uppercase; letter-spacing:1px;">Menu</div>
                    <ul style="list-style:none; padding:0; margin:0;">
                        <li class="mb-2"><a href="#home" style="color:rgba(255,255,255,0.45); text-decoration:none; font-size:14px;">Home</a></li>
                        <li class="mb-2"><a href="#tentang" style="color:rgba(255,255,255,0.45); text-decoration:none; font-size:14px;">Tentang</a></li>
                        <li class="mb-2"><a href="#alur" style="color:rgba(255,255,255,0.45); text-decoration:none; font-size:14px;">Alur Pelaporan</a></li>
                        <li class="mb-2"><a href="#galeri" style="color:rgba(255,255,255,0.45); text-decoration:none; font-size:14px;">Galeri</a></li>
                    </ul>
                </div>
                <div class="col-md-4">
                    <div style="font-weight:700; color: rgba(255,255,255,0.7); margin-bottom: 15px; font-size:13px; text-transform:uppercase; letter-spacing:1px;">Akun</div>
                    <a href="{{ route('login') }}" style="display:block; color:rgba(255,255,255,0.45); text-decoration:none; font-size:14px; margin-bottom:10px;">Masuk</a>
                    <a href="{{ route('register') }}" style="display:block; color:rgba(255,255,255,0.45); text-decoration:none; font-size:14px;">Daftar</a>
                </div>
            </div>

            <div class="footer-copy text-center">
                &copy; {{ date('Y') }} LaporDispusip — Dinas Perpustakaan dan Kearsipan.
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        window.addEventListener('scroll', () => {
            const nav = document.getElementById('mainNav');
            nav.classList.toggle('scrolled', window.scrollY > 50);
        });

        // Smooth scroll & active nav
        const navLinks = document.querySelectorAll('.navbar-nav .nav-link');
        const sections  = document.querySelectorAll('section[id]');

        window.addEventListener('scroll', () => {
            let cur = '';
            sections.forEach(sec => {
                if (window.scrollY >= sec.offsetTop - 160) cur = sec.id;
            });
            navLinks.forEach(a => {
                a.classList.toggle('active-link', a.getAttribute('href') === '#' + cur);
            });
        });

        document.querySelectorAll('a[href^="#"]').forEach(a => {
            a.addEventListener('click', e => {
                const target = document.querySelector(a.getAttribute('href'));
                if (target) { e.preventDefault(); target.scrollIntoView({ behavior: 'smooth' }); }
            });
        });

        function animateCount(el, end, suffix = '', duration = 2000) {
            let start = 0;
            const step = end / (duration / 16);
            const run = () => {
                start += step;
                if (start >= end) { el.textContent = end + suffix; return; }
                el.textContent = Math.floor(start) + suffix;
                requestAnimationFrame(run);
            };
            requestAnimationFrame(run);
        }

        const heroObs = new IntersectionObserver((entries) => {
            entries.forEach(e => {
                if (e.isIntersecting) {
                    animateCount(document.getElementById('countLaporan'), 1234);
                    animateCount(document.getElementById('countUser'), 567);
                    animateCount(document.getElementById('countSatisfy'), 98, '%');
                    heroObs.disconnect();
                }
            });
        }, { threshold: 0.3 });

        const heroSection = document.getElementById('home');
        if (heroSection) heroObs.observe(heroSection);
    </script>
</body>
</html>
