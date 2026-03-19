<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $settings['site_name'] ?? 'Photography Portfolio' }}</title>
    <meta name="description" content="{{ $settings['tagline'] ?? 'Photography Portfolio' }}">
    <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@300;400;500;600;700&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    <style>
        /* ====== SCROLL PROGRESS BAR ====== */
        .scroll-progress {
            position: fixed;
            top: 0;
            left: 0;
            width: 0%;
            height: 3px;
            background: linear-gradient(90deg, #a78bfa, #f59e0b, #a78bfa);
            background-size: 200% auto;
            animation: shimmer 9s linear infinite;
            z-index: 9999;
            transition: width 1s linear;
        }

        /* ====== FLOATING PARTICLES ====== */
        .particles-canvas {
            position: absolute;
            inset: 0;
            z-index: 0;
            pointer-events: none;
        }

        /* ====== CURSOR GLOW ====== */
        .cursor-glow {
            position: fixed;
            width: 300px;
            height: 300px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(167,139,250,0.06) 0%, transparent 70%);
            pointer-events: none;
            z-index: 0;
            transform: translate(-50%, -50%);
            transition: opacity 0.3s;
            opacity: 0;
        }
        body:hover .cursor-glow { opacity: 1; }

        /* ====== WHATSAPP FLOATING BUTTON ====== */
        .whatsapp-float {
            position: fixed;
            bottom: 32px;
            left: 32px;
            width: 56px;
            height: 56px;
            border-radius: 50%;
            background: #25D366;
            border: none;
            color: #fff;
            font-size: 26px;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 999;
            box-shadow: 0 4px 20px rgba(37,211,102,0.4);
            transition: all 0.3s;
            text-decoration: none;
        }
        .whatsapp-float:hover {
            transform: scale(1.1);
            box-shadow: 0 8px 30px rgba(37,211,102,0.5);
            color: #fff;
        }
        .whatsapp-float::after {
            content: '';
            position: absolute;
            inset: -4px;
            border-radius: 50%;
            border: 2px solid rgba(37,211,102,0.4);
            animation: waPulse 2s ease-in-out infinite;
        }
        @keyframes waPulse {
            0%, 100% { transform: scale(1); opacity: 1; }
            50% { transform: scale(1.3); opacity: 0; }
        }
        .whatsapp-tooltip {
            position: absolute;
            left: 68px;
            background: #1a1b20;
            color: #fafafa;
            padding: 8px 16px;
            border-radius: 10px;
            font-size: 13px;
            font-family: 'Inter', sans-serif;
            white-space: nowrap;
            opacity: 0;
            transform: translateX(-10px);
            transition: all 0.3s;
            pointer-events: none;
            border: 1px solid rgba(255,255,255,0.08);
        }
        .whatsapp-float:hover .whatsapp-tooltip {
            opacity: 1;
            transform: translateX(0);
        }

        /* ====== HERO VIDEO SHOWREEL ====== */
        .hero-video-bg {
            position: absolute;
            inset: 0;
            z-index: 0;
            overflow: hidden;
        }
        .hero-video-bg video {
            width: 100%;
            height: 100%;
            object-fit: cover;
            opacity: 0.2;
        }
        .hero-video-bg::after {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(to bottom, rgba(8,9,13,0.5) 0%, rgba(8,9,13,0.9) 100%);
        }

        /* ====== CV DOWNLOAD BUTTON ====== */
        .cv-download-btn {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            padding: 14px 28px;
            background: linear-gradient(135deg, rgba(245,158,11,0.15), rgba(245,158,11,0.05));
            border: 1px solid rgba(245,158,11,0.3);
            border-radius: 14px;
            color: #f59e0b;
            font-weight: 600;
            font-size: 14px;
            font-family: 'Inter', sans-serif;
            text-decoration: none;
            transition: all 0.3s;
            margin-top: 20px;
        }
        .cv-download-btn:hover {
            background: linear-gradient(135deg, rgba(245,158,11,0.25), rgba(245,158,11,0.1));
            border-color: rgba(245,158,11,0.5);
            transform: translateY(-2px);
            box-shadow: 0 8px 24px rgba(245,158,11,0.15);
            color: #fbbf24;
        }
        .cv-download-btn i {
            font-size: 16px;
        }

        /* ====== RESET & BASE ====== */
        *, *::before, *::after { margin: 0; padding: 0; box-sizing: border-box; }
        html { scroll-behavior: smooth; }
        body {
            font-family: 'Inter', sans-serif;
            background: #08090d;
            color: #d4d4d8;
            overflow-x: hidden;
            line-height: 1.6;
        }
        h1, h2, h3, h4 { font-family: 'Space Grotesk', sans-serif; color: #fafafa; }
        a { color: inherit; text-decoration: none; }
        img { max-width: 100%; display: block; }

        /* ====== NAVBAR ====== */
        .navbar {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            z-index: 1000;
            padding: 20px 40px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        }
        .navbar.scrolled {
            background: rgba(8, 9, 13, 0.85);
            backdrop-filter: blur(20px);
            padding: 14px 40px;
            border-bottom: 1px solid rgba(255,255,255,0.05);
        }
        .nav-logo {
            font-family: 'Space Grotesk', sans-serif;
            font-size: 22px;
            font-weight: 700;
            background: linear-gradient(135deg, #a78bfa, #f59e0b);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        .nav-links { display: flex; gap: 32px; list-style: none; }
        .nav-links a {
            font-size: 14px;
            font-weight: 500;
            color: #a1a1aa;
            transition: color 0.3s;
            position: relative;
        }
        .nav-links a::after {
            content: '';
            position: absolute;
            bottom: -4px;
            left: 0;
            width: 0;
            height: 2px;
            background: linear-gradient(90deg, #a78bfa, #f59e0b);
            transition: width 0.3s;
        }
        .nav-links a:hover, .nav-links a.active { color: #fafafa; }
        .nav-links a:hover::after, .nav-links a.active::after { width: 100%; }

        .hamburger {
            display: none;
            flex-direction: column;
            gap: 5px;
            cursor: pointer;
            z-index: 1001;
        }
        .hamburger span {
            width: 28px;
            height: 2px;
            background: #fafafa;
            transition: all 0.3s;
        }
        .hamburger.active span:nth-child(1) { transform: rotate(45deg) translate(5px, 5px); }
        .hamburger.active span:nth-child(2) { opacity: 0; }
        .hamburger.active span:nth-child(3) { transform: rotate(-45deg) translate(5px, -5px); }

        /* ====== HERO ====== */
        .hero {
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            text-align: center;
            padding: 0 24px;
            position: relative;
            overflow: hidden;
        }
        .hero-parallax-bg {
            position: absolute;
            inset: -50px;
            background: radial-gradient(ellipse at 30% 50%, rgba(167,139,250,0.05) 0%, transparent 50%),
                        radial-gradient(ellipse at 70% 50%, rgba(245,158,11,0.04) 0%, transparent 50%);
            z-index: 0;
            will-change: transform;
        }
        .hero::before {
            content: '';
            position: absolute;
            width: 600px;
            height: 600px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(167,139,250,0.12) 0%, transparent 70%);
            top: 20%;
            left: 10%;
            animation: float 8s ease-in-out infinite;
        }
        .hero::after {
            content: '';
            position: absolute;
            width: 500px;
            height: 500px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(245,158,11,0.08) 0%, transparent 70%);
            bottom: 10%;
            right: 10%;
            animation: float 10s ease-in-out infinite reverse;
        }
        @keyframes float {
            0%, 100% { transform: translate(0, 0) scale(1); }
            50% { transform: translate(30px, -30px) scale(1.05); }
        }
        .hero-content {
            position: relative;
            z-index: 1;
        }
        .hero-badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 8px 20px;
            background: rgba(167,139,250,0.1);
            border: 1px solid rgba(167,139,250,0.2);
            border-radius: 100px;
            font-size: 13px;
            color: #a78bfa;
            margin-bottom: 24px;
            animation: fadeInUp 0.8s ease;
        }
        .hero h1 {
            font-size: clamp(48px, 8vw, 96px);
            font-weight: 700;
            line-height: 1.05;
            letter-spacing: -2px;
            margin-bottom: 20px;
            animation: fadeInUp 0.8s ease 0.2s both;
            max-width: 700px;
            margin-left: auto;
            margin-right: auto;
        }
        /* ====== TYPING CURSOR ====== */
        .typing-cursor {
            display: inline-block;
            width: 3px;
            height: 0.9em;
            background: #f59e0b;
            margin-left: 4px;
            animation: blink 1s step-end infinite;
            vertical-align: baseline;
        }
        @keyframes blink {
            50% { opacity: 0; }
        }
        .hero h1 .gradient-text {
            background: linear-gradient(135deg, #a78bfa 0%, #f59e0b 50%, #a78bfa 100%);
            background-size: 200% auto;
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            animation: shimmer 3s linear infinite;
        }
        @keyframes shimmer {
            0% { background-position: 0% center; }
            100% { background-position: 200% center; }
        }
        .hero p {
            font-size: 18px;
            color: #71717a;
            max-width: 500px;
            margin: 0 auto 36px;
            animation: fadeInUp 0.8s ease 0.4s both;
        }
        .hero-cta {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            padding: 16px 32px;
            background: linear-gradient(135deg, #a78bfa, #7c3aed);
            border-radius: 14px;
            color: #fff;
            font-weight: 600;
            font-size: 15px;
            transition: all 0.3s;
            animation: fadeInUp 0.8s ease 0.6s both;
        }
        .hero-cta:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 40px rgba(167,139,250,0.3);
            color: #fff;
        }
        .scroll-indicator {
            position: absolute;
            bottom: 40px;
            left: 50%;
            transform: translateX(-50%);
            animation: bounce 2s infinite;
            z-index: 1;
        }
        .scroll-indicator span {
            display: block;
            width: 24px;
            height: 40px;
            border: 2px solid rgba(255,255,255,0.2);
            border-radius: 20px;
            position: relative;
        }
        .scroll-indicator span::after {
            content: '';
            position: absolute;
            top: 8px;
            left: 50%;
            transform: translateX(-50%);
            width: 4px;
            height: 8px;
            background: #a78bfa;
            border-radius: 4px;
            animation: scrollDot 2s infinite;
        }
        @keyframes bounce { 0%, 100% { transform: translateX(-50%) translateY(0); } 50% { transform: translateX(-50%) translateY(10px); } }
        @keyframes scrollDot { 0% { opacity: 1; top: 8px; } 100% { opacity: 0; top: 22px; } }

        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* ====== SECTIONS ====== */
        section { padding: 100px 24px; }
        .section-header {
            text-align: center;
            margin-bottom: 60px;
        }
        .section-header h2 {
            font-size: 40px;
            font-weight: 700;
            margin-bottom: 16px;
            letter-spacing: -1px;
        }
        .section-header p {
            color: #71717a;
            font-size: 16px;
            max-width: 500px;
            margin: 0 auto;
        }
        .section-divider {
            width: 60px;
            height: 3px;
            background: linear-gradient(90deg, #a78bfa, #f59e0b);
            margin: 16px auto 0;
            border-radius: 3px;
        }

        /* ====== ABOUT ====== */
        .about-wrapper {
            max-width: 1100px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: 340px 1fr;
            gap: 60px;
            align-items: center;
        }
        .about-photo {
            position: relative;
            padding: 20px;
        }
        .about-photo img {
            width: 100%;
            aspect-ratio: 3/4;
            object-fit: cover;
            border-radius: 20px;
            position: relative;
            z-index: 2;
            box-shadow: 0 20px 60px rgba(0,0,0,0.4);
        }
        /* Animated gradient ring behind photo */
        .about-photo::before {
            content: '';
            position: absolute;
            top: 10px;
            left: 10px;
            right: 10px;
            bottom: 10px;
            border-radius: 24px;
            background: linear-gradient(135deg, rgba(167,139,250,0.4), rgba(167,139,250,0.1), rgba(124,58,237,0.3));
            z-index: 1;
        }

        /* Decorative dot grid */
        .about-photo::after {
            content: '';
            position: absolute;
            width: 120px;
            height: 120px;
            bottom: -10px;
            right: -15px;
            background-image: radial-gradient(circle, rgba(167,139,250,0.4) 1.5px, transparent 1.5px);
            background-size: 14px 14px;
            z-index: 0;
        }
        .about-photo .photo-glow {
            position: absolute;
            inset: -20px;
            border-radius: 30px;
            background: linear-gradient(135deg, rgba(167,139,250,0.2), rgba(245,158,11,0.1));
            z-index: 0;
            filter: blur(40px);
            animation: glowPulse 3s ease-in-out infinite;
        }
        @keyframes glowPulse {
            0%, 100% { opacity: 0.5; transform: scale(1); }
            50% { opacity: 1; transform: scale(1.08); }
        }
        /* Floating accent shape */
        .about-photo .photo-accent {
            position: absolute;
            width: 60px;
            height: 60px;
            border: 2px solid rgba(245,158,11,0.3);
            border-radius: 12px;
            top: -5px;
            left: -5px;
            z-index: 3;
            transform: rotate(15deg);
            animation: floatAccent 4s ease-in-out infinite;
        }
        .about-photo .photo-accent-2 {
            position: absolute;
            width: 40px;
            height: 40px;
            background: rgba(167,139,250,0.15);
            border-radius: 50%;
            bottom: 10px;
            left: -10px;
            z-index: 3;
            animation: floatAccent 5s ease-in-out infinite reverse;
        }
        @keyframes floatAccent {
            0%, 100% { transform: rotate(15deg) translate(0, 0); }
            50% { transform: rotate(15deg) translate(5px, -8px); }
        }
        .about-photo-placeholder {
            width: 100%;
            aspect-ratio: 3/4;
            border-radius: 20px;
            background: linear-gradient(135deg, #16181d, #1e2028);
            border: 2px solid rgba(167,139,250,0.2);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 80px;
            position: relative;
            z-index: 2;
        }
        .about-text h3 {
            font-size: 28px;
            margin-bottom: 16px;
        }
        .about-text p {
            color: #a1a1aa;
            font-size: 16px;
            line-height: 1.8;
            margin-bottom: 24px;
        }
        .about-stats {
            display: flex;
            gap: 40px;
        }
        .about-stats .stat {
            text-align: center;
        }
        .about-stats .stat-number {
            font-family: 'Space Grotesk', sans-serif;
            font-size: 32px;
            font-weight: 700;
            background: linear-gradient(135deg, #a78bfa, #f59e0b);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        .about-stats .stat-label {
            font-size: 13px;
            color: #71717a;
            margin-top: 2px;
        }

        /* ====== GALLERY ====== */
        #gallery { background: #0b0c10; }
        .filter-bar {
            display: flex;
            justify-content: center;
            gap: 8px;
            flex-wrap: wrap;
            margin-bottom: 48px;
        }
        .filter-btn {
            padding: 10px 24px;
            border: 1px solid rgba(255,255,255,0.08);
            background: transparent;
            border-radius: 100px;
            color: #a1a1aa;
            font-size: 14px;
            font-weight: 500;
            cursor: pointer;
            font-family: inherit;
            transition: all 0.3s;
        }
        .filter-btn:hover, .filter-btn.active {
            background: linear-gradient(135deg, rgba(167,139,250,0.15), rgba(245,158,11,0.1));
            border-color: rgba(167,139,250,0.3);
            color: #fafafa;
        }

        .gallery-grid {
            max-width: 1400px;
            margin: 0 auto;
            columns: 4;
            column-gap: 16px;
        }
        .gallery-item {
            break-inside: avoid;
            margin-bottom: 16px;
            border-radius: 16px;
            overflow: hidden;
            position: relative;
            cursor: pointer;
            transition: transform 0.5s cubic-bezier(0.4, 0, 0.2, 1), box-shadow 0.4s ease;
            transform-style: preserve-3d;
            will-change: transform;
        }
        .gallery-item:hover {
            box-shadow: 0 20px 60px rgba(167,139,250,0.15);
        }
        /* Staggered entrance */
        .gallery-item.stagger-in {
            opacity: 0;
            transform: translateY(40px) scale(0.95);
        }
        .gallery-item.stagger-visible {
            opacity: 1;
            transform: translateY(0) scale(1);
            transition: opacity 0.6s ease, transform 0.6s cubic-bezier(0.4, 0, 0.2, 1);
        }
        /* Blur-up lazy load */
        .gallery-item img {
            transition: filter 0.6s ease, transform 0.6s cubic-bezier(0.4, 0, 0.2, 1);
        }
        .gallery-item img.lazy-blur {
            filter: blur(20px);
            transform: scale(1.1);
        }
        .gallery-item img.lazy-loaded {
            filter: blur(0);
            transform: scale(1);
        }
        .gallery-item img, .gallery-item video {
            width: 100%;
            display: block;
            transition: transform 0.6s cubic-bezier(0.4, 0, 0.2, 1);
        }
        .gallery-item:hover img, .gallery-item:hover video { transform: scale(1.08); }
        .gallery-item .video-play-icon {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            width: 56px;
            height: 56px;
            background: rgba(0,0,0,0.6);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #fff;
            font-size: 22px;
            pointer-events: none;
            transition: all 0.3s;
            z-index: 2;
        }
        .gallery-item:hover .video-play-icon {
            background: rgba(167,139,250,0.8);
            transform: translate(-50%, -50%) scale(1.1);
        }
        .gallery-item .overlay {
            position: absolute;
            inset: 0;
            background: linear-gradient(to top, rgba(0,0,0,0.8) 0%, transparent 60%);
            opacity: 0;
            transition: opacity 0.4s;
            display: flex;
            flex-direction: column;
            justify-content: flex-end;
            padding: 24px;
        }
        .gallery-item:hover .overlay { opacity: 1; }
        .gallery-item .overlay h4 {
            font-size: 16px;
            font-weight: 600;
            margin-bottom: 4px;
        }
        .gallery-item .overlay span {
            font-size: 13px;
            color: #a78bfa;
        }
        .gallery-item.hidden {
            display: none;
        }

        /* ====== LIGHTBOX ====== */
        .lightbox {
            position: fixed;
            inset: 0;
            z-index: 9999;
            background: rgba(0,0,0,0.95);
            backdrop-filter: blur(10px);
            display: flex;
            align-items: center;
            justify-content: center;
            opacity: 0;
            visibility: hidden;
            transition: all 0.3s;
        }
        .lightbox.active {
            opacity: 1;
            visibility: visible;
        }
        .lightbox img, .lightbox video {
            max-width: 90vw;
            max-height: 85vh;
            object-fit: contain;
            border-radius: 8px;
            transition: transform 0.3s;
        }
        .lightbox-close {
            position: absolute;
            top: 24px;
            right: 24px;
            width: 48px;
            height: 48px;
            background: rgba(255,255,255,0.1);
            border: none;
            border-radius: 50%;
            color: #fff;
            font-size: 20px;
            cursor: pointer;
            transition: all 0.3s;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .lightbox-close:hover { background: rgba(255,255,255,0.2); transform: rotate(90deg); }
        .lightbox-nav {
            position: absolute;
            top: 50%;
            transform: translateY(-50%);
            width: 52px;
            height: 52px;
            background: rgba(255,255,255,0.08);
            border: 1px solid rgba(255,255,255,0.1);
            border-radius: 50%;
            color: #fff;
            font-size: 18px;
            cursor: pointer;
            transition: all 0.3s;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .lightbox-nav:hover { background: rgba(255,255,255,0.15); }
        .lightbox-prev { left: 24px; }
        .lightbox-next { right: 24px; }
        .lightbox-info {
            position: absolute;
            bottom: 24px;
            left: 50%;
            transform: translateX(-50%);
            text-align: center;
            color: #fff;
        }
        .lightbox-info h4 { font-size: 18px; font-family: 'Space Grotesk', sans-serif; margin-bottom: 4px; }
        .lightbox-info span { font-size: 14px; color: #a78bfa; }

        /* ====== CONTACT ====== */
        .contact-wrapper {
            max-width: 600px;
            margin: 0 auto;
            text-align: center;
        }
        .social-links {
            display: flex;
            justify-content: center;
            gap: 16px;
            margin-top: 32px;
        }
        .social-link {
            width: 56px;
            height: 56px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 16px;
            background: rgba(255,255,255,0.04);
            border: 1px solid rgba(255,255,255,0.08);
            font-size: 22px;
            color: #a1a1aa;
            transition: all 0.3s;
        }
        .social-link:hover {
            background: linear-gradient(135deg, rgba(167,139,250,0.15), rgba(245,158,11,0.1));
            border-color: rgba(167,139,250,0.3);
            color: #a78bfa;
            transform: translateY(-4px);
        }
        .contact-email {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            margin-top: 24px;
            padding: 14px 28px;
            background: rgba(255,255,255,0.04);
            border: 1px solid rgba(255,255,255,0.08);
            border-radius: 14px;
            color: #a1a1aa;
            font-size: 15px;
            transition: all 0.3s;
        }
        .contact-email:hover {
            border-color: rgba(167,139,250,0.3);
            color: #fafafa;
        }

        /* ====== FOOTER ====== */
        footer {
            border-top: 1px solid rgba(255,255,255,0.05);
            padding: 32px 24px;
            text-align: center;
            font-size: 13px;
            color: #52525b;
        }
        .back-to-top-float {
            position: fixed;
            bottom: 32px;
            right: 32px;
            width: 48px;
            height: 48px;
            border-radius: 14px;
            background: linear-gradient(135deg, #a78bfa, #7c3aed);
            border: none;
            color: #fff;
            font-size: 18px;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 999;
            opacity: 0;
            transform: translateY(20px);
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            box-shadow: 0 8px 32px rgba(167,139,250,0.3);
        }
        .back-to-top-float.visible {
            opacity: 1;
            transform: translateY(0);
        }
        .back-to-top-float:hover {
            transform: translateY(-4px);
            box-shadow: 0 12px 40px rgba(167,139,250,0.4);
        }
        .back-to-top {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 44px;
            height: 44px;
            border-radius: 12px;
            background: rgba(255,255,255,0.04);
            border: 1px solid rgba(255,255,255,0.08);
            color: #71717a;
            font-size: 16px;
            transition: all 0.3s;
            margin-bottom: 16px;
        }
        .back-to-top:hover {
            background: rgba(167,139,250,0.1);
            border-color: rgba(167,139,250,0.3);
            color: #a78bfa;
            transform: translateY(-3px);
        }

        /* ====== REVEAL ANIMATION ====== */
        .reveal {
            opacity: 0;
            transform: translateY(40px);
            transition: all 0.8s cubic-bezier(0.4, 0, 0.2, 1);
        }
        .reveal.visible {
            opacity: 1;
            transform: translateY(0);
        }

        /* ====== EMPTY STATE ====== */
        .empty-gallery {
            text-align: center;
            padding: 80px 24px;
            color: #52525b;
        }
        .empty-gallery i {
            font-size: 64px;
            margin-bottom: 16px;
            opacity: 0.3;
        }
        .empty-gallery p { font-size: 16px; }

        /* ====== VIDEOGRAPHY SECTION ====== */
        .video-grid {
            max-width: 1200px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 28px;
        }
        .video-card {
            background: linear-gradient(145deg, #14161c, #0f1117);
            border: 1px solid rgba(255,255,255,0.06);
            border-radius: 20px;
            overflow: hidden;
            transition: all 0.5s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
        }
        .video-card::before {
            content: '';
            position: absolute;
            inset: 0;
            border-radius: 20px;
            background: linear-gradient(135deg, rgba(245,158,11,0.05), transparent, rgba(167,139,250,0.05));
            opacity: 0;
            transition: opacity 0.4s;
            z-index: 0;
            pointer-events: none;
        }
        .video-card:hover::before { opacity: 1; }
        .video-card:hover {
            transform: translateY(-8px);
            border-color: rgba(245,158,11,0.25);
            box-shadow: 0 24px 64px rgba(0,0,0,0.5), 0 0 40px rgba(245,158,11,0.05);
        }
        .video-card-player {
            position: relative;
            aspect-ratio: 16/9;
            overflow: hidden;
            background: #0a0b0f;
        }
        .video-card-player video {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.6s ease;
        }
        .video-card:hover .video-card-player video {
            transform: scale(1.03);
        }
        .video-card-overlay {
            position: absolute;
            inset: 0;
            background: linear-gradient(to top, rgba(0,0,0,0.6) 0%, rgba(0,0,0,0.15) 50%, rgba(0,0,0,0.1) 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.4s;
        }
        .video-card-overlay.playing {
            background: transparent;
        }
        .video-card-overlay.playing .video-play-btn {
            opacity: 0;
            transform: scale(0.5);
        }
        .video-play-btn {
            width: 72px;
            height: 72px;
            background: rgba(245,158,11,0.2);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border: 2px solid rgba(245,158,11,0.3);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #fff;
            font-size: 22px;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
        }
        .video-play-btn i {
            margin-left: 3px;
        }
        .video-play-btn::after {
            content: '';
            position: absolute;
            inset: -6px;
            border-radius: 50%;
            border: 1.5px solid rgba(245,158,11,0.15);
            animation: playPulse 2.5s ease-in-out infinite;
        }
        @keyframes playPulse {
            0%, 100% { transform: scale(1); opacity: 1; }
            50% { transform: scale(1.2); opacity: 0; }
        }
        .video-card:hover .video-play-btn {
            background: rgba(245,158,11,0.5);
            border-color: rgba(245,158,11,0.6);
            transform: scale(1.1);
            box-shadow: 0 0 30px rgba(245,158,11,0.3);
        }
        .video-featured-badge {
            position: absolute;
            top: 12px;
            right: 12px;
            background: linear-gradient(135deg, rgba(245,158,11,0.9), rgba(234,88,12,0.9));
            color: #fff;
            padding: 6px 14px;
            border-radius: 10px;
            font-size: 12px;
            font-weight: 600;
            z-index: 2;
            backdrop-filter: blur(8px);
            letter-spacing: 0.3px;
        }
        /* Video progress bar */
        .video-card-player::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            height: 3px;
            width: 0%;
            background: linear-gradient(90deg, #f59e0b, #a78bfa);
            z-index: 3;
            transition: width 0.1s linear;
        }
        .video-card-info {
            padding: 20px 24px;
            position: relative;
            z-index: 1;
        }
        .video-card-info h4 {
            font-size: 17px;
            font-weight: 600;
            margin-bottom: 10px;
            color: #fafafa;
            line-height: 1.3;
        }
        .video-card-category {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 5px 14px;
            background: rgba(245,158,11,0.08);
            border: 1px solid rgba(245,158,11,0.12);
            border-radius: 100px;
            font-size: 12px;
            color: #f59e0b;
            font-weight: 500;
        }
        .video-card-desc {
            color: #71717a;
            font-size: 14px;
            margin-top: 8px;
            line-height: 1.6;
        }
        /* Video stagger entrance */
        .video-card {
            opacity: 0;
            transform: translateY(30px);
            animation: videoFadeIn 0.6s ease forwards;
        }
        @keyframes videoFadeIn {
            to { opacity: 1; transform: translateY(0); }
        }
        .video-card:nth-child(1) { animation-delay: 0.1s; }
        .video-card:nth-child(2) { animation-delay: 0.2s; }
        .video-card:nth-child(3) { animation-delay: 0.3s; }
        .video-card:nth-child(4) { animation-delay: 0.4s; }
        .video-card:nth-child(5) { animation-delay: 0.5s; }
        .video-card:nth-child(6) { animation-delay: 0.6s; }

        /* ====== RESPONSIVE ====== */
        @media (max-width: 1024px) {
            .gallery-grid { columns: 3; }
        }
        @media (max-width: 768px) {
            .nav-links {
                position: fixed;
                top: 0;
                right: -100%;
                width: 280px;
                height: 100vh;
                background: rgba(8, 9, 13, 0.98);
                backdrop-filter: blur(20px);
                flex-direction: column;
                padding: 100px 40px;
                gap: 24px;
                transition: right 0.4s cubic-bezier(0.4, 0, 0.2, 1);
                border-left: 1px solid rgba(255,255,255,0.05);
            }
            .nav-links.active { right: 0; }
            .hamburger { display: flex; }

            .about-wrapper {
                grid-template-columns: 1fr;
                gap: 40px;
                text-align: center;
            }
            .about-photo { max-width: 250px; margin: 0 auto; }
            .about-stats { justify-content: center; }

            .gallery-grid { columns: 2; }
            .video-grid { grid-template-columns: 1fr; }

            .section-header h2 { font-size: 32px; }
        }
        @media (max-width: 480px) {
            .gallery-grid { columns: 2; gap: 8px; }
            .video-grid { grid-template-columns: 1fr; }
            .navbar { padding: 16px 20px; }
            .about-stats { gap: 20px; }
        }
    </style>
</head>
<body>

    <!-- Scroll Progress Bar -->
    <div class="scroll-progress" id="scrollProgress"></div>

    <!-- Cursor Glow -->
    <div class="cursor-glow" id="cursorGlow"></div>

    <!-- Navbar -->
    <nav class="navbar" id="navbar">
        <a href="#" class="nav-logo">{{ $settings['site_name'] ?? 'Portfolio' }}</a>
        <ul class="nav-links" id="navLinks">
            <li><a href="#hero" class="active">Home</a></li>
            <li><a href="#about">About</a></li>
            <li><a href="#gallery">Foto</a></li>
            <li><a href="#videography">Video</a></li>
            <li><a href="#contact">Contact</a></li>
        </ul>
        <div class="hamburger" id="hamburger">
            <span></span><span></span><span></span>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero" id="hero">
        @if(!empty($settings['showreel_video']))
        <div class="hero-video-bg">
            <video autoplay muted loop playsinline>
                <source src="{{ asset('storage/' . $settings['showreel_video']) }}" type="video/mp4">
            </video>
        </div>
        @endif
        <div class="hero-parallax-bg" id="heroParallax"></div>
        <canvas class="particles-canvas" id="particlesCanvas"></canvas>
        <div class="hero-content">
            <div class="hero-badge">
                <i class="fas fa-camera"></i> Photography & Videography
            </div>
            <h1>
                <span class="gradient-text" id="typingText"></span><span class="typing-cursor"></span>
            </h1>
            <div style="display: flex; gap: 12px; justify-content: center; flex-wrap: wrap;">
                <a href="#gallery" class="hero-cta">
                    <i class="fas fa-images"></i> Lihat Galeri
                </a>
                @if(!empty($settings['whatsapp']))
                <a href="https://wa.me/{{ $settings['whatsapp'] }}?text=Halo%2C%20saya%20tertarik%20dengan%20jasa%20fotografi%20Anda" target="_blank" class="hero-cta" style="background: linear-gradient(135deg, #25D366, #128C7E);">
                    <i class="fab fa-whatsapp"></i> Hubungi Saya
                </a>
                @endif
            </div>
        </div>
        <div class="scroll-indicator">
            <span></span>
        </div>
        <div style="position: absolute; bottom: 0; left: 0; right: 0; height: 200px; background: linear-gradient(to bottom, transparent, #0a0b0f); z-index: 2; pointer-events: none;"></div>
    </section>

    <!-- About Section -->
    <section id="about">
        <div class="section-header reveal">
            <h2>Tentang Saya</h2>
            <p>Mengenal di balik lensa</p>
            <div class="section-divider"></div>
        </div>
        <div class="about-wrapper reveal">
            <div class="about-photo">
                @if(!empty($settings['profile_photo']))
                    <img src="{{ asset('storage/' . $settings['profile_photo']) }}" alt="Profile">
                    <div class="photo-glow"></div>
                    <div class="photo-accent"></div>
                    <div class="photo-accent-2"></div>
                @else
                    <div class="about-photo-placeholder">📷</div>
                @endif
            </div>
            <div class="about-text">
                <h3>{{ $settings['name'] ?? $settings['site_name'] ?? 'Photographer' }}</h3>
                <p>{{ $settings['bio'] ?? 'Seorang fotografer yang passionate dalam menangkap momen-momen berharga. Setiap foto yang diambil menceritakan sebuah kisah yang unik dan penuh makna.' }}</p>
                <div class="about-stats">
                    <div class="stat">
                        <div class="stat-number" data-count="{{ $photos->count() }}">0</div>
                        <div class="stat-label">Foto</div>
                    </div>
                    <div class="stat">
                        <div class="stat-number" data-count="{{ $videos->count() }}">0</div>
                        <div class="stat-label">Video</div>
                    </div>
                    <div class="stat">
                        <div class="stat-number" data-count="{{ $photoCategories->count() + $videoCategories->count() }}">0</div>
                        <div class="stat-label">Kategori</div>
                    </div>
                    <div class="stat">
                        <div class="stat-number" data-count="{{ $visitorCount }}">0</div>
                        <div class="stat-label">Pengunjung</div>
                    </div>
                </div>
                @if(!empty($settings['cv_file']))
                <a href="{{ asset('storage/' . $settings['cv_file']) }}" target="_blank" class="cv-download-btn">
                    <i class="fas fa-file-pdf"></i> Download CV
                </a>
                @endif
            </div>
        </div>
    </section>

    <!-- Gallery Section (Photos Only) -->
    <section id="gallery">
        <div class="section-header reveal">
            <h2><i class="fas fa-camera" style="font-size: 28px; color: #a78bfa; margin-right: 12px;"></i> Photography</h2>
            <p>Koleksi karya fotografi terbaik</p>
            <div class="section-divider"></div>
        </div>

        @if($photos->count())
            <div class="filter-bar reveal">
                <button class="filter-btn active" data-filter="all">Semua</button>
                @foreach($photoCategories as $category)
                    @if($photos->where('category_id', $category->id)->count())
                        <button class="filter-btn" data-filter="{{ $category->slug }}">{{ $category->name }}</button>
                    @endif
                @endforeach
            </div>

            <div class="gallery-grid reveal" id="galleryGrid">
                @foreach($photos as $photo)
                    <div class="gallery-item" data-category="{{ $photo->category->slug }}" data-src="{{ $photo->image_url }}" data-title="{{ $photo->title }}" data-cat="{{ $photo->category->name }}" data-type="photo">
                        <img src="{{ $photo->thumbnail_url }}" alt="{{ $photo->title }}" loading="lazy">
                        <div class="overlay">
                            <h4>{{ $photo->title }}</h4>
                            <span>{{ $photo->category->name }}</span>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="empty-gallery reveal">
                <i class="fas fa-camera-retro"></i>
                <p>Belum ada foto yang diupload.</p>
            </div>
        @endif
    </section>

    <!-- Videography Section -->
    <section id="videography" style="background: #0b0c10;">
        <div class="section-header reveal">
            <h2><i class="fas fa-film" style="font-size: 28px; color: #f59e0b; margin-right: 12px;"></i> Videography</h2>
            <p>Koleksi karya videografi</p>
            <div class="section-divider"></div>
        </div>

        @if($videos->count())
            @if($videoCategories->count() > 1)
            <div class="filter-bar reveal" style="margin-bottom: 32px;">
                <button class="filter-btn active" data-filter="all" onclick="filterVideos('all', this)">Semua</button>
                @foreach($videoCategories as $vCat)
                    @if($videos->where('category_id', $vCat->id)->count())
                        <button class="filter-btn" data-filter="{{ $vCat->slug }}" onclick="filterVideos('{{ $vCat->slug }}', this)">{{ $vCat->name }}</button>
                    @endif
                @endforeach
            </div>
            @endif
            <div class="video-grid reveal" id="videoGrid">
                @foreach($videos as $video)
                <div class="video-card" data-category="{{ $video->category->slug }}" data-gdrive="{{ $video->isGdriveVideo() ? '1' : '0' }}" data-embed-url="{{ $video->isGdriveVideo() ? $video->gdrive_embed_url : '' }}" data-video-url="{{ !$video->isGdriveVideo() ? $video->image_url : '' }}">
                    <div class="video-card-player">
                        @if($video->isGdriveVideo())
                            <iframe src="{{ $video->gdrive_embed_url }}" style="width: 100%; height: 100%; border: none;" allowfullscreen allow="autoplay"></iframe>
                        @else
                            <video src="{{ $video->image_url }}" preload="metadata" muted loop></video>
                        @endif
                        @if(!$video->isGdriveVideo())
                        <div class="video-card-overlay" onclick="toggleVideoPlay(this)">
                            <div class="video-play-btn">
                                <i class="fas fa-play"></i>
                            </div>
                        </div>
                        @endif
                        @if($video->is_featured)
                            <span class="video-featured-badge"><i class="fas fa-star"></i> Unggulan</span>
                        @endif
                    </div>
                    <div class="video-card-info">
                        <h4>{{ $video->title }}</h4>
                        <div class="video-card-meta">
                            <span class="video-card-category">{{ $video->category->name }}</span>
                            @if($video->description)
                                <p class="video-card-desc">{{ $video->description }}</p>
                            @endif
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        @else
            <div class="empty-gallery reveal">
                <i class="fas fa-video"></i>
                <p>Belum ada video yang diupload.</p>
            </div>
        @endif
    </section>

    <!-- Contact Section -->
    <section id="contact">
        <div class="section-header reveal">
            <h2>Hubungi Saya</h2>
            <p>Mari berkolaborasi untuk proyek foto & video Anda</p>
            <div class="section-divider"></div>
        </div>
        <div class="contact-wrapper reveal">
            <div class="social-links">
                @if(!empty($settings['whatsapp']))
                    <a href="https://wa.me/{{ $settings['whatsapp'] }}?text=Halo%2C%20saya%20tertarik%20dengan%20jasa%20fotografi%20Anda" target="_blank" class="social-link" title="WhatsApp" style="background: rgba(37,211,102,0.1); border-color: rgba(37,211,102,0.2);">
                        <i class="fab fa-whatsapp" style="color: #25D366;"></i>
                    </a>
                @endif
                @if(!empty($settings['instagram']))
                    <a href="{{ $settings['instagram'] }}" target="_blank" class="social-link" title="Instagram"><i class="fab fa-instagram"></i></a>
                @endif
                @if(!empty($settings['github']))
                    <a href="{{ $settings['github'] }}" target="_blank" class="social-link" title="GitHub"><i class="fab fa-github"></i></a>
                @endif
                @if(!empty($settings['linkedin']))
                    <a href="{{ $settings['linkedin'] }}" target="_blank" class="social-link" title="LinkedIn"><i class="fab fa-linkedin-in"></i></a>
                @endif
            </div>
            @if(!empty($settings['whatsapp']))
                <a href="https://wa.me/{{ $settings['whatsapp'] }}?text=Halo%2C%20saya%20tertarik%20dengan%20jasa%20fotografi%20Anda" target="_blank" class="contact-email" style="border-color: rgba(37,211,102,0.3);">
                    <i class="fab fa-whatsapp" style="color: #25D366;"></i> Chat via WhatsApp
                </a>
            @endif
            @if(!empty($settings['email']))
                <a href="mailto:{{ $settings['email'] }}" class="contact-email">
                    <i class="fas fa-envelope"></i> {{ $settings['email'] }}
                </a>
            @endif
        </div>
    </section>

    <!-- Footer -->
    <footer>
        <a href="#hero" class="back-to-top"><i class="fas fa-arrow-up"></i></a>
        <p>&copy; {{ date('Y') }} {{ $settings['site_name'] ?? 'Photography Portfolio' }}. All rights reserved.</p>
    </footer>

    <!-- WhatsApp Floating Button -->
    @if(!empty($settings['whatsapp']))
    <a href="https://wa.me/{{ $settings['whatsapp'] }}?text=Halo%2C%20saya%20tertarik%20dengan%20jasa%20fotografi%20Anda" target="_blank" class="whatsapp-float" id="whatsappFloat">
        <i class="fab fa-whatsapp"></i>
        <span class="whatsapp-tooltip">Chat WhatsApp</span>
    </a>
    @endif

    <!-- Floating Back to Top -->
    <button class="back-to-top-float" id="backToTopFloat" onclick="window.scrollTo({top:0,behavior:'smooth'})">
        <i class="fas fa-arrow-up"></i>
    </button>

    <!-- Lightbox (Photos Only) -->
    <div class="lightbox" id="lightbox">
        <button class="lightbox-close" id="lightboxClose"><i class="fas fa-times"></i></button>
        <button class="lightbox-nav lightbox-prev" id="lightboxPrev"><i class="fas fa-chevron-left"></i></button>
        <button class="lightbox-nav lightbox-next" id="lightboxNext"><i class="fas fa-chevron-right"></i></button>
        <img src="" alt="" id="lightboxImg">
        <div class="lightbox-info">
            <h4 id="lightboxTitle"></h4>
            <span id="lightboxCat"></span>
        </div>
    </div>

    <!-- Video Lightbox -->
    <div class="lightbox" id="videoLightbox">
        <button class="lightbox-close" id="videoLightboxClose"><i class="fas fa-times"></i></button>
        <button class="lightbox-nav lightbox-prev" id="videoLightboxPrev"><i class="fas fa-chevron-left"></i></button>
        <button class="lightbox-nav lightbox-next" id="videoLightboxNext"><i class="fas fa-chevron-right"></i></button>
        <video src="" controls autoplay id="videoLightboxPlayer" style="max-width: 90vw; max-height: 85vh; border-radius: 12px; outline: none;"></video>
        <iframe id="videoLightboxIframe" src="" style="width: 85vw; max-width: 1000px; aspect-ratio: 16/9; border: none; border-radius: 12px; display: none;" allowfullscreen allow="autoplay"></iframe>
        <div class="lightbox-info">
            <h4 id="videoLightboxTitle"></h4>
            <span id="videoLightboxCat" style="color: #f59e0b;"></span>
        </div>
    </div>

    <script>
    // ===== Video Lightbox =====
    const videoLightbox = document.getElementById('videoLightbox');
    const videoLightboxPlayer = document.getElementById('videoLightboxPlayer');
    const videoLightboxIframe = document.getElementById('videoLightboxIframe');
    const videoLightboxTitle = document.getElementById('videoLightboxTitle');
    const videoLightboxCat = document.getElementById('videoLightboxCat');
    let videoItems = [];
    let currentVideoIndex = 0;

    function showVideoInLightbox(card) {
        const isGdrive = card.dataset.gdrive === '1';
        const title = card.querySelector('.video-card-info h4');
        const cat = card.querySelector('.video-card-category');

        if (isGdrive) {
            videoLightboxPlayer.style.display = 'none';
            videoLightboxPlayer.pause();
            videoLightboxPlayer.src = '';
            videoLightboxIframe.src = card.dataset.embedUrl;
            videoLightboxIframe.style.display = 'block';
        } else {
            videoLightboxIframe.style.display = 'none';
            videoLightboxIframe.src = '';
            videoLightboxPlayer.src = card.dataset.videoUrl;
            videoLightboxPlayer.style.display = 'block';
            videoLightboxPlayer.play();
        }

        videoLightboxTitle.textContent = title ? title.textContent : '';
        videoLightboxCat.textContent = cat ? cat.textContent : '';
    }

    function openVideoLightbox(overlay) {
        const card = overlay.closest('.video-card');

        // Build video items array from visible cards
        videoItems = Array.from(document.querySelectorAll('#videoGrid .video-card')).filter(c => c.style.display !== 'none');
        currentVideoIndex = videoItems.indexOf(card);

        showVideoInLightbox(card);
        videoLightbox.classList.add('active');
        document.body.style.overflow = 'hidden';
    }

    function closeVideoLightbox() {
        videoLightbox.classList.remove('active');
        videoLightboxPlayer.pause();
        videoLightboxPlayer.src = '';
        videoLightboxIframe.src = '';
        document.body.style.overflow = '';
    }

    function navigateVideo(dir) {
        currentVideoIndex += dir;
        if (currentVideoIndex < 0) currentVideoIndex = videoItems.length - 1;
        if (currentVideoIndex >= videoItems.length) currentVideoIndex = 0;

        showVideoInLightbox(videoItems[currentVideoIndex]);
    }

    document.getElementById('videoLightboxClose').addEventListener('click', closeVideoLightbox);
    document.getElementById('videoLightboxPrev').addEventListener('click', () => navigateVideo(-1));
    document.getElementById('videoLightboxNext').addEventListener('click', () => navigateVideo(1));
    videoLightbox.addEventListener('click', (e) => {
        if (e.target === videoLightbox) closeVideoLightbox();
    });

    // For non-GDrive videos, open lightbox on click
    function toggleVideoPlay(overlay) {
        openVideoLightbox(overlay);
    }

    function filterVideos(slug, btn) {
        const grid = document.getElementById('videoGrid');
        if (!grid) return;
        const cards = grid.querySelectorAll('.video-card');
        cards.forEach(card => {
            if (slug === 'all' || card.dataset.category === slug) {
                card.style.display = '';
            } else {
                card.style.display = 'none';
                const video = card.querySelector('video');
                if (video) { video.pause(); video.currentTime = 0; }
            }
        });
        const bar = btn.closest('.filter-bar');
        bar.querySelectorAll('.filter-btn').forEach(b => b.classList.remove('active'));
        btn.classList.add('active');
    }

    document.addEventListener('DOMContentLoaded', function() {

        // ===== TYPING ANIMATION =====
        const typingEl = document.getElementById('typingText');
        const tagline = @json($settings['tagline'] ?? 'Beautiful Moments');
        let charIndex = 0;
        let isDeleting = false;
        let typingTimeout;

        function typeEffect() {
            if (!isDeleting) {
                typingEl.textContent = tagline.substring(0, charIndex + 1);
                charIndex++;
                if (charIndex === tagline.length) {
                    typingTimeout = setTimeout(() => {
                        isDeleting = true;
                        typeEffect();
                    }, 3000);
                    return;
                }
                typingTimeout = setTimeout(typeEffect, 80);
            } else {
                typingEl.textContent = tagline.substring(0, charIndex - 1);
                charIndex--;
                if (charIndex === 0) {
                    isDeleting = false;
                    typingTimeout = setTimeout(typeEffect, 500);
                    return;
                }
                typingTimeout = setTimeout(typeEffect, 40);
            }
        }
        typeEffect();

        // ===== FLOATING PARTICLES =====
        const canvas = document.getElementById('particlesCanvas');
        if (canvas) {
            const ctx = canvas.getContext('2d');
            let particles = [];
            const PARTICLE_COUNT = 50;

            function resizeCanvas() {
                const hero = canvas.parentElement;
                canvas.width = hero.offsetWidth;
                canvas.height = hero.offsetHeight;
            }
            resizeCanvas();
            window.addEventListener('resize', resizeCanvas);

            class Particle {
                constructor() { this.reset(); }
                reset() {
                    this.x = Math.random() * canvas.width;
                    this.y = Math.random() * canvas.height;
                    this.size = Math.random() * 2 + 0.5;
                    this.speedX = (Math.random() - 0.5) * 0.5;
                    this.speedY = (Math.random() - 0.5) * 0.3;
                    this.opacity = Math.random() * 0.5 + 0.1;
                    this.hue = Math.random() > 0.5 ? 260 : 40; // purple or amber
                }
                update() {
                    this.x += this.speedX;
                    this.y += this.speedY;
                    if (this.x < 0 || this.x > canvas.width || this.y < 0 || this.y > canvas.height) {
                        this.reset();
                    }
                }
                draw() {
                    ctx.beginPath();
                    ctx.arc(this.x, this.y, this.size, 0, Math.PI * 2);
                    ctx.fillStyle = `hsla(${this.hue}, 70%, 70%, ${this.opacity})`;
                    ctx.fill();
                }
            }

            for (let i = 0; i < PARTICLE_COUNT; i++) {
                particles.push(new Particle());
            }

            function animateParticles() {
                ctx.clearRect(0, 0, canvas.width, canvas.height);
                particles.forEach(p => { p.update(); p.draw(); });

                // Draw connections
                for (let i = 0; i < particles.length; i++) {
                    for (let j = i + 1; j < particles.length; j++) {
                        const dx = particles[i].x - particles[j].x;
                        const dy = particles[i].y - particles[j].y;
                        const dist = Math.sqrt(dx * dx + dy * dy);
                        if (dist < 120) {
                            ctx.beginPath();
                            ctx.strokeStyle = `rgba(167,139,250,${0.06 * (1 - dist / 120)})`;
                            ctx.lineWidth = 0.5;
                            ctx.moveTo(particles[i].x, particles[i].y);
                            ctx.lineTo(particles[j].x, particles[j].y);
                            ctx.stroke();
                        }
                    }
                }
                requestAnimationFrame(animateParticles);
            }
            animateParticles();
        }

        // ===== PARALLAX HERO =====
        const heroParallax = document.getElementById('heroParallax');
        window.addEventListener('scroll', () => {
            if (heroParallax) {
                const scrolled = window.scrollY;
                heroParallax.style.transform = `translateY(${scrolled * 0.3}px)`;
            }
        });

        // ===== SCROLL PROGRESS BAR =====
        const scrollProgress = document.getElementById('scrollProgress');
        window.addEventListener('scroll', () => {
            const docH = document.documentElement.scrollHeight - window.innerHeight;
            const scrolled = (window.scrollY / docH) * 100;
            scrollProgress.style.width = scrolled + '%';
        });

        // ===== CURSOR GLOW =====
        const cursorGlow = document.getElementById('cursorGlow');
        document.addEventListener('mousemove', (e) => {
            cursorGlow.style.left = e.clientX + 'px';
            cursorGlow.style.top = e.clientY + 'px';
        });

        // ===== FLOATING BACK TO TOP =====
        const backToTopFloat = document.getElementById('backToTopFloat');
        window.addEventListener('scroll', () => {
            backToTopFloat.classList.toggle('visible', window.scrollY > 500);
        });

        // ===== Navbar scroll effect =====
        const navbar = document.getElementById('navbar');
        window.addEventListener('scroll', () => {
            navbar.classList.toggle('scrolled', window.scrollY > 50);
        });

        // ===== Mobile menu =====
        const hamburger = document.getElementById('hamburger');
        const navLinks = document.getElementById('navLinks');
        hamburger.addEventListener('click', () => {
            hamburger.classList.toggle('active');
            navLinks.classList.toggle('active');
        });
        navLinks.querySelectorAll('a').forEach(link => {
            link.addEventListener('click', () => {
                hamburger.classList.remove('active');
                navLinks.classList.remove('active');
            });
        });

        // ===== Active nav link on scroll =====
        const sections = document.querySelectorAll('section[id]');
        const navItems = document.querySelectorAll('.nav-links a');
        window.addEventListener('scroll', () => {
            let current = '';
            sections.forEach(section => {
                const top = section.offsetTop - 200;
                if (window.scrollY >= top) current = section.getAttribute('id');
            });
            navItems.forEach(item => {
                item.classList.toggle('active', item.getAttribute('href') === '#' + current);
            });
        });

        // ===== Gallery filter =====
        const filterBtns = document.querySelectorAll('#gallery .filter-btn');
        const galleryItems = document.querySelectorAll('.gallery-item');

        filterBtns.forEach(btn => {
            btn.addEventListener('click', () => {
                filterBtns.forEach(b => b.classList.remove('active'));
                btn.classList.add('active');
                const filter = btn.dataset.filter;

                galleryItems.forEach((item, i) => {
                    if (filter === 'all' || item.dataset.category === filter) {
                        item.classList.remove('hidden');
                        item.style.transitionDelay = (i * 50) + 'ms';
                        item.style.animation = 'fadeInUp 0.5s ease forwards';
                    } else {
                        item.classList.add('hidden');
                        item.style.transitionDelay = '0ms';
                    }
                });
            });
        });

        // ===== 3D TILT EFFECT on gallery items =====
        galleryItems.forEach(item => {
            item.addEventListener('mousemove', (e) => {
                const rect = item.getBoundingClientRect();
                const x = e.clientX - rect.left;
                const y = e.clientY - rect.top;
                const centerX = rect.width / 2;
                const centerY = rect.height / 2;
                const rotateX = ((y - centerY) / centerY) * -8;
                const rotateY = ((x - centerX) / centerX) * 8;
                item.style.transform = `perspective(800px) rotateX(${rotateX}deg) rotateY(${rotateY}deg) scale(1.02)`;
            });

            item.addEventListener('mouseleave', () => {
                item.style.transform = 'perspective(800px) rotateX(0) rotateY(0) scale(1)';
            });
        });

        // ===== STAGGERED ENTRANCE =====
        galleryItems.forEach(item => item.classList.add('stagger-in'));
        const staggerObserver = new IntersectionObserver((entries) => {
            entries.forEach((entry, i) => {
                if (entry.isIntersecting) {
                    const allStagger = document.querySelectorAll('.gallery-item.stagger-in');
                    const idx = Array.from(allStagger).indexOf(entry.target);
                    setTimeout(() => {
                        entry.target.classList.remove('stagger-in');
                        entry.target.classList.add('stagger-visible');
                    }, idx * 80);
                    staggerObserver.unobserve(entry.target);
                }
            });
        }, { threshold: 0.05 });
        galleryItems.forEach(item => staggerObserver.observe(item));

        // ===== IMAGE BLUR-UP LAZY LOADING =====
        document.querySelectorAll('.gallery-item img[loading="lazy"]').forEach(img => {
            img.classList.add('lazy-blur');
            if (img.complete) {
                img.classList.remove('lazy-blur');
                img.classList.add('lazy-loaded');
            } else {
                img.addEventListener('load', () => {
                    img.classList.remove('lazy-blur');
                    img.classList.add('lazy-loaded');
                });
            }
        });

        // ===== Lightbox (Photos only) =====
        const lightbox = document.getElementById('lightbox');
        const lightboxImg = document.getElementById('lightboxImg');
        const lightboxTitle = document.getElementById('lightboxTitle');
        const lightboxCat = document.getElementById('lightboxCat');
        let currentIndex = 0;
        let visibleItems = [];

        function getVisibleItems() {
            return Array.from(galleryItems).filter(item => !item.classList.contains('hidden'));
        }

        function openLightbox(index) {
            visibleItems = getVisibleItems();
            currentIndex = index;
            const item = visibleItems[currentIndex];
            lightboxImg.src = item.dataset.src;
            lightboxTitle.textContent = item.dataset.title;
            lightboxCat.textContent = item.dataset.cat;
            lightbox.classList.add('active');
            document.body.style.overflow = 'hidden';
        }

        function closeLightbox() {
            lightbox.classList.remove('active');
            document.body.style.overflow = '';
        }

        function navigate(dir) {
            visibleItems = getVisibleItems();
            currentIndex = (currentIndex + dir + visibleItems.length) % visibleItems.length;
            const item = visibleItems[currentIndex];
            lightboxImg.src = item.dataset.src;
            lightboxTitle.textContent = item.dataset.title;
            lightboxCat.textContent = item.dataset.cat;
        }

        galleryItems.forEach((item, i) => {
            item.addEventListener('click', () => {
                const visibles = getVisibleItems();
                const idx = visibles.indexOf(item);
                openLightbox(idx);
            });
        });

        document.getElementById('lightboxClose').addEventListener('click', closeLightbox);
        document.getElementById('lightboxPrev').addEventListener('click', () => navigate(-1));
        document.getElementById('lightboxNext').addEventListener('click', () => navigate(1));

        lightbox.addEventListener('click', (e) => {
            if (e.target === lightbox) closeLightbox();
        });

        document.addEventListener('keydown', (e) => {
            if (!lightbox.classList.contains('active')) return;
            if (e.key === 'Escape') closeLightbox();
            if (e.key === 'ArrowLeft') navigate(-1);
            if (e.key === 'ArrowRight') navigate(1);
        });

        // ===== Scroll Reveal =====
        const revealElements = document.querySelectorAll('.reveal');
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('visible');
                }
            });
        }, { threshold: 0.1, rootMargin: '0px 0px -50px 0px' });

        revealElements.forEach(el => observer.observe(el));

        // ===== Counter animation (smooth easing) =====
        const counters = document.querySelectorAll('[data-count]');
        const counterObserver = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    const el = entry.target;
                    const target = parseInt(el.dataset.count);
                    const duration = 2000;
                    const start = performance.now();

                    function easeOutQuart(t) {
                        return 1 - Math.pow(1 - t, 4);
                    }

                    function animate(now) {
                        const elapsed = now - start;
                        const progress = Math.min(elapsed / duration, 1);
                        const value = Math.floor(easeOutQuart(progress) * target);
                        el.textContent = value;
                        if (progress < 1) {
                            requestAnimationFrame(animate);
                        } else {
                            el.textContent = target;
                        }
                    }
                    requestAnimationFrame(animate);
                    counterObserver.unobserve(el);
                }
            });
        }, { threshold: 0.5 });

        counters.forEach(counter => counterObserver.observe(counter));

    });
    </script>
</body>
</html>
