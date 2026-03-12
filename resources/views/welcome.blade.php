<!doctype html>
<html lang="fr">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Fontaine Group Holding – Côte d'Ivoire</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link href="https://unpkg.com/aos@2.3.4/dist/aos.css" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
    <link
        href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@400;600;700&family=Jost:wght@300;400;500;600&display=swap"
        rel="stylesheet" />
    <style>
        /* ============================================================ VARIABLES */
        :root {
            --navy: #080f1e;
            --navy-mid: #0d1a35;
            --navy-card: #0f2040;
            --gold: #c9a84c;
            --gold-light: #e8c97a;
            --white: #f8f8f8;
            --grey: #a8b2c2;
            --font-display: "Cormorant Garamond", serif;
            --font-body: "Jost", sans-serif;
        }

        *,
        *::before,
        *::after {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        html {
            scroll-behavior: smooth;

            /** eviter les decallages avec overflow **/
            overflow-x: hidden;

        }

        body {
            background: var(--navy);
            color: var(--white);
            font-family: var(--font-body);
            font-weight: 300;
            overflow-x: hidden;
        }

        /* ============================================================ TOPBAR */
        #topbar {
            background: #050d1a;
            border-bottom: 1px solid rgba(201, 168, 76, 0.25);
            height: 36px;
            overflow: hidden;
            display: flex;
            align-items: center;
            position: relative;
            z-index: 1100;
        }

        .ticker-label {
            background: var(--gold);
            color: var(--navy);
            font-weight: 600;
            font-size: 0.72rem;
            letter-spacing: 0.12em;
            text-transform: uppercase;
            padding: 0 14px;
            height: 100%;
            display: flex;
            align-items: center;
            white-space: nowrap;
            flex-shrink: 0;
        }

        .ticker-wrap {
            overflow: hidden;
            flex: 1;
        }

        .ticker-inner {
            display: flex;
            white-space: nowrap;
            animation: ticker 42s linear infinite;
            gap: 80px;
            font-size: 0.78rem;
            color: var(--grey);
            letter-spacing: 0.04em;
        }

        .ticker-inner span {
            color: var(--gold-light);
            font-weight: 500;
        }

        @keyframes ticker {
            0% {
                transform: translateX(0);
            }

            100% {
                transform: translateX(-50%);
            }
        }

        /* ============================================================ NAVBAR */
        #mainNav {
            background: rgba(8, 15, 30, 0.92);
            backdrop-filter: blur(14px);
            border-bottom: 1px solid rgba(201, 168, 76, 0.15);
            transition:
                background 0.4s,
                box-shadow 0.4s;
            z-index: 1000;
        }

        #mainNav.scrolled {
            background: rgba(5, 10, 20, 0.97);
            box-shadow: 0 4px 30px rgba(0, 0, 0, 0.5);
        }

        .navbar-brand {
            display: flex;
            align-items: center;
            gap: 12px;
            text-decoration: none;
        }

        .brand-logo-square {
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            position: relative;
            width: 130px;
            height: 70px;
            max-width: 100%;
            border-radius: 4px;
            overflow: hidden;
            border: 1.5px solid var(--gold);
            box-shadow:
                0 0 0 1px rgba(212, 175, 55, 0.15),
                0 2px 12px rgba(212, 175, 55, 0.2),
                inset 0 0 15px rgba(10, 22, 60, 0.5);
            /* Légèrement adouci */
            background: linear-gradient(135deg,
                    #06122e 0%,
                    #0d2050 40%,
                    #1a3060 100%);
        }

        .brand-logo-square::before {
            content: "";
            position: absolute;
            inset: 0;
            background: linear-gradient(180deg,
                    rgba(212, 175, 55, 0.08) 0%,
                    transparent 60%);
            pointer-events: none;
        }

        .brand-logo-square img {
            width: 100%;
            height: auto%;
            /* Remplit le carré */
            object-fit: contain;
            /* ou cover selon l'effet désiré */
            filter: brightness(1.2) contrast(1.1) drop-shadow(0 2px 4px rgba(212, 175, 55, 0.3));
        }

        .brand-text {
            line-height: 1.1;
        }

        .brand-name {
            font-family: var(--font-display);
            font-size: 1.05rem;
            font-weight: 700;
            color: var(--white);
            letter-spacing: 0.06em;
        }

        .brand-sub {
            font-size: 0.6rem;
            color: var(--gold);
            letter-spacing: 0.22em;
            text-transform: uppercase;
        }

        .nav-link-custom {
            color: var(--grey) !important;
            font-size: 0.82rem;
            font-weight: 400;
            letter-spacing: 0.1em;
            text-transform: uppercase;
            padding: 6px 16px !important;
            position: relative;
            transition: color 0.3s;
        }

        .nav-link-custom::after {
            content: "";
            position: absolute;
            bottom: 0;
            left: 50%;
            width: 0;
            height: 1px;
            background: var(--gold);
            transition:
                width 0.3s,
                left 0.3s;
        }

        .nav-link-custom:hover {
            color: var(--gold-light) !important;
        }

        .nav-link-custom:hover::after {
            width: 70%;
            left: 15%;
        }

        .btn-espace {
            background: var(--gold);
            border: 1px solid var(--gold);
            color: var(--navy) !important;
            font-size: 0.78rem;
            font-weight: 600;
            letter-spacing: 0.14em;
            text-transform: uppercase;
            padding: 7px 20px !important;
            border-radius: 2px;
            transition:
                background 0.3s,
                box-shadow 0.3s;
            cursor: pointer;
        }

        .btn-espace:hover {
            background: var(--gold-light);
            box-shadow: 0 4px 18px rgba(201, 168, 76, 0.4);
        }

        /* ============================================================ HERO */
        #hero {
            position: relative;
            height: 100vh;
            min-height: 620px;
            overflow: hidden;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        /* Animated cinematic background (fallback when no video file) */
        .hero-bg {
            position: absolute;
            inset: 0;
            z-index: 0;
            background: linear-gradient(135deg,
                    #04080f 0%,
                    #0b1830 35%,
                    #071226 70%,
                    #04080f 100%);
        }

        .hero-bg .orb1 {
            position: absolute;
            width: 700px;
            height: 700px;
            border-radius: 50%;
            background: radial-gradient(circle,
                    rgba(201, 168, 76, 0.07) 0%,
                    transparent 65%);
            top: -150px;
            right: -150px;
            animation: orbFloat 8s ease-in-out infinite;
        }

        .hero-bg .orb2 {
            position: absolute;
            width: 500px;
            height: 500px;
            border-radius: 50%;
            background: radial-gradient(circle,
                    rgba(26, 48, 96, 0.5) 0%,
                    transparent 65%);
            bottom: -80px;
            left: -100px;
            animation: orbFloat 10s ease-in-out 3s infinite reverse;
        }

        .hero-bg .orb3 {
            position: absolute;
            width: 300px;
            height: 300px;
            border-radius: 50%;
            background: radial-gradient(circle,
                    rgba(201, 168, 76, 0.04) 0%,
                    transparent 65%);
            top: 40%;
            left: 30%;
            animation: orbFloat 12s ease-in-out 1s infinite;
        }

        @keyframes orbFloat {

            0%,
            100% {
                transform: scale(1) translateY(0);
            }

            50% {
                transform: scale(1.1) translateY(-20px);
            }
        }

        /* Cinematic grid */
        .hero-bg .grid-lines {
            position: absolute;
            inset: 0;
            background-image:
                linear-gradient(rgba(201, 168, 76, 0.025) 1px, transparent 1px),
                linear-gradient(90deg, rgba(201, 168, 76, 0.025) 1px, transparent 1px);
            background-size: 70px 70px;
        }

        /* Scan line */
        .hero-bg .scan {
            position: absolute;
            left: 0;
            width: 100%;
            height: 2px;
            background: linear-gradient(90deg,
                    transparent,
                    rgba(201, 168, 76, 0.2),
                    transparent);
            animation: scan 6s linear infinite;
        }

        @keyframes scan {
            0% {
                top: -2px;
            }

            100% {
                top: 100%;
            }
        }

        /* Actual video element – hidden by default, shown when src present */
        /* ── VIDEO-SECTION : hérite du comportement #heroVideo ── */
        .video-section {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            opacity: 0;
            z-index: 1;
            transition: opacity 1s;
            overflow: hidden;
            pointer-events: none;
            /* laisse les clics passer comme la balise video */
        }

        .video-section.loaded {
            opacity: 0.5;
        }

        /* object-fit: cover simulé pour l'iframe YouTube */
        .video-section iframe {
            position: absolute;
            top: 50%;
            left: 50%;
            width: 100vw;
            height: 56.25vw;
            /* ratio 16/9 en largeur */
            min-height: 100vh;
            min-width: 177.78vh;
            /* ratio 16/9 en hauteur */
            transform: translate(-50%, -50%);
            border: none;
            pointer-events: none;
        }

        /* Masquer les éléments UI inutiles en mode hero */
        .video-section .video-container,
        .video-section .video-label,
        .video-section .video-wrapper {
            width: 100%;
            height: 100%;
            margin: 0;
            padding: 0;
        }

        .video-section .video-label {
            display: none;
        }

        /* #heroVideo {
        position: absolute;
        inset: 0;
        width: 100%;
        height: 100%;
        object-fit: cover;
        opacity: 0;
        z-index: 1;
        transition: opacity 1s;
      }
      #heroVideo.loaded {
        opacity: 0.5;
      }  */

        .hero-overlay {
            position: absolute;
            inset: 0;
            z-index: 2;
            background: linear-gradient(160deg,
                    rgba(4, 10, 24, 0.82) 0%,
                    rgba(8, 18, 45, 0.6) 55%,
                    rgba(4, 10, 24, 0.88) 100%);
        }

        /* "En cours de production" badge */
        .hero-video-status {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            z-index: 3;
            pointer-events: none;
            text-align: center;
            opacity: 0.06;
            font-family: var(--font-display);
            font-size: clamp(3rem, 8vw, 7rem);
            font-weight: 700;
            color: var(--gold);
            letter-spacing: 0.2em;
            text-transform: uppercase;
            white-space: nowrap;
        }

        .hero-live-badge {
            position: absolute;
            bottom: 100px;
            right: 36px;
            z-index: 5;
            display: flex;
            align-items: center;
            gap: 8px;
            background: rgba(8, 15, 30, 0.75);
            border: 1px solid rgba(201, 168, 76, 0.3);
            backdrop-filter: blur(10px);
            padding: 8px 16px;
            border-radius: 40px;
        }

        .live-dot {
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: #22c55e;
            animation: blink 1.5s infinite;
        }

        .hero-live-badge span {
            font-size: 0.65rem;
            letter-spacing: 0.2em;
            text-transform: uppercase;
            color: var(--grey);
        }

        .hero-content {
            position: relative;
            z-index: 5;
            text-align: center;
            padding: 0 20px;
            max-width: 860px;
        }

        .hero-eyebrow {
            font-size: 0.72rem;
            letter-spacing: 0.38em;
            text-transform: uppercase;
            color: var(--gold);
            margin-bottom: 24px;
            opacity: 0;
            animation: fadeUp 0.8s 0.4s forwards;
        }

        .hero-title {
            font-family: var(--font-display);
            font-size: clamp(2rem, 5vw, 4rem);
            font-weight: 700;
            color: var(--white);
            line-height: 1.15;
            margin: 0 auto 18px;
            opacity: 0;
            animation: fadeUp 0.9s 0.65s forwards;
        }

        .hero-title em {
            color: var(--gold);
            font-style: normal;
        }

        .hero-divider {
            width: 60px;
            height: 1px;
            background: linear-gradient(90deg,
                    transparent,
                    var(--gold),
                    transparent);
            margin: 0 auto 20px;
            opacity: 0;
            animation: fadeUp 0.9s 0.8s forwards;
        }

        .hero-subtitle {
            font-size: 0.95rem;
            color: var(--grey);
            max-width: 560px;
            margin: 0 auto 42px;
            font-weight: 300;
            opacity: 0;
            animation: fadeUp 0.9s 0.85s forwards;
        }

        .hero-cta {
            opacity: 0;
            animation: fadeUp 0.9s 1.05s forwards;
            display: flex;
            gap: 16px;
            justify-content: center;
            flex-wrap: wrap;
        }

        .hero-scroll {
            position: absolute;
            bottom: 36px;
            left: 50%;
            transform: translateX(-50%);
            z-index: 5;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 8px;
            color: rgba(201, 168, 76, 0.6);
            font-size: 0.65rem;
            letter-spacing: 0.2em;
            text-transform: uppercase;
            animation: bounce 2.5s 2s infinite;
        }

        @keyframes bounce {

            0%,
            100% {
                transform: translateX(-50%) translateY(0);
            }

            50% {
                transform: translateX(-50%) translateY(9px);
            }
        }

        @keyframes fadeUp {
            from {
                opacity: 0;
                transform: translateY(28px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes blink {

            0%,
            100% {
                opacity: 1;
            }

            50% {
                opacity: 0.2;
            }
        }

        /* ============================================================ BUTTONS */
        .btn-gold {
            display: inline-block;
            background: var(--gold);
            color: var(--navy);
            font-size: 0.82rem;
            font-weight: 600;
            letter-spacing: 0.18em;
            text-transform: uppercase;
            padding: 14px 38px;
            border-radius: 2px;
            border: none;
            text-decoration: none;
            transition:
                background 0.3s,
                transform 0.3s,
                box-shadow 0.3s;
            position: relative;
            overflow: hidden;
            cursor: pointer;
        }

        .btn-gold::before {
            content: "";
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg,
                    transparent,
                    rgba(255, 255, 255, 0.22),
                    transparent);
            transition: left 0.5s;
        }

        .btn-gold:hover {
            background: var(--gold-light);
            transform: translateY(-2px);
            box-shadow: 0 8px 30px rgba(201, 168, 76, 0.38);
            color: var(--navy);
        }

        .btn-gold:hover::before {
            left: 100%;
        }

        .btn-outline-gold {
            display: inline-block;
            background: transparent;
            color: var(--gold);
            border: 1px solid var(--gold);
            font-size: 0.82rem;
            font-weight: 500;
            letter-spacing: 0.18em;
            text-transform: uppercase;
            padding: 13px 36px;
            border-radius: 2px;
            text-decoration: none;
            transition:
                background 0.3s,
                color 0.3s;
            cursor: pointer;
        }

        .btn-outline-gold:hover {
            background: var(--gold);
            color: var(--navy);
        }

        /* ============================================================ FLOATING VISITOR COUNTER */
        #floatingVisitor {
            position: fixed;
            bottom: 90px;
            right: 26px;
            z-index: 9000;
            opacity: 0;
            transition: opacity 0.6s;
            pointer-events: none;
        }

        #floatingVisitor.show {
            opacity: 1;
            pointer-events: auto;
        }

        .fv-bubble {
            width: 72px;
            height: 72px;
            border-radius: 50%;
            background: rgba(8, 15, 30, 0.92);
            border: 2px solid var(--gold);
            backdrop-filter: blur(12px);
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            cursor: default;
            box-shadow: 0 6px 28px rgba(0, 0, 0, 0.5);
            animation: pingGold 3s ease-out infinite;
            transition: transform 0.3s;
        }

        .fv-bubble:hover {
            transform: scale(1.08);
        }

        @keyframes pingGold {
            0% {
                box-shadow:
                    0 6px 28px rgba(0, 0, 0, 0.5),
                    0 0 0 0 rgba(201, 168, 76, 0.4);
            }

            70% {
                box-shadow:
                    0 6px 28px rgba(0, 0, 0, 0.5),
                    0 0 0 16px rgba(201, 168, 76, 0);
            }

            100% {
                box-shadow:
                    0 6px 28px rgba(0, 0, 0, 0.5),
                    0 0 0 0 rgba(201, 168, 76, 0);
            }
        }

        .fv-live {
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background: #22c55e;
            animation: blink 1.5s infinite;
            margin-bottom: 2px;
        }

        .fv-num {
            font-family: var(--font-display);
            font-size: 0.88rem;
            font-weight: 700;
            color: var(--gold);
            line-height: 1;
        }

        .fv-txt {
            font-size: 0.42rem;
            letter-spacing: 0.1em;
            text-transform: uppercase;
            color: var(--grey);
            margin-top: 1px;
        }

        .fv-tooltip {
            position: absolute;
            right: 80px;
            bottom: 8px;
            background: rgba(5, 12, 28, 0.95);
            border: 1px solid rgba(201, 168, 76, 0.25);
            border-radius: 4px;
            padding: 8px 14px;
            white-space: nowrap;
            font-size: 0.72rem;
            color: var(--grey);
            backdrop-filter: blur(8px);
            opacity: 0;
            pointer-events: none;
            transition: opacity 0.3s;
        }

        #floatingVisitor:hover .fv-tooltip {
            opacity: 1;
        }

        /* ============================================================ SECTION COMMONS */
        section {
            padding: 100px 0;
        }

        .section-eyebrow {
            font-size: 0.68rem;
            letter-spacing: 0.38em;
            text-transform: uppercase;
            color: var(--gold);
            margin-bottom: 12px;
        }

        .section-title {
            font-family: var(--font-display);
            font-size: clamp(1.9rem, 3.5vw, 3rem);
            font-weight: 700;
            color: var(--white);
            line-height: 1.2;
        }

        .gold-line {
            width: 56px;
            height: 2px;
            background: var(--gold);
            margin: 20px 0 32px;
        }

        .gold-line.centered {
            margin: 20px auto 32px;
        }

        /* ============================================================ AD SPACES */
        .ad-space {
            background: linear-gradient(135deg, #050d1a 0%, #091422 100%);
            border: 1px dashed rgba(201, 168, 76, 0.28);
            border-radius: 5px;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            overflow: hidden;
            cursor: pointer;
            transition:
                border-color 0.3s,
                background 0.3s;
        }

        .ad-space:hover {
            border-color: rgba(201, 168, 76, 0.6);
            background: linear-gradient(135deg, #060f1e 0%, #0c1b30 100%);
        }

        .ad-space::before {
            content: "";
            position: absolute;
            inset: 0;
            background: linear-gradient(90deg,
                    transparent 0%,
                    rgba(201, 168, 76, 0.02) 50%,
                    transparent 100%);
            animation: adSheen 4s ease-in-out infinite;
        }

        @keyframes adSheen {

            0%,
            100% {
                opacity: 0;
            }

            50% {
                opacity: 1;
            }
        }

        .ad-tag {
            position: absolute;
            top: 8px;
            right: 10px;
            font-size: 0.52rem;
            letter-spacing: 0.16em;
            text-transform: uppercase;
            color: rgba(201, 168, 76, 0.4);
            background: rgba(201, 168, 76, 0.08);
            padding: 2px 8px;
            border-radius: 20px;
            border: 1px solid rgba(201, 168, 76, 0.12);
        }

        .ad-inner {
            text-align: center;
            padding: 16px 24px;
        }

        .ad-icon {
            font-size: 1.8rem;
            color: rgba(201, 168, 76, 0.22);
            margin-bottom: 10px;
        }

        .ad-title {
            font-size: 0.78rem;
            letter-spacing: 0.1em;
            text-transform: uppercase;
            color: rgba(168, 178, 194, 0.45);
        }

        .ad-sub {
            font-size: 0.65rem;
            color: rgba(168, 178, 194, 0.28);
            margin-top: 5px;
        }

        .ad-cta {
            display: inline-block;
            margin-top: 12px;
            font-size: 0.65rem;
            letter-spacing: 0.16em;
            text-transform: uppercase;
            color: rgba(201, 168, 76, 0.4);
            border: 1px solid rgba(201, 168, 76, 0.2);
            padding: 4px 14px;
            border-radius: 20px;
            transition:
                color 0.3s,
                border-color 0.3s;
        }

        .ad-space:hover .ad-cta {
            color: var(--gold);
            border-color: rgba(201, 168, 76, 0.5);
        }

        /* Sizes */
        .ad-leaderboard {
            height: 100px;
            width: 100%;
        }

        .ad-wide {
            height: 110px;
            width: 100%;
        }

        .ad-rectangle {
            height: 260px;
            width: 100%;
        }

        .ad-strip {
            height: 80px;
            width: 100%;
        }

        /* ============================================================ ABOUT */
        #about {
            background: var(--navy-mid);
        }

        .about-lead {
            font-size: 1.05rem;
            color: var(--grey);
            line-height: 1.9;
            font-weight: 300;
        }

        .value-card {
            background: rgba(255, 255, 255, 0.03);
            border: 1px solid rgba(201, 168, 76, 0.12);
            border-radius: 4px;
            padding: 32px 26px;
            transition:
                border-color 0.35s,
                transform 0.35s,
                background 0.35s;
            height: 100%;
        }

        .value-card:hover {
            border-color: var(--gold);
            background: rgba(201, 168, 76, 0.04);
            transform: translateY(-6px);
        }

        .value-icon {
            width: 52px;
            height: 52px;
            border-radius: 50%;
            border: 1px solid var(--gold);
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--gold);
            font-size: 1.2rem;
            margin-bottom: 20px;
        }

        .value-title {
            font-family: var(--font-display);
            font-size: 1.25rem;
            font-weight: 700;
            color: var(--white);
            margin-bottom: 10px;
        }

        .value-desc {
            font-size: 0.88rem;
            color: var(--grey);
            line-height: 1.75;
        }

        /* ============================================================ STATS */
        #stats {
            background: #050d1a;
            padding: 60px 0;
        }

        .stat-item {
            text-align: center;
        }

        .stat-number {
            font-family: var(--font-display);
            font-size: clamp(2.5rem, 5vw, 3.8rem);
            font-weight: 700;
            color: var(--gold);
            line-height: 1;
        }

        .stat-label {
            font-size: 0.75rem;
            letter-spacing: 0.18em;
            text-transform: uppercase;
            color: var(--grey);
            margin-top: 8px;
        }

        .stat-divider {
            width: 1px;
            height: 60px;
            background: rgba(201, 168, 76, 0.2);
            margin: auto;
        }

        /* ============================================================ FILIALES */
        #filiales {
            background: var(--navy);
        }

        .filiale-card {
            background: var(--navy-card);
            border: 1px solid rgba(201, 168, 76, 0.1);
            border-radius: 6px;
            padding: 28px 22px 24px;
            height: 100%;
            display: flex;
            flex-direction: column;
            transition:
                border-color 0.3s,
                transform 0.35s,
                box-shadow 0.35s;
            position: relative;
            overflow: hidden;
        }

        .filiale-card::before {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 2px;
            background: linear-gradient(90deg,
                    transparent,
                    var(--gold),
                    transparent);
            opacity: 0;
            transition: opacity 0.35s;
        }

        .filiale-card:hover {
            border-color: rgba(201, 168, 76, 0.4);
            transform: translateY(-7px);
            box-shadow: 0 16px 40px rgba(0, 0, 0, 0.4);
        }

        .filiale-card:hover::before {
            opacity: 1;
        }

        .filiale-logo {
            width: 56px;
            height: 56px;
            border-radius: 50%;
            background: linear-gradient(135deg,
                    rgba(201, 168, 76, 0.15),
                    rgba(201, 168, 76, 0.05));
            border: 1px solid rgba(201, 168, 76, 0.2);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            color: var(--gold);
            margin-bottom: 16px;
            flex-shrink: 0;
        }

        .filiale-name {
            font-family: var(--font-display);
            font-size: 1.1rem;
            font-weight: 700;
            color: var(--white);
            margin-bottom: 8px;
        }

        .filiale-desc {
            font-size: 0.82rem;
            color: var(--grey);
            line-height: 1.7;
            flex: 1;
            margin-bottom: 20px;
        }

        .btn-visit {
            display: inline-block;
            background: transparent;
            border: 1px solid rgba(201, 168, 76, 0.4);
            color: var(--gold);
            font-size: 0.73rem;
            letter-spacing: 0.14em;
            text-transform: uppercase;
            padding: 8px 22px;
            border-radius: 2px;
            text-decoration: none;
            transition:
                background 0.3s,
                color 0.3s,
                border-color 0.3s;
            align-self: flex-start;
        }

        .btn-visit:hover {
            background: var(--gold);
            color: var(--navy);
            border-color: var(--gold);
        }

        /* ============================================================ SERVICES */
        #services {
            background: var(--navy-mid);
        }

        .service-card {
            background: rgba(255, 255, 255, 0.025);
            border: 1px solid rgba(201, 168, 76, 0.1);
            border-radius: 4px;
            padding: 36px 28px;
            text-align: center;
            height: 100%;
            transition:
                background 0.35s,
                border-color 0.35s,
                transform 0.35s;
        }

        .service-card:hover {
            background: rgba(201, 168, 76, 0.05);
            border-color: var(--gold);
            transform: translateY(-6px);
        }

        .service-icon {
            font-size: 2.2rem;
            color: var(--gold);
            margin-bottom: 20px;
        }

        .service-title {
            font-family: var(--font-display);
            font-size: 1.2rem;
            font-weight: 700;
            color: var(--white);
            margin-bottom: 12px;
        }

        .service-desc {
            font-size: 0.85rem;
            color: var(--grey);
            line-height: 1.75;
        }

        /* ============================================================ PARTENAIRES */
        #partenaires {
            background: #050d1a;
            padding: 80px 0;
        }

        .partner-track {
            overflow: hidden;
            position: relative;
        }

        .partner-track::before,
        .partner-track::after {
            content: "";
            position: absolute;
            top: 0;
            width: 120px;
            height: 100%;
            z-index: 2;
            pointer-events: none;
        }

        .partner-track::before {
            left: 0;
            background: linear-gradient(90deg, #050d1a, transparent);
        }

        .partner-track::after {
            right: 0;
            background: linear-gradient(-90deg, #050d1a, transparent);
        }

        .partner-inner {
            display: flex;
            gap: 40px;
            animation: slide 28s linear infinite;
            width: max-content;
        }

        .partner-inner:hover {
            animation-play-state: paused;
        }

        @keyframes slide {
            0% {
                transform: translateX(0);
            }

            100% {
                transform: translateX(-50%);
            }
        }

        .partner-badge {
            background: rgba(255, 255, 255, 0.03);
            border: 1px solid rgba(201, 168, 76, 0.12);
            border-radius: 4px;
            padding: 20px 36px;
            display: flex;
            align-items: center;
            justify-content: center;
            min-width: 180px;
            height: 80px;
            font-family: var(--font-display);
            font-size: 1rem;
            font-weight: 700;
            color: var(--grey);
            letter-spacing: 0.06em;
            white-space: nowrap;
            transition:
                border-color 0.3s,
                color 0.3s;
        }

        .partner-badge:hover {
            border-color: var(--gold);
            color: var(--gold-light);
        }

        /* ============================================================ AUTH MODAL */
        #authModal .modal-content {
            background: var(--navy-mid);
            border: 1px solid rgba(201, 168, 76, 0.22);
            border-radius: 8px;
            color: var(--white);
        }

        #authModal .modal-header {
            border-bottom: 1px solid rgba(201, 168, 76, 0.12);
            padding: 28px 32px 20px;
        }

        #authModal .modal-body {
            padding: 28px 32px 36px;
        }

        #authModal .btn-close {
            filter: invert(1) brightness(0.55);
        }

        .auth-tabs {
            display: flex;
            border-bottom: 1px solid rgba(201, 168, 76, 0.12);
            margin-bottom: 28px;
        }

        .auth-tab {
            background: none;
            border: none;
            color: var(--grey);
            font-family: var(--font-body);
            font-size: 0.8rem;
            letter-spacing: 0.16em;
            text-transform: uppercase;
            padding: 10px 28px;
            cursor: pointer;
            position: relative;
            transition: color 0.3s;
        }

        .auth-tab::after {
            content: "";
            position: absolute;
            bottom: -1px;
            left: 0;
            width: 0;
            height: 2px;
            background: var(--gold);
            transition: width 0.3s;
        }

        .auth-tab.active {
            color: var(--gold);
        }

        .auth-tab.active::after {
            width: 100%;
        }

        .auth-panel {
            display: none;
        }

        .auth-panel.active {
            display: block;
        }

        .auth-lbl {
            display: block;
            font-size: 0.7rem;
            letter-spacing: 0.16em;
            text-transform: uppercase;
            color: var(--grey);
            margin-bottom: 7px;
        }

        .auth-field {
            width: 100%;
            background: rgba(255, 255, 255, 0.04);
            border: 1px solid rgba(201, 168, 76, 0.18);
            border-radius: 3px;
            color: var(--white);
            font-family: var(--font-body);
            font-size: 0.88rem;
            padding: 11px 15px;
            transition: border-color 0.3s;
            outline: none;
            margin-bottom: 18px;
        }

        .auth-field:focus {
            border-color: var(--gold);
            background: rgba(201, 168, 76, 0.04);
        }

        .auth-field::placeholder {
            color: rgba(168, 178, 194, 0.4);
        }

        .auth-sep {
            text-align: center;
            color: var(--grey);
            font-size: 0.72rem;
            letter-spacing: 0.14em;
            text-transform: uppercase;
            margin: 20px 0;
            position: relative;
        }

        .auth-sep::before,
        .auth-sep::after {
            content: "";
            position: absolute;
            top: 50%;
            width: 38%;
            height: 1px;
            background: rgba(201, 168, 76, 0.12);
        }

        .auth-sep::before {
            left: 0;
        }

        .auth-sep::after {
            right: 0;
        }

        .auth-social {
            width: 100%;
            background: rgba(255, 255, 255, 0.03);
            border: 1px solid rgba(201, 168, 76, 0.15);
            color: var(--grey);
            border-radius: 3px;
            padding: 11px;
            font-family: var(--font-body);
            font-size: 0.82rem;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            transition:
                background 0.3s,
                border-color 0.3s,
                color 0.3s;
        }

        .auth-social:hover {
            background: rgba(201, 168, 76, 0.07);
            border-color: var(--gold);
            color: var(--gold-light);
        }

        .auth-switch {
            font-size: 0.77rem;
            color: var(--grey);
            margin-top: 18px;
            text-align: center;
        }

        .auth-switch a {
            color: var(--gold);
            text-decoration: none;
            font-weight: 500;
        }

        .auth-switch a:hover {
            color: var(--gold-light);
        }

        .forgot-link {
            font-size: 0.72rem;
            color: var(--gold);
            text-decoration: none;
            display: block;
            text-align: right;
            margin-top: -10px;
            margin-bottom: 20px;
        }

        .auth-modal-title {
            font-family: var(--font-display);
            font-size: 1.65rem;
            font-weight: 700;
            color: var(--white);
        }

        .auth-modal-sub {
            font-size: 0.8rem;
            color: var(--grey);
            margin-top: 4px;
        }

        /* ============================================================ FOOTER */
        #footer {
            background: #030a16;
            padding: 70px 0 30px;
            border-top: 1px solid rgba(201, 168, 76, 0.12);
        }

        .footer-brand-name {
            font-family: var(--font-display);
            font-size: 1.35rem;
            font-weight: 700;
            color: var(--white);
            letter-spacing: 0.08em;
        }

        .footer-brand-sub {
            font-size: 0.65rem;
            letter-spacing: 0.28em;
            text-transform: uppercase;
            color: var(--gold);
            margin-top: 4px;
        }

        .footer-desc {
            font-size: 0.84rem;
            color: var(--grey);
            line-height: 1.8;
            margin-top: 16px;
        }

        .footer-heading {
            font-size: 0.68rem;
            letter-spacing: 0.28em;
            text-transform: uppercase;
            color: var(--gold);
            margin-bottom: 20px;
            padding-bottom: 10px;
            border-bottom: 1px solid rgba(201, 168, 76, 0.18);
        }

        .footer-links {
            list-style: none;
            padding: 0;
        }

        .footer-links li {
            margin-bottom: 10px;
        }

        .footer-links a {
            font-size: 0.85rem;
            color: var(--grey);
            text-decoration: none;
            transition:
                color 0.3s,
                padding-left 0.3s;
            display: inline-block;
        }

        .footer-links a:hover {
            color: var(--gold-light);
            padding-left: 6px;
        }

        .footer-contact p {
            font-size: 0.84rem;
            color: var(--grey);
            margin-bottom: 10px;
            display: flex;
            align-items: flex-start;
            gap: 10px;
        }

        .footer-contact i {
            color: var(--gold);
            margin-top: 3px;
            flex-shrink: 0;
        }

        .social-links {
            display: flex;
            gap: 12px;
            margin-top: 10px;
        }

        .social-link {
            width: 38px;
            height: 38px;
            border-radius: 50%;
            border: 1px solid rgba(201, 168, 76, 0.25);
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--grey);
            text-decoration: none;
            transition:
                border-color 0.3s,
                color 0.3s,
                background 0.3s;
            font-size: 0.9rem;
        }

        .social-link:hover {
            border-color: var(--gold);
            color: var(--navy);
            background: var(--gold);
        }

        .footer-visitor-box {
            margin-top: 20px;
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 14px 18px;
            background: rgba(201, 168, 76, 0.04);
            border: 1px solid rgba(201, 168, 76, 0.12);
            border-radius: 4px;
        }

        .fvb-num {
            font-family: var(--font-display);
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--gold);
        }

        .fvb-lbl {
            font-size: 0.62rem;
            letter-spacing: 0.14em;
            text-transform: uppercase;
            color: var(--grey);
        }

        .fvb-sub {
            font-size: 0.62rem;
            color: rgba(168, 178, 194, 0.45);
            margin-top: 2px;
        }

        .footer-bottom {
            border-top: 1px solid rgba(255, 255, 255, 0.06);
            padding-top: 28px;
            margin-top: 50px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 12px;
        }

        .footer-copy {
            font-size: 0.77rem;
            color: rgba(168, 178, 194, 0.55);
            letter-spacing: 0.04em;
        }

        /* ============================================================ BACK TO TOP */
        #backTop {
            position: fixed;
            bottom: 22px;
            right: 26px;
            width: 44px;
            height: 44px;
            border-radius: 50%;
            background: rgba(8, 15, 30, 0.9);
            border: 1px solid var(--gold);
            color: var(--gold);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1rem;
            cursor: pointer;
            opacity: 0;
            pointer-events: none;
            transition:
                opacity 0.3s,
                transform 0.3s;
            z-index: 8999;
        }

        #backTop.show {
            opacity: 1;
            pointer-events: auto;
        }

        #backTop:hover {
            transform: translateY(-4px);
            background: var(--gold);
            color: var(--navy);
        }

        @media (max-width: 768px) {
            section {
                padding: 70px 0;
            }

            .hero-live-badge {
                bottom: 80px;
                right: 16px;
            }

            .fv-bubble {
                width: 60px;
                height: 60px;
            }
        }

        @media (max-width: 576px) {
            .hero-title {
                font-size: 1.8rem;
            }
        }
    </style>
