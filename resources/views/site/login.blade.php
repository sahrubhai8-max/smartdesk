@extends('layouts.site-layout')

@section('title', __('Inloggen') . ' | Mashal Studio')

@section(
    'meta_description',
    'Log veilig in bij Mashal Studio met wachtwoord, e-mailcode, magic link, Telegram of je favoriete social login.'
)

@push('styles')
<style>

    :root {
        --glass-bg: #050609;
        --glass-card: rgba(13,16,22,.78);
        --glass-line: rgba(255,255,255,.18);
        --glass-soft: rgba(255,255,255,.08);
        --glass-text: #f7f7f8;
        --glass-muted: #9d9ca1;
        --glass-yellow: #7a6cff;
        --glass-yellow-2: #42a5ff;
        --glass-orange: #42a5ff;
        --glass-green: #18ed7e;
        --glass-danger: #ff8b8b;

        /* Home palette aliases — visual only; existing login logic/classes stay intact. */
        --home-accent: #7a6cff;
        --home-accent-2: #42a5ff;
        --home-accent-3: #8df0d0;
    }

    .glass-auth-page,
    .glass-auth-page * {
        box-sizing: border-box;
    }

    .glass-auth-page {
        position: relative;
        isolation: isolate;
        min-height: calc(100dvh - 76px);
        overflow: hidden;
        display: flex;
        justify-content: center;
        color: var(--glass-text);
        background:
            radial-gradient(circle at 72% -5%, rgba(122,108,255,.15), transparent 31rem),
            radial-gradient(circle at 20% 20%, rgba(66,165,255,.065), transparent 29rem),
            linear-gradient(180deg, #050609 0%, #07090d 45%, #050609 100%);
    }

    .glass-bg,
    .glass-bg::before,
    .glass-bg::after {
        position: absolute;
        inset: 0;
        pointer-events: none;
    }

    .glass-bg {
        z-index: -5;
        overflow: hidden;
    }

    .glass-bg::before,
    .glass-bg::after {
        content: "";
    }

    .glass-bg::before {
        inset: -26%;
        background:
            linear-gradient(
                128deg,
                transparent 0 25%,
                rgba(66,165,255,.04) 29%,
                rgba(122,108,255,.42) 31%,
                rgba(199,193,255,.94) 32%,
                rgba(66,165,255,.34) 33.3%,
                transparent 36% 49%,
                rgba(122,108,255,.03) 52%,
                rgba(122,108,255,.45) 54%,
                rgba(128,199,255,.87) 55%,
                rgba(66,165,255,.31) 56.2%,
                transparent 59% 74%,
                rgba(122,108,255,.21) 77%,
                rgba(141,240,208,.72) 78%,
                transparent 81%
            );
        filter: none;
        opacity: .95;
        transform: rotate(-4deg) scale(1.12);
        animation: glassBgA 12s ease-in-out infinite alternate;
    }

    .glass-bg::after {
        inset: -15%;
        background:
            linear-gradient(
                60deg,
                transparent 0 19%,
                rgba(165,170,180,.11) 20%,
                rgba(247,247,250,.42) 21%,
                rgba(89,91,96,.12) 22%,
                transparent 24% 62%,
                rgba(122,108,255,.12) 64%,
                rgba(66,165,255,.45) 65%,
                rgba(141,240,208,.10) 66%,
                transparent 68%
            );
        filter: none;
        opacity: .56;
        transform: rotate(3deg);
        animation: glassBgB 15s ease-in-out infinite alternate;
    }

    .glass-ribbon {
        position: absolute;
        z-index: -4;
        width: 1050px;
        height: 110px;
        border-radius: 50%;
        pointer-events: none;

        opacity: .45;
        background:
            linear-gradient(
                180deg,
                transparent 0 28%,
                rgba(122,108,255,.10) 39%,
                rgba(128,199,255,.81) 49%,
                rgba(66,165,255,.35) 55%,
                transparent 72%
            );
    }

    .glass-ribbon.one {
        left: -340px;
        top: 180px;
        transform: rotate(31deg);
    }

    .glass-ribbon.two {
        right: -390px;
        top: 460px;
        transform: rotate(-28deg);
    }

    .glass-ribbon.three {
        left: -420px;
        bottom: 80px;
        transform: rotate(-25deg);
    }

    .glass-stage {
        width: min(100%, 512px);
        min-height: 910px;
        padding: 70px 22px 64px;
        display: flex;
        flex-direction: column;
        align-items: center;
    }

    .glass-poster-title {
        margin: 0 0 48px;
        text-align: center;
        color: #f8f8f8;
        font-family: Arial, Helvetica, sans-serif;
        font-size: clamp(35px, 9vw, 48px);
        font-weight: 400;
        line-height: .91;
        letter-spacing: -.055em;
        text-shadow: 0 5px 20px rgba(0,0,0,.65);
    }

    .glass-poster-title span {
        display: block;
        margin-top: 8px;
        color: var(--glass-orange);
        font-weight: 400;
    }

    .glass-card-shell {
        position: relative;
        width: min(100%, 435px);
        flex: 0 0 auto;
        border-radius: 25px;
        box-shadow: 0 22px 42px rgba(0,0,0,.40);
    }

    .glass-card-border {
        position: absolute;
        inset: 0;
        padding: 1px;
        border-radius: 25px;
        clip-path: none;
        background:
            linear-gradient(
                142deg,
                rgba(255,255,255,.65),
                rgba(122,108,255,.18) 28%,
                rgba(255,255,255,.16) 59%,
                rgba(66,165,255,.68)
            );
    }

    .glass-card {
        position: relative;
        width: 100%;
        min-height: 100%;
        overflow: hidden;
        border-radius: 24px;
        clip-path: none;
        background:
            linear-gradient(137deg, rgba(255,255,255,.045), transparent 36%),
            linear-gradient(160deg, rgba(19,18,22,.78), rgba(8,8,10,.79));
        backdrop-filter: blur(12px) saturate(116%);
        -webkit-backdrop-filter: blur(12px) saturate(116%);
    }

    .glass-card::before {
        content: "";
        position: absolute;
        inset: -55%;
        z-index: 0;
        opacity: .27;
        pointer-events: none;
        background:
            linear-gradient(
                125deg,
                transparent 33%,
                rgba(122,108,255,.13) 43%,
                rgba(128,199,255,.44) 47%,
                rgba(66,165,255,.14) 51%,
                transparent 58%
            );
        animation: glassSweep 8s ease-in-out infinite;
    }

    .glass-corner {
        position: absolute;
        z-index: 5;
        border: 1px solid rgba(255,255,255,.44);
        background: rgba(255,255,255,.07);
        backdrop-filter: blur(14px);
        -webkit-backdrop-filter: blur(14px);
        box-shadow: inset 0 0 14px rgba(255,255,255,.05);
        pointer-events: none;
    }

    .glass-corner.top-left {
        width: 70px;
        height: 70px;
        top: -2px;
        left: -4px;
        border-radius: 16px;
        clip-path: polygon(0 0,100% 0,0 100%);
    }

    .glass-corner.bottom-right {
        width: 69px;
        height: 69px;
        right: -3px;
        bottom: -4px;
        border-radius: 16px;
        clip-path: polygon(100% 0,100% 100%,0 100%);
    }

    .glass-inner {
        position: relative;
        z-index: 2;
        padding: 31px 30px 30px;
    }

    .glass-icon {
        width: 46px;
        height: 46px;
        margin: 0 auto 13px;
        display: grid;
        place-items: center;
        border: 1px solid rgba(122,108,255,.35);
        border-radius: 13px;
        color: var(--glass-yellow);
        background: rgba(122,108,255,.035);
        box-shadow:
            0 0 18px rgba(122,108,255,.14),
            inset 0 0 12px rgba(66,165,255,.04);
    }

    .glass-icon svg {
        width: 23px;
        height: 23px;
    }

    .glass-heading {
        margin: 0;
        text-align: center;
        font-size: 24px;
        line-height: 1;
        font-weight: 850;
        letter-spacing: -.035em;
    }

    .glass-heading strong {
        color: var(--glass-yellow);
        font-weight: 900;
    }

    .glass-description {
        max-width: 345px;
        margin: 9px auto 18px;
        color: #9a999d;
        text-align: center;
        font-size: 10.5px;
        line-height: 1.55;
    }

    .glass-message {
        margin: 0 0 10px;
        padding: 8px 10px;
        border-radius: 9px;
        font-size: 9px;
        line-height: 1.45;
    }

    .glass-message.success {
        border: 1px solid rgba(39,244,143,.19);
        color: #a3ffd0;
        background: rgba(0,220,118,.055);
    }

    .glass-message.error {
        border: 1px solid rgba(255,112,112,.21);
        color: #ffc0c0;
        background: rgba(255,66,66,.065);
    }

    .glass-message.info {
        border: 1px solid rgba(122,108,255,.17);
        color: #b9b3ff;
        background: rgba(122,108,255,.045);
    }

    .glass-message ul {
        margin: 5px 0 0 15px;
        padding: 0;
    }

    .glass-field {
        margin-bottom: 11px;
    }

    .glass-label-row {
        min-height: 16px;
        margin-bottom: 5px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
    }

    .glass-label-row label {
        color: #a6a5a9;
        font-size: 8px;
        font-weight: 850;
        letter-spacing: .04em;
    }

    .glass-field-error {
        color: #ffaaa9;
        font-size: 7.5px;
        font-weight: 800;
    }

    .glass-input-wrap {
        position: relative;
    }

    .glass-input {
        width: 100%;
        height: 43px;
        padding: 0 12px;
        border: 1px solid rgba(255,255,255,.13);
        border-radius: 10px;
        outline: 0;
        color: #f4f4f5;
        background: rgba(0,0,0,.23);
        font: inherit;
        font-size: 10px;
        transition:
            border-color .18s ease,
            box-shadow .18s ease,
            background .18s ease;
    }

    .glass-input.with-toggle {
        padding-right: 72px;
    }

    .glass-input:focus {
        border-color: rgba(122,108,255,.57);
        background: rgba(122,108,255,.025);
        box-shadow: 0 0 0 3px rgba(122,108,255,.06);
    }

    .glass-input::placeholder {
        color: #606066;
    }

    .glass-password-toggle {
        position: absolute;
        right: 5px;
        top: 50%;
        height: 31px;
        padding: 0 8px;
        transform: translateY(-50%);
        border: 1px solid rgba(255,255,255,.07);
        border-radius: 8px;
        color: #949399;
        background: rgba(16,16,19,.92);
        font: inherit;
        font-size: 7px;
        font-weight: 850;
        cursor: pointer;
    }

    .glass-primary {
        width: 100%;
        min-height: 42px;
        border: 0;
        border-radius: 9px;
        color: #ffffff;
        background: linear-gradient(135deg,#7a6cff,#4e8eff);
        box-shadow:
            0 9px 24px rgba(81,70,214,.28),
            inset 0 1px 0 rgba(255,255,255,.59);
        font: inherit;
        font-size: 9px;
        font-weight: 900;
        cursor: pointer;
        transition:
            transform .18s ease,
            filter .18s ease;
    }

    .glass-primary:hover:not(:disabled) {
        filter: brightness(1.06);
        transform: translateY(-1px);
    }

    .glass-primary:disabled {
        cursor: wait;
        opacity: .62;
    }

    .glass-secondary {
        min-height: 38px;
        padding: 0 11px;
        border: 1px solid rgba(122,108,255,.21);
        border-radius: 9px;
        color: var(--glass-yellow);
        background: rgba(122,108,255,.05);
        font: inherit;
        font-size: 8px;
        font-weight: 850;
        cursor: pointer;
    }

    .glass-small-link {
        color: #9f96ff;
        text-decoration: none;
        font-size: 8px;
        font-weight: 850;
    }

    .glass-divider {
        margin: 14px 0;
        display: flex;
        align-items: center;
        gap: 10px;
        color: #6e6e73;
        font-size: 7px;
        font-weight: 850;
        letter-spacing: .08em;
        text-transform: uppercase;
    }

    .glass-divider::before,
    .glass-divider::after {
        content: "";
        flex: 1;
        height: 1px;
        background: rgba(255,255,255,.08);
    }

    .glass-code-panel {
        width: min(100%, 433px);
        height: 131px;
        margin-top: 56px;
        overflow: hidden;
        border: 1px solid rgba(255,255,255,.16);
        border-radius: 8px;
        background: rgba(4,4,5,.87);
        box-shadow: 0 18px 36px rgba(0,0,0,.46);
        font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
    }

    .glass-code-topbar {
        height: 29px;
        display: flex;
        align-items: center;
        padding: 0 9px;
        border-bottom: 1px solid rgba(255,255,255,.07);
    }

    .glass-code-dots {
        display: flex;
        gap: 4px;
    }

    .glass-code-dot {
        width: 7px;
        height: 7px;
        border-radius: 50%;
    }

    .glass-code-dot.red { background: #ff5e64; }
    .glass-code-dot.yellow { background: #42a5ff; }
    .glass-code-dot.green { background: #38d568; }

    .glass-code-tab {
        margin-left: 12px;
        color: #e1e1e4;
        font-size: 7px;
    }

    .glass-code-badge {
        margin-left: auto;
        color: #2bd9f7;
        font-size: 7px;
    }

    .glass-code-body {
        padding: 8px 10px 10px;
        color: #83848a;
        font-size: 6px;
        line-height: 1.55;
        white-space: pre;
        overflow: hidden;
    }

    .glass-code-body .pink { color: #ff56ba; }
    .glass-code-body .cyan { color: #34d5f4; }
    .glass-code-body .green { color: #73e282; }
    .glass-code-body .yellow { color: #9f96ff; }

    .glass-footer {
        margin-top: 16px;
        color: #63646a;
        text-align: center;
        font-size: 9px;
        line-height: 1.5;
    }

    .glass-footer a {
        color: #9b9ca1;
        text-decoration: none;
    }

    @keyframes glassBgA {
        from { transform: rotate(-4deg) scale(1.10) translate3d(-1%,-1%,0); }
        to   { transform: rotate(-1deg) scale(1.16) translate3d(2%,1%,0); }
    }

    @keyframes glassBgB {
        from { transform: rotate(3deg) scale(1.02); }
        to   { transform: rotate(6deg) scale(1.08); }
    }

    @keyframes glassSweep {
        0%,100% { transform: translateX(-38%) rotate(-2deg); }
        50%     { transform: translateX(32%) rotate(1deg); }
    }

    @media (max-width: 540px) {
        .glass-stage {
            width: 100%;
            min-height: 100dvh;
            padding: 54px 12px 54px;
        }

        .glass-poster-title {
            margin-bottom: 43px;
            font-size: clamp(34px,10vw,45px);
        }

        .glass-card-shell,
        .glass-code-panel {
            width: min(100%,435px);
        }

        .glass-inner {
            padding-inline: 19px;
        }
    }

    @media (prefers-reduced-motion: reduce) {
        .glass-auth-page *,
        .glass-auth-page *::before,
        .glass-auth-page *::after {
            animation-duration: .01ms !important;
            animation-iteration-count: 1 !important;
            transition-duration: .01ms !important;
            scroll-behavior: auto !important;
        }
    }

    .login-glass-card {
        min-height: 482px;
    }

    .login-tabs {
        margin-bottom: 13px;
        padding: 3px;
        display: grid;
        grid-template-columns: repeat(3,1fr);
        gap: 3px;
        border: 1px solid rgba(255,255,255,.075);
        border-radius: 10px;
        background: rgba(0,0,0,.18);
    }

    .login-tab {
        min-height: 34px;
        padding: 0 5px;
        border: 1px solid transparent;
        border-radius: 7px;
        color: #77767c;
        background: transparent;
        font: inherit;
        font-size: 7px;
        font-weight: 900;
        cursor: pointer;
    }

    .login-tab.active {
        border-color: rgba(122,108,255,.20);
        color: var(--glass-yellow);
        background: rgba(122,108,255,.055);
    }

    .login-panel-section {
        display: none;
    }

    .login-panel-section.active {
        display: block;
    }

    .login-options {
        margin: 3px 0 12px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
    }

    .login-recovery-links {
        display: inline-flex;
        align-items: center;
        justify-content: flex-end;
        gap: 9px;
        flex-wrap: wrap;
        text-align: right;
    }

    .login-recovery-separator {
        width: 3px;
        height: 3px;
        flex: 0 0 3px;
        border-radius: 50%;
        background: rgba(255,255,255,.22);
    }

    .login-remember {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        color: #88878d;
        font-size: 8px;
        cursor: pointer;
    }

    .login-remember input {
        width: 13px;
        height: 13px;
        accent-color: #7a6cff;
    }

    .login-passwordless-card {
        padding: 11px;
        border: 1px solid rgba(255,255,255,.075);
        border-radius: 11px;
        background: rgba(0,0,0,.16);
    }

    .login-passwordless-card + .login-passwordless-card {
        margin-top: 8px;
    }

    .login-passwordless-head {
        margin-bottom: 9px;
        display: flex;
        align-items: flex-start;
        gap: 8px;
    }

    .login-passwordless-icon {
        width: 31px;
        height: 31px;
        flex: 0 0 31px;
        display: grid;
        place-items: center;
        border: 1px solid rgba(122,108,255,.17);
        border-radius: 8px;
        color: var(--glass-yellow);
        background: rgba(122,108,255,.04);
        font-size: 9px;
        font-weight: 900;
    }

    .login-passwordless-copy strong {
        display: block;
        color: #dedee1;
        font-size: 8px;
    }

    .login-passwordless-copy span {
        display: block;
        margin-top: 3px;
        color: #77767c;
        font-size: 7px;
        line-height: 1.45;
    }

    .login-passwordless-form {
        display: grid;
        grid-template-columns: 1fr auto;
        gap: 6px;
    }

    .login-passwordless-form .glass-input {
        height: 38px;
    }

    .login-oauth-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 7px;
    }

    .login-oauth {
        min-height: 54px;
        padding: 0 9px;
        display: flex;
        align-items: center;
        gap: 8px;
        border: 1px solid rgba(255,255,255,.10);
        border-radius: 10px;
        color: #e1e1e3;
        background: rgba(0,0,0,.19);
        text-decoration: none;
        transition:
            transform .18s ease,
            border-color .18s ease,
            background .18s ease;
    }

    .login-oauth:hover {
        transform: translateY(-1px);
        border-color: rgba(122,108,255,.20);
        background: rgba(122,108,255,.025);
    }

    .login-oauth-icon {
        width: 27px;
        height: 27px;
        display: grid;
        place-items: center;
        flex: 0 0 27px;
    }

    .login-oauth-icon svg {
        width: 23px;
        height: 23px;
    }

    .login-oauth-copy strong,
    .login-oauth-copy span {
        display: block;
    }

    .login-oauth-copy strong {
        font-size: 8px;
    }

    .login-oauth-copy span {
        margin-top: 2px;
        color: #717177;
        font-size: 6px;
    }

    /*
    |--------------------------------------------------------------------------
    | Telegram Mini App button
    |--------------------------------------------------------------------------
    | Mobiel opent de Telegram-app. Desktop gebruikt dezelfde nette knop
    | en opent de officiële t.me Mini App-link.
    */
    .login-telegram-modern {
        position: relative;
        isolation: isolate;
        overflow: hidden;
        border-color: rgba(34,158,217,.28);
        background:
            linear-gradient(
                135deg,
                rgba(34,158,217,.12),
                rgba(0,0,0,.19) 58%
            );
        box-shadow:
            inset 0 1px 0 rgba(255,255,255,.045),
            0 10px 26px rgba(34,158,217,.07);
    }

    .login-telegram-modern::before {
        content: "";
        position: absolute;
        inset: 0;
        z-index: -1;
        pointer-events: none;
        opacity: .55;
        background:
            radial-gradient(
                circle at 18% 50%,
                rgba(78,190,239,.16),
                transparent 42%
            );
        transition: opacity .18s ease;
    }

    .login-telegram-modern:hover {
        border-color: rgba(72,183,231,.48);
        background:
            linear-gradient(
                135deg,
                rgba(34,158,217,.17),
                rgba(0,0,0,.18) 60%
            );
        box-shadow:
            inset 0 1px 0 rgba(255,255,255,.055),
            0 12px 30px rgba(34,158,217,.10);
    }

    .login-telegram-modern:hover::before {
        opacity: .9;
    }

    .login-telegram-logo-shell {
        width: 36px;
        height: 36px;
        flex: 0 0 36px;
        display: grid;
        place-items: center;
        overflow: hidden;
        border: 1px solid rgba(120,211,249,.30);
        border-radius: 50%;
        background:
            radial-gradient(
                circle at 35% 25%,
                #6fd5ff,
                #229ed9 56%,
                #1686c3
            );
        box-shadow:
            inset 0 1px 0 rgba(255,255,255,.34),
            0 7px 18px rgba(34,158,217,.22);
    }

    .login-telegram-logo {
        width: 34px;
        height: 34px;
        display: block;
        object-fit: contain;
        border-radius: 50%;
    }

    .login-telegram-modern .login-oauth-copy {
        min-width: 0;
    }

    .login-telegram-modern .login-oauth-copy strong {
        color: #eefaff;
        font-size: 8.5px;
    }

    .login-telegram-modern .login-oauth-copy span {
        color: #75bddd;
    }

    .login-telegram-launch {
        margin-left: auto;
        flex: 0 0 auto;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 22px;
        height: 22px;
        padding: 0 6px;
        border: 1px solid rgba(91,194,238,.19);
        border-radius: 999px;
        color: #71c9ef;
        background: rgba(34,158,217,.07);
        font-size: 9px;
        font-weight: 900;
        line-height: 1;
    }

    .login-telegram-unavailable {
        width: 100%;
        display: flex;
        align-items: center;
        gap: 8px;
        color: #8b8a90;
        font-size: 7px;
        line-height: 1.35;
    }

    .login-telegram-unavailable-logo {
        width: 30px;
        height: 30px;
        flex: 0 0 30px;
        display: block;
        object-fit: contain;
        border-radius: 50%;
        opacity: .72;
    }

    @media (max-width: 380px) {
        .login-telegram-logo-shell {
            width: 38px;
            height: 38px;
            flex-basis: 38px;
        }

        .login-telegram-logo {
            width: 36px;
            height: 36px;
        }
    }

    .login-pending {
        margin-bottom: 10px;
        padding: 8px 10px;
        border: 1px solid rgba(24,237,126,.16);
        border-radius: 9px;
        color: #9bf5c7;
        background: rgba(24,237,126,.045);
        font-size: 8px;
        line-height: 1.5;
    }

    .login-register-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        padding: 9px 10px;
        border: 1px solid rgba(255,255,255,.07);
        border-radius: 10px;
        background: rgba(0,0,0,.14);
    }

    .login-register-row span {
        color: #85848a;
        font-size: 7px;
        line-height: 1.45;
    }

    .login-register-row a {
        flex: 0 0 auto;
    }

    .login-security-note {
        margin-top: 10px;
        color: #69686e;
        font-size: 7px;
        line-height: 1.5;
        text-align: center;
    }

    @media (max-width: 380px) {
        .login-oauth-grid {
            grid-template-columns: 1fr;
        }

        .login-options {
            align-items: flex-start;
            flex-direction: column;
        }

        .login-recovery-links {
            width: 100%;
            justify-content: flex-start;
            text-align: left;
        }
    }

    .glass-auth-switch {
        width: min(100%, 270px);
        margin: 0 auto 14px;
        padding: 3px;
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 3px;
        border: 1px solid rgba(255,255,255,.08);
        border-radius: 11px;
        background: rgba(0,0,0,.19);
    }

    .glass-auth-switch a {
        min-height: 34px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border: 1px solid transparent;
        border-radius: 8px;
        color: #77767c;
        text-decoration: none;
        font-size: 8px;
        font-weight: 900;
        transition:
            color .18s ease,
            border-color .18s ease,
            background .18s ease;
    }

    .glass-auth-switch a.active {
        border-color: rgba(122,108,255,.20);
        color: var(--glass-yellow);
        background: rgba(122,108,255,.055);
    }

    .glass-auth-switch a:hover {
        color: var(--glass-yellow);
    }

    /*
    |--------------------------------------------------------------------------
    | V3 layout fix
    |--------------------------------------------------------------------------
    | De kaart heeft GEEN vaste hoogte meer. Hierdoor groeien login/register
    | automatisch mee met Wachtwoord, E-mail en Social zonder afsnijden.
    */
    .glass-card-shell {
        height: auto !important;
        min-height: 0 !important;
        overflow: visible;
    }

    .glass-card-border {
        position: relative !important;
        inset: auto !important;
        width: 100%;
        height: auto !important;
        min-height: 0 !important;
    }

    .glass-card {
        height: auto !important;
        min-height: 0 !important;
    }

    .login-glass-card,
    .register-glass-card {
        height: auto !important;
        min-height: 0 !important;
    }

    .glass-inner {
        min-height: 0;
        padding-bottom: 40px;
    }

    .glass-stage {
        min-height: 100dvh;
        padding-top: clamp(44px, 6vh, 70px);
        padding-bottom: 72px;
    }

    .glass-poster-title {
        flex: 0 0 auto;
    }

    .glass-code-panel {
        flex: 0 0 auto;
        margin-top: 46px;
    }

    @media (max-width: 540px) {
        .glass-stage {
            padding-top: 38px;
            padding-bottom: 54px;
        }

        .glass-inner {
            padding-bottom: 34px;
        }

        .glass-code-panel {
            margin-top: 38px;
        }
    }

    /*
    |--------------------------------------------------------------------------
    | V4 Login <-> Register page transition
    |--------------------------------------------------------------------------
    */
    .glass-auth-page {
        --auth-shift: 34px;
    }

    .glass-stage {
        will-change: transform, opacity;
    }

    .glass-auth-switch a {
        position: relative;
        overflow: hidden;
    }

    .glass-auth-switch a::after {
        content: "";
        position: absolute;
        inset: 0;
        pointer-events: none;
        opacity: 0;
        background:
            linear-gradient(
                105deg,
                transparent 15%,
                rgba(122,108,255,.10) 40%,
                rgba(66,165,255,.42) 50%,
                rgba(122,108,255,.10) 60%,
                transparent 85%
            );
        transform: translateX(-120%);
    }

    .glass-auth-switch a.is-switching::after {
        opacity: 1;
        animation: authTabShine .48s ease forwards;
    }

    .glass-auth-transition-flash {
        position: fixed;
        inset: 0;
        z-index: 2147482500;
        pointer-events: none;
        opacity: 0;
        background:
            radial-gradient(
                circle at 50% 46%,
                rgba(122,108,255,.11),
                transparent 22rem
            ),
            linear-gradient(
                110deg,
                transparent 0 38%,
                rgba(122,108,255,.10) 46%,
                rgba(128,199,255,.31) 50%,
                rgba(66,165,255,.11) 54%,
                transparent 62% 100%
            );
        transform: translateX(-28%);
        will-change: opacity, transform;
    }

    .glass-auth-page.is-switching-out .glass-auth-transition-flash {
        animation: authFlashAcross .54s cubic-bezier(.2,.75,.25,1) forwards;
    }

    .glass-auth-page.is-switching-out .glass-poster-title {
        animation: authTitleOut .42s cubic-bezier(.4,0,.2,1) forwards;
    }

    .glass-auth-page.is-switching-out .glass-card-shell {
        animation:
            authCardOutRight .48s cubic-bezier(.4,0,.2,1) forwards;
    }

    .glass-auth-page.is-switching-out.is-to-login .glass-card-shell {
        animation-name: authCardOutLeft;
    }

    .glass-auth-page.is-switching-out .glass-code-panel,
    .glass-auth-page.is-switching-out .glass-footer {
        animation: authBottomOut .36s ease forwards;
    }

    .glass-auth-page.is-switching-in .glass-poster-title {
        animation: authTitleIn .46s cubic-bezier(.2,.8,.2,1) both;
    }

    .glass-auth-page.is-switching-in .glass-card-shell {
        animation:
            authCardInRight .58s cubic-bezier(.16,.9,.24,1) both;
    }

    .glass-auth-page.is-switching-in.is-from-login .glass-card-shell {
        animation-name: authCardInLeft;
    }

    .glass-auth-page.is-switching-in .glass-code-panel,
    .glass-auth-page.is-switching-in .glass-footer {
        animation: authBottomIn .5s .08s ease both;
    }

    @keyframes authTabShine {
        0% {
            opacity: 0;
            transform: translateX(-120%);
        }
        20% {
            opacity: 1;
        }
        100% {
            opacity: 0;
            transform: translateX(120%);
        }
    }

    @keyframes authFlashAcross {
        0% {
            opacity: 0;
            transform: translateX(-30%) scale(1);
        }
        35% {
            opacity: 1;
        }
        100% {
            opacity: 0;
            transform: translateX(30%) scale(1.06);
        }
    }

    @keyframes authTitleOut {
        to {
            opacity: 0;
            transform: translateY(-10px) scale(.98);

        }
    }

    @keyframes authTitleIn {
        from {
            opacity: 0;
            transform: translateY(-12px) scale(.98);

        }
        to {
            opacity: 1;
            transform: translateY(0) scale(1);

        }
    }

    @keyframes authCardOutRight {
        to {
            opacity: 0;
            transform:
                translateX(var(--auth-shift))
                scale(.965)
                rotateY(-4deg);

        }
    }

    @keyframes authCardOutLeft {
        to {
            opacity: 0;
            transform:
                translateX(calc(var(--auth-shift) * -1))
                scale(.965)
                rotateY(4deg);

        }
    }

    @keyframes authCardInRight {
        from {
            opacity: 0;
            transform:
                translateX(var(--auth-shift))
                scale(.965)
                rotateY(-4deg);

        }
        to {
            opacity: 1;
            transform:
                translateX(0)
                scale(1)
                rotateY(0);

        }
    }

    @keyframes authCardInLeft {
        from {
            opacity: 0;
            transform:
                translateX(calc(var(--auth-shift) * -1))
                scale(.965)
                rotateY(4deg);

        }
        to {
            opacity: 1;
            transform:
                translateX(0)
                scale(1)
                rotateY(0);

        }
    }

    @keyframes authBottomOut {
        to {
            opacity: 0;
            transform: translateY(12px);
        }
    }

    @keyframes authBottomIn {
        from {
            opacity: 0;
            transform: translateY(12px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    @media (max-width: 540px) {
        .glass-auth-page {
            --auth-shift: 22px;
        }
    }

    @media (prefers-reduced-motion: reduce) {
        .glass-auth-page.is-switching-out .glass-poster-title,
        .glass-auth-page.is-switching-out .glass-card-shell,
        .glass-auth-page.is-switching-out .glass-code-panel,
        .glass-auth-page.is-switching-out .glass-footer,
        .glass-auth-page.is-switching-in .glass-poster-title,
        .glass-auth-page.is-switching-in .glass-card-shell,
        .glass-auth-page.is-switching-in .glass-code-panel,
        .glass-auth-page.is-switching-in .glass-footer,
        .glass-auth-page.is-switching-out .glass-auth-transition-flash,
        .glass-auth-switch a.is-switching::after {
            animation-duration: .01ms !important;
            animation-delay: 0ms !important;
        }
    }

    /*
    |--------------------------------------------------------------------------
    | V5 Glass fold transition
    |--------------------------------------------------------------------------
    | De twee glazen hoekstukken klappen naar het midden dicht.
    | Op de volgende pagina klappen ze vanuit het midden weer open.
    */
    .glass-card-shell {
        perspective: 1200px;
    }

    .glass-corner {
        transform-origin: center;
        will-change: transform, opacity, filter;
        z-index: 30;
    }

    .glass-auth-page.is-folding-out .glass-card {
        animation: authCardFoldDim .38s ease forwards;
    }

    .glass-auth-page.is-folding-out .glass-corner.top-left {
        animation: authCornerCloseTop .40s cubic-bezier(.22,.9,.24,1) forwards;
    }

    .glass-auth-page.is-folding-out .glass-corner.bottom-right {
        animation: authCornerCloseBottom .40s cubic-bezier(.22,.9,.24,1) forwards;
    }

    .glass-auth-page.is-folding-out .glass-poster-title,
    .glass-auth-page.is-folding-out .glass-footer,
    .glass-auth-page.is-folding-out .glass-code-panel {
        animation: authFoldFadeOut .36s ease forwards;
    }

    .glass-auth-page.is-folding-in .glass-card {
        animation: authCardFoldReveal .42s cubic-bezier(.18,.9,.22,1) both;
    }

    .glass-auth-page.is-folding-in .glass-corner.top-left {
        animation: authCornerOpenTop .44s cubic-bezier(.18,.9,.22,1) both;
    }

    .glass-auth-page.is-folding-in .glass-corner.bottom-right {
        animation: authCornerOpenBottom .44s cubic-bezier(.18,.9,.22,1) both;
    }

    .glass-auth-page.is-folding-in .glass-poster-title,
    .glass-auth-page.is-folding-in .glass-footer,
    .glass-auth-page.is-folding-in .glass-code-panel {
        animation: authFoldFadeIn .5s .12s ease both;
    }

    .glass-fold-seal {
        position: fixed;
        left: 50%;
        top: 50%;
        z-index: 2147482600;
        width: 92px;
        height: 92px;
        pointer-events: none;
        opacity: 0;
        transform:
            translate(-50%,-50%)
            scale(.55)
            rotate(45deg);
        border: 1px solid rgba(159,150,255,.46);
        border-radius: 18px;
        background:
            linear-gradient(
                135deg,
                rgba(255,255,255,.10),
                rgba(66,165,255,.08)
            ),
            rgba(13,13,16,.74);
        backdrop-filter: blur(18px);
        -webkit-backdrop-filter: blur(18px);
        box-shadow:
            0 0 0 1px rgba(255,255,255,.04) inset,
            0 0 35px rgba(81,70,214,.18);
    }

    .glass-auth-page.is-folding-out .glass-fold-seal {
        animation: authSealClose .40s cubic-bezier(.2,.82,.2,1) forwards;
    }

    .glass-auth-page.is-folding-in .glass-fold-seal {
        animation: authSealOpen .44s cubic-bezier(.18,.9,.22,1) both;
    }

    @keyframes authCornerCloseTop {
        from {
            transform: translate(0,0) scale(1) rotate(0deg);
            opacity: 1;
        }
        to {
            transform:
                translate(
                    var(--fold-top-x, 150px),
                    var(--fold-top-y, 150px)
                )
                scale(1.35)
                rotate(45deg);
            opacity: .96;

        }
    }

    @keyframes authCornerCloseBottom {
        from {
            transform: translate(0,0) scale(1) rotate(0deg);
            opacity: 1;
        }
        to {
            transform:
                translate(
                    var(--fold-bottom-x, -150px),
                    var(--fold-bottom-y, -150px)
                )
                scale(1.35)
                rotate(45deg);
            opacity: .96;

        }
    }

    @keyframes authCornerOpenTop {
        from {
            transform:
                translate(
                    var(--fold-top-x, 150px),
                    var(--fold-top-y, 150px)
                )
                scale(1.35)
                rotate(45deg);
            opacity: .96;
        }
        to {
            transform: translate(0,0) scale(1) rotate(0deg);
            opacity: 1;
        }
    }

    @keyframes authCornerOpenBottom {
        from {
            transform:
                translate(
                    var(--fold-bottom-x, -150px),
                    var(--fold-bottom-y, -150px)
                )
                scale(1.35)
                rotate(45deg);
            opacity: .96;
        }
        to {
            transform: translate(0,0) scale(1) rotate(0deg);
            opacity: 1;
        }
    }

    @keyframes authCardFoldDim {
        0% {
            opacity: 1;
            transform: scale(1);

        }
        55% {
            opacity: .50;
            transform: scale(.985);
        }
        100% {
            opacity: 0;
            transform: scale(.95);

        }
    }

    @keyframes authCardFoldReveal {
        from {
            opacity: 0;
            transform: scale(.95);

        }
        to {
            opacity: 1;
            transform: scale(1);

        }
    }

    @keyframes authSealClose {
        0% {
            opacity: 0;
            transform: translate(-50%,-50%) scale(.55) rotate(45deg);
        }
        62% {
            opacity: 1;
            transform: translate(-50%,-50%) scale(1) rotate(45deg);
        }
        100% {
            opacity: 1;
            transform: translate(-50%,-50%) scale(.88) rotate(45deg);
        }
    }

    @keyframes authSealOpen {
        0% {
            opacity: 1;
            transform: translate(-50%,-50%) scale(.88) rotate(45deg);
        }
        38% {
            opacity: 1;
            transform: translate(-50%,-50%) scale(1) rotate(45deg);
        }
        100% {
            opacity: 0;
            transform: translate(-50%,-50%) scale(.55) rotate(45deg);
        }
    }

    @keyframes authFoldFadeOut {
        to {
            opacity: 0;
            transform: translateY(8px);
        }
    }

    @keyframes authFoldFadeIn {
        from {
            opacity: 0;
            transform: translateY(8px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    @media (prefers-reduced-motion: reduce) {
        .glass-auth-page.is-folding-out .glass-card,
        .glass-auth-page.is-folding-out .glass-corner,
        .glass-auth-page.is-folding-out .glass-fold-seal,
        .glass-auth-page.is-folding-in .glass-card,
        .glass-auth-page.is-folding-in .glass-corner,
        .glass-auth-page.is-folding-in .glass-fold-seal {
            animation-duration: .01ms !important;
            animation-delay: 0ms !important;
        }
    }

    /* V7 social-grid polish */
    .login-oauth-grid > .login-oauth:last-child:nth-child(odd) {
        grid-column: 1 / -1;
    }

    /*
    |--------------------------------------------------------------------------
    | V8 corner alignment fix
    |--------------------------------------------------------------------------
    | De kaart is nu een echte afgeronde rechthoek.
    | De twee bewegende hoekaccenten zitten volledig BINNEN de kaart.
    */

    .glass-card-shell {
        border-radius: 25px;
        overflow: hidden !important;
    }

    .glass-card-border {
        border-radius: 25px;
        clip-path: none !important;
    }

    .glass-card {
        border-radius: 24px;
        clip-path: none !important;
    }

    .glass-corner {
        width: 56px !important;
        height: 56px !important;
        background: transparent !important;
        backdrop-filter: none !important;
        -webkit-backdrop-filter: none !important;
        box-shadow: none !important;
        clip-path: none !important;
        opacity: .72;
    }

    .glass-corner.top-left {
        top: 0 !important;
        left: 0 !important;
        border: 0 !important;
        border-top: 1px solid rgba(159,150,255,.56) !important;
        border-left: 1px solid rgba(159,150,255,.56) !important;
        border-radius: 24px 0 0 0 !important;
        background:
            linear-gradient(
                135deg,
                rgba(255,255,255,.075),
                rgba(122,108,255,.025) 48%,
                transparent 72%
            ) !important;
    }

    .glass-corner.bottom-right {
        right: 0 !important;
        bottom: 0 !important;
        border: 0 !important;
        border-right: 1px solid rgba(66,165,255,.56) !important;
        border-bottom: 1px solid rgba(66,165,255,.56) !important;
        border-radius: 0 0 24px 0 !important;
        background:
            linear-gradient(
                315deg,
                rgba(255,255,255,.065),
                rgba(66,165,255,.025) 48%,
                transparent 72%
            ) !important;
    }

    /*
    |--------------------------------------------------------------------------
    | Motion performance fix
    |--------------------------------------------------------------------------
    | Alle bestaande motion blijft. Blur tijdens page/fold transitions is weg,
    | zodat kaartanimaties via transform + opacity lopen.
    */

    .glass-auth-page.is-switching-out .glass-card-shell,
    .glass-auth-page.is-switching-in .glass-card-shell,
    .glass-auth-page.is-folding-out .glass-card,
    .glass-auth-page.is-folding-in .glass-card,
    .glass-auth-page.is-folding-out .glass-corner,
    .glass-auth-page.is-folding-in .glass-corner {
        filter: none !important;
    }

    .glass-fold-seal {
        backdrop-filter: none !important;
        -webkit-backdrop-filter: none !important;
        background:
            linear-gradient(
                135deg,
                rgba(255,255,255,.09),
                rgba(122,108,255,.075)
            ),
            rgba(13,13,16,.96) !important;
    }

    @media (max-width: 540px) {
        .glass-corner {
            width: 46px !important;
            height: 46px !important;
        }
    }


    /* Colorlib Login Page V03-inspired Mashal Studio refresh */
    @property --login-ring-angle {
        syntax: "<angle>";
        initial-value: 0deg;
        inherits: false;
    }

    .glass-auth-page {
        min-height: calc(100dvh - 76px) !important;
        align-items: center !important;
        background-color: #080a10 !important;
        background-image:
            linear-gradient(rgba(147,157,184,.055) 1px, transparent 1px),
            linear-gradient(90deg, rgba(147,157,184,.055) 1px, transparent 1px),
            radial-gradient(ellipse at 50% 0%, rgba(84,91,180,.19), transparent 58%),
            linear-gradient(180deg,#090b12 0%,#070910 100%) !important;
        background-size: 34px 34px,34px 34px,auto,auto !important;
        padding: 46px 18px 56px !important;
    }
    .glass-bg, .glass-ribbon, .glass-auth-transition-flash,
    .glass-code-panel, .glass-corner, .glass-fold-seal { display:none !important; }
    .glass-stage {
        width: min(100%, 520px) !important;
        min-height: 0 !important;
        padding: 0 !important;
        justify-content: center !important;
    }
    .glass-poster-title {
        margin: 0 0 28px !important;
        font-size: clamp(29px,5vw,39px) !important;
        line-height: 1.12 !important;
        letter-spacing: -.045em !important;
        font-weight: 750 !important;
        text-shadow: none !important;
    }
    .glass-poster-title span {
        margin-top: 7px !important;
        color: #a7a9c7 !important;
        font-size: 13px !important;
        font-weight: 500 !important;
        letter-spacing: .025em !important;
    }
    .glass-card-shell {
        width: min(100%, 456px) !important;
        border-radius: 20px !important;
        padding: 1px !important;
        overflow: visible !important;
        background: conic-gradient(from var(--login-ring-angle),#766cff,#42c8ee,#8a6cff,#766cff) !important;
        box-shadow: 0 24px 90px rgba(0,0,0,.52),0 0 42px rgba(92,105,255,.09) !important;
        animation: loginRingRotate 8s linear infinite !important;
    }
    @keyframes loginRingRotate { to { --login-ring-angle: 360deg; } }
    .glass-card-border {
        position: relative !important;
        inset: auto !important;
        padding: 0 !important;
        border-radius: 19px !important;
        background: transparent !important;
    }
    .glass-card {
        border: 0 !important;
        border-radius: 19px !important;
        background: linear-gradient(145deg,rgba(19,23,35,.98),rgba(10,13,21,.99)) !important;
        backdrop-filter: blur(20px) !important;
        -webkit-backdrop-filter: blur(20px) !important;
    }
    .glass-card::before { display:none !important; }
    .glass-inner { padding: 34px 34px 30px !important; }
    .glass-icon {
        width: 43px !important;height:43px !important;margin-bottom:17px !important;
        border-radius:13px !important;color:#b8b4ff !important;
        border-color:rgba(143,137,255,.28) !important;
        background:rgba(122,108,255,.10) !important;
        box-shadow:0 0 28px rgba(122,108,255,.12) !important;
    }
    .glass-heading {
        color:#f5f6fb !important;font-size:25px !important;
        font-weight:750 !important;letter-spacing:-.035em !important;
    }
    .glass-heading strong { color:#a9a4ff !important; }
    .glass-description {
        margin:10px auto 23px !important;color:#9298aa !important;
        font-size:12px !important;line-height:1.6 !important;
    }
    .glass-auth-switch {
        display:flex !important;gap:7px !important;padding:4px !important;
        margin:0 0 21px !important;border:1px solid rgba(255,255,255,.075) !important;
        border-radius:11px !important;background:rgba(0,0,0,.19) !important;
    }
    .glass-auth-switch a {
        flex:1 !important;padding:10px 12px !important;border-radius:8px !important;
        color:#9298aa !important;font-size:11px !important;font-weight:650 !important;
        text-align:center !important;text-decoration:none !important;
    }
    .glass-auth-switch a.active {
        color:#f5f4ff !important;background:rgba(126,116,255,.16) !important;
        box-shadow:inset 0 0 0 1px rgba(151,143,255,.18) !important;
    }
    .login-tabs {
        margin:0 0 19px !important;padding:4px !important;gap:4px !important;
        border:1px solid rgba(255,255,255,.08) !important;
        border-radius:11px !important;background:rgba(0,0,0,.22) !important;
    }
    .login-tab {
        min-height:38px !important;border-radius:8px !important;
        color:#8f95a8 !important;font-size:10px !important;font-weight:650 !important;
    }
    .login-tab.active {
        color:#f1f0ff !important;background:rgba(126,116,255,.16) !important;
        border-color:rgba(151,143,255,.18) !important;
    }
    .glass-field { margin-bottom:16px !important; }
    .glass-label-row { margin-bottom:7px !important; }
    .glass-label-row label {
        color:#c0c4d2 !important;font-size:10px !important;
        font-weight:650 !important;letter-spacing:.015em !important;
    }
    .glass-field-error {font-size:10px !important;}
    .glass-input {
        height:48px !important;padding:0 14px !important;
        border:1px solid rgba(180,190,220,.16) !important;
        border-radius:10px !important;background:rgba(3,6,13,.48) !important;
        color:#f5f6fb !important;font-size:13px !important;
    }
    .glass-input.with-toggle {padding-right:82px !important;}
    .glass-input:focus {
        border-color:rgba(143,137,255,.72) !important;
        box-shadow:0 0 0 3px rgba(122,108,255,.13) !important;
        background:rgba(8,10,20,.78) !important;
    }
    .glass-input::placeholder {color:#687086 !important;}
    .glass-password-toggle {
        right:7px !important;height:32px !important;padding:0 10px !important;
        border:1px solid rgba(255,255,255,.09) !important;
        border-radius:7px !important;color:#b9b7dc !important;
        background:#171b2a !important;font-size:10px !important;
    }
    .login-options {margin:3px 0 18px !important;gap:12px !important;}
    .login-remember {color:#9ba1b2 !important;font-size:10px !important;}
    .login-remember input {accent-color:#8980ff !important;}
    .glass-small-link {color:#aaa4ff !important;font-size:10px !important;}
    .glass-primary {
        min-height:48px !important;border-radius:10px !important;
        background:linear-gradient(105deg,#7770f5,#4f9de8) !important;
        box-shadow:0 9px 24px rgba(82,91,221,.23),inset 0 1px rgba(255,255,255,.22) !important;
        font-size:12px !important;font-weight:750 !important;
    }
    .glass-secondary {
        min-height:42px !important;border-radius:9px !important;
        border-color:rgba(143,137,255,.25) !important;color:#c1bdff !important;
        background:rgba(122,108,255,.10) !important;font-size:10px !important;
    }
    .glass-divider {margin:20px 0 !important;color:#777f93 !important;font-size:9px !important;}
    .login-passwordless-card {
        padding:14px !important;border-color:rgba(255,255,255,.09) !important;
        border-radius:12px !important;background:rgba(0,0,0,.18) !important;
    }
    .login-passwordless-copy strong {font-size:11px !important;color:#e5e7f0 !important;}
    .login-passwordless-copy span {font-size:9px !important;color:#8f96a9 !important;}
    .login-passwordless-form .glass-input {height:42px !important;}
    .login-oauth-grid {gap:9px !important;}
    .login-oauth {
        min-height:58px !important;padding:0 12px !important;
        border-color:rgba(255,255,255,.11) !important;border-radius:10px !important;
        background:rgba(3,6,13,.38) !important;
    }
    .login-oauth:hover {
        border-color:rgba(143,137,255,.45) !important;
        background:rgba(122,108,255,.08) !important;
    }
    .login-oauth-copy strong {font-size:10px !important;color:#e8eaf3 !important;}
    .login-oauth-copy span {font-size:8px !important;color:#8991a5 !important;}
    .login-oauth-icon {width:29px !important;height:29px !important;}
    .glass-footer {margin-top:19px !important;color:#788095 !important;font-size:10px !important;}
    .glass-footer a {color:#b4b1d5 !important;}
    .glass-message {padding:11px 12px !important;border-radius:9px !important;font-size:11px !important;}
    .login-glass-card {min-height:0 !important;}
    @media (max-width:540px) {
        .glass-auth-page {padding:34px 14px 42px !important;min-height:100dvh !important;}
        .glass-poster-title {margin-bottom:23px !important;font-size:32px !important;}
        .glass-inner {padding:27px 20px 24px !important;}
        .glass-heading {font-size:23px !important;}
        .glass-description {font-size:11px !important;}
        .login-options {align-items:flex-start !important;flex-direction:column !important;}
        .login-recovery-links {justify-content:flex-start !important;text-align:left !important;}
        .login-oauth-grid {grid-template-columns:1fr 1fr !important;}
    }
    @media (prefers-reduced-motion: reduce) {
        .glass-card-shell {animation:none !important;}
    }


    /* V03 structure pass: provider SSO first, credentials below, no hidden tabs */
    .glass-inner {
        display:flex !important;
        flex-direction:column !important;
    }
    .glass-inner > .glass-icon { order:1 !important; }
    .glass-inner > .glass-heading { order:2 !important; }
    .glass-inner > .glass-description { order:3 !important; }
    .glass-inner > .glass-auth-switch { order:4 !important; }
    .glass-inner > .login-pending,
    .glass-inner > .glass-message { order:5 !important; }
    .glass-inner > .passkey-login,
    .glass-inner > [data-passkey-login],
    .glass-inner > .passkeys-panel { order:6 !important; }
    .glass-inner > .login-tabs { display:none !important; }
    .glass-inner > .login-panel-section[data-auth-panel="oauth"] {
        display:block !important;
        order:7 !important;
        margin:0 0 17px !important;
    }
    .glass-inner > .login-panel-section[data-auth-panel="oauth"][hidden] {
        display:block !important;
    }
    .glass-inner > .login-panel-section[data-auth-panel="password"] {
        display:block !important;
        order:8 !important;
    }
    .glass-inner > .login-panel-section[data-auth-panel="password"][hidden] {
        display:block !important;
    }
    .glass-inner > .login-panel-section[data-auth-panel="passwordless"] {
        display:block !important;
        order:9 !important;
        margin-top:17px !important;
    }
    .glass-inner > .login-panel-section[data-auth-panel="passwordless"][hidden] {
        display:block !important;
    }
    .glass-inner > .login-panel-section[data-auth-panel="oauth"]::before {
        content:"OR CONTINUE WITH EMAIL";
        display:flex;
        align-items:center;
        gap:12px;
        margin:0 0 13px;
        color:#858da1;
        font-size:9px;
        font-weight:750;
        letter-spacing:.13em;
    }
    .glass-inner > .login-panel-section[data-auth-panel="oauth"]::before::before,
    .glass-inner > .login-panel-section[data-auth-panel="oauth"]::before::after {
        content:"";
        height:1px;
        flex:1;
        background:rgba(255,255,255,.10);
    }
    .login-oauth-grid {
        grid-template-columns:repeat(2,minmax(0,1fr)) !important;
    }
    .login-oauth {
        min-height:54px !important;
        padding:9px 11px !important;
    }
    .glass-inner > .login-panel-section[data-auth-panel="password"]::before {
        content:"WORK EMAIL";
        display:block;
        margin:0 0 12px;
        color:#aab1c2;
        font-size:9px;
        font-weight:750;
        letter-spacing:.13em;
    }
    .glass-inner > .login-panel-section[data-auth-panel="passwordless"]::before {
        content:"PASSWORD-FREE SIGN IN";
        display:block;
        margin:0 0 11px;
        color:#aab1c2;
        font-size:9px;
        font-weight:750;
        letter-spacing:.13em;
    }
    .glass-inner > .login-panel-section[data-auth-panel="passwordless"] .login-passwordless-card {
        margin-top:9px;
    }
    @media(max-width:540px) {
        .login-oauth-grid { grid-template-columns:1fr 1fr !important; }
        .glass-inner > .login-panel-section[data-auth-panel="oauth"] { margin-bottom:14px !important; }
    }


    
</style>
@endpush

@section('content')
<section class="glass-auth-page">
    <div class="glass-bg" aria-hidden="true"></div>
    <span class="glass-ribbon one" aria-hidden="true"></span>
    <span class="glass-ribbon two" aria-hidden="true"></span>
    <span class="glass-ribbon three" aria-hidden="true"></span>

    <div class="glass-fold-seal" aria-hidden="true"></div>

    <div
        class="glass-auth-transition-flash"
        aria-hidden="true"
    ></div>

    <main class="glass-stage">
        <h1 class="glass-poster-title">
            {{ __('Welcome back') }}
            <span>Mashal Studio</span>
        </h1>

        <div class="glass-card-shell login-glass-card">
            <div class="glass-card-border">
                <div class="glass-card">
                    <div class="glass-inner">
                        <div class="glass-icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                <rect x="5" y="10" width="14" height="10" rx="2"></rect>
                                <path d="M8 10V7a4 4 0 0 1 8 0v3"></path>
                                <path d="M12 14v2"></path>
                            </svg>
                        </div>

                        <h2 class="glass-heading">
                            {{ __('Secure') }} <strong>{{ __('Access') }}</strong>
                        </h2>

                        <p class="glass-description">
                            {{ __('Kies je inlogmethode en open veilig je persoonlijke Mashal Studio-workspace.') }}
                        </p>

                        <nav class="glass-auth-switch" aria-label="Inloggen of registreren">
                            <a class="active" href="{{ route('login') }}" aria-current="page">
                                {{ __('Inloggen') }}
                            </a>
                            <a href="{{ route('register') }}">
                                {{ __('Registreren') }}
                            </a>
                        </nav>

                        @if (session()->has('pending_image'))
                            <div class="login-pending">
                                {{ __('✓ Je afbeelding staat klaar. Rond je login af om verder te gaan naar je editor.') }}
                            </div>
                        @endif

                        @if (session('status'))
                            <div class="glass-message info" role="status">
                                {{ session('status') }}
                            </div>
                        @endif

                        @if (session('success'))
                            <div class="glass-message success" role="status">
                                {{ session('success') }}
                            </div>
                        @endif

                        @if (session('error'))
                            <div class="glass-message error" role="alert">
                                {{ session('error') }}
                            </div>
                        @endif

                        @if ($errors->any())
                            <div class="glass-message error" role="alert">
                                <strong>{{ __('Inloggen is niet gelukt.') }}</strong>
                                <ul>
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        @include('partials.passkeys', ['passkeyMode' => 'login'])

                        <div class="login-tabs" role="tablist" aria-label="Inlogmethode kiezen">
                            <button
                                class="login-tab active"
                                type="button"
                                role="tab"
                                aria-selected="true"
                                data-auth-tab="password"
                            >
                                {{ __('Wachtwoord') }}
                            </button>

                            <button
                                class="login-tab"
                                type="button"
                                role="tab"
                                aria-selected="false"
                                data-auth-tab="passwordless"
                            >
                                {{ __('E-mail') }}
                            </button>

                            <button
                                class="login-tab"
                                type="button"
                                role="tab"
                                aria-selected="false"
                                data-auth-tab="oauth"
                            >
                                {{ __('Social') }}
                            </button>
                        </div>

                        <section
                            class="login-panel-section active"
                            data-auth-panel="password"
                        >
                            <form
                                method="POST"
                                action="{{ route('login.submit') }}"
                                data-login-security-form data-auth-transition-form
                            >
                                @csrf

                                <div class="glass-field">
                                    <div class="glass-label-row">
                                        <label for="email">{{ __('E-mailadres') }}</label>
                                        @error('email')
                                            <span class="glass-field-error">{{ $message }}</span>
                                        @enderror
                                    </div>

                                    <input
                                        class="glass-input"
                                        id="email"
                                        type="email"
                                        name="email"
                                        value="{{ old('email') }}"
                                        placeholder="naam@example.com"
                                        autocomplete="email"
                                        inputmode="email"
                                        autocapitalize="none"
                                        spellcheck="false"
                                        required
                                    >
                                </div>

                                <div class="glass-field">
                                    <div class="glass-label-row">
                                        <label for="password">{{ __('Wachtwoord') }}</label>
                                        @error('password')
                                            <span class="glass-field-error">{{ $message }}</span>
                                        @enderror
                                    </div>

                                    <div class="glass-input-wrap">
                                        <input
                                            class="glass-input with-toggle"
                                            id="password"
                                            type="password"
                                            name="password"
                                            placeholder="Vul je wachtwoord in"
                                            autocomplete="current-password"
                                            required
                                        >

                                        <button
                                            class="glass-password-toggle"
                                            type="button"
                                            data-toggle-password="password"
                                            aria-label="Wachtwoord tonen of verbergen"
                                        >
                                            {{ __('Tonen') }}
                                        </button>
                                    </div>
                                </div>

                                <div class="login-options">
                                    <label class="login-remember" for="remember">
                                        <input
                                            id="remember"
                                            type="checkbox"
                                            name="remember"
                                            value="1"
                                            @checked(old('remember'))
                                        >
                                        <span>{{ __('Onthoud mij') }}</span>
                                    </label>

                                    <div
                                        class="login-recovery-links"
                                        aria-label="Account herstellen"
                                    >
                                        <a
                                            class="glass-small-link"
                                            href="{{ route('password.request') }}"
                                        >
                                            {{ __('Wachtwoord vergeten?') }}
                                        </a>

                                        <span
                                            class="login-recovery-separator"
                                            aria-hidden="true"
                                        ></span>

                                        <a
                                            class="glass-small-link"
                                            href="{{ route('email.forgot') }}"
                                        >
                                            {{ __('E-mailadres vergeten?') }}
                                        </a>
                                    </div>
                                </div>

                                <button
                                    class="glass-primary"
                                    type="submit"
                                    data-submit-label="Inloggen bij Mashal Studio"
                                >
                                    {{ __('Inloggen & doorgaan →') }}
                                </button>
                            </form>
                        </section>

                        <section
                            class="login-panel-section"
                            data-auth-panel="passwordless"
                            hidden
                        >
                            <div class="login-passwordless-card">
                                <div class="login-passwordless-head">
                                    <span class="login-passwordless-icon">6</span>

                                    <div class="login-passwordless-copy">
                                        <strong>{{ __('Eenmalige e-mailcode') }}</strong>
                                        <span>{{ __('Ontvang een tijdelijke 6-cijferige code. Geen wachtwoord nodig.') }}</span>
                                    </div>
                                </div>

                                <form
                                    class="login-passwordless-form"
                                    method="POST"
                                    action="{{ route('email-login.send') }}"
                                    data-login-security-form data-auth-transition-form
                                >
                                    @csrf

                                    <input
                                        class="glass-input"
                                        type="email"
                                        name="email"
                                        value="{{ old('email') }}"
                                        placeholder="naam@example.com"
                                        autocomplete="email"
                                        inputmode="email"
                                        required
                                    >

                                    <button class="glass-secondary" type="submit">
                                        {{ __('Stuur code') }}
                                    </button>
                                </form>
                            </div>

                            <div class="login-passwordless-card">
                                <div class="login-passwordless-head">
                                    <span class="login-passwordless-icon">↗</span>

                                    <div class="login-passwordless-copy">
                                        <strong>{{ __('Veilige loginlink') }}</strong>
                                        <span>{{ __('Ontvang een persoonlijke magic link die één keer gebruikt kan worden.') }}</span>
                                    </div>
                                </div>

                                <form
                                    class="login-passwordless-form"
                                    method="POST"
                                    action="{{ route('email-login.link.send') }}"
                                    data-login-security-form data-auth-transition-form
                                >
                                    @csrf

                                    <input
                                        class="glass-input"
                                        type="email"
                                        name="email"
                                        value="{{ old('email') }}"
                                        placeholder="naam@example.com"
                                        autocomplete="email"
                                        inputmode="email"
                                        required
                                    >

                                    <button class="glass-secondary" type="submit">
                                        {{ __('Stuur link') }}
                                    </button>
                                </form>
                            </div>
                        </section>

                        <section
                            class="login-panel-section"
                            data-auth-panel="oauth"
                            hidden
                        >
                            <div class="login-oauth-grid">
                                <a
                                    class="login-oauth"
                                    data-login-security-oauth data-auth-transition-link
                                    href="{{ route('google.redirect') }}"
                                    aria-label="Doorgaan met Google"
                                >
                                    <span class="login-oauth-icon">
                                        <svg viewBox="0 0 24 24" aria-hidden="true">
                                            <path fill="#4285F4" d="M21.805 10.023h-9.18v3.955h5.28c-.228 1.273-.918 2.352-1.956 3.078v2.559h3.168c1.855-1.708 2.928-4.227 2.928-7.219 0-.8-.072-1.57-.24-2.373Z"/>
                                            <path fill="#34A853" d="M12.625 22c2.65 0 4.873-.875 6.492-2.385l-3.168-2.559c-.88.59-2.003.94-3.324.94-2.55 0-4.71-1.724-5.486-4.04H3.865v2.64A9.812 9.812 0 0 0 12.625 22Z"/>
                                            <path fill="#FBBC05" d="M7.139 13.956a5.96 5.96 0 0 1 0-3.912V7.405H3.865A9.82 9.82 0 0 0 2.82 12c0 1.585.38 3.086 1.045 4.595l3.274-2.639Z"/>
                                            <path fill="#EA4335" d="M12.625 6.004c1.44 0 2.733.495 3.75 1.468l2.813-2.813C17.493 3.076 15.27 2 12.625 2a9.812 9.812 0 0 0-8.76 5.405l3.274 2.639c.776-2.316 2.936-4.04 5.486-4.04Z"/>
                                        </svg>
                                    </span>
                                    <span class="login-oauth-copy">
                                        <strong>Google / Gmail</strong>
                                        <span>{{ __('Doorgaan') }}</span>
                                    </span>
                                </a>

                                <a
                                    class="login-oauth"
                                    data-login-security-oauth data-auth-transition-link
                                    href="{{ route('github.redirect') }}"
                                    aria-label="Doorgaan met GitHub"
                                >
                                    <span class="login-oauth-icon">
                                        <svg viewBox="0 0 24 24" aria-hidden="true">
                                            <path fill="currentColor" d="M12 .7a11.5 11.5 0 0 0-3.636 22.41c.575.105.786-.25.786-.555 0-.274-.01-1-.016-1.962-3.198.695-3.874-1.541-3.874-1.541-.523-1.329-1.277-1.683-1.277-1.683-1.044-.714.08-.699.08-.699 1.154.081 1.761 1.185 1.761 1.185 1.026 1.758 2.692 1.25 3.348.956.104-.743.402-1.25.73-1.537-2.553-.29-5.237-1.276-5.237-5.68 0-1.255.449-2.281 1.184-3.085-.118-.291-.513-1.462.113-3.048 0 0 .965-.309 3.162 1.179A10.98 10.98 0 0 1 12 8.253c.977.004 1.961.132 2.88.387 2.195-1.488 3.158-1.179 3.158-1.179.628 1.586.233 2.757.115 3.048.737.804 1.182 1.83 1.182 3.085 0 4.415-2.688 5.387-5.249 5.671.413.356.78 1.057.78 2.13 0 1.538-.014 2.778-.014 3.155 0 .308.207.666.792.553A11.502 11.502 0 0 0 12 .7Z"/>
                                        </svg>
                                    </span>
                                    <span class="login-oauth-copy">
                                        <strong>GitHub</strong>
                                        <span>{{ __('Doorgaan') }}</span>
                                    </span>
                                </a>

                                <a
                                    class="login-oauth"
                                    data-login-security-oauth data-auth-transition-link
                                    href="{{ route('facebook.redirect') }}"
                                    aria-label="Doorgaan met Facebook"
                                >
                                    <span class="login-oauth-icon" style="color:#1877f2">
                                        <svg viewBox="0 0 24 24" aria-hidden="true">
                                            <path fill="currentColor" d="M13.6 22v-8h2.68l.4-3.12H13.6V8.89c0-.9.25-1.52 1.54-1.52h1.65V4.58a22.1 22.1 0 0 0-2.4-.12c-2.38 0-4.01 1.45-4.01 4.12v2.3H7.69V14h2.69v8h3.22Z"/>
                                        </svg>
                                    </span>
                                    <span class="login-oauth-copy">
                                        <strong>Facebook</strong>
                                        <span>{{ __('Doorgaan') }}</span>
                                    </span>
                                </a>

                                <a
                                    class="login-oauth"
                                    data-login-security-oauth data-auth-transition-link
                                    href="{{ route('tiktok.redirect') }}"
                                    aria-label="Doorgaan met TikTok"
                                >
                                    <span class="login-oauth-icon">
                                        <svg viewBox="0 0 24 24" aria-hidden="true">
                                            <path fill="#25F4EE" d="M15.62 3.2c.39 2.31 1.7 3.69 3.98 3.84v2.63a7.9 7.9 0 0 1-3.94-.99v5.16c0 4.64-5.05 6.1-7.08 2.77-1.3-2.13-.5-5.87 3.67-6.03v2.77c-.38.06-.78.16-1.15.29-1.11.42-1.74 1.22-1.56 2.12.35 1.72 3.39 2.23 3.88-.26.08-.45.07-.9.07-1.36V3.2h2.13Z"/>
                                            <path fill="#FE2C55" d="M16.32 2.6c.39 2.31 1.7 3.69 3.98 3.84v2.63a7.9 7.9 0 0 1-3.94-.99v5.16c0 4.64-5.05 6.1-7.08 2.77-1.3-2.13-.5-5.87 3.67-6.03v2.77c-.38.06-.78.16-1.15.29-1.11.42-1.74 1.22-1.56 2.12.35 1.72 3.39 2.23 3.88-.26.08-.45.07-.9.07-1.36V2.6h2.13Z"/>
                                        </svg>
                                    </span>
                                    <span class="login-oauth-copy">
                                        <strong>TikTok</strong>
                                        <span>{{ __('Doorgaan') }}</span>
                                    </span>
                                </a>

                                <a
                                    class="login-oauth"
                                    data-login-security-oauth data-auth-transition-link
                                    href="{{ route('linkedin.redirect') }}"
                                    aria-label="Doorgaan met LinkedIn"
                                >
                                    <span class="login-oauth-icon" aria-hidden="true">
                                        <span style="display:grid;place-items:center;width:22px;height:22px;border-radius:5px;background:#0A66C2;color:#fff;font-size:12px;font-weight:900;letter-spacing:-.04em;">in</span>
                                    </span>
                                    <span class="login-oauth-copy">
                                        <strong>LinkedIn</strong>
                                        <span>{{ __('Doorgaan') }}</span>
                                    </span>
                                </a>

                                <a
                                    class="login-oauth"
                                    data-login-security-oauth data-auth-transition-link
                                    href="{{ route('x.redirect') }}"
                                    aria-label="Doorgaan met X"
                                >
                                    <span class="login-oauth-icon" aria-hidden="true">
                                        <svg viewBox="0 0 24 24">
                                            <path
                                                fill="currentColor"
                                                d="M18.244 2H21.552L14.325 10.26L22.827 22H16.17L10.956 15.183L4.99 22H1.68L9.412 13.165L1.254 2H8.08L12.793 8.231L18.244 2ZM17.083 19.932H18.916L7.084 3.96H5.117L17.083 19.932Z"
                                            />
                                        </svg>
                                    </span>

                                    <span class="login-oauth-copy">
                                        <strong>X</strong>
                                        <span>{{ __('Doorgaan') }}</span>
                                    </span>
                                </a>

                                <a
                                    class="login-oauth"
                                    data-login-security-oauth data-auth-transition-link
                                    href="{{ route('auth.microsoft.redirect') }}"
                                    aria-label="Doorgaan met Microsoft"
                                >
                                    <span class="login-oauth-icon" aria-hidden="true">
                                        <svg viewBox="0 0 24 24">
                                            <rect x="2.5" y="2.5" width="8.7" height="8.7" fill="#F25022"/>
                                            <rect x="12.8" y="2.5" width="8.7" height="8.7" fill="#7FBA00"/>
                                            <rect x="2.5" y="12.8" width="8.7" height="8.7" fill="#00A4EF"/>
                                            <rect x="12.8" y="12.8" width="8.7" height="8.7" fill="#FFB900"/>
                                        </svg>
                                    </span>

                                    <span class="login-oauth-copy">
                                        <strong>Microsoft / Hotmail</strong>
                                        <span>{{ __('Doorgaan') }}</span>
                                    </span>
                                </a>

                                @php
                                    $telegramBotUsername = ltrim(
                                        trim((string) config('services.telegram.bot_username')),
                                        '@'
                                    );

                                    $telegramMiniAppUrl = $telegramBotUsername !== ''
                                        ? 'https://t.me/'
                                            . rawurlencode($telegramBotUsername)
                                            . '?startapp=login'
                                        : null;
                                @endphp

                                @if ($telegramMiniAppUrl)
                                    <a
                                        class="login-oauth login-telegram-modern"
                                        data-login-security-oauth
                                        data-auth-transition-link
                                        data-telegram-mini-app
                                        data-telegram-bot="{{ $telegramBotUsername }}"
                                        href="{{ $telegramMiniAppUrl }}"
                                        aria-label="Doorgaan met Telegram"
                                    >
                                        <span
                                            class="login-telegram-logo-shell"
                                            aria-hidden="true"
                                        >
                                            <img
                                                class="login-telegram-logo"
                                                src="{{ asset('images/social/telegram-logo.png') }}"
                                                alt=""
                                                loading="lazy"
                                                decoding="async"
                                            >
                                        </span>

                                        <span class="login-oauth-copy">
                                            <strong>Telegram</strong>
                                            <span>{{ __('Open Telegram-app') }}</span>
                                        </span>

                                        <span
                                            class="login-telegram-launch"
                                            aria-hidden="true"
                                        >
                                            ↗
                                        </span>
                                    </a>
                                @else
                                    <div
                                        class="login-oauth login-telegram-modern"
                                        aria-label="Telegram-login is nog niet geconfigureerd"
                                    >
                                        <div class="login-telegram-unavailable">
                                            <img
                                                class="login-telegram-unavailable-logo"
                                                src="{{ asset('images/social/telegram-logo.png') }}"
                                                alt=""
                                                loading="lazy"
                                                decoding="async"
                                            >

                                            <span>
                                                {{ __('Telegram-login is nog niet geconfigureerd.') }}
                                            </span>
                                        </div>
                                    </div>
                                @endif
                            </div>
                        </section>

                        <div class="glass-divider">
                            {{ __('Nieuw bij Mashal Studio?') }}
                        </div>

                        <div class="login-register-row">
                            <span>
                                {{ __('Nog geen account? Maak gratis je eigen workspace.') }}
                            </span>

                            <a class="glass-small-link" href="{{ route('register') }}">
                                {{ __('Registreren') }}
                            </a>
                        </div>

                        <div class="login-security-note">
                            {{ __('✓ Mashal Studio vraagt je nooit om je wachtwoord via e-mail, chat of telefoon te delen.') }}
                        </div>
                    </div>
                </div>
            </div>

            <span class="glass-corner top-left" aria-hidden="true"></span>
            <span class="glass-corner bottom-right" aria-hidden="true"></span>
        </div>

        <div class="glass-footer">
            Mashal Studio · Secure account access
        </div>
    </main>
</section>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    'use strict';

    /*
    |--------------------------------------------------------------------------
    | Login <-> Register animated page switch
    |--------------------------------------------------------------------------
    */
    const authSwitchStorageKey =
        'mashal_auth_switch_direction';

    const authPage =
        document.querySelector('.glass-auth-page');

    const authSwitchLinks =
        Array.from(
            document.querySelectorAll(
                '.glass-auth-switch a'
            )
        );

    function pageKindFromUrl(url) {
        try {
            const parsed =
                new URL(
                    url,
                    window.location.origin
                );

            if (
                parsed.pathname
                    .replace(/\/+$/, '')
                    .endsWith('/register')
            ) {
                return 'register';
            }

            if (
                parsed.pathname
                    .replace(/\/+$/, '')
                    .endsWith('/login')
            ) {
                return 'login';
            }
        } catch (error) {
            return null;
        }

        return null;
    }

    function currentAuthPageKind() {
        return pageKindFromUrl(
            window.location.href
        );
    }

    function playAuthEntryAnimation() {
        if (!authPage) {
            return;
        }

        let from = null;

        try {
            from =
                window.sessionStorage.getItem(
                    authSwitchStorageKey
                );

            window.sessionStorage.removeItem(
                authSwitchStorageKey
            );
        } catch (error) {
            from = null;
        }

        if (
            from !== 'login'
            && from !== 'register'
        ) {
            return;
        }

        authPage.classList.add(
            'is-switching-in',
            from === 'login'
                ? 'is-from-login'
                : 'is-from-register'
        );

        window.setTimeout(
            function () {
                authPage.classList.remove(
                    'is-switching-in',
                    'is-from-login',
                    'is-from-register'
                );
            },
            700
        );
    }

    function navigateWithAuthAnimation(
        link,
        destination
    ) {
        if (!authPage) {
            window.location.assign(
                destination
            );

            return;
        }

        const currentKind =
            currentAuthPageKind();

        const destinationKind =
            pageKindFromUrl(
                destination
            );

        if (
            !currentKind
            || !destinationKind
            || currentKind === destinationKind
        ) {
            window.location.assign(
                destination
            );

            return;
        }

        link.classList.add(
            'is-switching'
        );

        authPage.classList.add(
            'is-switching-out'
        );

        authPage.classList.toggle(
            'is-to-register',
            destinationKind === 'register'
        );

        authPage.classList.toggle(
            'is-to-login',
            destinationKind === 'login'
        );

        try {
            window.sessionStorage.setItem(
                authSwitchStorageKey,
                currentKind
            );
        } catch (error) {
            // Navigatie mag niet blokkeren.
        }

        window.setTimeout(
            function () {
                window.location.assign(
                    destination
                );
            },
            470
        );
    }

    authSwitchLinks.forEach(
        function (link) {
            link.addEventListener(
                'click',
                function (event) {
                    if (
                        event.defaultPrevented
                        || event.button !== 0
                        || event.metaKey
                        || event.ctrlKey
                        || event.shiftKey
                        || event.altKey
                    ) {
                        return;
                    }

                    const destination =
                        link.getAttribute(
                            'href'
                        );

                    if (!destination) {
                        return;
                    }

                    const kind =
                        pageKindFromUrl(
                            destination
                        );

                    if (
                        kind !== 'login'
                        && kind !== 'register'
                    ) {
                        return;
                    }

                    event.preventDefault();

                    navigateWithAuthAnimation(
                        link,
                        destination
                    );
                }
            );
        }
    );

    playAuthEntryAnimation();

    /*
    |--------------------------------------------------------------------------
    | V5 folding switch
    |--------------------------------------------------------------------------
    */
    const authFoldStorageKey =
        'mashal_auth_fold_from';

    function setFoldVectors() {
        const shell =
            document.querySelector('.glass-card-shell');

        const topCorner =
            document.querySelector('.glass-corner.top-left');

        const bottomCorner =
            document.querySelector('.glass-corner.bottom-right');

        if (
            !shell
            || !topCorner
            || !bottomCorner
        ) {
            return;
        }

        const shellRect =
            shell.getBoundingClientRect();

        const topRect =
            topCorner.getBoundingClientRect();

        const bottomRect =
            bottomCorner.getBoundingClientRect();

        const centerX =
            shellRect.left + (shellRect.width / 2);

        const centerY =
            shellRect.top + (shellRect.height / 2);

        const topCenterX =
            topRect.left + (topRect.width / 2);

        const topCenterY =
            topRect.top + (topRect.height / 2);

        const bottomCenterX =
            bottomRect.left + (bottomRect.width / 2);

        const bottomCenterY =
            bottomRect.top + (bottomRect.height / 2);

        authPage?.style.setProperty(
            '--fold-top-x',
            (centerX - topCenterX) + 'px'
        );

        authPage?.style.setProperty(
            '--fold-top-y',
            (centerY - topCenterY) + 'px'
        );

        authPage?.style.setProperty(
            '--fold-bottom-x',
            (centerX - bottomCenterX) + 'px'
        );

        authPage?.style.setProperty(
            '--fold-bottom-y',
            (centerY - bottomCenterY) + 'px'
        );
    }

    function playFoldEntry() {
        if (!authPage) {
            return;
        }

        let from = null;

        try {
            from =
                window.sessionStorage.getItem(
                    authFoldStorageKey
                );

            window.sessionStorage.removeItem(
                authFoldStorageKey
            );
        } catch (error) {
            from = null;
        }

        if (
            from !== 'login'
            && from !== 'register'
        ) {
            return;
        }

        setFoldVectors();

        authPage.classList.add(
            'is-folding-in'
        );

        window.setTimeout(
            function () {
                authPage.classList.remove(
                    'is-folding-in'
                );
            },
            460
        );
    }

    function navigateWithFold(
        link,
        destination
    ) {
        const currentKind =
            currentAuthPageKind();

        const destinationKind =
            pageKindFromUrl(
                destination
            );

        if (
            !authPage
            || !currentKind
            || !destinationKind
            || currentKind === destinationKind
        ) {
            window.location.assign(
                destination
            );

            return;
        }

        setFoldVectors();

        try {
            window.sessionStorage.setItem(
                authFoldStorageKey,
                currentKind
            );
        } catch (error) {
            // Navigatie mag niet blokkeren.
        }

        link.classList.add(
            'is-switching'
        );

        authPage.classList.add(
            'is-folding-out'
        );

        window.setTimeout(
            function () {
                window.location.assign(
                    destination
                );
            },
            400
        );
    }

    /*
     * V4 clickhandler onderscheppen met capture=true zodat de nieuwe
     * fold-animatie de oude schuifanimatie vervangt.
     */
    authSwitchLinks.forEach(
        function (link) {
            link.addEventListener(
                'click',
                function (event) {
                    if (
                        event.defaultPrevented
                        || event.button !== 0
                        || event.metaKey
                        || event.ctrlKey
                        || event.shiftKey
                        || event.altKey
                    ) {
                        return;
                    }

                    const destination =
                        link.getAttribute(
                            'href'
                        );

                    const kind =
                        destination
                            ? pageKindFromUrl(
                                destination
                            )
                            : null;

                    if (
                        kind !== 'login'
                        && kind !== 'register'
                    ) {
                        return;
                    }

                    event.preventDefault();
                    event.stopImmediatePropagation();

                    navigateWithFold(
                        link,
                        destination
                    );
                },
                true
            );
        }
    );

    window.addEventListener(
        'resize',
        setFoldVectors
    );

    window.requestAnimationFrame(
        function () {
            setFoldVectors();
            playFoldEntry();
        }
    );

    /*
     * Voorkom dat autofocus/browser scroll-restoration de bovenkant van
     * de glassy authpagina onder de vaste header schuift.
     */
    try {
        if ('scrollRestoration' in history) {
            history.scrollRestoration = 'manual';
        }

        if (!window.location.hash) {
            window.scrollTo(0, 0);
        }
    } catch (error) {
        // Geen blokkade voor authenticatie.
    }

    const authTransitionKey =
        'mashal_auth_success_pending';

    function markAuthTransition(source) {
        try {
            window.localStorage.setItem(
                authTransitionKey,
                JSON.stringify({
                    source:
                        String(source || 'login'),
                    createdAt:
                        Date.now(),
                })
            );
        } catch (error) {
            // Login moet blijven werken als localStorage niet beschikbaar is.
        }
    }

    function clearAuthTransition() {
        try {
            window.localStorage.removeItem(
                authTransitionKey
            );
        } catch (error) {
            // Geen blokkade voor authenticatie.
        }
    }

    @if ($errors->any() || session('error'))
        clearAuthTransition();
    @endif

    document
        .querySelectorAll('[data-toggle-password]')
        .forEach(function (button) {
            button.addEventListener('click', function () {
                const input =
                    document.getElementById(
                        button.getAttribute('data-toggle-password')
                    );

                if (!input) {
                    return;
                }

                const hidden =
                    input.type === 'password';

                input.type =
                    hidden
                        ? 'text'
                        : 'password';

                button.textContent =
                    hidden
                        ? 'Verbergen'
                        : 'Tonen';

                button.setAttribute(
                    'aria-pressed',
                    hidden
                        ? 'true'
                        : 'false'
                );
            });
        });

    const authTabs =
        Array.from(
            document.querySelectorAll('[data-auth-tab]')
        );

    const authPanels =
        Array.from(
            document.querySelectorAll('[data-auth-panel]')
        );

    function selectAuthMethod(name) {
        authTabs.forEach(function (tab) {
            const active =
                tab.dataset.authTab === name;

            tab.classList.toggle(
                'active',
                active
            );

            tab.setAttribute(
                'aria-selected',
                active
                    ? 'true'
                    : 'false'
            );
        });

        authPanels.forEach(function (panel) {
            const active =
                panel.dataset.authPanel === name;

            panel.classList.toggle(
                'active',
                active
            );

            panel.hidden =
                !active;
        });
    }

    authTabs.forEach(function (tab) {
        tab.addEventListener(
            'click',
            function () {
                selectAuthMethod(
                    tab.dataset.authTab
                );
            }
        );
    });

    const securityContextUrl =
        @json(route('login-security.context'));

    const csrfToken =
        @json(csrf_token());

    const preciseLocationEnabled =
        @json(
            (bool) config(
                'login-security.precise_location.enabled',
                true
            )
        );

    const geolocationTimeout =
        {{ max(
            1000,
            (int) config(
                'login-security.precise_location.timeout_ms',
                10000
            )
        ) }};

    const geolocationMaximumAge =
        {{ max(
            0,
            (int) config(
                'login-security.precise_location.maximum_age_ms',
                60000
            )
        ) }};

    function getBrowserTimezone() {
        try {
            return (
                Intl
                    .DateTimeFormat()
                    .resolvedOptions()
                    .timeZone
                || null
            );
        } catch (error) {
            return null;
        }
    }

    async function getLocationPermissionState() {
        if (
            !navigator.permissions
            || typeof navigator.permissions.query !== 'function'
        ) {
            return 'prompt';
        }

        try {
            const status =
                await navigator.permissions.query({
                    name: 'geolocation'
                });

            if (
                status
                && ['granted','denied','prompt'].includes(status.state)
            ) {
                return status.state;
            }
        } catch (error) {
            return 'prompt';
        }

        return 'prompt';
    }

    async function getPreciseLocation() {
        const base = {
            latitude: null,
            longitude: null,
            location_accuracy: null,
            location_permission: 'unknown',
        };

        if (!preciseLocationEnabled) {
            return {
                ...base,
                location_permission: 'unavailable',
            };
        }

        if (
            !navigator.geolocation
            || typeof navigator.geolocation.getCurrentPosition !== 'function'
        ) {
            return {
                ...base,
                location_permission: 'unsupported',
            };
        }

        const initialPermission =
            await getLocationPermissionState();

        if (initialPermission === 'denied') {
            return {
                ...base,
                location_permission: 'denied',
            };
        }

        /*
         * Authenticatie mag nooit wachten op een nieuwe browser-popup.
         * Alleen locatie ophalen wanneer toestemming al eerder is gegeven.
         */
        if (initialPermission !== 'granted') {
            return {
                ...base,
                location_permission: initialPermission,
            };
        }

        return new Promise(function (resolve) {
            navigator.geolocation.getCurrentPosition(
                function (position) {
                    const coords =
                        position && position.coords
                            ? position.coords
                            : null;

                    if (!coords) {
                        resolve({
                            ...base,
                            location_permission: 'unavailable',
                        });

                        return;
                    }

                    const latitude =
                        Number(coords.latitude);

                    const longitude =
                        Number(coords.longitude);

                    const accuracy =
                        Number(coords.accuracy);

                    if (
                        !Number.isFinite(latitude)
                        || !Number.isFinite(longitude)
                    ) {
                        resolve({
                            ...base,
                            location_permission: 'unavailable',
                        });

                        return;
                    }

                    resolve({
                        latitude,
                        longitude,
                        location_accuracy:
                            Number.isFinite(accuracy)
                                ? Math.max(0, accuracy)
                                : null,
                        location_permission: 'granted',
                    });
                },
                function (error) {
                    let permission =
                        initialPermission === 'prompt'
                            ? 'unavailable'
                            : initialPermission;

                    if (error && error.code === 1) {
                        permission = 'denied';
                    }

                    resolve({
                        ...base,
                        location_permission: permission,
                    });
                },
                {
                    enableHighAccuracy: false,
                    timeout: Math.min(1500, geolocationTimeout),
                    maximumAge: Math.max(120000, geolocationMaximumAge),
                }
            );
        });
    }

    async function collectLoginSecurityContext() {
        const location =
            await getPreciseLocation();

        return {
            browser_timezone:
                getBrowserTimezone(),

            latitude:
                location.latitude,

            longitude:
                location.longitude,

            location_accuracy:
                location.location_accuracy,

            location_permission:
                location.location_permission,
        };
    }

    async function storeLoginSecurityContext() {
        try {
            const context =
                await collectLoginSecurityContext();

            const response =
                await fetch(
                    securityContextUrl,
                    {
                        method: 'POST',
                        credentials: 'same-origin',
                        keepalive: true,
                        headers: {
                            'Accept': 'application/json',
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': csrfToken,
                            'X-Requested-With': 'XMLHttpRequest',
                        },
                        body:
                            JSON.stringify(context),
                    }
                );

            return response.ok;
        } catch (error) {
            return false;
        }
    }

    /*
    |--------------------------------------------------------------------------
    | Login security context - non-blocking
    |--------------------------------------------------------------------------
    | De securitycontext wordt vooraf op idle opgeslagen. Formulieren en OAuth
    | wachten niet meer op GPS of een extra request.
    */

    function scheduleSecurityContext() {
        const run = function () {
            void storeLoginSecurityContext();
        };

        if ('requestIdleCallback' in window) {
            window.requestIdleCallback(
                run,
                { timeout: 850 }
            );
        } else {
            window.setTimeout(run, 180);
        }
    }

    scheduleSecurityContext();

    document
        .querySelectorAll(
            'form[data-login-security-form][data-auth-transition-form]'
        )
        .forEach(function (form) {
            form.addEventListener(
                'submit',
                function () {
                    markAuthTransition(
                        form.getAttribute('action')
                        || 'login-form'
                    );

                    const submit =
                        form.querySelector('[type="submit"]');

                    if (!submit) {
                        return;
                    }

                    submit.disabled = true;
                    submit.dataset.originalText =
                        submit.dataset.originalText
                        || submit.textContent.trim();

                    submit.textContent =
                        'Bezig…';
                }
            );
        });

    document
        .querySelectorAll(
            'a[data-login-security-oauth][data-auth-transition-link]'
        )
        .forEach(function (link) {
            link.addEventListener(
                'click',
                function () {
                    const destination =
                        link.getAttribute('href');

                    if (destination) {
                        markAuthTransition(destination);
                    }
                }
            );
        });

    window.addEventListener(
        'pageshow',
        function () {
            document
                .querySelectorAll('form[data-login-security-form][data-auth-transition-form]')
                .forEach(function (form) {
                    delete form.dataset.loginSecuritySubmitting;

                    const submit =
                        form.querySelector('[type="submit"]');

                    if (!submit) {
                        return;
                    }

                    submit.disabled = false;

                    if (submit.dataset.originalText) {
                        submit.textContent =
                            submit.dataset.originalText;
                    }
                });

            document
                .querySelectorAll('a[data-login-security-oauth][data-auth-transition-link]')
                .forEach(function (link) {
                    delete link.dataset.loginSecurityOpening;
                    link.removeAttribute('aria-busy');
                });
        }
    );
});
</script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    'use strict';

    /*
    |--------------------------------------------------------------------------
    | Telegram Mini App launcher
    |--------------------------------------------------------------------------
    | Op telefoon proberen we eerst rechtstreeks Telegram te openen.
    | Lukt dat niet, dan gebruiken we de officiële t.me-link als fallback.
    */
    const telegramLinks =
        Array.from(
            document.querySelectorAll(
                '[data-telegram-mini-app]'
            )
        );

    if (telegramLinks.length === 0) {
        return;
    }

    const looksLikeMobile =
        /Android|iPhone|iPad|iPod|Mobile/i.test(
            window.navigator.userAgent || ''
        )
        || (
            window.matchMedia
            && window.matchMedia('(pointer: coarse)').matches
        );

    telegramLinks.forEach(function (link) {
        link.addEventListener(
            'click',
            function (event) {
                if (!looksLikeMobile) {
                    return;
                }

                const username =
                    (link.dataset.telegramBot || '')
                        .trim()
                        .replace(/^@+/, '');

                const fallbackUrl =
                    link.getAttribute('href');

                if (
                    !username
                    || !fallbackUrl
                ) {
                    return;
                }

                event.preventDefault();

                const deepLink =
                    'tg://resolve?domain='
                    + encodeURIComponent(username)
                    + '&startapp=login';

                let fallbackTimer = null;
                let pageHidden = false;

                const handleVisibility = function () {
                    if (!document.hidden) {
                        return;
                    }

                    pageHidden = true;

                    if (fallbackTimer !== null) {
                        window.clearTimeout(
                            fallbackTimer
                        );

                        fallbackTimer = null;
                    }

                    document.removeEventListener(
                        'visibilitychange',
                        handleVisibility
                    );
                };

                document.addEventListener(
                    'visibilitychange',
                    handleVisibility
                );

                fallbackTimer =
                    window.setTimeout(
                        function () {
                            document.removeEventListener(
                                'visibilitychange',
                                handleVisibility
                            );

                            if (!pageHidden) {
                                window.location.assign(
                                    fallbackUrl
                                );
                            }
                        },
                        1200
                    );

                try {
                    window.location.assign(
                        deepLink
                    );
                } catch (error) {
                    if (fallbackTimer !== null) {
                        window.clearTimeout(
                            fallbackTimer
                        );
                    }

                    document.removeEventListener(
                        'visibilitychange',
                        handleVisibility
                    );

                    window.location.assign(
                        fallbackUrl
                    );
                }
            }
        );
    });
});
</script>

@endpush
