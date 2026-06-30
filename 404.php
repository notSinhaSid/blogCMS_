<?php
http_response_code(404);
require_once __DIR__ . '/functions/init.php';
$pageTitle = '404 — Page Not Found';
?>
<!DOCTYPE html>
<html lang="en" data-bs-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>404 — Page Not Found · BlogCMS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800;900&family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link href="<?= asset('css/site.css') ?>" rel="stylesheet">
    <style>
        :root {
            --font-display: 'Plus Jakarta Sans', system-ui, sans-serif;
            --font-body: Inter, system-ui, sans-serif;
            --bg: #0b1020;
            --surface: #151c33;
            --card: #202947;
            --line: rgba(255,255,255,.08);
            --accent: #7c5cff;
            --accent-dim: rgba(124,92,255,.12);
            --accent-glow: rgba(124,92,255,.25);
            --text: #eef2ff;
            --muted: #9aa6c4;
        }

        body {
            background: var(--bg);
            color: var(--text);
            font-family: var(--font-body);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            -webkit-font-smoothing: antialiased;
        }

        .error-page {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 3rem 1.5rem;
        }

        .error-inner {
            text-align: center;
            max-width: 560px;
        }

        /* SVG illustration */
        .error-illustration {
            width: 220px;
            height: 220px;
            margin: 0 auto 2.5rem;
        }

        .error-code {
            font-family: var(--font-display);
            font-size: clamp(5rem, 15vw, 9rem);
            font-weight: 900;
            letter-spacing: -.05em;
            line-height: 1;
            background: linear-gradient(135deg, var(--accent), #35c7ff);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            margin-bottom: .25rem;
        }

        .error-title {
            font-family: var(--font-display);
            font-size: clamp(1.4rem, 3vw, 2rem);
            font-weight: 800;
            color: var(--text);
            letter-spacing: -.02em;
            margin-bottom: .75rem;
        }

        .error-sub {
            color: var(--muted);
            font-size: 1rem;
            line-height: 1.7;
            margin-bottom: 2.5rem;
        }

        .error-actions {
            display: flex;
            gap: .75rem;
            justify-content: center;
            flex-wrap: wrap;
        }

        .btn-home {
            display: inline-flex;
            align-items: center;
            gap: .5rem;
            padding: .75rem 1.75rem;
            background: var(--accent);
            color: #fff;
            border: none;
            border-radius: 12px;
            font-family: var(--font-body);
            font-size: .925rem;
            font-weight: 700;
            text-decoration: none;
            cursor: pointer;
            box-shadow: 0 0 24px var(--accent-glow);
            transition: opacity .15s, transform .15s;
        }

        .btn-home:hover {
            opacity: .88;
            transform: translateY(-2px);
            color: #fff;
        }

        .btn-back {
            display: inline-flex;
            align-items: center;
            gap: .5rem;
            padding: .75rem 1.75rem;
            background: transparent;
            color: var(--muted);
            border: 1px solid rgba(255,255,255,.12);
            border-radius: 12px;
            font-family: var(--font-body);
            font-size: .925rem;
            font-weight: 600;
            text-decoration: none;
            cursor: pointer;
            transition: background .15s, color .15s, border-color .15s;
        }

        .btn-back:hover {
            background: rgba(255,255,255,.05);
            color: var(--text);
            border-color: rgba(255,255,255,.2);
        }

        .error-footer {
            padding: 1.25rem;
            text-align: center;
            color: var(--muted);
            font-size: .78rem;
            border-top: 1px solid var(--line);
        }
    </style>
</head>
<body>

<div class="error-page">
    <div class="error-inner">

        <!-- SVG Illustration -->
        <div class="error-illustration">
            <svg viewBox="0 0 220 220" fill="none" xmlns="http://www.w3.org/2000/svg">
                <!-- Outer glow circle -->
                <circle cx="110" cy="110" r="100" fill="rgba(124,92,255,0.06)" stroke="rgba(124,92,255,0.15)" stroke-width="1"/>
                <circle cx="110" cy="110" r="76" fill="rgba(124,92,255,0.08)" stroke="rgba(124,92,255,0.18)" stroke-width="1"/>

                <!-- Document shape -->
                <rect x="68" y="54" width="84" height="108" rx="10" fill="#151c33" stroke="rgba(124,92,255,0.35)" stroke-width="1.5"/>

                <!-- Document fold corner -->
                <path d="M130 54 L152 76 L130 76 Z" fill="#0b1020" stroke="rgba(124,92,255,0.35)" stroke-width="1.5" stroke-linejoin="round"/>
                <path d="M130 54 L152 76 H130 V54Z" fill="rgba(124,92,255,0.12)"/>

                <!-- Lines on document -->
                <rect x="82" y="88" width="56" height="4" rx="2" fill="rgba(255,255,255,0.12)"/>
                <rect x="82" y="100" width="44" height="4" rx="2" fill="rgba(255,255,255,0.08)"/>
                <rect x="82" y="112" width="50" height="4" rx="2" fill="rgba(255,255,255,0.08)"/>
                <rect x="82" y="124" width="36" height="4" rx="2" fill="rgba(255,255,255,0.06)"/>

                <!-- Question mark -->
                <text x="110" y="82" text-anchor="middle" font-size="22" font-weight="900"
                      font-family="Plus Jakarta Sans, sans-serif" fill="rgba(124,92,255,0.9)">?</text>

                <!-- Magnifying glass -->
                <circle cx="148" cy="152" r="22" fill="#151c33" stroke="rgba(53,199,255,0.5)" stroke-width="2"/>
                <circle cx="148" cy="152" r="14" fill="rgba(53,199,255,0.07)" stroke="rgba(53,199,255,0.3)" stroke-width="1.5"/>
                <line x1="158" y1="163" x2="170" y2="175" stroke="rgba(53,199,255,0.6)" stroke-width="3" stroke-linecap="round"/>

                <!-- Small cross inside magnifier -->
                <line x1="144" y1="152" x2="152" y2="152" stroke="rgba(53,199,255,0.5)" stroke-width="1.5" stroke-linecap="round"/>
                <line x1="148" y1="148" x2="148" y2="156" stroke="rgba(53,199,255,0.5)" stroke-width="1.5" stroke-linecap="round"/>

                <!-- Floating dots -->
                <circle cx="62" cy="80" r="3" fill="rgba(124,92,255,0.4)"/>
                <circle cx="52" cy="140" r="2" fill="rgba(53,199,255,0.3)"/>
                <circle cx="168" cy="90" r="2.5" fill="rgba(124,92,255,0.35)"/>
            </svg>
        </div>

        <div class="error-code">404</div>
        <h1 class="error-title">Page Not Found</h1>
        <p class="error-sub">
            The page you're looking for doesn't exist or may have been moved.<br>
            Let's get you back on track.
        </p>

        <div class="error-actions">
            <a href="<?= base_url('frontend/index.php') ?>" class="btn-home">
                <i class="bi bi-house-fill"></i> Back to Home
            </a>
            <a href="javascript:history.back()" class="btn-back">
                <i class="bi bi-arrow-left"></i> Go Back
            </a>
        </div>

    </div>
</div>

<footer class="error-footer">
    &copy; <?= date('Y') ?> BlogCMS
</footer>

</body>
</html>