</head>

<body>
    <!-- ==================== FLOATING VISITOR COUNTER ==================== -->
    <div id="floatingVisitor">
        <div class="fv-tooltip">Visiteurs totaux sur le portail</div>
        <div class="fv-bubble">
            <div class="fv-live"></div>
            <div class="fv-num" id="fvNum">—</div>
            <div class="fv-txt">Visiteurs</div>
        </div>
    </div>

    <!-- ==================== TOPBAR ==================== -->
    <div id="topbar">
        <div class="ticker-label">Flash Info</div>
        <div class="ticker-wrap">
            <div class="ticker-inner">
                <span>🌍 Fontaine Group Holding</span> &nbsp;·&nbsp; Expansion
                stratégique en Afrique de l'Ouest &nbsp;·&nbsp;
                <span>📢 Nouveau partenariat signé avec des leaders régionaux</span>
                &nbsp;·&nbsp; Inauguration de nos nouveaux bureaux au Plateau –
                Abidjan &nbsp;·&nbsp;
                <span>🏆 Fontaine Group distingué meilleur groupe industriel 2024</span>
                &nbsp;·&nbsp; Recrutement ouvert dans 8 filiales — Rubrique Carrières
                &nbsp;·&nbsp;
                <span>📊 Rapport annuel 2024 disponible en téléchargement</span>
                &nbsp;·&nbsp; Fontaine Group Holding : l'excellence au service de la
                Côte d'Ivoire &nbsp;&nbsp;&nbsp;
                <span>🌍 Fontaine Group Holding</span> &nbsp;·&nbsp; Expansion
                stratégique en Afrique de l'Ouest &nbsp;·&nbsp;
                <span>📢 Nouveau partenariat signé avec des leaders régionaux</span>
                &nbsp;·&nbsp; Inauguration de nos nouveaux bureaux au Plateau –
                Abidjan &nbsp;·&nbsp;
                <span>🏆 Fontaine Group distingué meilleur groupe industriel 2024</span>
                &nbsp;·&nbsp; Recrutement ouvert dans 8 filiales — Rubrique Carrières
                &nbsp;·&nbsp;
                <span>📊 Rapport annuel 2024 disponible en téléchargement</span>
                &nbsp;·&nbsp; Fontaine Group Holding : l'excellence au service de la
                Côte d'Ivoire
            </div>
        </div>
    </div>

    <!-- ==================== NAVBAR ==================== -->
    <nav id="mainNav" class="navbar navbar-expand-lg sticky-top py-2">
        <div class="container">
            <a class="navbar-brand" href="#">
                <div class="brand-logo-square">
                    @if ( $data_parametre && $data_parametre->hasMedia('logo_header'))
                        <img src="{{ $data_parametre->getFirstMediaUrl('logo_header') }}"
                            alt="Logo de Fontaine Group" />
                    @else
                        <img src="{{ asset('images/camera-icon.png') }}" alt="Logo par défaut" />
                    @endif
                </div>
                <!-- <div class="brand-text">
            <div class="brand-name">FONTAINE GROUP</div>
            <div class="brand-sub">Holding · Côte d'Ivoire</div>
          </div> -->
            </a>
            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu"
                style="color: var(--gold)">
                <i class="fa-solid fa-bars"></i>
            </button>
            <div class="collapse navbar-collapse justify-content-end" id="navMenu">
                <ul class="navbar-nav align-items-lg-center gap-lg-1">
                    <li class="nav-item">
                        <a class="nav-link nav-link-custom" href="#hero">Accueil</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link nav-link-custom" href="#about">À Propos</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link nav-link-custom" href="#filiales">Filiales</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link nav-link-custom" href="#services">Services</a>
                    </li>
                    <li class="nav-item ms-lg-3">
                        <button class="nav-link btn-espace" onclick="openAuth('login')">
                            <i class="fa-solid fa-user me-2" style="font-size: 0.72rem"></i>Espace Client
                        </button>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- ==================== HERO – VIDÉO DE PRÉSENTATION ==================== -->
    <section id="hero">
        <!-- FOND CINÉMATIQUE ANIMÉ (visible tant que la vidéo n'est pas chargée) -->
        <div class="hero-bg">
            <div class="orb1"></div>
            <div class="orb2"></div>
            <div class="orb3"></div>
            <div class="grid-lines"></div>
            <div class="scan"></div>
        </div>

        <!--
  ╔══════════════════════════════════════════════════════════════════╗
  ║  VIDÉO DE PRÉSENTATION DU HOLDING                               ║
  ║  Remplacer le src par votre fichier vidéo hébergé :             ║
  ║  Formats : MP4 (H.264) ou WebM · Résolution : 1920×1080 min    ║
  ║  Décommenter les deux lignes <source> ci-dessous                ║
  ╚══════════════════════════════════════════════════════════════════╝
  -->
        <!-- <video id="heroVideo" autoplay muted loop playsinline>
        <source src="presentation.mp4" type="video/mp4" />
       
      </video> -->
        <section class="video-section" aria-label="Vidéo de présentation institutionnelle">
            <div class="video-container">
                <p class="video-label">Présentation institutionnelle</p>
                <div class="video-wrapper">
                    {{-- [FIX] Retrait de width="560" height="315" — le CSS gère le
            ratio 16/9 --}}
                    <iframe
                        src="https://www.youtube.com/embed/BljbxkuUjlE?si=waQMgE4LqS98SZjn&autoplay=1&mute=1&loop=1&playlist=BljbxkuUjlE"
                        title="Fontaine Group Holding — Présentation institutionnelle" frameborder="0"
                        allow="
                accelerometer;
                autoplay;
                clipboard-write;
                encrypted-media;
                gyroscope;
                picture-in-picture;
                web-share;
              "
                        referrerpolicy="strict-origin-when-cross-origin" allowfullscreen>
                    </iframe>
                </div>
            </div>
        </section>

        <div class="hero-overlay"></div>

        <!-- Watermark typographique de fond -->
        <!-- <div class="hero-video-status">FONTAINE GROUP</div> -->

        <!-- Badge "Présentation officielle" -->
        <div class="hero-live-badge">
            <div class="live-dot"></div>
            <span>Présentation officielle du groupe</span>
        </div>

        <!-- Contenu principal -->
        <div class="hero-content">
            <p class="hero-eyebrow">Bienvenue sur le portail officiel de</p>
            <h1 class="hero-title">
                <em>Fontaine Group Holding</em>
            </h1>
            <div class="hero-divider"></div>
            <p class="hero-subtitle">
                Un groupe ivoirien d'excellence fédérant 16 filiales leaders,
                bâtissant ensemble l'avenir économique de la Côte d'Ivoire et de
                l'Afrique.
            </p>
            <div class="hero-cta">
                <a href="#filiales" class="btn-gold">Découvrir nos filiales</a>
                <button class="btn-outline-gold" onclick="openAuth('register')">
                    Créer un compte
                </button>
            </div>
        </div>
        <div class="hero-scroll">
            <span>Défiler</span>
            <i class="fa-solid fa-chevron-down"></i>
        </div>
    </section>

    <!-- ==================== AD – LEADERBOARD SOUS HERO ==================== -->
    <div
        style="
        background: #030a16;
        padding: 16px 0;
        border-bottom: 1px solid rgba(201, 168, 76, 0.07);
      ">
        <div class="container">
            <div class="ad-space ad-leaderboard"
                onclick="window.open('mailto:pub@fontainegroupholding.ci', '_blank')">
                <span class="ad-tag">Publicité</span>
                <div class="ad-inner">
                    <div class="ad-icon"><i class="fa-solid fa-rectangle-ad"></i></div>
                    <div class="ad-title">
                        Espace Publicitaire Premium · Bannière 728×90
                    </div>
                    <div class="ad-sub">
                        Visibilité maximale sur l'ensemble du portail groupe
                    </div>
                    <span class="ad-cta">Réserver cet espace →</span>
                </div>
            </div>
        </div>
    </div>

    <!-- ==================== STATS ==================== -->
    <section id="stats">
        <div class="container">
            <div class="row g-4 align-items-center">
                <div class="col-6 col-md-3" data-aos="fade-up">
                    <div class="stat-item">
                        <div class="stat-number" data-target="16">0</div>
                        <div class="stat-label">Filiales</div>
                    </div>
                </div>
                <div class="col-md-auto d-none d-md-block">
                    <div class="stat-divider"></div>
                </div>
                <div class="col-6 col-md-3" data-aos="fade-up" data-aos-delay="100">
                    <div class="stat-item">
                        <div class="stat-number" data-target="1200">0</div>
                        <div class="stat-label">Collaborateurs</div>
                    </div>
                </div>
                <div class="col-md-auto d-none d-md-block">
                    <div class="stat-divider"></div>
                </div>
                <div class="col-6 col-md-3" data-aos="fade-up" data-aos-delay="200">
                    <div class="stat-item">
                        <div class="stat-number" data-target="8">0</div>
                        <div class="stat-label">Pays d'activité</div>
                    </div>
                </div>
                <div class="col-md-auto d-none d-md-block">
                    <div class="stat-divider"></div>
                </div>
                <div class="col-6 col-md-2" data-aos="fade-up" data-aos-delay="300">
                    <div class="stat-item">
                        <div class="stat-number" data-target="20">0</div>
                        <div class="stat-label">Ans d'expertise</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ==================== ABOUT ==================== -->
    <section id="about">
        <div class="container">
            <div class="row align-items-center g-5">
                <div class="col-lg-5" data-aos="fade-right">
                    <p class="section-eyebrow">À Propos du Groupe</p>
                    <h2 class="section-title">
                        Un groupe ancré en Côte d'Ivoire, tourné vers l'Afrique
                    </h2>
                    <div class="gold-line"></div>
                    <p class="about-lead">
                        Fontaine Group Holding est un conglomérat diversifié fondé en Côte
                        d'Ivoire, fédérant seize entreprises leaders dans leurs domaines
                        respectifs. Notre ambition : contribuer activement au
                        développement économique et social du pays tout en rayonnant à
                        l'échelle continentale.
                    </p>
                    <a href="#filiales" class="btn-gold mt-4 d-inline-block">Voir nos filiales</a>
                </div>
                <div class="col-lg-7">
                    <div class="row g-3">
                        <div class="col-sm-6" data-aos="fade-up" data-aos-delay="0">
                            <div class="value-card">
                                <div class="value-icon">
                                    <i class="fa-solid fa-bullseye"></i>
                                </div>
                                <div class="value-title">Notre Mission</div>
                                <p class="value-desc">
                                    Créer de la valeur durable pour nos parties prenantes en
                                    développant des entreprises performantes, éthiques et
                                    responsables à travers l'Afrique.
                                </p>
                            </div>
                        </div>
                        <div class="col-sm-6" data-aos="fade-up" data-aos-delay="100">
                            <div class="value-card">
                                <div class="value-icon"><i class="fa-solid fa-eye"></i></div>
                                <div class="value-title">Notre Vision</div>
                                <p class="value-desc">
                                    Devenir le groupe holding de référence en Afrique de l'Ouest
                                    d'ici 2030, reconnu pour son excellence opérationnelle et
                                    son impact sociétal.
                                </p>
                            </div>
                        </div>
                        <div class="col-sm-6" data-aos="fade-up" data-aos-delay="200">
                            <div class="value-card">
                                <div class="value-icon"><i class="fa-solid fa-gem"></i></div>
                                <div class="value-title">Excellence</div>
                                <p class="value-desc">
                                    L'exigence de qualité est au cœur de chacune de nos
                                    décisions, dans tous nos secteurs d'activité.
                                </p>
                            </div>
                        </div>
                        <div class="col-sm-6" data-aos="fade-up" data-aos-delay="300">
                            <div class="value-card">
                                <div class="value-icon">
                                    <i class="fa-solid fa-handshake"></i>
                                </div>
                                <div class="value-title">Intégrité</div>
                                <p class="value-desc">
                                    La transparence, l'éthique et la confiance guident chacune
                                    de nos relations avec partenaires, clients et
                                    collaborateurs.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ==================== FILIALES + SIDEBAR PUB ==================== -->
    <section id="filiales">
        <div class="container">
            <div class="text-center mb-5" data-aos="fade-up">
                <p class="section-eyebrow">Nos Entreprises</p>
                <h2 class="section-title">Les 16 Filiales du Groupe</h2>
                <div class="gold-line centered"></div>
            </div>
            <div class="row g-4">
                <!-- GRILLE FILIALES -->
                <div class="col-lg-9">
                    <div class="row g-4" id="filialesGrid"></div>
                </div>
                <!-- SIDEBAR PUBLICITÉ -->
                <div class="col-lg-3">
                    <div style="position: sticky; top: 90px">
                        <div class="ad-space ad-rectangle mb-4" data-aos="fade-left"
                            onclick="
                  window.open('mailto:pub@fontainegroupholding.ci', '_blank')
                ">
                            <span class="ad-tag">Publicité</span>
                            <div class="ad-inner">
                                <div class="ad-icon">
                                    <i class="fa-solid fa-ad" style="font-size: 2.5rem"></i>
                                </div>
                                <div class="ad-title">Espace 300×250</div>
                                <div class="ad-sub">Partenaire Premium</div>
                                <span class="ad-cta">Nous contacter →</span>
                            </div>
                        </div>
                        <div class="ad-space ad-rectangle" data-aos="fade-left" data-aos-delay="100"
                            onclick="
                  window.open('mailto:pub@fontainegroupholding.ci', '_blank')
                ">
                            <span class="ad-tag">Publicité</span>
                            <div class="ad-inner">
                                <div class="ad-icon">
                                    <i class="fa-solid fa-star" style="font-size: 2.5rem"></i>
                                </div>
                                <div class="ad-title">Espace 300×250</div>
                                <div class="ad-sub">Annonceur Officiel</div>
                                <span class="ad-cta">Nous contacter →</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ==================== AD WIDE BANNER ==================== -->
    <div
        style="
        background: #050d1a;
        padding: 22px 0;
        border-top: 1px solid rgba(201, 168, 76, 0.07);
        border-bottom: 1px solid rgba(201, 168, 76, 0.07);
      ">
        <div class="container">
            <div class="ad-space ad-wide" onclick="window.open('mailto:pub@fontainegroupholding.ci', '_blank')">
                <span class="ad-tag">Publicité</span>
                <div class="ad-inner">
                    <div class="ad-icon"><i class="fa-solid fa-rectangle-ad"></i></div>
                    <div class="ad-title">
                        Espace Publicitaire Grand Format · 970×90
                    </div>
                    <div class="ad-sub">
                        Idéal pour campagnes institutionnelles, lancements produits et
                        événements majeurs
                    </div>
                    <span class="ad-cta">Réserver cet espace →</span>
                </div>
            </div>
        </div>
    </div>

    <!-- ==================== SERVICES ==================== -->
    <section id="services">
        <div class="container">
            <div class="text-center mb-5" data-aos="fade-up">
                <p class="section-eyebrow">Nos Domaines</p>
                <h2 class="section-title">Secteurs d'Activité</h2>
                <div class="gold-line centered"></div>
            </div>
            <div class="row g-4">
                <div class="col-sm-6 col-lg-3" data-aos="fade-up" data-aos-delay="0">
                    <div class="service-card">
                        <div class="service-icon">
                            <i class="fa-solid fa-industry"></i>
                        </div>
                        <div class="service-title">Industrie & BTP</div>
                        <p class="service-desc">
                            Construction, infrastructure, génie civil et développement
                            industriel pour bâtir l'Afrique de demain.
                        </p>
                    </div>
                </div>
                <div class="col-sm-6 col-lg-3" data-aos="fade-up" data-aos-delay="100">
                    <div class="service-card">
                        <div class="service-icon">
                            <i class="fa-solid fa-chart-line"></i>
                        </div>
                        <div class="service-title">Finance & Investissement</div>
                        <p class="service-desc">
                            Gestion d'actifs, capital investissement et financement de
                            projets innovants.
                        </p>
                    </div>
                </div>
                <div class="col-sm-6 col-lg-3" data-aos="fade-up" data-aos-delay="200">
                    <div class="service-card">
                        <div class="service-icon"><i class="fa-solid fa-leaf"></i></div>
                        <div class="service-title">Agro-industrie</div>
                        <p class="service-desc">
                            Production, transformation et distribution de produits agricoles
                            à haute valeur ajoutée.
                        </p>
                    </div>
                </div>
                <div class="col-sm-6 col-lg-3" data-aos="fade-up" data-aos-delay="300">
                    <div class="service-card">
                        <div class="service-icon">
                            <i class="fa-solid fa-microchip"></i>
                        </div>
                        <div class="service-title">Technologie & Digital</div>
                        <p class="service-desc">
                            Solutions numériques, transformation digitale et plateformes
                            innovantes.
                        </p>
                    </div>
                </div>
                <div class="col-sm-6 col-lg-3" data-aos="fade-up" data-aos-delay="100">
                    <div class="service-card">
                        <div class="service-icon"><i class="fa-solid fa-truck"></i></div>
                        <div class="service-title">Logistique & Transport</div>
                        <p class="service-desc">
                            Chaîne logistique intégrée et transport multimodal à l'échelle
                            régionale.
                        </p>
                    </div>
                </div>
                <div class="col-sm-6 col-lg-3" data-aos="fade-up" data-aos-delay="200">
                    <div class="service-card">
                        <div class="service-icon">
                            <i class="fa-solid fa-stethoscope"></i>
                        </div>
                        <div class="service-title">Santé & Pharma</div>
                        <p class="service-desc">
                            Distribution pharmaceutique, équipements médicaux et structures
                            de santé.
                        </p>
                    </div>
                </div>
                <div class="col-sm-6 col-lg-3" data-aos="fade-up" data-aos-delay="300">
                    <div class="service-card">
                        <div class="service-icon">
                            <i class="fa-solid fa-graduation-cap"></i>
                        </div>
                        <div class="service-title">Éducation & Formation</div>
                        <p class="service-desc">
                            Établissements éducatifs et centres de formation
                            professionnelle.
                        </p>
                    </div>
                </div>
                <div class="col-sm-6 col-lg-3" data-aos="fade-up" data-aos-delay="400">
                    <div class="service-card">
                        <div class="service-icon">
                            <i class="fa-solid fa-solar-panel"></i>
                        </div>
                        <div class="service-title">Énergie & Environnement</div>
                        <p class="service-desc">
                            Énergies renouvelables, solutions durables et engagement
                            environnemental.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ==================== PARTENAIRES ==================== -->
    <section id="partenaires">
        <div class="container">
            <div class="text-center mb-5" data-aos="fade-up">
                <p class="section-eyebrow">Écosystème</p>
                <h2 class="section-title">Nos Partenaires</h2>
                <div class="gold-line centered"></div>
            </div>
        </div>
        <div class="partner-track" data-aos="fade-up">
            <div class="partner-inner" id="partnerInner"></div>
        </div>
        <!-- AD dans partenaires -->
        <div class="container mt-5" data-aos="fade-up">
            <div class="ad-space" style="height: 90px"
                onclick="window.open('mailto:pub@fontainegroupholding.ci', '_blank')">
                <span class="ad-tag">Partenariat</span>
                <div class="ad-inner" style="padding: 10px 24px">
                    <div class="ad-title">
                        Devenez Partenaire Officiel de Fontaine Group Holding · Visibilité
                        Premium sur tout le portail
                    </div>
                    <span class="ad-cta">Prendre contact →</span>
                </div>
            </div>
        </div>
    </section>

    <!-- ==================== FOOTER ==================== -->
    <footer id="footer">
        <div class="container">
            <!-- Footer AD -->
            <div class="ad-space ad-strip mb-5" onclick="window.open('mailto:pub@fontainegroupholding.ci', '_blank')">
                <span class="ad-tag">Publicité</span>
                <div class="ad-inner" style="padding: 8px 24px">
                    <div class="ad-title">
                        Espace Publicitaire Footer · 970×60 · Haute visibilité garantie
                    </div>
                    <span class="ad-cta">Réserver →</span>
                </div>
            </div>
            <div class="row g-5">
                <div class="col-lg-4">
                    <div class="footer-brand-name">FONTAINE GROUP HOLDING</div>
                    <div class="footer-brand-sub">Côte d'Ivoire</div>
                    <p class="footer-desc">
                        Un groupe ivoirien d'excellence, pionnier dans le développement
                        économique de la Côte d'Ivoire et de l'Afrique de l'Ouest depuis
                        plus de 20 ans.
                    </p>
                    <div class="social-links mt-4">
                        <a href="#" class="social-link"><i class="fab fa-linkedin-in"></i></a>
                        <a href="#" class="social-link"><i class="fab fa-facebook-f"></i></a>
                        <a href="#" class="social-link"><i class="fab fa-twitter"></i></a>
                        <a href="#" class="social-link"><i class="fab fa-instagram"></i></a>
                        <a href="#" class="social-link"><i class="fab fa-youtube"></i></a>
                    </div>
                </div>
                <div class="col-sm-6 col-lg-2">
                    <div class="footer-heading">Navigation</div>
                    <ul class="footer-links">
                        <li><a href="#hero">Accueil</a></li>
                        <li><a href="#about">À Propos</a></li>
                        <li><a href="#filiales">Filiales</a></li>
                        <li><a href="#services">Services</a></li>
                        <li><a href="#partenaires">Partenaires</a></li>
                        <li>
                            <a href="#"
                                onclick="
                    openAuth('login');
                    return false;
                  ">Espace
                                Client</a>
                        </li>
                    </ul>
                </div>
                <div class="col-sm-6 col-lg-2">
                    <div class="footer-heading">Informations</div>
                    <ul class="footer-links">
                        <li><a href="#">Gouvernance</a></li>
                        <li><a href="#">Rapport Annuel</a></li>
                        <li><a href="#">Communiqués</a></li>
                        <li><a href="#">Carrières</a></li>
                        <li><a href="#">Appels d'offres</a></li>
                        <li><a href="#">RSE</a></li>
                    </ul>
                </div>
                <div class="col-lg-4">
                    <div class="footer-heading">Contact</div>
                    <div class="footer-contact">
                        <p>
                            <i class="fa-solid fa-location-dot"></i> Plateau, Avenue
                            Botreau-Roussel, Abidjan, Côte d'Ivoire
                        </p>
                        <p><i class="fa-solid fa-phone"></i> +225 27 XX XX XX XX</p>
                        <p>
                            <i class="fa-solid fa-envelope"></i>
                            contact@fontainegroupholding.ci
                        </p>
                        <p>
                            <i class="fa-solid fa-globe"></i> www.fontainegroupholding.ci
                        </p>
                    </div>
                    <!-- Visitor counter dans footer -->
                    <div class="footer-visitor-box">
                        <div>
                            <div class="fvb-num" id="footerVisitorNum">—</div>
                            <div class="fvb-lbl">Visiteurs</div>
                        </div>
                        <div style="margin-left: 4px">
                            <div class="fvb-sub">Compteur en temps réel</div>
                            <div class="fvb-sub">sur l'ensemble du portail</div>
                        </div>
                        <div
                            style="
                  margin-left: auto;
                  width: 8px;
                  height: 8px;
                  border-radius: 50%;
                  background: #22c55e;
                  animation: blink 1.5s infinite;
                  flex-shrink: 0;
                ">
                        </div>
                    </div>
                </div>
            </div>
            <div class="footer-bottom">
                <p class="footer-copy">
                    © 2024 Fontaine Group Holding – Tous droits réservés
                </p>
                <p class="footer-copy">
                    <a href="#" style="color: inherit; text-decoration: none; margin-right: 16px">Mentions
                        légales</a>
                    <a href="#" style="color: inherit; text-decoration: none; margin-right: 16px">Politique de
                        confidentialité</a>
                    <a href="#" style="color: inherit; text-decoration: none">Cookies</a>
                </p>
            </div>
        </div>
    </footer>

    <!-- Back to top -->
    <button id="backTop"><i class="fa-solid fa-chevron-up"></i></button>

    <!-- ==================== MODAL ESPACE CLIENT ==================== -->
    <div class="modal fade" id="authModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" style="max-width: 480px">
            <div class="modal-content">
                <div class="modal-header">
                    <div>
                        <div class="auth-modal-title" id="authModalTitle">
                            Espace Client
                        </div>
                        <div class="auth-modal-sub" id="authModalSub">
                            Accédez à vos services personnalisés
                        </div>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <!-- TABS -->
                    <div class="auth-tabs">
                        <button class="auth-tab active" id="tabLogin" onclick="switchTab('login')">
                            Connexion
                        </button>
                        <button class="auth-tab" id="tabRegister" onclick="switchTab('register')">
                            Inscription
                        </button>
                    </div>

                    <!-- CONNEXION -->
                    <div class="auth-panel active" id="panelLogin">
                        <label class="auth-lbl">Adresse e-mail</label>
                        <input type="email" class="auth-field" placeholder="votre@email.com" />
                        <label class="auth-lbl">Mot de passe</label>
                        <input type="password" class="auth-field" placeholder="••••••••" />
                        <a href="#" class="forgot-link">Mot de passe oublié ?</a>
                        <button class="btn-gold w-100" style="padding: 13px">
                            <i class="fa-solid fa-right-to-bracket me-2"></i>Se connecter
                        </button>
                        <div class="auth-sep">ou continuer avec</div>
                        <div class="d-flex gap-3 mb-2">
                            <button class="auth-social flex-fill">
                                <i class="fab fa-google"></i> Google
                            </button>
                            <button class="auth-social flex-fill">
                                <i class="fab fa-linkedin-in"></i> LinkedIn
                            </button>
                        </div>
                        <div class="auth-switch">
                            Pas encore de compte ?
                            <a href="#" onclick="switchTab('register')">S'inscrire gratuitement</a>
                        </div>
                    </div>

                    <!-- INSCRIPTION -->
                    <div class="auth-panel" id="panelRegister">
                        <div class="row g-3 mb-0">
                            <div class="col-6">
                                <label class="auth-lbl">Prénom</label><input type="text" class="auth-field"
                                    placeholder="Prénom" />
                            </div>
                            <div class="col-6">
                                <label class="auth-lbl">Nom</label><input type="text" class="auth-field"
                                    placeholder="Nom" />
                            </div>
                        </div>
                        <label class="auth-lbl">Société / Organisation</label>
                        <input type="text" class="auth-field" placeholder="Nom de votre entreprise" />
                        <label class="auth-lbl">E-mail professionnel</label>
                        <input type="email" class="auth-field" placeholder="votre@email.com" />
                        <label class="auth-lbl">Téléphone</label>
                        <input type="tel" class="auth-field" placeholder="+225 XX XX XX XX XX" />
                        <label class="auth-lbl">Mot de passe</label>
                        <input type="password" class="auth-field" placeholder="Minimum 8 caractères" />
                        <label class="auth-lbl">Confirmer le mot de passe</label>
                        <input type="password" class="auth-field" placeholder="Répéter le mot de passe" />
                        <div
                            style="
                  display: flex;
                  align-items: flex-start;
                  gap: 10px;
                  margin-bottom: 22px;
                ">
                            <input type="checkbox" id="cgv"
                                style="
                    margin-top: 3px;
                    accent-color: var(--gold);
                    flex-shrink: 0;
                  " />
                            <label for="cgv"
                                style="
                    font-size: 0.77rem;
                    color: var(--grey);
                    cursor: pointer;
                    line-height: 1.6;
                  ">
                                J'accepte les
                                <a href="#" style="color: var(--gold)">conditions d'utilisation</a>
                                et la
                                <a href="#" style="color: var(--gold)">politique de confidentialité</a>
                                de Fontaine Group Holding.
                            </label>
                        </div>
                        <button class="btn-gold w-100" style="padding: 13px">
                            <i class="fa-solid fa-user-plus me-2"></i>Créer mon compte
                        </button>
                        <div class="auth-switch">
                            Déjà membre ?
                            <a href="#" onclick="switchTab('login')">Se connecter</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- SCRIPTS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://unpkg.com/aos@2.3.4/dist/aos.js"></script>
    <script>
        /* ── 16 FILIALES ──────────────────────────────────────────── */
        const filiales = [{
                icon: "fa-solid fa-hard-hat",
                name: "Fontaine Construction",
                desc: "Leader ivoirien du BTP et du génie civil, réalisant des infrastructures de grande envergure.",
                url: "#",
            },
            {
                icon: "fa-solid fa-coins",
                name: "Fontaine Capital",
                desc: "Bras financier du groupe, gérant les investissements stratégiques et le capital-risque.",
                url: "#",
            },
            {
                icon: "fa-solid fa-seedling",
                name: "Fontaine Agro",
                desc: "Transformation et commercialisation de produits agricoles à haute valeur ajoutée.",
                url: "#",
            },
            {
                icon: "fa-solid fa-laptop-code",
                name: "Fontaine Digital",
                desc: "Solutions numériques, développement logiciel et transformation digitale des entreprises.",
                url: "#",
            },
            {
                icon: "fa-solid fa-truck-fast",
                name: "Fontaine Logistics",
                desc: "Transport multimodal et chaîne logistique intégrée à l'échelle régionale.",
                url: "#",
            },
            {
                icon: "fa-solid fa-pills",
                name: "Fontaine Pharma",
                desc: "Distribution pharmaceutique et équipements médicaux pour les marchés africains.",
                url: "#",
            },
            {
                icon: "fa-solid fa-book-open",
                name: "Fontaine Éducation",
                desc: "Établissements d'enseignement privés et centres de formation professionnelle.",
                url: "#",
            },
            {
                icon: "fa-solid fa-solar-panel",
                name: "Fontaine Énergie",
                desc: "Production et distribution d'énergie renouvelable pour un avenir durable.",
                url: "#",
            },
            {
                icon: "fa-solid fa-building",
                name: "Fontaine Immobilier",
                desc: "Développement, promotion et gestion de projets immobiliers résidentiels et commerciaux.",
                url: "#",
            },
            {
                icon: "fa-solid fa-tv",
                name: "Fontaine Médias",
                desc: "Médias audiovisuels, production de contenu et communication institutionnelle.",
                url: "#",
            },
            {
                icon: "fa-solid fa-hotel",
                name: "Fontaine Hôtellerie",
                desc: "Hôtels et résidences haut de gamme offrant une expérience d'accueil d'exception.",
                url: "#",
            },
            {
                icon: "fa-solid fa-shield-halved",
                name: "Fontaine Sécurité",
                desc: "Services de sécurité privée et gardiennage pour entreprises et particuliers.",
                url: "#",
            },
            {
                icon: "fa-solid fa-droplet",
                name: "Fontaine Eau",
                desc: "Production, traitement et distribution d'eau potable pour les collectivités locales.",
                url: "#",
            },
            {
                icon: "fa-solid fa-utensils",
                name: "Fontaine Food & Bev",
                desc: "Industries agroalimentaires et restauration collective pour institutionnels.",
                url: "#",
            },
            {
                icon: "fa-solid fa-plane",
                name: "Fontaine Aviation",
                desc: "Services aéronautiques, charters et assistance en escale pour la région.",
                url: "#",
            },
            {
                icon: "fa-solid fa-store",
                name: "Fontaine Commerce",
                desc: "Grande distribution, import-export et commerce de gros sur les marchés ouest-africains.",
                url: "#",
            },
        ];

        const grid = document.getElementById("filialesGrid");
        filiales.forEach((f, i) => {
            grid.innerHTML += `
      <div class="col-sm-6 col-lg-4" data-aos="fade-up" data-aos-delay="${(i % 3) * 80}">
      <div class="filiale-card">
        <div class="filiale-logo"><i class="${f.icon}"></i></div>
        <div class="filiale-name">${f.name}</div>
        <p class="filiale-desc">${f.desc}</p>
        <a href="${f.url}" class="btn-visit" target="_blank" rel="noopener">
          Visiter <i class="fa-solid fa-arrow-right ms-1" style="font-size:.65rem"></i>
        </a>
      </div>
       </div>`;
        });

        /* ── PARTNERS SLIDER ──────────────────────────────────────── */
        const partners = [
            "Banque Atlantique",
            "Orange CI",
            "MTN Côte d'Ivoire",
            "SODECI",
            "CIE",
            "Air Côte d'Ivoire",
            "CGRAE",
            "SIB",
            "BCEAO",
            "Bolloré Africa",
            "Total Énergies",
            "Société Générale CI",
            "Orabank",
            "NSIA Banque",
            "Ecobank",
        ];
        const pi = document.getElementById("partnerInner");
        [...partners, ...partners].forEach((p) => {
            pi.innerHTML += `<div class="partner-badge">${p}</div>`;
        });

        /* ── COUNTER ANIMATION ────────────────────────────────────── */
        function countUp(el, target, dur = 2000) {
            const s = performance.now();
            requestAnimationFrame(function u(t) {
                const p = Math.min((t - s) / dur, 1),
                    e = 1 - Math.pow(1 - p, 3);
                el.textContent = Math.floor(e * target).toLocaleString("fr-FR");
                if (p < 1) requestAnimationFrame(u);
                else el.textContent = target.toLocaleString("fr-FR");
            });
        }

        /* ── VISITOR COUNTER ─────────────────────────────────────── */
        (function() {
            const KEY = "fgh_v3";
            let n = parseInt(localStorage.getItem(KEY) || "46380", 10);
            n++;
            localStorage.setItem(KEY, n);

            const fmt = (x) =>
                x >= 1000 ? (x / 1000).toFixed(1) + "k" : x.toLocaleString("fr-FR");
            const fvEl = document.getElementById("fvNum");
            const ftEl = document.getElementById("footerVisitorNum");

            fvEl.textContent = fmt(n);
            ftEl.textContent = n.toLocaleString("fr-FR");

            // Simulate real-time updates every 7–15s
            function tick() {
                n++;
                localStorage.setItem(KEY, n);
                fvEl.textContent = fmt(n);
                ftEl.textContent = n.toLocaleString("fr-FR");
                setTimeout(tick, 7000 + Math.random() * 8000);
            }
            setTimeout(tick, 7000 + Math.random() * 8000);

            // Show floating counter after 800ms
            setTimeout(
                () =>
                document.getElementById("floatingVisitor").classList.add("show"),
                800,
            );
        })();

        /* ── STAT COUNTERS ────────────────────────────────────────── */
        document.querySelectorAll("[data-target]").forEach((el) => {
            const t = parseInt(el.dataset.target);
            const ob = new IntersectionObserver(
                ([e]) => {
                    if (e.isIntersecting) {
                        countUp(el, t);
                        ob.disconnect();
                    }
                }, {
                    threshold: 0.4
                },
            );
            ob.observe(el);
        });

        /* ── VIDEO HERO: autoplay robuste ────────────────────────── */

        const videoSection = document.querySelector(".video-section");
        const heroIframe = videoSection?.querySelector("iframe");

        if (heroIframe) {
            const showSection = () => videoSection.classList.add("loaded");

            /* L'iframe YouTube déclenche 'load' quand le player est prêt */
            heroIframe.addEventListener("load", showSection, {
                once: true
            });

            /* Fallback : si l'événement ne se déclenche pas (bloqueur, réseau lent) */
            const fallbackTimer = setTimeout(showSection, 4000);

            heroIframe.addEventListener("load", () => clearTimeout(fallbackTimer), {
                once: true,
            });

            /* Fallback sur premier geste utilisateur (cohérent avec l'ancienne logique) */
            ["click", "touchstart", "keydown"].forEach((e) =>
                document.addEventListener(e, showSection, {
                    once: true
                }),
            );
        }

        // const vid = document.getElementById("heroVideo");
        // if (vid.querySelector("source[src]")) {
        //   const startVid = () => {
        //     vid.classList.add("loaded");
        //     vid.play().catch(() => {});
        //   };
        //   if (vid.readyState >= 2) {
        //     startVid();
        //   } else {
        //     vid.addEventListener("canplay", startVid, { once: true });
        //     vid.load();
        //   }
        //   /* fallback sur premier geste utilisateur */
        //   ["click", "touchstart", "keydown"].forEach((e) =>
        //     document.addEventListener(e, () => vid.play().catch(() => {}), {
        //       once: true,
        //     }),
        //   );
        // }

        /* ── SCROLL EVENTS ────────────────────────────────────────── */
        window.addEventListener("scroll", () => {
            document
                .getElementById("mainNav")
                .classList.toggle("scrolled", scrollY > 60);
            document
                .getElementById("backTop")
                .classList.toggle("show", scrollY > 400);
        });
        document.getElementById("backTop").onclick = () =>
            scrollTo({
                top: 0,
                behavior: "smooth"
            });

        /* ── AUTH MODAL ───────────────────────────────────────────── */
        const authModal = new bootstrap.Modal(
            document.getElementById("authModal"),
        );

        function openAuth(tab) {
            switchTab(tab);
            authModal.show();
        }

        function switchTab(tab) {
            ["Login", "Register"].forEach((t) => {
                const active = t.toLowerCase() === tab;
                document.getElementById("tab" + t).classList.toggle("active", active);
                document
                    .getElementById("panel" + t)
                    .classList.toggle("active", active);
            });
            document.getElementById("authModalTitle").textContent =
                tab === "login" ? "Espace Client" : "Créer un compte";
            document.getElementById("authModalSub").textContent =
                tab === "login" ?
                "Accédez à vos services personnalisés" :
                "Rejoignez l'écosystème Fontaine Group";
        }

        /* ── AOS ──────────────────────────────────────────────────── */
        AOS.init({
            duration: 750,
            once: true,
            easing: "ease-out-quad",
            offset: 60,
        });
    </script>
</body>

</html>
