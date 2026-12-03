<!DOCTYPE html>
<html lang="{{ old('language', str_starts_with(app()->getLocale(), 'si') ? 'si' : 'en') === 'si' ? 'si' : 'en' }}">
<head>
    <meta charset="UTF-8">
    <meta name="robots" content="noindex, nofollow">
    <meta name="referrer" content="no-referrer">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CCS Solutions — Hybrid Battery Service | Workshop Admin Login</title>
    <style>
        /* ==========================================================================
           1. CSS Custom Properties (CCS Solutions Brand Palette)
           ========================================================================== */
        :root {
            --bg-base: #090b0e;
            --bg-surface: #0e1217;
            --card-bg: rgba(16, 20, 27, 0.92);
            --card-brand-bg: linear-gradient(155deg, rgba(22, 26, 34, 0.98) 0%, rgba(10, 12, 16, 0.99) 100%);
            --card-border: rgba(255, 196, 0, 0.24);
            --card-highlight: rgba(255, 224, 102, 0.14);

            --ccs-gold: #FFC400;
            --ccs-gold-mid: #F5B800;
            --ccs-gold-glow: rgba(255, 196, 0, 0.24);
            --ccs-dark-text: #090b0e;
            --hybrid-emerald: #10B981;

            --input-bg: #080a0d;
            --input-border: rgba(255, 255, 255, 0.12);
            --input-border-hover: rgba(255, 196, 0, 0.42);
            --input-focus-ring: rgba(255, 196, 0, 0.18);

            --text-primary: #f8fafc;
            --text-secondary: #94a3b8;
            --text-muted: #64748b;

            --danger: #f87171;
            --danger-bg: rgba(239, 68, 68, 0.12);
            --danger-border: rgba(239, 68, 68, 0.34);

            --radius-card: 14px;
            --radius-input: 10px;
            --radius-btn: 10px;
            --transition-fast: 170ms cubic-bezier(0.4, 0, 0.2, 1);
        }

        /* ==========================================================================
           2. Base Reset & Original Dark Carbon-Fiber Background
           ========================================================================== */
        *, *::before, *::after {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        html, body {
            width: 100%;
            min-height: 100vh;
            min-height: 100dvh;
            background-color: var(--bg-base);
            color: var(--text-primary);
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Noto Sans Sinhala", "Noto Sans", Helvetica, Arial, sans-serif;
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
        }

        body {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: clamp(1rem, 3vw, 2rem);
            position: relative;
            overflow-x: hidden;
            background-image:
                radial-gradient(ellipse 80% 55% at 50% 0%, rgba(255, 196, 0, 0.08) 0%, transparent 65%),
                radial-gradient(circle at 85% 90%, rgba(16, 185, 129, 0.06) 0%, transparent 55%),
                repeating-linear-gradient(45deg, rgba(255, 255, 255, 0.015) 0px, rgba(255, 255, 255, 0.015) 2px, transparent 2px, transparent 8px),
                repeating-linear-gradient(-45deg, rgba(255, 255, 255, 0.015) 0px, rgba(255, 255, 255, 0.015) 2px, transparent 2px, transparent 8px);
        }

        /* ==========================================================================
           2B. Subtle Mechanical Motion Layer over Original Carbon Background
           ========================================================================== */
        .bg-stage {
            position: fixed;
            inset: 0;
            pointer-events: none;
            overflow: hidden;
            z-index: 0;
        }

        .ambient-orb {
            position: absolute;
            border-radius: 50%;
            filter: blur(75px);
            opacity: 0.45;
            animation: orbDrift 14s ease-in-out infinite alternate;
        }

        .ambient-orb.gold {
            width: 380px;
            height: 380px;
            top: -110px;
            left: 12%;
            background: radial-gradient(circle, rgba(255, 196, 0, 0.22), transparent 70%);
        }

        .ambient-orb.emerald {
            width: 340px;
            height: 340px;
            bottom: -100px;
            right: 10%;
            background: radial-gradient(circle, rgba(16, 185, 129, 0.18), transparent 70%);
            animation-delay: -6s;
        }

        @keyframes orbDrift {
            0% { transform: translate(0, 0) scale(1); }
            100% { transform: translate(35px, 25px) scale(1.08); }
        }

        #mech-canvas {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            display: block;
        }

        /* ==========================================================================
           3. Rectangular Landscape Split-Card Container
           ========================================================================== */
        .login-wrapper {
            position: relative;
            z-index: 1;
            width: 100%;
            max-width: 920px;
            margin: auto;
            animation: cardEntrance 0.4s cubic-bezier(0.16, 1, 0.3, 1) forwards;
        }

        @keyframes cardEntrance {
            from { opacity: 0; transform: translateY(12px) scale(0.99); }
            to { opacity: 1; transform: translateY(0) scale(1); }
        }

        .login-card {
            display: grid;
            grid-template-columns: 1fr 1.12fr;
            background: var(--card-bg);
            backdrop-filter: blur(22px);
            -webkit-backdrop-filter: blur(22px);
            border: 1px solid var(--card-border);
            border-radius: var(--radius-card);
            box-shadow:
                0 28px 65px -15px rgba(0, 0, 0, 0.85),
                0 0 0 1px rgba(255, 255, 255, 0.03) inset,
                0 1px 0 0 var(--card-highlight) inset;
            overflow: visible;
            position: relative;
            min-height: 520px;
        }

        /* Top gold accent edge */
        .login-card::before {
            content: "";
            position: absolute;
            top: 0;
            left: 14px;
            right: 14px;
            height: 2px;
            background: linear-gradient(90deg, transparent, var(--ccs-gold), transparent);
            opacity: 0.7;
            z-index: 3;
        }

        /* ==========================================================================
           4. Left Visual Panel (Automotive Photo & Dark Gold Overlay)
           ========================================================================== */
        .visual-panel {
            position: relative;
            border-right: 1px solid rgba(255, 196, 0, 0.16);
            border-radius: var(--radius-card) 0 0 var(--radius-card);
            overflow: hidden;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            padding: 1.75rem;
            background-color: #0b0e13;
        }

        .visual-panel-img {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
            object-position: center;
            filter: contrast(1.08) brightness(0.72) saturate(0.85);
            transition: transform 8s ease;
        }

        .visual-panel:hover .visual-panel-img {
            transform: scale(1.04);
        }

        .visual-panel-overlay {
            position: absolute;
            inset: 0;
            background:
                linear-gradient(180deg, rgba(9, 11, 14, 0.55) 0%, rgba(9, 11, 14, 0.35) 45%, rgba(9, 11, 14, 0.92) 100%),
                radial-gradient(circle at 25% 25%, rgba(255, 196, 0, 0.16), transparent 65%);
            pointer-events: none;
        }

        .visual-top-badge {
            position: relative;
            z-index: 2;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            align-self: flex-start;
            padding: 0.38rem 0.8rem;
            border-radius: 999px;
            background: rgba(9, 11, 14, 0.78);
            backdrop-filter: blur(8px);
            border: 1px solid rgba(255, 196, 0, 0.3);
            color: var(--ccs-gold);
            font-size: 0.72rem;
            font-weight: 700;
            letter-spacing: 0.08em;
            text-transform: uppercase;
        }

        .visual-top-badge .dot {
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: var(--hybrid-emerald);
            box-shadow: 0 0 8px var(--hybrid-emerald);
        }

        .visual-bottom-info {
            position: relative;
            z-index: 2;
        }

        .visual-caption-title {
            font-size: 1.05rem;
            font-weight: 700;
            color: var(--text-primary);
            margin-bottom: 0.3rem;
        }

        .visual-caption-sub {
            font-size: 0.8rem;
            line-height: 1.5;
            color: var(--text-secondary);
            margin-bottom: 1rem;
        }

        .brand-telemetry {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 0.65rem;
            padding-top: 0.9rem;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
        }

        .telemetry-item {
            background: rgba(9, 11, 14, 0.76);
            backdrop-filter: blur(8px);
            border: 1px solid rgba(255, 255, 255, 0.08);
            border-radius: 8px;
            padding: 0.55rem 0.7rem;
        }

        .telemetry-label {
            display: block;
            font-size: 0.65rem;
            text-transform: uppercase;
            letter-spacing: 0.06em;
            color: var(--text-muted);
            margin-bottom: 0.18rem;
        }

        .telemetry-value {
            font-size: 0.78rem;
            font-weight: 700;
            color: var(--text-primary);
        }

        .telemetry-value.gold { color: var(--ccs-gold); }
        .telemetry-value.green { color: var(--hybrid-emerald); }

        /* ==========================================================================
           5. Right Form Panel (Logo Centered Above Login Form + Top Controls)
           ========================================================================== */
        .form-panel {
            padding: 1.65rem 2.4rem 2.2rem;
            display: flex;
            flex-direction: column;
            justify-content: center;
            position: relative;
        }

        .form-top-bar {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            margin-bottom: 0.75rem;
        }

        .form-brand-header {
            display: flex;
            flex-direction: column;
            align-items: center;
            text-align: center;
            margin-bottom: 1.5rem;
        }

        .brand-logo-svg {
            width: 100%;
            max-width: 245px;
            height: auto;
            display: block;
            margin: 0 auto 0.45rem;
            filter: drop-shadow(0 6px 16px rgba(255, 196, 0, 0.18));
        }

        .brand-logo-img {
            display: none;
            width: 100%;
            max-width: 235px;
            height: auto;
            margin: 0 auto 0.45rem;
            border-radius: 8px;
        }

        .form-brand-header p {
            font-size: 0.84rem;
            font-weight: 600;
            color: var(--text-secondary);
            letter-spacing: 0.02em;
        }

        .top-actions {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            position: relative;
            flex-shrink: 0;
        }

        .lang-toggle-btn {
            display: inline-flex;
            align-items: center;
            gap: 0.4rem;
            height: 36px;
            padding: 0 0.75rem;
            border-radius: 8px;
            background: rgba(255, 255, 255, 0.04);
            border: 1px solid rgba(255, 255, 255, 0.12);
            color: var(--text-primary);
            font-size: 0.8rem;
            font-weight: 600;
            cursor: pointer;
            transition: all var(--transition-fast);
        }

        .lang-toggle-btn:hover {
            border-color: var(--ccs-gold);
            background: rgba(255, 196, 0, 0.08);
        }

        .lang-toggle-btn .active-lang {
            color: var(--ccs-gold);
            font-weight: 800;
        }

        .settings-icon-btn {
            width: 36px;
            height: 36px;
            border-radius: 8px;
            background: rgba(255, 255, 255, 0.04);
            border: 1px solid rgba(255, 255, 255, 0.12);
            color: var(--text-secondary);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all var(--transition-fast);
        }

        .settings-icon-btn:hover,
        .settings-icon-btn.active {
            color: var(--ccs-gold);
            border-color: var(--ccs-gold);
            background: rgba(255, 196, 0, 0.1);
        }

        .settings-icon-btn svg {
            transition: transform 0.35s ease;
        }

        .settings-icon-btn.active svg {
            transform: rotate(65deg);
        }

        /* ==========================================================================
           6. Settings & Live Device Optimization Popover
           ========================================================================== */
        .settings-popover {
            position: absolute;
            top: calc(100% + 10px);
            right: 0;
            width: 315px;
            background: #0d1117;
            border: 1px solid rgba(255, 196, 0, 0.32);
            border-radius: 12px;
            padding: 1rem;
            box-shadow: 0 22px 45px rgba(0, 0, 0, 0.88);
            z-index: 40;
            opacity: 0;
            visibility: hidden;
            transform: translateY(-6px) scale(0.98);
            transition: all 180ms cubic-bezier(0.16, 1, 0.3, 1);
        }

        .settings-popover.open {
            opacity: 1;
            visibility: visible;
            transform: translateY(0) scale(1);
        }

        .opt-banner {
            display: flex;
            align-items: center;
            gap: 0.6rem;
            padding: 0.6rem 0.75rem;
            border-radius: 8px;
            background: linear-gradient(90deg, rgba(255, 196, 0, 0.14), rgba(16, 185, 129, 0.1));
            border: 1px solid rgba(255, 196, 0, 0.28);
            margin-bottom: 0.85rem;
            position: relative;
            overflow: hidden;
        }

        .opt-spinner {
            width: 15px;
            height: 15px;
            border: 2px solid rgba(255, 196, 0, 0.25);
            border-top-color: var(--ccs-gold);
            border-radius: 50%;
            animation: spin 0.85s linear infinite;
            flex-shrink: 0;
        }

        @keyframes spin {
            to { transform: rotate(360deg); }
        }

        .opt-text-wrap {
            display: flex;
            flex-direction: column;
            min-width: 0;
        }

        .opt-status-title {
            font-size: 0.78rem;
            font-weight: 800;
            color: var(--ccs-gold);
            letter-spacing: 0.02em;
        }

        .opt-status-sub {
            font-size: 0.7rem;
            color: var(--text-secondary);
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .diag-grid {
            display: flex;
            flex-direction: column;
            gap: 0.45rem;
            margin-bottom: 0.85rem;
        }

        .diag-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 0.5rem;
            padding: 0.45rem 0.65rem;
            background: rgba(255, 255, 255, 0.03);
            border: 1px solid rgba(255, 255, 255, 0.06);
            border-radius: 7px;
            font-size: 0.75rem;
        }

        .diag-key {
            color: var(--text-muted);
            font-weight: 600;
        }

        .diag-val {
            color: var(--text-primary);
            font-weight: 700;
            text-align: right;
            max-width: 175px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .diag-val.gold {
            color: var(--ccs-gold);
        }

        .popover-section-label {
            font-size: 0.68rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.07em;
            color: var(--text-muted);
            margin-bottom: 0.45rem;
        }

        .popover-lang-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 0.45rem;
            margin-bottom: 0.75rem;
        }

        .pop-lang-option {
            padding: 0.48rem 0.6rem;
            border-radius: 7px;
            background: rgba(255, 255, 255, 0.03);
            border: 1px solid rgba(255, 255, 255, 0.1);
            color: var(--text-secondary);
            font-size: 0.76rem;
            font-weight: 600;
            cursor: pointer;
            transition: all var(--transition-fast);
        }

        .pop-lang-option.selected {
            border-color: var(--ccs-gold);
            background: rgba(255, 196, 0, 0.12);
            color: var(--ccs-gold);
        }

        .win-setup-btn {
            width: 100%;
            padding: 0.55rem 0.75rem;
            border-radius: 8px;
            background: rgba(255, 255, 255, 0.04);
            border: 1px solid rgba(255, 255, 255, 0.12);
            color: var(--text-primary);
            font-size: 0.76rem;
            font-weight: 600;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.45rem;
            cursor: pointer;
            transition: all var(--transition-fast);
        }

        .win-setup-btn:hover {
            border-color: var(--ccs-gold);
            color: var(--ccs-gold);
        }

        /* ==========================================================================
           7. Form Inputs, Validation Alert & Primary Gold Submit Button
           ========================================================================== */
        .error-banner {
            display: none;
            align-items: center;
            gap: 0.55rem;
            padding: 0.7rem 0.85rem;
            margin-bottom: 1rem;
            border-radius: 9px;
            background: var(--danger-bg);
            border: 1px solid var(--danger-border);
            color: var(--danger);
            font-size: 0.82rem;
            font-weight: 500;
        }

        .error-banner.visible {
            display: flex;
        }

        .form-group {
            margin-bottom: 1.15rem;
        }

        .form-label {
            display: flex;
            align-items: center;
            justify-content: space-between;
            font-size: 0.84rem;
            font-weight: 600;
            color: var(--text-primary);
            margin-bottom: 0.45rem;
        }

        .input-wrapper {
            position: relative;
            display: flex;
            align-items: center;
        }

        .input-icon {
            position: absolute;
            left: 0.9rem;
            color: var(--text-muted);
            pointer-events: none;
            transition: color var(--transition-fast);
        }

        .form-input {
            width: 100%;
            height: 48px;
            padding: 0 2.75rem 0 2.65rem;
            background: var(--input-bg);
            border: 1.5px solid var(--input-border);
            border-radius: var(--radius-input);
            color: var(--text-primary);
            font-size: 0.94rem;
            outline: none;
            transition: border-color var(--transition-fast), box-shadow var(--transition-fast);
        }

        .form-input::placeholder {
            color: var(--text-muted);
        }

        .form-input:hover {
            border-color: var(--input-border-hover);
        }

        .form-input:focus {
            border-color: var(--ccs-gold);
            box-shadow: 0 0 0 3.5px var(--input-focus-ring);
        }

        .form-input:focus + .input-icon,
        .input-wrapper:focus-within .input-icon {
            color: var(--ccs-gold);
        }

        .password-toggle {
            position: absolute;
            right: 0.65rem;
            width: 34px;
            height: 34px;
            border: none;
            background: transparent;
            color: var(--text-muted);
            border-radius: 7px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: color var(--transition-fast), background var(--transition-fast);
        }

        .password-toggle:hover {
            color: var(--text-primary);
            background: rgba(255, 255, 255, 0.06);
        }

        .form-meta-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 1.35rem;
            font-size: 0.8rem;
            color: var(--text-secondary);
        }

        .remember-label {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            cursor: pointer;
            user-select: none;
        }

        .remember-label input[type="checkbox"] {
            width: 16px;
            height: 16px;
            accent-color: var(--ccs-gold);
            cursor: pointer;
        }

        .submit-btn {
            width: 100%;
            height: 50px;
            border: none;
            border-radius: var(--radius-btn);
            background: linear-gradient(135deg, #FFD026 0%, #F5B800 100%);
            color: var(--ccs-dark-text);
            font-size: 0.96rem;
            font-weight: 800;
            letter-spacing: 0.01em;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.55rem;
            cursor: pointer;
            box-shadow: 0 10px 25px -6px rgba(255, 196, 0, 0.42);
            transition: transform var(--transition-fast), box-shadow var(--transition-fast), filter var(--transition-fast);
        }

        .submit-btn:hover {
            filter: brightness(1.05);
            transform: translateY(-1px);
            box-shadow: 0 14px 30px -6px rgba(255, 196, 0, 0.55);
        }

        .submit-btn:active {
            transform: translateY(0);
        }

        /* Toast notification */
        .toast {
            position: fixed;
            bottom: 1.5rem;
            left: 50%;
            transform: translateX(-50%) translateY(20px);
            background: #121720;
            border: 1px solid rgba(255, 196, 0, 0.38);
            color: var(--text-primary);
            padding: 0.7rem 1.15rem;
            border-radius: 10px;
            font-size: 0.84rem;
            font-weight: 600;
            box-shadow: 0 16px 36px rgba(0, 0, 0, 0.8);
            opacity: 0;
            pointer-events: none;
            transition: all 220ms ease;
            z-index: 100;
        }

        .toast.show {
            opacity: 1;
            transform: translateX(-50%) translateY(0);
        }

        /* ==========================================================================
           8. Responsive Adaptation (Tablets & Mobile)
           ========================================================================== */
        @media (max-width: 780px) {
            .login-card {
                grid-template-columns: 1fr;
                max-width: 460px;
                margin: 0 auto;
                min-height: auto;
            }

            .visual-panel {
                border-right: none;
                border-bottom: 1px solid rgba(255, 196, 0, 0.16);
                border-radius: var(--radius-card) var(--radius-card) 0 0;
                min-height: 190px;
                padding: 1.35rem 1.5rem;
            }

            .visual-caption-sub {
                display: none;
            }

            .form-panel {
                padding: 1.35rem 1.5rem 1.85rem;
            }

            .settings-popover {
                width: 285px;
                right: -0.25rem;
            }
        }
        @media (prefers-reduced-motion: reduce) { .ambient-orb,.login-wrapper { animation: none; } .visual-panel-img { transition:none; } }
        @media (max-width: 370px) { .settings-popover { width:min(285px,calc(100vw - 48px)); } .form-panel{padding:1.2rem;} }
    </style>
    @include('ccs.partials.r89-pwa-head')
<!-- CCS_R101_ICON BEGIN -->
<link rel="icon" href="/favicon.ico" type="image/x-icon" sizes="any">
<link rel="icon" href="/ccs-favicon.png" type="image/png" sizes="192x192">
<link rel="apple-touch-icon" href="/apple-touch-icon.png" sizes="180x180">
<!-- CCS_R101_ICON END -->
</head>
<body>
    <!-- Animated Mechanical Gears & Hybrid Glow Layer over Original Background -->
    <div class="bg-stage" aria-hidden="true">
        <div class="ambient-orb gold"></div>
        <div class="ambient-orb emerald"></div>
        <canvas id="mech-canvas"></canvas>
    </div>

    <main class="login-wrapper">
        <section class="login-card" aria-label="CCS Solutions Workshop Admin Login">
            <!-- Left Panel: Sleek Car Visual Photo & Hybrid Telemetry -->
            <div class="visual-panel">
                @include('ccs.partials.r89-login-slides')
                <div class="visual-panel-overlay"></div>

                <div class="visual-top-badge">
                    <span class="dot"></span>
                    <span>Workshop POS Terminal</span>
                </div>

                <div class="visual-bottom-info">
                    <div class="visual-caption-title">Hybrid Battery Service Center</div>
                    <p class="visual-caption-sub">
                        Precision hybrid battery diagnostics, cell reconditioning &amp; workshop management.
                    </p>

                    <div class="brand-telemetry">
                        <div class="telemetry-item">
                            <span class="telemetry-label">System Node</span>
                            <span class="telemetry-value green">● Online / Ready</span>
                        </div>
                        <div class="telemetry-item">
                            <span class="telemetry-label">Diagnostic Suite</span>
                            <span class="telemetry-value gold">v4.2 POS Pro</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Panel: CCS Solutions Logo Above Login Form -->
            <div class="form-panel">
                <!-- Top-Right Language Switcher + Settings Gear Icon -->
                <div class="form-top-bar">
                    <div class="top-actions">
                        <button type="button" id="lang-toggle-btn" class="lang-toggle-btn" aria-label="Switch Language">
                            <span id="lang-si-badge" class="active-lang">සිං</span>
                            <span style="opacity: 0.4;">/</span>
                            <span id="lang-en-badge">EN</span>
                        </button>

                        <button type="button" id="settings-toggle-btn" class="settings-icon-btn" aria-label="Terminal Settings & Device Diagnostics" aria-expanded="false">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="12" cy="12" r="3"></circle>
                                <path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1 0 2.83 2 2 0 0 1-2.83 0l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-2 2 2 2 0 0 1-2-2v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 0 1-2.83 0 2 2 0 0 1 0-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1-2-2 2 2 0 0 1 2-2h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 0 1 0-2.83 2 2 0 0 1 2.83 0l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 2-2 2 2 0 0 1 2 2v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 0 1 2.83 0 2 2 0 0 1 0 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 2 2 2 2 0 0 1-2 2h-.09a1.65 1.65 0 0 0-1.51 1z"></path>
                            </svg>
                        </button>

                        <!-- Settings Popover with Live Browser, Device & Model Optimization -->
                        <div id="settings-popover" class="settings-popover" role="dialog" aria-label="Device Optimization & Settings">
                            <div class="opt-banner">
                                <div class="opt-spinner" id="opt-spinner"></div>
                                <div class="opt-text-wrap">
                                    <span class="opt-status-title" id="opt-status-title">Optimizing...</span>
                                    <span class="opt-status-sub" id="opt-status-sub">Calibrating POS UI for your device</span>
                                </div>
                            </div>

                            <div class="diag-grid">
                                <div class="diag-row">
                                    <span class="diag-key">Browser</span>
                                    <span class="diag-val" id="diag-browser">Detecting...</span>
                                </div>
                                <div class="diag-row">
                                    <span class="diag-key">Device / OS</span>
                                    <span class="diag-val" id="diag-device">Detecting...</span>
                                </div>
                                <div class="diag-row">
                                    <span class="diag-key">Device Model</span>
                                    <span class="diag-val" id="diag-model">Detecting...</span>
                                </div>
                                <div class="diag-row">
                                    <span class="diag-key">Graphics / GPU</span>
                                    <span class="diag-val gold" id="diag-gpu">Detecting...</span>
                                </div>
                            </div>

                            <div class="popover-section-label">Language / භාෂාව</div>
                            <div class="popover-lang-row">
                                <button type="button" id="pop-lang-si" class="pop-lang-option selected">සිංහල</button>
                                <button type="button" id="pop-lang-en" class="pop-lang-option">English</button>
                            </div>

                            <button type="button" id="win-setup-btn" class="win-setup-btn">
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2">
                                    <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path>
                                    <polyline points="7 10 12 15 17 10"></polyline>
                                    <line x1="12" y1="15" x2="12" y2="3"></line>
                                </svg>
                                <span>Windows POS App Setup</span>
                            </button>
                            <button type="button" class="win-setup-btn" data-r89-install hidden>Install CCS App / Add to Home Screen</button>
                            <span data-r89-installed hidden style="font-size:11px;color:#86efac">CCS App is installed</span>
                            <span data-r89-install-status style="font-size:11px;color:#94a3b8" role="status"></span>
                        </div>
                    </div>
                </div>

                <!-- Centered CCS Solutions Logo Above the Login Fields -->
                <header class="form-brand-header">
                    <svg id="ccs-vector-logo" class="brand-logo-svg" viewBox="0 0 420 148" fill="none" xmlns="http://www.w3.org/2000/svg" role="img" aria-label="CCS Solutions Hybrid Battery Service">
                        <defs>
                            <linearGradient id="ccsGoldGrad" x1="0" y1="0" x2="420" y2="120" gradientUnits="userSpaceOnUse">
                                <stop offset="0%" stop-color="#FFE066"/>
                                <stop offset="50%" stop-color="#FFC400"/>
                                <stop offset="100%" stop-color="#E6A800"/>
                            </linearGradient>
                        </defs>
                        <!-- Sleek Coupe / Hybrid Car Roofline Silhouette -->
                        <path d="M16 74C22 61 48 56 84 51C124 45 162 21 224 21C286 21 344 37 398 46L391 55L395 72C381 66 374 56 373 50C325 41 274 29 224 29C168 29 132 51 88 57C64 60 52 63 45 69L59 69C53 75 38 77 25 75L17 82C14 79 15 76 16 74Z" fill="url(#ccsGoldGrad)"/>
                        <!-- Window Greenhouse Accent -->
                        <path d="M126 53C152 38 184 32 222 32L218 52C186 55 156 56 126 53Z" stroke="url(#ccsGoldGrad)" stroke-width="3.2" stroke-linejoin="round"/>
                        <path d="M231 32C266 33 298 40 326 48L321 54C290 55 258 55 227 53L231 32Z" stroke="url(#ccsGoldGrad)" stroke-width="3.2" stroke-linejoin="round"/>
                        <!-- Bold Italic Brand Title -->
                        <text x="208" y="108" text-anchor="middle" fill="url(#ccsGoldGrad)" font-family="Arial Black, Impact, sans-serif" font-style="italic" font-weight="900" font-size="33" letter-spacing="1.5">CCS SOLUTIONS</text>
                        <!-- Subtitle -->
                        <text x="208" y="132" text-anchor="middle" fill="#FDE68A" font-family="Segoe UI, Arial, sans-serif" font-weight="600" font-size="13.5" letter-spacing="5.8">HYBRID BATTERY SERVICE</text>
                    </svg>

                    <img
                        src="{{ asset('ccs-ui/ccs-logo-premium.png') }}"
                        alt="CCS Solutions Hybrid Battery Service"
                        class="brand-logo-img"
                        onload="this.style.display='block'; document.getElementById('ccs-vector-logo').style.display='none';"
                        onerror="this.style.display='none';"
                    >
                    <p id="subtitle-text">Workshop admin login</p>
                </header>

                <!-- Inline Validation Error Banner -->
                <div id="error-banner" class="error-banner{{ $errors->any() ? ' visible' : '' }}" role="alert">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2">
                        <circle cx="12" cy="12" r="10"></circle>
                        <line x1="12" y1="8" x2="12" y2="12"></line>
                        <line x1="12" y1="16" x2="12.01" y2="16"></line>
                    </svg>
                    <span id="error-text">{{ $errors->first() ?: 'කරුණාකර Email සහ මුරපදය ඇතුළත් කරන්න.' }}</span>
                </div>

                <!-- Login Form (Laravel Blade Ready) -->
                <form id="login-form" method="POST" action="{{ route('ccs.login.submit') }}" novalidate>
                    @csrf
                    <input type="hidden" name="language" id="login-language" value="{{ old('language',str_starts_with(app()->getLocale(),'si') ? 'si' : 'en') }}">

                    <div class="form-group">
                        <label for="email" class="form-label" id="email-label">Email</label>
                        <div class="input-wrapper">
                            <input
                                type="email"
                                id="email"
                                name="email"
                                value="{{ old('email') }}"
                                class="form-input"
                                placeholder="admin@ccssolutions.lk"
                                autocomplete="username"
                                required
                            >
                            <svg class="input-icon" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <rect x="2" y="4" width="20" height="16" rx="3"></rect>
                                <path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"></path>
                            </svg>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="password" class="form-label" id="password-label">මුරපදය</label>
                        <div class="input-wrapper">
                            <input
                                type="password"
                                id="password"
                                name="password"
                                class="form-input"
                                placeholder="••••••••••••"
                                autocomplete="current-password"
                                required
                            >
                            <svg class="input-icon" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect>
                                <path d="M7 11V7a5 5 0 0 1 10 0v4"></path>
                            </svg>
                            <button type="button" id="toggle-password" class="password-toggle" aria-label="Show password">
                                <svg id="eye-icon" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                                    <circle cx="12" cy="12" r="3"></circle>
                                </svg>
                            </button>
                        </div>
                    </div>

                    <div class="form-meta-row">
                        <label class="remember-label">
                            <input type="checkbox" id="remember-email" name="remember_email" value="1">
                            <span id="remember-text">Email මතක තබා ගන්න</span>
                        </label>
                        <span style="color: var(--text-muted); font-size: 0.76rem;">SSL Secured</span>
                    </div>

                    <button type="submit" id="submit-btn" class="submit-btn">
                        <span id="submit-text">Login වන්න</span>
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <line x1="5" y1="12" x2="19" y2="12"></line>
                            <polyline points="12 5 19 12 12 19"></polyline>
                        </svg>
                    </button>
                </form>
            </div>
        </section>
    </main>

    <div id="toast" class="toast" role="status" aria-live="polite"></div>

    <script>
        (function () {
            /* ======================================================================
               1. DOM Element References
               ====================================================================== */
            const form = document.getElementById('login-form');
            const emailInput = document.getElementById('email');
            const passwordInput = document.getElementById('password');
            const togglePasswordBtn = document.getElementById('toggle-password');
            const eyeIcon = document.getElementById('eye-icon');

            const errorBanner = document.getElementById('error-banner');
            const errorText = document.getElementById('error-text');

            const langToggleBtn = document.getElementById('lang-toggle-btn');
            const langSiBadge = document.getElementById('lang-si-badge');
            const langEnBadge = document.getElementById('lang-en-badge');
            const popLangSi = document.getElementById('pop-lang-si');
            const popLangEn = document.getElementById('pop-lang-en');

            const settingsToggleBtn = document.getElementById('settings-toggle-btn');
            const settingsPopover = document.getElementById('settings-popover');
            const winSetupBtn = document.getElementById('win-setup-btn');
            const toastEl = document.getElementById('toast');

            const optSpinner = document.getElementById('opt-spinner');
            const optStatusTitle = document.getElementById('opt-status-title');
            const optStatusSub = document.getElementById('opt-status-sub');
            const diagBrowser = document.getElementById('diag-browser');
            const diagDevice = document.getElementById('diag-device');
            const diagModel = document.getElementById('diag-model');

            let currentLang = document.documentElement.lang === 'si' ? 'si' : 'en';
            const rememberEmail = document.getElementById('remember-email');
            const rememberedKey = 'ccs.lk.staff.email';
            try { const saved = localStorage.getItem(rememberedKey); if (saved) { if (!emailInput.value) emailInput.value = saved; rememberEmail.checked = true; } } catch (e) {}
            let toastTimer = null;
            let optTimer = null;

            /* ======================================================================
               2. Bilingual Translations (Sinhala / English)
               ====================================================================== */
            const translations = {
                si: {
                    subtitle: 'Workshop admin login',
                    emailLabel: 'Email',
                    passwordLabel: 'මුරපදය',
                    remember: 'Email මතක තබා ගන්න',
                    submit: 'Login වන්න',
                    emptyError: 'කරුණාකර Email සහ මුරපදය ඇතුළත් කරන්න.',
                    invalidEmail: 'කරුණාකර නිවැරදි Email ලිපිනයක් ඇතුළත් කරන්න.',
                    optimizing: 'Optimizing...',
                    optimizedFor: 'Optimizing •'
                },
                en: {
                    subtitle: 'Workshop admin login',
                    emailLabel: 'Email',
                    passwordLabel: 'Password',
                    remember: 'Remember my email',
                    submit: 'Sign In',
                    emptyError: 'Please enter both your Email and Password.',
                    invalidEmail: 'Please enter a valid Email address.',
                    optimizing: 'Optimizing...',
                    optimizedFor: 'Optimizing •'
                }
            };

            function showToast(message) {
                toastEl.textContent = message;
                toastEl.classList.add('show');
                clearTimeout(toastTimer);
                toastTimer = setTimeout(() => {
                    toastEl.classList.remove('show');
                }, 3200);
            }

            function applyLanguage(lang) {
                currentLang = lang;
                document.documentElement.lang = lang;
                document.getElementById('login-language').value = lang;
                const t = translations[lang];
                document.getElementById('subtitle-text').textContent = t.subtitle;
                document.getElementById('email-label').textContent = t.emailLabel;
                document.getElementById('password-label').textContent = t.passwordLabel;
                document.getElementById('remember-text').textContent = t.remember;
                document.getElementById('submit-text').textContent = t.submit;

                langSiBadge.classList.toggle('active-lang', lang === 'si');
                langEnBadge.classList.toggle('active-lang', lang === 'en');
                popLangSi.classList.toggle('selected', lang === 'si');
                popLangEn.classList.toggle('selected', lang === 'en');
            }

            applyLanguage(currentLang);
            langToggleBtn.addEventListener('click', () => {
                applyLanguage(currentLang === 'si' ? 'en' : 'si');
            });

            popLangSi.addEventListener('click', () => applyLanguage('si'));
            popLangEn.addEventListener('click', () => applyLanguage('en'));

            /* ======================================================================
               3. Password Show / Hide Toggle
               ====================================================================== */
            togglePasswordBtn.addEventListener('click', () => {
                const isHidden = passwordInput.type === 'password';
                passwordInput.type = isHidden ? 'text' : 'password';
                eyeIcon.innerHTML = isHidden
                    ? '<path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"></path><line x1="1" y1="1" x2="23" y2="23"></line>'
                    : '<path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path><circle cx="12" cy="12" r="3"></circle>';
            });

            /* ======================================================================
               4. Browser, Device & Device Model Detection + Live Optimization
               ====================================================================== */
            function getBrowserInfo(ua) {
                let name = 'Web Browser';
                let version = '';
                let match;

                if ((match = ua.match(/Edg\/([\d.]+)/))) {
                    name = 'Microsoft Edge';
                    version = match[1].split('.')[0];
                } else if ((match = ua.match(/OPR\/([\d.]+)/))) {
                    name = 'Opera';
                    version = match[1].split('.')[0];
                } else if ((match = ua.match(/Chrome\/([\d.]+)/)) && !ua.includes('Edg')) {
                    name = 'Google Chrome';
                    version = match[1].split('.')[0];
                } else if ((match = ua.match(/Firefox\/([\d.]+)/))) {
                    name = 'Mozilla Firefox';
                    version = match[1].split('.')[0];
                } else if ((match = ua.match(/Version\/([\d.]+).*Safari/))) {
                    name = 'Apple Safari';
                    version = match[1].split('.')[0];
                }
                return version ? `${name} ${version}` : name;
            }

            function getHardwareRenderer() {
                try {
                    const canvas = document.createElement('canvas');
                    const gl = canvas.getContext('webgl') || canvas.getContext('experimental-webgl');
                    if (!gl) return '';
                    const debugInfo = gl.getExtension('WEBGL_debug_renderer_info');
                    if (!debugInfo) return '';
                    const renderer = gl.getParameter(debugInfo.UNMASKED_RENDERER_WEBGL) || '';
                    const cleaned = renderer
                        .replace(/ANGLE \(|, Direct3D.*|\)|OpenGL Engine|Apple GPU/gi, '')
                        .trim();
                    return cleaned;
                } catch (e) {
                    return '';
                }
            }

            async function detectDeviceDiagnostics() {
                const ua = navigator.userAgent || '';
                const browserStr = getBrowserInfo(ua);
                let deviceType = 'Desktop PC';
                let osStr = 'Unknown OS';
                let modelStr = '';

                if (/Android/i.test(ua)) {
                    const ver = (ua.match(/Android\s([\d.]+)/) || [])[1] || '';
                    osStr = `Android ${ver}`.trim();
                    deviceType = /Mobile/i.test(ua) ? 'Mobile Terminal' : 'POS Tablet';
                    const modelMatch = ua.match(/Android\s[\d.]+;\s([^;)]+)/i);
                    if (modelMatch && modelMatch[1] && modelMatch[1].trim() !== 'K') {
                        modelStr = modelMatch[1].replace(/Build\/.*/i, '').trim();
                    }
                } else if (/iPad|Macintosh/i.test(ua) && navigator.maxTouchPoints > 1) {
                    osStr = 'iPadOS';
                    deviceType = 'POS Tablet';
                    modelStr = 'iPad (exact model not shared)';
                } else if (/iPhone/i.test(ua)) {
                    osStr = 'iOS';
                    deviceType = 'Mobile Terminal';
                    modelStr = 'iPhone (exact model not shared)';
                } else if (/Windows NT 10\.0/i.test(ua)) {
                    osStr = 'Windows 10/11';
                    deviceType = 'Workstation PC';
                } else if (/Mac OS X/i.test(ua)) {
                    osStr = 'macOS';
                    deviceType = 'Mac Workstation';
                    modelStr = 'Mac (exact model not shared)';
                } else if (/Linux/i.test(ua)) {
                    osStr = 'Linux';
                    deviceType = 'Linux Terminal';
                }

                // High-entropy User-Agent Client Hints for exact Windows version & device model
                if (navigator.userAgentData && navigator.userAgentData.getHighEntropyValues) {
                    try {
                        const hints = await navigator.userAgentData.getHighEntropyValues([
                            'model',
                            'platform',
                            'platformVersion'
                        ]);
                        if (hints.model && hints.model.trim()) {
                            modelStr = hints.model.trim();
                        }
                        if (hints.platform === 'Windows' && hints.platformVersion) {
                            const major = parseInt(hints.platformVersion.split('.')[0], 10);
                            osStr = major >= 13 ? 'Windows 11' : 'Windows 10';
                        }
                    } catch (err) {
                        // Fallback silently to standard UA values
                    }
                }

                const gpu = getHardwareRenderer() || 'Not shared by browser';
                if (!modelStr) modelStr = 'Not shared by browser';

                return {
                    browser: browserStr,
                    device: `${deviceType} (${osStr})`,
                    model: modelStr,
                    gpu: gpu
                };
            }

            async function runLiveOptimizationSequence() {
                const t = translations[currentLang];
                optSpinner.style.display = 'block';
                optStatusTitle.textContent = t.optimizing;
                optStatusSub.textContent = 'Scanning browser, display & hardware...';

                const info = await detectDeviceDiagnostics();
                diagBrowser.textContent = info.browser;
                diagDevice.textContent = info.device;
                diagModel.textContent = info.model;
                diagModel.title = info.model;
                const gpuField = document.getElementById('diag-gpu');
                if (gpuField) { gpuField.textContent = info.gpu; gpuField.title = info.gpu; }

                clearTimeout(optTimer);
                optTimer = setTimeout(() => {
                    optSpinner.style.display = 'none';
                    optStatusTitle.textContent = `${info.device} · ${info.gpu}`;
                    optStatusSub.textContent = `${info.browser} • Ready for POS`;
                }, 650);
            }

            /* ======================================================================
               5. Settings Popover Toggle & Outside Click Close
               ====================================================================== */
            settingsToggleBtn.addEventListener('click', (e) => {
                e.stopPropagation();
                const isOpen = settingsPopover.classList.toggle('open');
                settingsToggleBtn.classList.toggle('active', isOpen);
                settingsToggleBtn.setAttribute('aria-expanded', String(isOpen));
                if (isOpen) {
                    runLiveOptimizationSequence();
                }
            });

            document.addEventListener('click', (e) => {
                if (!settingsPopover.contains(e.target) && !settingsToggleBtn.contains(e.target)) {
                    settingsPopover.classList.remove('open');
                    settingsToggleBtn.classList.remove('active');
                    settingsToggleBtn.setAttribute('aria-expanded', 'false');
                }
            });

            winSetupBtn.addEventListener('click', () => {
                settingsPopover.classList.remove('open');
                settingsToggleBtn.classList.remove('active');
                window.location.assign({{ \Illuminate\Support\Js::from(route('ccs.setup')) }});
            });

            /* ======================================================================
               6. Form Validation & Submit Handling
               ====================================================================== */
            form.addEventListener('submit', (e) => {
                const t = translations[currentLang];
                const emailVal = emailInput.value.trim();
                const passVal = passwordInput.value.trim();

                errorBanner.classList.remove('visible');

                if (!emailVal || !passVal) {
                    e.preventDefault();
                    errorText.textContent = t.emptyError;
                    errorBanner.classList.add('visible');
                    (!emailVal ? emailInput : passwordInput).focus();
                    return;
                }

                if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(emailVal)) {
                    e.preventDefault();
                    errorText.textContent = t.invalidEmail;
                    errorBanner.classList.add('visible');
                    emailInput.focus();
                    return;
                }

                // If no Laravel CSRF token is injected yet (standalone preview mode)
                const csrfInput = form.querySelector('input[name="_token"]');
                if (csrfInput && !csrfInput.value) {
                    e.preventDefault();
                    errorText.textContent = 'Session token missing. Reload the login page.';
                    errorBanner.classList.add('visible');
                    return;
                }
                try { if (rememberEmail.checked) localStorage.setItem(rememberedKey,emailVal); else localStorage.removeItem(rememberedKey); } catch (e) {}
            });

            [emailInput, passwordInput].forEach((input) => {
                input.addEventListener('input', () => {
                    errorBanner.classList.remove('visible');
                });
            });

            /* ======================================================================
               7. Subtle Mechanical Gears & Hybrid Pulse Animation (Canvas)
               ====================================================================== */
            (function initMechanicalBackground() {
                const canvas = document.getElementById('mech-canvas');
                if (!canvas) return;
                const ctx = canvas.getContext('2d');
                if (!ctx || window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
                let width = 0;
                let height = 0;
                let dpr = 1;
                let gears = [];
                let pulses = [];

                function resizeCanvas() {
                    dpr = Math.min(window.devicePixelRatio || 1, 2);
                    width = window.innerWidth;
                    height = window.innerHeight;
                    canvas.width = width * dpr;
                    canvas.height = height * dpr;
                    ctx.setTransform(dpr, 0, 0, dpr, 0, 0);
                    buildScene();
                }

                function buildScene() {
                    gears = [
                        { x: width * 0.08, y: height * 0.16, r: 78, teeth: 18, speed: 0.0022, angle: 0, stroke: 'rgba(255, 196, 0, 0.15)' },
                        { x: width * 0.08 + 108, y: height * 0.16 + 52, r: 44, teeth: 12, speed: -0.0036, angle: 0.3, stroke: 'rgba(255, 196, 0, 0.11)' },
                        { x: width * 0.92, y: height * 0.84, r: 86, teeth: 20, speed: -0.0020, angle: 0.2, stroke: 'rgba(255, 196, 0, 0.15)' },
                        { x: width * 0.92 - 116, y: height * 0.84 - 56, r: 48, teeth: 12, speed: 0.0036, angle: 0.1, stroke: 'rgba(16, 185, 129, 0.14)' }
                    ];

                    pulses = [
                        { y: height * 0.24, x: -120, speed: 1.4, len: 140, color: 'rgba(255, 196, 0, 0.22)' },
                        { y: height * 0.78, x: width + 120, speed: -1.2, len: 160, color: 'rgba(16, 185, 129, 0.20)' }
                    ];
                }

                function drawGear(g) {
                    ctx.save();
                    ctx.translate(g.x, g.y);
                    ctx.rotate(g.angle);

                    const outerR = g.r;
                    const innerR = g.r * 0.84;
                    const hubR = g.r * 0.34;
                    const step = (Math.PI * 2) / g.teeth;

                    ctx.beginPath();
                    for (let i = 0; i < g.teeth; i++) {
                        const a = i * step;
                        ctx.lineTo(Math.cos(a) * innerR, Math.sin(a) * innerR);
                        ctx.lineTo(Math.cos(a + step * 0.2) * outerR, Math.sin(a + step * 0.2) * outerR);
                        ctx.lineTo(Math.cos(a + step * 0.5) * outerR, Math.sin(a + step * 0.5) * outerR);
                        ctx.lineTo(Math.cos(a + step * 0.7) * innerR, Math.sin(a + step * 0.7) * innerR);
                    }
                    ctx.closePath();
                    ctx.lineWidth = 1.2;
                    ctx.strokeStyle = g.stroke;
                    ctx.stroke();

                    ctx.beginPath();
                    ctx.arc(0, 0, innerR * 0.74, 0, Math.PI * 2);
                    ctx.stroke();

                    for (let s = 0; s < 4; s++) {
                        const sa = (s * Math.PI) / 2;
                        ctx.beginPath();
                        ctx.moveTo(Math.cos(sa) * hubR, Math.sin(sa) * hubR);
                        ctx.lineTo(Math.cos(sa) * (innerR * 0.74), Math.sin(sa) * (innerR * 0.74));
                        ctx.lineWidth = 2;
                        ctx.stroke();
                    }

                    ctx.beginPath();
                    ctx.arc(0, 0, hubR, 0, Math.PI * 2);
                    ctx.lineWidth = 1.2;
                    ctx.stroke();

                    ctx.restore();
                }

                function animate() {
                    ctx.clearRect(0, 0, width, height);

                    pulses.forEach(p => {
                        p.x += p.speed;
                        if (p.speed > 0 && p.x - p.len > width) p.x = -p.len;
                        if (p.speed < 0 && p.x + p.len < 0) p.x = width + p.len;

                        const grad = ctx.createLinearGradient(p.x - p.len, p.y, p.x + p.len, p.y);
                        grad.addColorStop(0, 'transparent');
                        grad.addColorStop(0.5, p.color);
                        grad.addColorStop(1, 'transparent');

                        ctx.strokeStyle = grad;
                        ctx.lineWidth = 1;
                        ctx.beginPath();
                        ctx.moveTo(0, p.y);
                        ctx.lineTo(width, p.y);
                        ctx.stroke();
                    });

                    for (let i = 0; i < gears.length; i++) {
                        gears[i].angle += gears[i].speed;
                        drawGear(gears[i]);
                    }

                    requestAnimationFrame(animate);
                }

                window.addEventListener('resize', resizeCanvas);
                resizeCanvas();
                animate();
            })();
        })();
    </script>
</body>
</html>