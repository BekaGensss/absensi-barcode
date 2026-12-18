<!DOCTYPE html>
<html lang="id" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ config('app.name', 'Sistem Absensi Sekolah') }} — Presensi Digital Modern</title>
    @php
        $welcomeLogo = \App\Models\Setting::where('key', 'logo_sekolah')->value('value');
        $welcomeLogoUrl = ($welcomeLogo && file_exists(public_path($welcomeLogo))) ? asset($welcomeLogo) : asset('images/logo-sekolah.jpg');
        $welcomeSchoolName = \App\Models\Setting::where('key', 'nama_sekolah')->value('value') ?: 'SMK TEKNIK INFORMATIKA';
        $welcomeSystemSub = \App\Models\Setting::where('key', 'keterangan_aplikasi')->value('value') ?: 'SISKO (Sistem Informasi Sekolah)';
    @endphp
    <link rel="icon" type="image/jpeg" href="{{ $welcomeLogoUrl }}">
    <link rel="shortcut icon" type="image/jpeg" href="{{ $welcomeLogoUrl }}">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" integrity="sha512-SnH5WK+bZxgPHs44uWIX+LLJAJ9/2PkPKZ5QiAj6Ta86w+fsb2TkcmfRyVX3pBnMFcV7oQPJkl9QevSCWr3W6A==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=JetBrains+Mono:wght@500;600&display=swap" rel="stylesheet">

    <style>
        :root {
            --bg-page: #f8fafc;
            --bg-surface: #ffffff;
            --bg-surface-soft: #f1f5f9;
            --bg-glass: rgba(255, 255, 255, 0.82);
            --header-bg: linear-gradient(90deg, rgba(224, 242, 254, 0.92) 0%, rgba(236, 254, 255, 0.92) 100%);
            --footer-bg: linear-gradient(90deg, rgba(224, 242, 254, 0.90) 0%, rgba(240, 249, 255, 0.90) 100%);
            --header-border: rgba(56, 189, 248, 0.38);
            --text-primary: #0f172a;
            --text-secondary: #475569;
            --text-muted: #64748b;
            --border-color: rgba(15, 23, 42, 0.08);
            --border-strong: rgba(15, 23, 42, 0.14);
            --accent: #2563eb;
            --accent-hover: #1d4ed8;
            --accent-soft: rgba(37, 99, 235, 0.1);
            --emerald: #10b981;
            --emerald-soft: rgba(16, 185, 129, 0.12);
            --amber: #f59e0b;
            --amber-soft: rgba(245, 158, 11, 0.12);
            --shadow-sm: 0 2px 8px rgba(15, 23, 42, 0.04);
            --shadow-md: 0 12px 32px rgba(15, 23, 42, 0.08);
            --shadow-lg: 0 24px 60px rgba(15, 23, 42, 0.12);
            --mesh-1: rgba(37, 99, 235, 0.12);
            --mesh-2: rgba(16, 185, 129, 0.10);
        }

        [data-theme="dark"] {
            --bg-page: #0b1120;
            --bg-surface: #111827;
            --bg-surface-soft: #1e293b;
            --bg-glass: rgba(15, 23, 42, 0.78);
            --header-bg: linear-gradient(90deg, rgba(14, 34, 61, 0.88) 0%, rgba(15, 45, 58, 0.88) 100%);
            --footer-bg: linear-gradient(90deg, rgba(14, 34, 61, 0.88) 0%, rgba(15, 45, 58, 0.88) 100%);
            --header-border: rgba(56, 189, 248, 0.25);
            --text-primary: #f8fafc;
            --text-secondary: #cbd5e1;
            --text-muted: #94a3b8;
            --border-color: rgba(255, 255, 255, 0.08);
            --border-strong: rgba(255, 255, 255, 0.16);
            --accent: #3b82f6;
            --accent-hover: #60a5fa;
            --accent-soft: rgba(59, 130, 246, 0.16);
            --emerald: #34d399;
            --emerald-soft: rgba(52, 211, 153, 0.15);
            --amber: #fbbf24;
            --amber-soft: rgba(251, 191, 36, 0.15);
            --shadow-sm: 0 2px 8px rgba(0, 0, 0, 0.25);
            --shadow-md: 0 12px 32px rgba(0, 0, 0, 0.35);
            --shadow-lg: 0 24px 60px rgba(0, 0, 0, 0.5);
            --mesh-1: rgba(59, 130, 246, 0.16);
            --mesh-2: rgba(16, 185, 129, 0.12);
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, sans-serif;
            background-color: var(--bg-page);
            color: var(--text-primary);
            min-height: 100vh;
            line-height: 1.6;
            overflow-x: hidden;
            transition: background-color 0.3s ease, color 0.3s ease;
            position: relative;
        }

        /* Subtle Aurora / Organic Mesh Background */
        .ambient-bg {
            position: fixed;
            inset: 0;
            z-index: -1;
            pointer-events: none;
            overflow: hidden;
            background:
                radial-gradient(ellipse 70% 50% at 10% 10%, var(--mesh-1), transparent 60%),
                radial-gradient(ellipse 60% 45% at 90% 15%, var(--mesh-2), transparent 55%),
                radial-gradient(ellipse 65% 55% at 70% 90%, var(--mesh-1), transparent 60%);
        }

        .aurora-orb {
            position: fixed;
            border-radius: 50%;
            filter: blur(90px);
            opacity: 0.45;
            z-index: -1;
            pointer-events: none;
        }

        .aurora-orb-1 {
            width: 420px;
            height: 420px;
            top: -120px;
            left: -80px;
            background: var(--mesh-1);
        }

        .aurora-orb-2 {
            width: 380px;
            height: 380px;
            bottom: -100px;
            right: -60px;
            background: var(--mesh-2);
        }

        .dot-texture {
            position: fixed;
            inset: 0;
            z-index: -1;
            pointer-events: none;
            background-image: radial-gradient(var(--border-strong) 1px, transparent 1px);
            background-size: 28px 28px;
            opacity: 0.35;
            mask-image: radial-gradient(ellipse at 50% 35%, black 25%, transparent 75%);
            -webkit-mask-image: radial-gradient(ellipse at 50% 35%, black 25%, transparent 75%);
        }

        .bg-waves {
            position: fixed;
            left: 0;
            right: 0;
            bottom: 0;
            z-index: -1;
            pointer-events: none;
            line-height: 0;
            opacity: 0.55;
        }

        .bg-waves svg {
            width: 100%;
            height: 180px;
            display: block;
        }

        .container {
            width: 100%;
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 24px;
        }

        /* Navbar */
        .navbar {
            position: sticky;
            top: 0;
            z-index: 50;
            background: var(--header-bg);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border-bottom: 1.5px solid var(--header-border);
            box-shadow: 0 4px 20px rgba(14, 165, 233, 0.08);
        }

        .navbar-inner {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            height: 74px;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
            text-decoration: none;
            color: var(--text-primary);
            font-weight: 800;
            font-size: 1.1rem;
            letter-spacing: -0.02em;
        }

        .brand-logo {
            width: 44px;
            height: 44px;
            border-radius: 50%;
            object-fit: cover;
            padding: 0;
            box-shadow: var(--shadow-sm);
        }

        .brand-sub {
            display: block;
            font-size: 0.72rem;
            font-weight: 600;
            color: var(--text-muted);
            letter-spacing: 0.02em;
        }

        .status-pill {
            display: flex;
            align-items: center;
            gap: 14px;
            background: var(--bg-surface);
            border: 1px solid var(--border-color);
            padding: 8px 16px;
            border-radius: 999px;
            font-size: 0.82rem;
            color: var(--text-secondary);
            box-shadow: var(--shadow-sm);
        }

        .status-pill .clock-mono {
            font-family: 'JetBrains Mono', monospace;
            font-weight: 600;
            color: var(--text-primary);
        }

        .status-divider {
            width: 1px;
            height: 14px;
            background: var(--border-strong);
        }

        .weather-chip {
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .weather-chip img {
            width: 20px;
            height: 20px;
        }

        /* Mobile status strip */
        .mobile-status-bar {
            display: none;
            background: var(--bg-surface);
            border-bottom: 1px solid var(--border-color);
            padding: 8px 16px;
            font-size: 0.78rem;
            color: var(--text-secondary);
            justify-content: space-between;
            align-items: center;
            gap: 10px;
        }

        .nav-actions {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .btn-icon {
            width: 40px;
            height: 40px;
            border-radius: 12px;
            border: 1px solid var(--border-color);
            background: var(--bg-surface);
            color: var(--text-secondary);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .btn-icon:hover {
            color: var(--text-primary);
            border-color: var(--border-strong);
            transform: translateY(-1px);
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 10px 18px;
            border-radius: 12px;
            font-size: 0.9rem;
            font-weight: 600;
            text-decoration: none;
            cursor: pointer;
            border: 1px solid transparent;
            transition: all 0.2s ease;
            white-space: nowrap;
        }

        .btn-primary {
            background: linear-gradient(135deg, var(--accent), #4f46e5);
            color: #ffffff;
            box-shadow: 0 8px 20px rgba(37, 99, 235, 0.25);
        }

        .btn-primary:hover {
            transform: translateY(-1px);
            box-shadow: 0 12px 26px rgba(37, 99, 235, 0.35);
        }

        .btn-emerald {
            background: linear-gradient(135deg, #059669, #10b981);
            color: #ffffff;
            box-shadow: 0 8px 20px rgba(16, 185, 129, 0.22);
        }

        .btn-emerald:hover {
            transform: translateY(-1px);
            box-shadow: 0 12px 26px rgba(16, 185, 129, 0.32);
        }

        .btn-outline {
            background: var(--bg-surface);
            color: var(--text-primary);
            border-color: var(--border-strong);
        }

        .btn-outline:hover {
            background: var(--bg-surface-soft);
            transform: translateY(-1px);
        }

        /* Hero Section */
        .hero {
            padding: 36px 0 36px;
        }

        .hero-grid {
            display: grid;
            grid-template-columns: 1.1fr 0.9fr;
            gap: 40px;
            align-items: stretch;
        }

        .hero-left {
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .eyebrow {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 6px 14px;
            border-radius: 999px;
            background: var(--accent-soft);
            color: var(--accent);
            font-size: 0.82rem;
            font-weight: 700;
            margin-bottom: 18px;
        }

        .hero-title {
            font-size: clamp(1.95rem, 3.3vw, 2.85rem);
            font-weight: 800;
            line-height: 1.18;
            letter-spacing: -0.03em;
            margin-bottom: 14px;
        }

        .hero-title .gradient-text {
            background: linear-gradient(135deg, var(--accent), #06b6d4 55%, var(--emerald));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .hero-desc {
            font-size: 1.02rem;
            color: var(--text-secondary);
            max-width: 560px;
            margin-bottom: 24px;
        }

        .hero-cta-group {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
            margin-bottom: 24px;
        }

        .btn-lg {
            padding: 13px 24px;
            font-size: 0.95rem;
            border-radius: 14px;
        }

        /* Quick Student Portal Box */
        .student-portal-box {
            background: var(--bg-surface);
            border: 1px solid var(--border-color);
            border-radius: 18px;
            padding: 16px;
            box-shadow: var(--shadow-md);
            max-width: 560px;
            margin-bottom: 20px;
        }

        .student-portal-label {
            display: flex;
            align-items: center;
            justify-content: space-between;
            font-size: 0.8rem;
            font-weight: 700;
            color: var(--text-secondary);
            margin-bottom: 10px;
        }

        .student-portal-form {
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .student-portal-input {
            width: 100%;
            padding: 11px 14px;
            border-radius: 12px;
            border: 1px solid var(--border-strong);
            background: var(--bg-surface-soft);
            color: var(--text-primary);
            font-family: inherit;
            font-size: 0.9rem;
            outline: none;
            transition: border-color 0.2s ease, box-shadow 0.2s ease;
        }

        .student-portal-input:focus {
            border-color: var(--accent);
            box-shadow: 0 0 0 3px var(--accent-soft);
        }

        .student-portal-actions {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 10px;
        }

        .student-search-feedback {
            margin-top: 10px;
            font-size: 0.84rem;
            border-radius: 12px;
            display: none;
        }

        .student-search-feedback.is-error {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 10px 12px;
            background: rgba(239, 68, 68, 0.1);
            color: #dc2626;
            border: 1px solid rgba(239, 68, 68, 0.25);
        }

        [data-theme="dark"] .student-search-feedback.is-error {
            color: #fca5a5;
        }

        .student-search-list {
            margin-top: 10px;
            border: 1px solid var(--border-color);
            border-radius: 12px;
            background: var(--bg-surface-soft);
            overflow: hidden;
            display: none;
        }

        .student-search-list.is-open {
            display: block;
        }

        .student-search-item {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            padding: 10px 12px;
            border-bottom: 1px solid var(--border-color);
            font-size: 0.84rem;
        }

        .student-search-item:last-child {
            border-bottom: none;
        }

        .student-search-meta strong {
            display: block;
            color: var(--text-primary);
        }

        .student-search-meta span {
            font-size: 0.76rem;
            color: var(--text-muted);
        }

        .student-search-btns {
            display: flex;
            gap: 6px;
            flex-shrink: 0;
        }

        .btn-xs {
            padding: 6px 10px;
            font-size: 0.75rem;
            border-radius: 8px;
        }

        /* Quote Strip */
        .quote-card {
            display: flex;
            align-items: flex-start;
            gap: 12px;
            padding: 14px 16px;
            border-radius: 14px;
            background: var(--bg-surface-soft);
            border-left: 3px solid var(--accent);
            max-width: 560px;
        }

        .quote-card i {
            color: var(--accent);
            margin-top: 3px;
            font-size: 0.95rem;
        }

        .quote-text {
            font-size: 0.86rem;
            color: var(--text-secondary);
            font-style: italic;
        }

        .quote-author {
            display: block;
            margin-top: 4px;
            font-style: normal;
            font-weight: 700;
            font-size: 0.78rem;
            color: var(--text-muted);
        }

        /* Right Hero Visual Card */
        .showcase-card {
            position: relative;
            background: var(--bg-surface);
            border: 1px solid var(--border-color);
            border-radius: 24px;
            padding: 20px;
            box-shadow: var(--shadow-lg);
            display: flex;
            flex-direction: column;
            gap: 16px;
            height: 100%;
        }

        .showcase-banner {
            position: relative;
            flex: 1;
            min-height: 230px;
            border-radius: 16px;
            overflow: hidden;
            background: #1e293b;
        }

        .showcase-banner img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            opacity: 0.88;
        }

        .showcase-banner-overlay {
            position: absolute;
            inset: 0;
            background: linear-gradient(180deg, rgba(15, 23, 42, 0.1) 0%, rgba(15, 23, 42, 0.82) 100%);
            display: flex;
            flex-direction: column;
            justify-content: flex-end;
            padding: 18px;
            color: #ffffff;
        }

        .showcase-banner-tag {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            align-self: flex-start;
            background: rgba(16, 185, 129, 0.92);
            color: #ffffff;
            padding: 4px 10px;
            border-radius: 999px;
            font-size: 0.72rem;
            font-weight: 700;
            margin-bottom: 8px;
        }

        .showcase-banner-title {
            font-size: 1.05rem;
            font-weight: 700;
        }

        .scan-preview {
            display: flex;
            align-items: center;
            gap: 16px;
            padding: 16px;
            border-radius: 16px;
            background: var(--bg-surface-soft);
            border: 1px solid var(--border-color);
        }

        .qr-box {
            position: relative;
            width: 68px;
            height: 68px;
            border-radius: 14px;
            background: var(--bg-surface);
            border: 1px solid var(--border-strong);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2rem;
            color: var(--text-primary);
            overflow: hidden;
            flex-shrink: 0;
        }

        .scan-line {
            position: absolute;
            left: 6px;
            right: 6px;
            height: 2px;
            background: var(--emerald);
            box-shadow: 0 0 8px var(--emerald);
            animation: scanMove 2.2s ease-in-out infinite;
        }

        @keyframes scanMove {
            0%, 100% { top: 10px; }
            50% { top: 54px; }
        }

        .scan-info h4 {
            font-size: 0.95rem;
            font-weight: 700;
            margin-bottom: 3px;
        }

        .scan-info p {
            font-size: 0.8rem;
            color: var(--text-muted);
        }

        .mini-stats {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 10px;
        }

        .mini-stat {
            padding: 12px 10px;
            border-radius: 14px;
            background: var(--bg-surface-soft);
            border: 1px solid var(--border-color);
            text-align: center;
        }

        .mini-stat-value {
            display: block;
            font-size: 1.05rem;
            font-weight: 800;
            color: var(--text-primary);
            margin-bottom: 2px;
        }

        .mini-stat-label {
            display: block;
            font-size: 0.74rem;
            font-weight: 600;
            color: var(--text-muted);
        }

        /* Sections */
        .section {
            padding: 28px 0 44px;
        }

        .section-header {
            text-align: center;
            max-width: 640px;
            margin: 0 auto 32px;
        }

        .section-header h2 {
            font-size: 1.7rem;
            font-weight: 800;
            letter-spacing: -0.02em;
            margin-bottom: 8px;
        }

        .section-header p {
            color: var(--text-secondary);
            font-size: 0.95rem;
        }

        /* 3 Steps Flow */
        .steps-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
        }

        .step-card {
            background: var(--bg-surface);
            border: 1px solid var(--border-color);
            border-radius: 20px;
            padding: 24px;
            box-shadow: var(--shadow-sm);
            position: relative;
        }

        .step-num {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 34px;
            height: 34px;
            border-radius: 10px;
            background: var(--accent);
            color: #ffffff;
            font-weight: 800;
            font-size: 0.9rem;
            margin-bottom: 14px;
        }

        .step-card h3 {
            font-size: 1.02rem;
            font-weight: 700;
            margin-bottom: 6px;
        }

        .step-card p {
            font-size: 0.88rem;
            color: var(--text-secondary);
        }

        /* Features Grid */
        .features-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 20px;
        }

        .feature-card {
            background: var(--bg-surface);
            border: 1px solid var(--border-color);
            border-radius: 20px;
            padding: 24px;
            box-shadow: var(--shadow-sm);
            transition: transform 0.25s ease, box-shadow 0.25s ease, border-color 0.25s ease;
        }

        .feature-card:hover {
            transform: translateY(-4px);
            box-shadow: var(--shadow-md);
            border-color: var(--border-strong);
        }

        .feature-icon {
            width: 46px;
            height: 46px;
            border-radius: 14px;
            background: var(--accent-soft);
            color: var(--accent);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.2rem;
            margin-bottom: 16px;
        }

        .feature-card h3 {
            font-size: 1.02rem;
            font-weight: 700;
            margin-bottom: 8px;
        }

        .feature-card p {
            font-size: 0.88rem;
            color: var(--text-secondary);
            line-height: 1.55;
        }

        /* Announcements */
        .announcements-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 20px;
        }

        .announcement-card {
            background: var(--bg-surface);
            border: 1px solid var(--border-color);
            border-left: 4px solid var(--emerald);
            border-radius: 16px;
            padding: 20px;
            box-shadow: var(--shadow-sm);
        }

        .announcement-meta {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            font-size: 0.76rem;
            font-weight: 600;
            color: var(--emerald);
            margin-bottom: 8px;
        }

        .announcement-card h3 {
            font-size: 1rem;
            font-weight: 700;
            margin-bottom: 6px;
        }

        .announcement-card p {
            font-size: 0.88rem;
            color: var(--text-secondary);
        }

        /* Footer */
        .footer {
            border-top: 1.5px solid var(--header-border);
            padding: 24px 0;
            background: var(--footer-bg);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
        }

        .footer-inner {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 16px;
        }

        .footer-copy {
            font-size: 0.85rem;
            color: var(--text-muted);
        }

        .footer-links {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 18px;
        }

        .footer-links a {
            font-size: 0.85rem;
            font-weight: 600;
            color: var(--text-secondary);
            text-decoration: none;
            transition: color 0.2s ease;
        }

        .footer-links a:hover {
            color: var(--accent);
        }

        /* Responsive */
        @media (max-width: 1024px) {
            .hero-grid {
                grid-template-columns: 1fr;
                gap: 32px;
            }
            .features-grid {
                grid-template-columns: repeat(2, 1fr);
            }
            .steps-grid {
                grid-template-columns: 1fr;
            }
            .status-pill {
                display: none;
            }
            .mobile-status-bar {
                display: flex;
            }
        }

        @media (max-width: 640px) {
            .navbar-inner {
                height: 64px;
            }
            .brand-sub {
                display: block;
                font-size: 0.62rem;
            }
            .mobile-status-bar {
                justify-content: center;
                gap: 8px;
                padding: 8px 14px 10px;
                flex-wrap: wrap;
            }
            .mobile-chip {
                display: inline-flex;
                align-items: center;
                gap: 6px;
                padding: 4px 10px;
                border-radius: 999px;
                background: var(--bg-surface);
                border: 1px solid var(--border-color);
                font-size: 0.72rem;
                font-weight: 700;
            }
            .btn {
                padding: 8px 12px;
                font-size: 0.8rem;
            }
            .hero {
                padding: 20px 0 18px;
            }
            .student-portal-card {
                padding: 18px;
                border-radius: 20px;
            }
            .student-portal-actions {
                grid-template-columns: repeat(2, 1fr);
                gap: 8px;
            }
            .features-grid {
                grid-template-columns: 1fr;
                gap: 14px;
            }
            .feature-card, .step-card {
                padding: 18px;
                border-radius: 18px;
            }
            .footer-inner {
                flex-direction: column;
                text-align: center;
            }
        }
    </style>
</head>
<body>
    <div class="ambient-bg"></div>
    <div class="aurora-orb aurora-orb-1"></div>
    <div class="aurora-orb aurora-orb-2"></div>
    <div class="dot-texture"></div>
    <div class="bg-waves" aria-hidden="true">
        <svg viewBox="0 0 1440 220" preserveAspectRatio="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M0,128L60,138.7C120,149,240,171,360,165.3C480,160,600,128,720,117.3C840,107,960,117,1080,133.3C1200,149,1320,171,1380,181.3L1440,192L1440,220L0,220Z" fill="var(--accent-soft)"></path>
            <path d="M0,176L80,165.3C160,155,320,133,480,138.7C640,144,800,176,960,181.3C1120,187,1280,165,1360,154.7L1440,144L1440,220L0,220Z" fill="var(--emerald-soft)"></path>
        </svg>
    </div>

    <!-- Navbar -->
    <header class="navbar">
        <div class="container navbar-inner">
            <a href="{{ url('/') }}" class="brand">
                <img src="{{ $welcomeLogoUrl }}" alt="Logo Sekolah" class="brand-logo">
                <div>
                    <span>{{ $welcomeSchoolName }}</span>
                    <span class="brand-sub">{{ $welcomeSystemSub }}</span>
                </div>
            </a>

            <div class="status-pill" aria-live="polite">
                <span><i class="fa-regular fa-calendar"></i> <span id="real-time-date">Memuat tanggal...</span></span>
                <span class="status-divider"></span>
                <span class="clock-mono" id="real-time-clock">--:--:--</span>
                <span class="status-divider"></span>
                <span class="weather-chip" id="real-time-weather">
                    <i class="fa-solid fa-cloud-sun"></i> <span>Memuat cuaca...</span>
                </span>
            </div>

            <div class="nav-actions">
                <button type="button" class="btn-icon" id="theme-toggle" aria-label="Ganti Tema" title="Ganti Tema Terang/Gelap">
                    <i class="fa-solid fa-moon" id="theme-icon"></i>
                </button>

                @if (Route::has('login'))
                    @auth
                        <a href="{{ route('home') }}" class="btn btn-primary">
                            <i class="fa-solid fa-gauge-high"></i> Dashboard
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="btn btn-primary">
                            <i class="fa-solid fa-right-to-bracket"></i> Masuk
                        </a>
                        @if (Route::has('register'))
                            <a href="{{ route('register') }}" class="btn btn-outline">
                                <i class="fa-solid fa-user-plus"></i> Daftar
                            </a>
                        @endif
                    @endauth
                @endif
            </div>
        </div>

        <div class="mobile-status-bar">
            <span class="mobile-chip"><i class="fa-regular fa-calendar" style="color:#0ea5e9;"></i> <span id="mobile-date">Memuat...</span></span>
            <span class="mobile-chip"><i class="fa-regular fa-clock" style="color:#0ea5e9;"></i> <span class="clock-mono" id="mobile-clock">--:--:--</span></span>
            <span class="mobile-chip weather-chip" id="mobile-weather"><i class="fa-solid fa-cloud-sun"></i> <span>Cuaca lokal</span></span>
        </div>
    </header>

    <!-- Hero -->
    <main>
        <section class="hero">
            <div class="container hero-grid">
                <div class="hero-left">
                    <div>
                        <div class="eyebrow">
                            <i class="fa-solid fa-qrcode"></i>
                            Sistem Presensi Sekolah Berbasis Barcode & QR
                        </div>

                        <h1 class="hero-title">
                            Absensi Sekolah Lebih <span class="gradient-text">Cepat, Akurat &amp; <span style="white-space: nowrap;">Real-Time</span></span>
                        </h1>

                        <p class="hero-desc">
                            Kelola kehadiran siswa secara digital dengan pemindaian barcode/QR, absensi mandiri siswa, rekap otomatis per kelas, ekspor Excel, dan pengumuman terintegrasi.
                        </p>

                        <div class="hero-cta-group">
                            @auth
                                <a href="{{ route('home') }}" class="btn btn-primary btn-lg">
                                    <i class="fa-solid fa-arrow-right"></i> Buka Dashboard
                                </a>
                            @else
                                @if (Route::has('login'))
                                    <a href="{{ route('login') }}" class="btn btn-primary btn-lg">
                                        <i class="fa-solid fa-right-to-bracket"></i> Masuk Guru / Admin
                                    </a>
                                @endif
                                @if (Route::has('register'))
                                    <a href="{{ route('register') }}" class="btn btn-outline btn-lg">
                                        <i class="fa-solid fa-user-plus"></i> Registrasi Akun
                                    </a>
                                @endif
                            @endauth
                        </div>

                        <!-- Portal Cepat Siswa -->
                        <div class="student-portal-box">
                            <div class="student-portal-label">
                                <span><i class="fa-solid fa-id-card"></i> Portal Cepat Siswa</span>
                                <span style="color: var(--text-muted); font-weight: 500;">Cari NISN atau Nama</span>
                            </div>
                            <form class="student-portal-form" id="student-portal-form">
                                <input
                                    type="text"
                                    id="nisn-input"
                                    class="student-portal-input"
                                    placeholder="Ketik NISN atau Nama Siswa..."
                                    autocomplete="off"
                                    required
                                >
                                <div class="student-portal-actions">
                                    <button type="submit" class="btn btn-primary">
                                        <i class="fa-solid fa-qrcode"></i> Absensi Mandiri
                                    </button>
                                    <button type="button" id="btn-siswa-dashboard" class="btn btn-emerald">
                                        <i class="fa-solid fa-chart-line"></i> Dashboard Siswa
                                    </button>
                                </div>
                            </form>

                            <div id="student-search-list" class="student-search-list"></div>
                            <div id="student-search-feedback" class="student-search-feedback {{ session('student_error') ? 'is-error' : '' }}">
                                @if (session('student_error'))
                                    <i class="fa-solid fa-circle-exclamation"></i>
                                    <span>{{ session('student_error') }}</span>
                                @endif
                            </div>
                        </div>

                        <!-- Quote -->
                        <div class="quote-card">
                            <i class="fa-solid fa-quote-left"></i>
                            <div>
                                <div class="quote-text" id="dynamic-quote">Memuat kutipan inspiratif...</div>
                                <span class="quote-author" id="dynamic-author"></span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Right Showcase -->
                <div class="showcase-card">
                    <div class="showcase-banner">
                        <img src="{{ asset('images/bg_sekolah.png') }}" alt="Lingkungan Sekolah">
                        <div class="showcase-banner-overlay">
                            <span class="showcase-banner-tag">
                                <i class="fa-solid fa-circle-check"></i> Sistem Aktif
                            </span>
                            <div class="showcase-banner-title">Monitoring Kehadiran Terintegrasi</div>
                        </div>
                    </div>

                    <div class="scan-preview">
                        <div class="qr-box">
                            <i class="fa-solid fa-qrcode"></i>
                            <span class="scan-line"></span>
                        </div>
                        <div class="scan-info">
                            <h4>Pemindaian Barcode Instan</h4>
                            <p>Arahkan kartu pelajar ke kamera atau scanner untuk mencatat jam masuk &amp; pulang secara otomatis.</p>
                        </div>
                    </div>

                    <div class="mini-stats">
                        <div class="mini-stat">
                            <span class="mini-stat-value">{{ $tahunAjaranAktif ?? 'Aktif' }}</span>
                            <span class="mini-stat-label">Tahun Ajaran</span>
                        </div>
                        <div class="mini-stat">
                            <span class="mini-stat-value">{{ number_format($totalSiswa ?? 0) }}</span>
                            <span class="mini-stat-label">Siswa Terdaftar</span>
                        </div>
                        <div class="mini-stat">
                            <span class="mini-stat-value">{{ number_format($totalKelas ?? 0) }}</span>
                            <span class="mini-stat-label">Kelas Aktif</span>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Cara Kerja -->
        <section class="section" id="cara-kerja">
            <div class="container">
                <div class="section-header">
                    <h2>Alur Penggunaan Singkat</h2>
                    <p>Tiga langkah mudah mulai dari kartu pelajar hingga laporan kehadiran siap unduh.</p>
                </div>

                <div class="steps-grid">
                    <div class="step-card">
                        <span class="step-num">1</span>
                        <h3>Siapkan Kartu QR / NISN</h3>
                        <p>Admin mencetak kartu QR siswa secara massal, atau siswa cukup menggunakan NISN masing-masing.</p>
                    </div>
                    <div class="step-card">
                        <span class="step-num">2</span>
                        <h3>Scan Absen Masuk (1x Sehari)</h3>
                        <p>Guru memindai QR saat siswa masuk sekolah (otomatis mendeteksi tepat waktu atau terlambat), atau siswa mengajukan izin/sakit.</p>
                    </div>
                    <div class="step-card">
                        <span class="step-num">3</span>
                        <h3>Rekap, Ujian CBT &amp; Info Gmail</h3>
                        <p>Kehadiran dan nilai ujian CBT langsung terekap otomatis, siap diunduh ke Excel/PDF, dan pengumuman resmi dikirim via Gmail.</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Features -->
        <section class="section" id="fitur">
            <div class="container">
                <div class="section-header">
                    <h2>Dirancang untuk Efisiensi Sekolah</h2>
                    <p>Semua kebutuhan absensi masuk siswa, ujian CBT, pengumuman Gmail, dan pelaporan kelas dalam satu platform.</p>
                </div>

                <div class="features-grid">
                    <article class="feature-card">
                        <div class="feature-icon"><i class="fa-solid fa-barcode"></i></div>
                        <h3>Scan QR Absen Masuk</h3>
                        <p>Pemindaian QR cepat 1x sehari saat jam masuk sekolah dengan deteksi keterlambatan otomatis dan reset harian pukul 00:00 WIB.</p>
                    </article>

                    <article class="feature-card">
                        <div class="feature-icon"><i class="fa-solid fa-laptop-file"></i></div>
                        <h3>Portal Siswa &amp; Ujian CBT</h3>
                        <p>Siswa dapat memantau jadwal UTS/UAS, mengerjakan soal CBT dengan token pengawas, serta mengunduh PDF hasil &amp; pembahasan.</p>
                    </article>

                    <article class="feature-card">
                        <div class="feature-icon"><i class="fa-solid fa-file-excel"></i></div>
                        <h3>Rekap Kelas &amp; Ekspor Excel</h3>
                        <p>Laporan kehadiran harian, laporan keterlambatan, dan rekap bulanan tersusun otomatis per kelas siap diekspor ke Excel/CSV.</p>
                    </article>

                    <article class="feature-card">
                        <div class="feature-icon"><i class="fa-solid fa-envelope-open-text"></i></div>
                        <h3>Pengumuman Resmi via Gmail</h3>
                        <p>Kirim informasi sekolah dan pengumuman penting langsung ke seluruh akun pengguna melalui email SMTP Gmail.</p>
                    </article>
                </div>
            </div>
        </section>

        @if (isset($pengumumanTerbaru) && $pengumumanTerbaru->isNotEmpty())
            <section class="section" id="pengumuman">
                <div class="container">
                    <div class="section-header">
                        <h2>Pengumuman Terbaru</h2>
                        <p>Informasi resmi terkini dari sekolah.</p>
                    </div>

                    <div style="max-width: 820px; margin: 0 auto; background: var(--bg-surface); border: 1px solid var(--border-color); border-radius: 24px; box-shadow: var(--shadow-md); overflow: hidden;">
                        <div style="padding: 14px 20px; border-bottom: 1px solid var(--border-color); display: flex; align-items: center; justify-content: space-between;">
                            <span style="font-size: 0.85rem; font-weight: 800; color: var(--text-primary); display: inline-flex; align-items: center; gap: 8px;">
                                <i class="fa-solid fa-bullhorn" style="color: #0ea5e9;"></i>
                                Daftar Pengumuman Sekolah
                            </span>
                            <span style="font-size: 0.75rem; font-weight: 700; padding: 4px 10px; border-radius: 999px; background: rgba(14, 165, 233, 0.12); color: #0ea5e9;">
                                {{ $pengumumanTerbaru->count() }} Pengumuman
                            </span>
                        </div>
                        <div style="max-height: 290px; overflow-y: auto; padding: 14px; display: flex; flex-direction: column; gap: 10px;">
                            @foreach ($pengumumanTerbaru as $item)
                                <article class="announcement-card" style="cursor: pointer; margin: 0; padding: 14px 16px; border-radius: 16px;"
                                    onclick='openWelcomeAnnouncement(@json($item->judul), @json($item->isi), @json($item->created_at ? $item->created_at->translatedFormat("d M Y") : "Terbaru"))'>
                                    <div class="announcement-meta" style="display:flex; justify-content:space-between; align-items:center; margin-bottom: 4px;">
                                        <span><i class="fa-solid fa-bullhorn"></i> {{ $item->created_at ? $item->created_at->translatedFormat('d M Y') : 'Terbaru' }}</span>
                                        <span style="font-size:0.75rem; font-weight:700; color:#0ea5e9;">Baca &rarr;</span>
                                    </div>
                                    <h3 style="margin-bottom: 4px;">{{ $item->judul }}</h3>
                                    <p style="margin: 0;">{{ \Illuminate\Support\Str::limit(strip_tags($item->isi), 100) }}</p>
                                </article>
                            @endforeach
                        </div>
                    </div>
                </div>
            </section>
        @endif
    </main>

    <!-- Footer -->
    <footer class="footer">
        <div class="container footer-inner">
            <div class="footer-copy">
                &copy; {{ date('Y') }} {{ config('app.name', 'Sistem Absensi Sekolah') }}. Seluruh hak cipta dilindungi.
            </div>

            <nav class="footer-links" aria-label="Navigasi Footer">
                <a href="#cara-kerja">Cara Kerja</a>
                <a href="#fitur">Fitur</a>
                @if (Route::has('login'))
                    @auth
                        <a href="{{ route('home') }}">Dashboard</a>
                    @else
                        <a href="{{ route('login') }}">Masuk</a>
                        @if (Route::has('register'))
                            <a href="{{ route('register') }}">Daftar</a>
                        @endif
                    @endauth
                @endif
            </nav>
        </div>
    </footer>

    <script>
        const quotes = [
            { quote: "Pendidikan adalah paspor masa depan.", author: "Malcolm X" },
            { quote: "Semua orang adalah guru, setiap tempat adalah sekolah.", author: "Ki Hajar Dewantara" },
            { quote: "Pendidikan adalah senjata paling ampuh untuk mengubah dunia.", author: "Nelson Mandela" },
            { quote: "Pendidikan adalah jembatan emas menuju masa depan.", author: "Soekarno" },
            { quote: "Pendidikan bukan sekadar mengisi wadah, tetapi menyalakan api.", author: "William Butler Yeats" },
            { quote: "Janganlah pernah berhenti belajar, karena hidup tak pernah berhenti mengajarkan.", author: "Anonim" }
        ];

        const weatherApiKey = 'a8d9c0dc0485944b1b3a3faf28aea7b9';

        function applyTheme(theme) {
            document.documentElement.setAttribute('data-theme', theme);
            const icon = document.getElementById('theme-icon');
            if (icon) {
                icon.className = theme === 'dark' ? 'fa-solid fa-sun' : 'fa-solid fa-moon';
            }
        }

        function initTheme() {
            const saved = localStorage.getItem('welcome_theme');
            if (saved === 'dark' || saved === 'light') {
                applyTheme(saved);
                return;
            }
            applyTheme('light');
        }

        function updateClock() {
            const now = new Date();
            const dateStr = now.toLocaleDateString('id-ID', {
                weekday: 'short',
                day: 'numeric',
                month: 'short',
                year: 'numeric'
            });
            const timeStr = now.toLocaleTimeString('id-ID', {
                hour: '2-digit',
                minute: '2-digit',
                second: '2-digit'
            }).replace(/\./g, ':');

            const dateEl = document.getElementById('real-time-date');
            const clockEl = document.getElementById('real-time-clock');
            const mobileDateEl = document.getElementById('mobile-date');
            const mobileClockEl = document.getElementById('mobile-clock');
            if (dateEl) dateEl.textContent = dateStr;
            if (clockEl) clockEl.textContent = timeStr + ' WIB';
            if (mobileDateEl) mobileDateEl.textContent = dateStr;
            if (mobileClockEl) mobileClockEl.textContent = timeStr + ' WIB';
        }

        function setWeatherHTML(html) {
            const weatherEl = document.getElementById('real-time-weather');
            const mobileWeatherEl = document.getElementById('mobile-weather');
            if (weatherEl) weatherEl.innerHTML = html;
            if (mobileWeatherEl) mobileWeatherEl.innerHTML = html;
        }

        async function loadWeather(lat, lon) {
            if (!weatherApiKey) return;

            try {
                const res = await fetch(`https://api.openweathermap.org/data/2.5/weather?lat=${lat}&lon=${lon}&units=metric&lang=id&appid=${weatherApiKey}`);
                const data = await res.json();
                if (data.cod === 200 && data.weather && data.weather.length > 0) {
                    const temp = Math.round(data.main.temp);
                    const desc = data.weather[0].description;
                    const city = data.name ? `${data.name} • ` : '';
                    const iconUrl = `https://openweathermap.org/img/wn/${data.weather[0].icon}.png`;
                    setWeatherHTML(`<img src="${iconUrl}" alt="${desc}"><span>${city}${temp}°C, ${desc}</span>`);
                } else {
                    setWeatherHTML(`<i class="fa-solid fa-cloud-sun"></i><span>Cuaca lokal</span>`);
                }
            } catch {
                setWeatherHTML(`<i class="fa-solid fa-cloud-sun"></i><span>Cuaca lokal</span>`);
            }
        }

        function initWeather() {
            if (!navigator.geolocation) {
                setWeatherHTML(`<i class="fa-solid fa-location-dot"></i><span>Indonesia</span>`);
                return;
            }
            navigator.geolocation.getCurrentPosition(
                (pos) => loadWeather(pos.coords.latitude, pos.coords.longitude),
                () => setWeatherHTML(`<i class="fa-solid fa-cloud-sun"></i><span>Cuaca lokal</span>`),
                { timeout: 6000 }
            );
        }

        function setRandomQuote() {
            const item = quotes[Math.floor(Math.random() * quotes.length)];
            const qEl = document.getElementById('dynamic-quote');
            const aEl = document.getElementById('dynamic-author');
            if (qEl) qEl.textContent = `"${item.quote}"`;
            if (aEl) aEl.textContent = `— ${item.author}`;
        }

        document.addEventListener('DOMContentLoaded', () => {
            initTheme();
            updateClock();
            setInterval(updateClock, 1000);
            initWeather();
            setRandomQuote();

            const toggleBtn = document.getElementById('theme-toggle');
            if (toggleBtn) {
                toggleBtn.addEventListener('click', () => {
                    const current = document.documentElement.getAttribute('data-theme');
                    const next = current === 'dark' ? 'light' : 'dark';
                    localStorage.setItem('welcome_theme', next);
                    applyTheme(next);
                });
            }

            const nisnInput = document.getElementById('nisn-input');
            const portalForm = document.getElementById('student-portal-form');
            const btnDashboard = document.getElementById('btn-siswa-dashboard');
            const searchList = document.getElementById('student-search-list');
            const searchFeedback = document.getElementById('student-search-feedback');
            let searchTimer = null;

            function showStudentError(msg) {
                if (!searchFeedback) return;
                searchFeedback.className = 'student-search-feedback is-error';
                searchFeedback.innerHTML = `<i class="fa-solid fa-circle-exclamation"></i><span>${msg}</span>`;
            }

            function clearStudentFeedback() {
                if (searchFeedback) {
                    searchFeedback.className = 'student-search-feedback';
                    searchFeedback.innerHTML = '';
                }
            }

            function renderStudentList(items) {
                if (!searchList) return;
                if (!items || items.length === 0) {
                    searchList.classList.remove('is-open');
                    searchList.innerHTML = '';
                    return;
                }
                searchList.innerHTML = items.map(item => `
                    <div class="student-search-item">
                        <div class="student-search-meta">
                            <strong>${item.nama}</strong>
                            <span>NISN: ${item.nisn} &bull; Kelas: ${item.kelas}</span>
                        </div>
                        <div class="student-search-btns">
                            <a href="/absensi-mandiri/${encodeURIComponent(item.nisn)}" class="btn btn-primary btn-xs">Absen</a>
                            <a href="/siswa-dashboard/${encodeURIComponent(item.nisn)}" class="btn btn-emerald btn-xs">Dashboard</a>
                        </div>
                    </div>
                `).join('');
                searchList.classList.add('is-open');
            }

            async function searchStudents(query) {
                const res = await fetch(`/cari-siswa?q=${encodeURIComponent(query)}`);
                if (!res.ok) return [];
                return await res.json();
            }

            async function handleStudentNavigation(targetType) {
                const query = nisnInput ? nisnInput.value.trim() : '';
                if (!query) {
                    if (nisnInput) {
                        nisnInput.focus();
                        nisnInput.reportValidity();
                    }
                    return;
                }

                clearStudentFeedback();

                try {
                    const results = await searchStudents(query);
                    if (results.length === 0) {
                        renderStudentList([]);
                        showStudentError(`Siswa dengan NISN atau nama "${query}" tidak ditemukan.`);
                        return;
                    }

                    const exactNisn = results.find(r => r.nisn === query);
                    if (results.length === 1 || exactNisn) {
                        const chosen = exactNisn || results[0];
                        const prefix = targetType === 'dashboard' ? '/siswa-dashboard/' : '/absensi-mandiri/';
                        window.location.href = prefix + encodeURIComponent(chosen.nisn);
                        return;
                    }

                    renderStudentList(results);
                } catch {
                    showStudentError('Gagal mencari data siswa. Silakan coba lagi.');
                }
            }

            if (nisnInput) {
                nisnInput.addEventListener('input', () => {
                    clearStudentFeedback();
                    clearTimeout(searchTimer);
                    const q = nisnInput.value.trim();
                    if (q.length < 2) {
                        renderStudentList([]);
                        return;
                    }
                    searchTimer = setTimeout(async () => {
                        try {
                            const results = await searchStudents(q);
                            renderStudentList(results);
                        } catch {
                            renderStudentList([]);
                        }
                    }, 250);
                });
            }

            if (portalForm) {
                portalForm.addEventListener('submit', (e) => {
                    e.preventDefault();
                    handleStudentNavigation('mandiri');
                });
            }

            if (btnDashboard) {
                btnDashboard.addEventListener('click', () => {
                    handleStudentNavigation('dashboard');
                });
            }
        });

        function openWelcomeAnnouncement(title, body, dateStr) {
            document.getElementById('wModalTitle').textContent = title;
            document.getElementById('wModalBody').textContent = body;
            document.getElementById('wModalDate').textContent = dateStr ? 'Dipublikasikan: ' + dateStr : '';
            document.getElementById('welcomeAnnouncementModal').style.display = 'flex';
        }

        function closeWelcomeAnnouncement() {
            document.getElementById('welcomeAnnouncementModal').style.display = 'none';
        }

        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') closeWelcomeAnnouncement();
        });
    </script>

    <!-- Modal Pengumuman Welcome (Light & Dark Mode Ready) -->
    <div id="welcomeAnnouncementModal" onclick="if(event.target===this) closeWelcomeAnnouncement()"
        style="display:none; position:fixed; inset:0; z-index:9999; align-items:center; justify-content:center; padding:16px; background:rgba(15,23,42,0.55); backdrop-filter:blur(4px);">
        <div style="width:100%; max-width:520px; background:var(--bg-surface); color:var(--text-primary); border:1px solid var(--border-color); border-radius:24px; overflow:hidden; box-shadow:0 24px 48px rgba(0,0,0,0.25);">
            <div style="background:linear-gradient(125deg, #06b6d4, #0ea5e9); padding:18px 22px; color:#fff; display:flex; align-items:center; justify-content:space-between; gap:12px;">
                <div style="display:flex; align-items:flex-start; gap:10px; min-width:0; flex:1;">
                    <i class="fa-solid fa-bullhorn" style="margin-top:3px; flex-shrink:0;"></i>
                    <h3 id="wModalTitle" style="margin:0; font-size:1rem; font-weight:800; line-height:1.35; word-break:break-word;">Pengumuman</h3>
                </div>
                <button type="button" onclick="closeWelcomeAnnouncement()" style="width:32px; height:32px; border-radius:50%; border:none; background:rgba(255,255,255,0.2); color:#fff; cursor:pointer; font-weight:800;">&times;</button>
            </div>
            <div style="padding:22px; max-height:65vh; overflow-y:auto;">
                <div id="wModalDate" style="font-size:0.75rem; font-weight:700; color:#0ea5e9; margin-bottom:10px; text-transform:uppercase;"></div>
                <div id="wModalBody" style="font-size:0.92rem; line-height:1.65; color:var(--text-secondary); white-space:pre-line;"></div>
            </div>
            <div style="padding:14px 22px; border-top:1px solid var(--border-color); display:flex; justify-content:flex-end;">
                <button type="button" onclick="closeWelcomeAnnouncement()" style="padding:8px 18px; border-radius:12px; border:none; background:#0ea5e9; color:#fff; font-size:0.82rem; font-weight:700; cursor:pointer;">Tutup</button>
            </div>
        </div>
    </div>
</body>
</html>
