@extends('layouts.site-layout')

@section('title', 'Mashal Studio | ' . __('Contact'))

@push('styles')
<style>

    .ms-contact {
        --mc-bg:#070b08;--mc-panel:#0d1510;--mc-panel-2:#111c15;--mc-line:rgba(195,225,201,.13);
        --mc-text:#f2f7f1;--mc-muted:#9ba99e;--mc-green:#a4e7b1;--mc-green-strong:#63bd7d;
        position:relative;isolation:isolate;overflow:hidden;min-height:80vh;padding:clamp(58px,8vw,112px) 0 96px;
        color:var(--mc-text);background:radial-gradient(ellipse at 82% 8%,rgba(68,155,91,.19),transparent 34rem),
        radial-gradient(ellipse at 8% 52%,rgba(39,112,64,.13),transparent 30rem),var(--mc-bg);
    }
    .ms-contact:before{position:absolute;z-index:-1;inset:0;content:"";pointer-events:none;opacity:.17;
        background-image:linear-gradient(rgba(220,255,226,.045) 1px,transparent 1px),linear-gradient(90deg,rgba(220,255,226,.045) 1px,transparent 1px);
        background-size:64px 64px;mask-image:linear-gradient(to bottom,#000,transparent 82%)}
    .ms-contact:after{position:absolute;z-index:-1;top:3%;right:-190px;width:460px;height:460px;border:1px solid rgba(164,231,177,.10);
        border-radius:50%;box-shadow:0 0 0 42px rgba(164,231,177,.018),0 0 0 88px rgba(164,231,177,.014);content:"";pointer-events:none}
    .ms-contact-shell{width:min(1160px,calc(100% - 52px));margin:0 auto}
    .ms-contact-hero{position:relative;display:flex;align-items:flex-end;justify-content:space-between;gap:32px;margin-bottom:48px}
    .ms-contact-eyebrow{display:inline-flex;align-items:center;gap:11px;margin-bottom:24px;color:var(--mc-green);font-size:10px;font-weight:800;letter-spacing:.23em;text-transform:uppercase}
    .ms-contact-eyebrow:before{width:32px;height:1px;content:"";background:var(--mc-green)}
    .ms-contact-title{max-width:780px;margin:0;color:var(--mc-text);font-size:clamp(48px,7.6vw,88px);font-weight:760;letter-spacing:-.075em;line-height:.91}
    .ms-contact-title span{display:block;margin-top:8px;color:var(--mc-green);font-weight:650}
    .ms-contact-lead{max-width:560px;margin:25px 0 0;color:#a6b3a8;font-size:14px;line-height:1.9}
    .ms-contact-status{display:inline-flex;flex:0 0 auto;align-items:center;gap:10px;margin-bottom:8px;padding:12px 16px;border:1px solid rgba(164,231,177,.2);
        border-radius:999px;background:rgba(99,189,125,.075);color:#c8efd0;font-size:10px;font-weight:700;letter-spacing:.025em;white-space:nowrap;backdrop-filter:blur(12px)}
    .ms-contact-status:before{width:7px;height:7px;border-radius:50%;content:"";background:#8ee5a0;box-shadow:0 0 0 5px rgba(142,229,160,.12)}
    .ms-contact-layout{display:grid;grid-template-columns:minmax(0,1.58fr) minmax(270px,.72fr);align-items:start;gap:22px}
    .ms-contact-form-panel,.ms-contact-info-card{position:relative;border:1px solid var(--mc-line);border-radius:24px;
        background:linear-gradient(145deg,rgba(255,255,255,.052),rgba(255,255,255,.012) 55%),var(--mc-panel);
        box-shadow:0 28px 80px rgba(0,0,0,.28),inset 0 1px rgba(255,255,255,.035);backdrop-filter:blur(18px)}
    .ms-contact-form-panel{padding:clamp(25px,4vw,43px)}
    .ms-contact-form-panel:before{position:absolute;top:-1px;left:34px;width:100px;height:2px;border-radius:2px;background:linear-gradient(90deg,var(--mc-green),transparent);content:""}
    .ms-contact-form-heading{display:flex;align-items:flex-start;justify-content:space-between;gap:18px;margin-bottom:31px}
    .ms-contact-form-heading h2,.ms-contact-info-card h2{margin:0;color:var(--mc-text);font-size:21px;font-weight:720;letter-spacing:-.045em}
    .ms-contact-form-heading p{margin:9px 0 0;color:var(--mc-muted);font-size:12px;line-height:1.8}
    .ms-contact-required{padding:8px 11px;border:1px solid var(--mc-line);border-radius:999px;color:#b1beb4;font-size:9px;white-space:nowrap}
    .ms-contact-alert{display:flex;gap:11px;margin:0 0 22px;padding:14px 16px;border:1px solid transparent;border-radius:13px;font-size:12px;line-height:1.65}
    .ms-contact-alert-success{border-color:rgba(92,190,119,.3);background:rgba(55,142,79,.13);color:#bcebc6}
    .ms-contact-alert-error{border-color:rgba(239,100,100,.27);background:rgba(170,52,52,.12);color:#ffbaba}
    .ms-contact-form-grid{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:22px 17px}
    .ms-contact-field-full{grid-column:1/-1}
    .ms-contact-field label{display:block;margin:0 0 10px;color:#dce8de;font-size:11px;font-weight:720;letter-spacing:.025em}
    .ms-contact-field label span{color:#829087;font-weight:500}
    .ms-contact-input,.ms-contact-textarea{display:block;width:100%;box-sizing:border-box;border:1px solid rgba(210,235,215,.13);border-radius:12px;outline:none;
        background:rgba(3,8,5,.48);color:#f4f8f3;font:inherit;font-size:13px;transition:border-color .22s,box-shadow .22s,background .22s}
    .ms-contact-input{min-height:53px;padding:0 16px}
    .ms-contact-textarea{min-height:174px;padding:16px;resize:vertical;line-height:1.75}
    .ms-contact-input::placeholder,.ms-contact-textarea::placeholder{color:#657369}
    .ms-contact-input:focus,.ms-contact-textarea:focus{border-color:rgba(164,231,177,.75);background:rgba(8,19,11,.88);box-shadow:0 0 0 4px rgba(105,190,128,.11),0 8px 25px rgba(0,0,0,.12)}
    .ms-contact-input.is-invalid,.ms-contact-textarea.is-invalid{border-color:rgba(255,112,112,.75)}
    .ms-contact-error{margin-top:7px;color:#ff9f9f;font-size:11px;line-height:1.5}
    .ms-contact-form-footer{display:flex;align-items:center;justify-content:space-between;gap:18px;margin-top:25px}
    .ms-contact-privacy-note{max-width:300px;margin:0;color:#87968b;font-size:10px;line-height:1.75}
    .ms-contact-submit{display:inline-flex;align-items:center;justify-content:center;gap:13px;min-height:52px;padding:0 23px;border:1px solid rgba(195,245,205,.38);
        border-radius:12px;background:linear-gradient(125deg,#b2edbb,#72ca88 72%,#5bb875);box-shadow:0 12px 30px rgba(65,159,91,.2),inset 0 1px rgba(255,255,255,.45);
        color:#07130a;cursor:pointer;font-size:11px;font-weight:850;letter-spacing:.015em;transition:transform .22s,box-shadow .22s,filter .22s}
    .ms-contact-submit:hover{transform:translateY(-3px);box-shadow:0 17px 36px rgba(65,159,91,.3);filter:brightness(1.04)}
    .ms-contact-submit:active{transform:translateY(-1px)}
    .ms-contact-submit:focus-visible{outline:2px solid #d2f7d8;outline-offset:4px}
    .ms-contact-submit svg{width:16px;height:16px;transition:transform .2s}
    .ms-contact-submit:hover svg{transform:translateX(3px)}
    .ms-contact-aside{display:grid;gap:15px}
    .ms-contact-info-card{padding:24px;overflow:hidden}
    .ms-contact-info-card h2{margin-bottom:11px;font-size:15px}
    .ms-contact-info-card p{margin:0;color:var(--mc-muted);font-size:11px;line-height:1.85}
    .ms-contact-email{display:block;margin-top:16px;color:var(--mc-green);font-size:12px;font-weight:750;overflow-wrap:anywhere;text-decoration:none}
    .ms-contact-email:hover{color:#c1f2ca;text-decoration:underline;text-underline-offset:4px}
    .ms-contact-divider{height:1px;margin:19px 0;background:var(--mc-line)}
    .ms-contact-help-list{display:grid;gap:14px;margin:17px 0 0;padding:0;list-style:none}
    .ms-contact-help-list li{display:flex;align-items:flex-start;gap:11px;color:#c5d0c7;font-size:11px;line-height:1.6}
    .ms-contact-help-list li:before{flex:0 0 auto;width:7px;height:7px;margin-top:5px;border-radius:2px;content:"";background:var(--mc-green);box-shadow:0 0 0 4px rgba(164,231,177,.09);transform:rotate(45deg)}
    .ms-contact-security{border-color:rgba(164,231,177,.2);background:radial-gradient(ellipse at 100% 0,rgba(80,160,100,.14),transparent 70%),linear-gradient(145deg,rgba(72,143,91,.10),rgba(255,255,255,.015)),var(--mc-panel)}
    .ms-contact-security .ms-contact-email{display:inline;margin-top:0;font-size:inherit}
    .ms-contact-bottom{display:flex;align-items:center;justify-content:space-between;gap:20px;margin-top:21px;padding:19px 22px;border:1px solid var(--mc-line);border-radius:15px;
        background:rgba(255,255,255,.018);color:#8e9b91;font-size:10px;line-height:1.75}
    .ms-contact-bottom a{color:#b8eac2;text-decoration:none;white-space:nowrap}
    .ms-contact-bottom a:hover{text-decoration:underline;text-underline-offset:4px}
    @media(max-width:900px){.ms-contact-hero{display:block}.ms-contact-status{margin-top:24px}.ms-contact-layout{grid-template-columns:1fr}.ms-contact-aside{grid-template-columns:repeat(2,minmax(0,1fr))}.ms-contact-security{grid-column:1/-1}}
    @media(max-width:600px){.ms-contact{padding:48px 0 65px}.ms-contact-shell{width:calc(100% - 28px)}.ms-contact-title{font-size:clamp(46px,13vw,64px)}
        .ms-contact-lead{font-size:13px}.ms-contact-hero{margin-bottom:32px}.ms-contact-form-panel{padding:23px 17px;border-radius:19px}
        .ms-contact-form-heading{display:block}.ms-contact-required{display:inline-flex;margin-top:15px}.ms-contact-form-grid,.ms-contact-aside{grid-template-columns:1fr}
        .ms-contact-field-full,.ms-contact-security{grid-column:auto}.ms-contact-form-footer,.ms-contact-bottom{align-items:stretch;flex-direction:column}
        .ms-contact-submit{width:100%}.ms-contact-bottom a{white-space:normal}.ms-contact-info-card{padding:21px}}
    @media(prefers-reduced-motion:reduce){.ms-contact *,.ms-contact *:before,.ms-contact *:after{scroll-behavior:auto!important;transition-duration:.01ms!important;animation-duration:.01ms!important;animation-iteration-count:1!important}}


    /* Reference-inspired centered signup/contact composition */
    .ms-contact{min-height:100vh;padding:38px 0 42px;background:
      linear-gradient(115deg,rgba(8,10,20,.78),rgba(17,12,30,.66)),
      radial-gradient(ellipse at 18% 18%,rgba(42,95,130,.42),transparent 42%),
      radial-gradient(ellipse at 85% 78%,rgba(112,42,74,.32),transparent 38%),
      linear-gradient(135deg,#182637,#392638 52%,#172b39)}
    .ms-contact:before{opacity:.08;background-size:48px 48px}
    .ms-contact:after{display:none}
    .ms-contact-shell{width:min(100% - 32px,620px)}
    .ms-contact-hero{display:block;text-align:center;margin:0 auto 25px}
    .ms-contact-eyebrow{justify-content:center;margin-bottom:12px;font-size:9px;letter-spacing:.28em}
    .ms-contact-eyebrow:before{display:none}
    .ms-contact-title{max-width:none;font-size:clamp(29px,5vw,39px);font-weight:600;letter-spacing:.22em;line-height:1.2;text-transform:uppercase}
    .ms-contact-title span{display:inline;margin:0;color:#fff;font-weight:600}
    .ms-contact-lead{max-width:440px;margin:12px auto 0;color:rgba(255,255,255,.72);font-size:12px;line-height:1.7}
    .ms-contact-status{display:none}
    .ms-contact-layout{display:block}
    .ms-contact-form-panel{width:min(100%,430px);box-sizing:border-box;margin:0 auto;padding:30px 29px 27px;border:0;border-radius:0;
      background:linear-gradient(112deg,#e51c2a 0%,#a52c64 47%,#168fe0 100%);
      box-shadow:0 24px 70px rgba(0,0,0,.38);backdrop-filter:none}
    .ms-contact-form-panel:before{display:none}
    .ms-contact-form-heading{display:block;margin-bottom:24px;text-align:center}
    .ms-contact-form-heading h2{color:#fff;font-size:19px;font-weight:500;letter-spacing:.08em}
    .ms-contact-form-heading p{margin:8px auto 0;max-width:310px;color:rgba(255,255,255,.78);font-size:11px}
    .ms-contact-required{display:inline-block;margin-top:12px;border-color:rgba(255,255,255,.25);color:rgba(255,255,255,.85)}
    .ms-contact-form-grid{grid-template-columns:1fr;gap:15px}
    .ms-contact-field-full{grid-column:auto}
    .ms-contact-field label{margin-bottom:6px;color:#fff;font-size:10px;font-weight:600;letter-spacing:.04em}
    .ms-contact-input,.ms-contact-textarea{min-height:43px;padding:0 3px;border:0;border-bottom:1px solid rgba(255,255,255,.66);border-radius:0;
      background:transparent;color:#fff;font-size:12px;box-shadow:none}
    .ms-contact-textarea{min-height:84px;padding:10px 3px;resize:vertical}
    .ms-contact-input::placeholder,.ms-contact-textarea::placeholder{color:rgba(255,255,255,.7)}
    .ms-contact-input:focus,.ms-contact-textarea:focus{border-color:#fff;background:rgba(255,255,255,.08);box-shadow:0 2px 0 rgba(255,255,255,.9)}
    .ms-contact-input.is-invalid,.ms-contact-textarea.is-invalid{border-color:#ffe1e1}
    .ms-contact-error{color:#fff1f1;font-size:10px}
    .ms-contact-alert{padding:10px 12px;border-radius:2px;background:rgba(20,20,30,.22);color:#fff;font-size:11px}
    .ms-contact-alert-success,.ms-contact-alert-error{border-color:rgba(255,255,255,.35);color:#fff}
    .ms-contact-form-footer{display:block;margin-top:20px;text-align:center}
    .ms-contact-privacy-note{max-width:100%;margin:0 auto 15px;color:rgba(255,255,255,.78);font-size:9px}
    .ms-contact-submit{width:100%;min-height:43px;border:0;border-radius:0;background:#f3f3f3;box-shadow:none;color:#34343b;font-size:11px;font-weight:600}
    .ms-contact-submit:hover{transform:translateY(-2px);background:#fff;box-shadow:0 8px 20px rgba(0,0,0,.15)}
    .ms-contact-aside{display:none}
    .ms-contact-bottom{width:min(100%,430px);box-sizing:border-box;margin:17px auto 0;padding:0;border:0;background:transparent;color:rgba(255,255,255,.72);font-size:9px;text-align:center}
    .ms-contact-bottom a{color:#fff}
    @media(max-width:600px){.ms-contact{padding:30px 0 32px}.ms-contact-shell{width:calc(100% - 28px)}
      .ms-contact-title{font-size:clamp(24px,7vw,32px);letter-spacing:.15em}
      .ms-contact-form-panel{padding:26px 22px 23px}.ms-contact-form-footer{display:block}
      .ms-contact-bottom{align-items:center;flex-direction:column;gap:8px}}


    /* Full-page art direction: background, heading, form, support panels and footer */
    .ms-contact{
      position:relative;min-height:calc(100vh - var(--studio-header-height,78px));padding:clamp(42px,6vw,78px) 0 34px;
      background:
        linear-gradient(110deg,rgba(13,17,31,.72),rgba(25,17,34,.58) 48%,rgba(13,27,39,.72)),
        radial-gradient(ellipse at 12% 18%,rgba(71,130,158,.42),transparent 38%),
        radial-gradient(ellipse at 88% 26%,rgba(169,61,88,.30),transparent 34%),
        radial-gradient(ellipse at 52% 100%,rgba(26,104,121,.32),transparent 48%),
        linear-gradient(135deg,#182637 0%,#493044 48%,#173444 100%);
    }
    .ms-contact:before{opacity:.13;background-size:58px 58px;mask-image:linear-gradient(to bottom,#000,transparent 95%)}
    .ms-contact:after{display:block;top:15%;right:-10%;width:520px;height:520px;border-color:rgba(255,255,255,.07);box-shadow:0 0 0 55px rgba(255,255,255,.018),0 0 0 110px rgba(255,255,255,.012)}
    .ms-contact-shell{width:min(1120px,calc(100% - 44px))}
    .ms-contact-hero{margin:0 auto 34px;text-align:center}
    .ms-contact-eyebrow{justify-content:center;margin-bottom:14px;color:#f5c6d1;letter-spacing:.28em}
    .ms-contact-eyebrow:before{display:none}
    .ms-contact-title{max-width:none;font-size:clamp(34px,5vw,54px);font-weight:550;letter-spacing:.17em;line-height:1.15;text-transform:uppercase}
    .ms-contact-title span{display:inline;margin:0;color:#fff;font-weight:550}
    .ms-contact-lead{max-width:620px;margin:14px auto 0;color:rgba(255,255,255,.76);font-size:13px;line-height:1.85}
    .ms-contact-status{display:none}
    .ms-contact-layout{display:grid;grid-template-columns:minmax(0,1.15fr) minmax(270px,.72fr);align-items:stretch;gap:20px}
    .ms-contact-form-panel{width:100%;max-width:none;margin:0;padding:clamp(26px,4vw,40px);border:1px solid rgba(255,255,255,.16);border-radius:3px;
      background:linear-gradient(112deg,rgba(229,28,42,.96),rgba(157,43,100,.97) 48%,rgba(22,143,224,.96));
      box-shadow:0 28px 80px rgba(0,0,0,.36);backdrop-filter:blur(10px)}
    .ms-contact-form-panel:before{display:none}
    .ms-contact-form-heading{display:block;margin-bottom:26px;text-align:left}
    .ms-contact-form-heading h2{color:#fff;font-size:22px;font-weight:550;letter-spacing:.06em}
    .ms-contact-form-heading p{max-width:440px;margin:9px 0 0;color:rgba(255,255,255,.82);font-size:11px}
    .ms-contact-required{display:inline-block;margin-top:12px;border-color:rgba(255,255,255,.32);color:rgba(255,255,255,.9)}
    .ms-contact-form-grid{grid-template-columns:repeat(2,minmax(0,1fr));gap:20px 17px}
    .ms-contact-field-full{grid-column:1/-1}
    .ms-contact-field label{margin-bottom:7px;color:#fff;font-size:10px;font-weight:650;letter-spacing:.04em}
    .ms-contact-input,.ms-contact-textarea{min-height:47px;padding:0 4px;border:0;border-bottom:1px solid rgba(255,255,255,.72);border-radius:0;background:rgba(255,255,255,.035);color:#fff;font-size:12px}
    .ms-contact-textarea{min-height:112px;padding:11px 4px;resize:vertical}
    .ms-contact-input::placeholder,.ms-contact-textarea::placeholder{color:rgba(255,255,255,.72)}
    .ms-contact-input:focus,.ms-contact-textarea:focus{border-color:#fff;background:rgba(255,255,255,.10);box-shadow:0 2px 0 rgba(255,255,255,.92)}
    .ms-contact-input.is-invalid,.ms-contact-textarea.is-invalid{border-color:#ffe1e1}
    .ms-contact-error{color:#fff1f1;font-size:10px}
    .ms-contact-alert{padding:11px 13px;border-radius:3px;background:rgba(18,20,34,.25);color:#fff;font-size:11px}
    .ms-contact-alert-success,.ms-contact-alert-error{border-color:rgba(255,255,255,.4);color:#fff}
    .ms-contact-form-footer{align-items:center;margin-top:22px}
    .ms-contact-privacy-note{color:rgba(255,255,255,.82);font-size:9px}
    .ms-contact-submit{min-height:46px;padding:0 22px;border:0;border-radius:2px;background:#f4f4f4;box-shadow:0 8px 24px rgba(0,0,0,.16);color:#34343b;font-size:11px;font-weight:650}
    .ms-contact-submit:hover{transform:translateY(-2px);background:#fff;box-shadow:0 12px 28px rgba(0,0,0,.22)}
    .ms-contact-aside{display:grid;grid-template-columns:1fr;gap:14px}
    .ms-contact-info-card{padding:24px;border:1px solid rgba(255,255,255,.16);border-radius:3px;background:rgba(13,20,34,.65);box-shadow:0 18px 45px rgba(0,0,0,.2);backdrop-filter:blur(14px)}
    .ms-contact-info-card h2{color:#fff;font-size:15px;letter-spacing:.025em}
    .ms-contact-info-card p{color:rgba(255,255,255,.72);font-size:11px}
    .ms-contact-email{color:#f4c8d2;font-size:12px}
    .ms-contact-email:hover{color:#fff}
    .ms-contact-divider{background:rgba(255,255,255,.16)}
    .ms-contact-help-list{gap:12px}
    .ms-contact-help-list li{color:rgba(255,255,255,.85);font-size:10px}
    .ms-contact-help-list li:before{background:#f0a8bc;box-shadow:0 0 0 4px rgba(240,168,188,.12)}
    .ms-contact-security{grid-column:auto;background:linear-gradient(145deg,rgba(20,66,84,.72),rgba(13,20,34,.72))}
    .ms-contact-bottom{width:100%;margin:22px auto 0;padding:15px 0 0;border:0;border-top:1px solid rgba(255,255,255,.17);border-radius:0;background:transparent;color:rgba(255,255,255,.7);font-size:9px}
    .ms-contact-bottom a{color:#fff}
    @media(max-width:850px){.ms-contact-layout{grid-template-columns:1fr}.ms-contact-aside{grid-template-columns:repeat(2,minmax(0,1fr))}.ms-contact-security{grid-column:1/-1}}
    @media(max-width:600px){
      .ms-contact{padding:34px 0 28px}.ms-contact-shell{width:calc(100% - 26px)}
      .ms-contact-title{font-size:clamp(27px,8vw,38px);letter-spacing:.11em}
      .ms-contact-lead{font-size:11px}.ms-contact-form-panel{padding:24px 19px}
      .ms-contact-form-heading h2{font-size:19px}
      .ms-contact-form-grid{grid-template-columns:1fr;gap:15px}
      .ms-contact-field-full{grid-column:auto}
      .ms-contact-aside{grid-template-columns:1fr}
      .ms-contact-security{grid-column:auto}
      .ms-contact-form-footer{display:block;text-align:center}
      .ms-contact-privacy-note{max-width:100%;margin:0 auto 14px}
      .ms-contact-submit{width:100%}
      .ms-contact-bottom{align-items:center;flex-direction:column;gap:7px;text-align:center}
    }

</style>
@endpush

@section('content')
<main class="ms-contact">
    <div class="ms-contact-shell">
        <header class="ms-contact-hero">
            <div>
                <span class="ms-contact-eyebrow">Mashal Studio · Support</span>
                <h1 class="ms-contact-title">{{ __('We horen') }} <span>{{ __('graag van je.') }}</span></h1>
                <p class="ms-contact-lead">
                    {{ __('Een vraag, idee of iets dat niet helemaal werkt? Stuur ons een bericht. We helpen je graag verder met je account, je privacy of alles rondom Mashal Studio.') }}
                </p>
            </div>
            <div class="ms-contact-status">{{ __('Ondersteuning voor Mashal Studio') }}</div>
        </header>

        <div class="ms-contact-layout">
            <section class="ms-contact-form-panel" aria-labelledby="ms-contact-form-title">
                <div class="ms-contact-form-heading">
                    <div>
                        <h2 id="ms-contact-form-title">{{ __('Stuur ons een bericht') }}</h2>
                        <p>{{ __('Vertel ons kort waar je hulp bij nodig hebt. We sturen een ontvangstbevestiging naar je e-mailadres.') }}</p>
                    </div>
                    <span class="ms-contact-required">{{ __('Alle velden zijn verplicht') }}</span>
                </div>

                @if (request()->query('session_expired') === '1')
                    <div class="ms-contact-alert ms-contact-alert-error" role="alert">
                        {{ __('Je sessie was verlopen. Het bericht is niet verzonden. Vul het formulier opnieuw in en probeer het nog een keer.') }}
                    </div>
                @endif

                @if (session('success'))
                    <div class="ms-contact-alert ms-contact-alert-success" role="status" aria-live="polite">
                        {{ session('success') }}
                    </div>
                @endif

                @if (session('error'))
                    <div class="ms-contact-alert ms-contact-alert-error" role="alert">
                        {{ session('error') }}
                    </div>
                @endif

                @if ($errors->any())
                    <div class="ms-contact-alert ms-contact-alert-error" role="alert">
                        {{ __('Controleer de ingevulde gegevens en probeer het opnieuw.') }}
                    </div>
                @endif

                <form method="POST" action="{{ route('contact.send') }}">
                    @csrf
                    <div class="ms-contact-form-grid">
                        <div class="ms-contact-field">
                            <label for="first_name">{{ __('Voornaam') }}</label>
                            <input
                                class="ms-contact-input @error('first_name') is-invalid @enderror"
                                id="first_name"
                                type="text"
                                name="first_name"
                                value="{{ old('first_name', auth()->user()?->first_name ?? auth()->user()?->name) }}"
                                maxlength="100"
                                autocomplete="given-name"
                                placeholder="{{ __('Je voornaam') }}"
                                required
                                @error('first_name') aria-invalid="true" aria-describedby="first_name_error" @enderror
                            >
                            @error('first_name')
                                <div class="ms-contact-error" id="first_name_error">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="ms-contact-field">
                            <label for="last_name">{{ __('Achternaam') }}</label>
                            <input
                                class="ms-contact-input @error('last_name') is-invalid @enderror"
                                id="last_name"
                                type="text"
                                name="last_name"
                                value="{{ old('last_name', auth()->user()?->last_name) }}"
                                maxlength="100"
                                autocomplete="family-name"
                                placeholder="{{ __('Je achternaam') }}"
                                required
                                @error('last_name') aria-invalid="true" aria-describedby="last_name_error" @enderror
                            >
                            @error('last_name')
                                <div class="ms-contact-error" id="last_name_error">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="ms-contact-field ms-contact-field-full">
                            <label for="email">{{ __('E-mailadres') }}</label>
                            <input
                                class="ms-contact-input @error('email') is-invalid @enderror"
                                id="email"
                                type="email"
                                name="email"
                                value="{{ old('email', auth()->user()?->email) }}"
                                maxlength="255"
                                autocomplete="email"
                                placeholder="jij@example.com"
                                required
                                @error('email') aria-invalid="true" aria-describedby="email_error" @enderror
                            >
                            @error('email')
                                <div class="ms-contact-error" id="email_error">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="ms-contact-field ms-contact-field-full">
                            <label for="message">{{ __('Waar kunnen we je mee helpen?') }}</label>
                            <textarea
                                class="ms-contact-textarea @error('message') is-invalid @enderror"
                                id="message"
                                name="message"
                                minlength="10"
                                maxlength="5000"
                                placeholder="{{ __('Omschrijf je vraag of probleem zo duidelijk mogelijk...') }}"
                                required
                                @error('message') aria-invalid="true" aria-describedby="message_error" @enderror
                            >{{ old('message') }}</textarea>
                            @error('message')
                                <div class="ms-contact-error" id="message_error">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="ms-contact-form-footer">
                        <p class="ms-contact-privacy-note">
                            {{ __('Je gegevens worden alleen gebruikt om je bericht te behandelen. Deel nooit je wachtwoord of verificatiecodes.') }}
                        </p>
                        <button class="ms-contact-submit" type="submit">
                            {{ __('Bericht versturen') }}
                            <svg viewBox="0 0 20 20" fill="none" aria-hidden="true">
                                <path d="M3.5 10h12m-5-5 5 5-5 5" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </button>
                    </div>
                </form>
            </section>

            <aside class="ms-contact-aside">
                <section class="ms-contact-info-card">
                    <h2>{{ __('Liever rechtstreeks mailen?') }}</h2>
                    <p>{{ __('Je kunt ons ook rechtstreeks bereiken via e-mail. Vermeld bij voorkeur het e-mailadres van je Mashal Studio-account.') }}</p>
                    <a class="ms-contact-email" href="mailto:mashalhussain203@gmail.com">mashalhussain203@gmail.com</a>
                </section>

                <section class="ms-contact-info-card">
                    <h2>{{ __('Waarmee kunnen we helpen?') }}</h2>
                    <ul class="ms-contact-help-list">
                        <li>{{ __('Account, registratie en inloggen') }}</li>
                        <li>{{ __('TikTok-login, passkeys en beveiliging') }}</li>
                        <li>{{ __('Technische problemen en foutmeldingen') }}</li>
                        <li>{{ __('Privacy en persoonsgegevens') }}</li>
                        <li>{{ __('Feedback, ideeën en suggesties') }}</li>
                    </ul>
                </section>

                <section class="ms-contact-info-card ms-contact-security">
                    <h2>{{ __('Je veiligheid staat voorop') }}</h2>
                    <p>{{ __('Stuur nooit je wachtwoord, Authenticator-code, recoverycode of andere geheime beveiligingsgegevens mee. Voor privacyverzoeken kun je ook ons') }} <a class="ms-contact-email" href="{{ route('privacy') }}">{{ __('Privacybeleid bekijken') }}</a>.</p>
                    <div class="ms-contact-divider"></div>
                    <p>{{ __('We proberen ieder bericht zo snel mogelijk te beoordelen. De reactietijd kan afhangen van de aard van je vraag.') }}</p>
                </section>
            </aside>
        </div>

        <footer class="ms-contact-bottom">
            <span>{{ __('Door contact op te nemen ga je ermee akkoord dat we je gegevens gebruiken om op je verzoek te reageren.') }}</span>
            <a href="{{ route('terms') }}">{{ __('Gebruiksvoorwaarden') }} <span aria-hidden="true">↗</span></a>
        </footer>
    </div>
</main>
@endsection
