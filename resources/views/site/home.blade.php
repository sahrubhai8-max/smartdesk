@extends('layouts.site-layout')

@section('title', 'Mashal Studio | Professionele creatieve tools')

@section(
    'meta_description',
    'Upload JPG, PNG of WEBP-afbeeldingen, bewerk ze in Mashal Studio en bewaar originelen en versies in je persoonlijke workspace.'
)

@push('styles')
<link rel="stylesheet" href="{{ asset('css/mashal-studio-home.css') }}?v=4">
@endpush

@section('content')
<div class="ms-home" id="msHome">
    <div class="ms-scroll-progress" aria-hidden="true">
        <span id="msScrollProgress"></span>
    </div>

    <section class="ms-hero" id="top">
        <div class="ms-hero-orbit" aria-hidden="true"></div>

        <div class="ms-shell">
            <div class="ms-hero-grid">
                <div class="ms-hero-copy" data-reveal>
                    <span class="ms-kicker">
                        {{ __('Mashal Studio · Creative Workspace') }}
                    </span>

                    <h1 class="ms-hero-title">
                        {{ __('Creëer meer.') }}
                        <span class="muted">
                            {{ __('Werk slimmer.') }}
                        </span>
                        <span class="gradient">
                            {{ __('Alles in één studio.') }}
                        </span>
                    </h1>

                    <p class="ms-hero-lead">
                        {{ __('Een professionele werkplek voor je afbeeldingen, video-optimalisatie en live statistieken. Start direct met een upload, werk overzichtelijk en bewaar elke bewerking als een nieuwe versie.') }}
                    </p>

                    <div class="ms-hero-actions">
                        <a
                            class="ms-button ms-button--primary js-magnetic"
                            href="#upload"
                        >
                            {{ __('Start met een afbeelding') }}
                            <span aria-hidden="true">↗</span>
                        </a>

                        @auth
                            @if (\Illuminate\Support\Facades\Route::has('images.index'))
                                <a
                                    class="ms-button ms-button--ghost js-magnetic"
                                    href="{{ route('images.index') }}"
                                >
                                    {{ __('Mijn afbeeldingen') }}
                                </a>
                            @endif
                        @else
                            @if (\Illuminate\Support\Facades\Route::has('register'))
                                <a
                                    class="ms-button ms-button--ghost js-magnetic"
                                    href="{{ route('register') }}"
                                >
                                    {{ __('Gratis account') }}
                                </a>
                            @endif
                        @endauth
                    </div>

                </div>

                <div
                    class="ms-studio-wrap"
                    id="upload"
                    data-reveal="right"
                >
                    <div class="ms-proof ms-proof--upload" data-stagger>
                        <span class="ms-proof-item">JPG · PNG · WEBP</span>
                        <span class="ms-proof-item">{{ __('Maximaal 20 MB') }}</span>
                        <span class="ms-proof-item">{{ __('Versies blijven apart') }}</span>
                    </div>
                    <div class="ms-studio-glow" aria-hidden="true"></div>

                    <div
                        class="ms-studio-card"
                        id="msStudioCard"
                    >
                        <div class="ms-studio-window">
                            <div class="ms-windowbar">
                                <div class="ms-window-dots" aria-hidden="true">
                                    <span class="ms-window-dot"></span>
                                    <span class="ms-window-dot"></span>
                                    <span class="ms-window-dot"></span>
                                </div>

                                <div class="ms-window-title">
                                    Mashal / {{ __('Nieuw project') }}
                                </div>

                                <div class="ms-window-secure">
                                    {{ __('Secure upload') }}
                                </div>
                            </div>

                            <div class="ms-window-body">
                                @if (session('success'))
                                    <div class="ms-alert ms-alert--success">
                                        {{ session('success') }}
                                    </div>
                                @endif

                                @if (session('error'))
                                    <div class="ms-alert ms-alert--error">
                                        {{ session('error') }}
                                    </div>
                                @endif

                                @if ($errors->any())
                                    <div class="ms-alert ms-alert--error">
                                        <strong>{{ __('Upload controleren') }}</strong>

                                        <ul>
                                            @foreach ($errors->all() as $error)
                                                <li>{{ $error }}</li>
                                            @endforeach
                                        </ul>
                                    </div>
                                @endif

                                <form
                                    id="imageUploadForm"
                                    method="POST"
                                    action="{{ route('images.upload') }}"
                                    enctype="multipart/form-data"
                                >
                                    @csrf

                                    <input
                                        class="ms-file-input"
                                        id="imageInput"
                                        type="file"
                                        name="image"
                                        accept="image/jpeg,image/png,image/webp"
                                    >

                                    <div
                                        class="ms-dropzone"
                                        id="imageDropzone"
                                        role="button"
                                        tabindex="0"
                                        aria-label="Selecteer of sleep een afbeelding hierheen"
                                    >
                                        <div class="ms-upload-empty">
                                            <div
                                                class="ms-upload-icon"
                                                id="msUploadIcon"
                                                aria-hidden="true"
                                            >
                                                ↑
                                            </div>

                                            <h2>
                                                {{ __('Drop je afbeelding hier') }}
                                            </h2>

                                            <p>
                                                {{ __('Selecteer een JPG, PNG of WEBP. Je ziet eerst een preview voordat de upload begint.') }}
                                            </p>

                                            <button
                                                class="ms-upload-choose js-magnetic"
                                                id="chooseImageButton"
                                                type="button"
                                            >
                                                {{ __('Kies afbeelding') }}
                                            </button>

                                            <div class="ms-format-row">
                                                <span class="ms-format">JPG</span>
                                                <span class="ms-format">PNG</span>
                                                <span class="ms-format">WEBP</span>
                                                <span class="ms-format">≤ 20 MB</span>
                                            </div>
                                        </div>

                                        <div class="ms-preview">
                                            <div class="ms-preview-frame">
                                                <img
                                                    id="imagePreview"
                                                    src=""
                                                    alt="Voorbeeld van geselecteerde afbeelding"
                                                >

                                                <span
                                                    class="ms-preview-badge"
                                                    id="previewBadge"
                                                >
                                                    {{ __('PREVIEW') }}
                                                </span>
                                            </div>

                                            <div class="ms-preview-meta">
                                                <div class="ms-preview-file">
                                                    <strong id="previewFileName">
                                                        —
                                                    </strong>

                                                    <span id="previewFileMeta">
                                                        —
                                                    </span>
                                                </div>

                                                <div class="ms-preview-actions">
                                                    <button
                                                        class="ms-preview-change"
                                                        id="changeImageButton"
                                                        type="button"
                                                    >
                                                        {{ __('Wijzigen') }}
                                                    </button>

                                                    <button
                                                        class="ms-preview-submit"
                                                        id="submitImageButton"
                                                        type="submit"
                                                    >
                                                        {{ __('Open editor') }}
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </form>

                                <div class="ms-upload-foot">
                                    <span>{{ __('Client + servervalidatie') }}</span>
                                    <span>{{ __('Origineel blijft behouden') }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>


    {{-- Service links use existing named routes; upload/form and editor remain unchanged. --}}
    <section class="ms-corporate" id="studioTools" aria-labelledby="signatureToolsHeading">
        <div class="ms-shell">
            <div class="ms-corporate-head" data-reveal>
                <div>
                    <span class="ms-kicker">{{ __('Mashal Studio platform') }}</span>
                    <h2 id="signatureToolsHeading">{{ __('Professionele tools. Eén vertrouwde werkplek.') }}</h2>
                </div>
                <p>{{ __('Van creatie tot publicatie. Open de juiste tool en ga verder in je bestaande workflow.') }}</p>
            </div>
            <div class="ms-service-grid" data-stagger>
                <a class="ms-service-card" href="#upload">
                    <span class="ms-service-icon" aria-hidden="true">◇</span>
                    <span class="ms-service-arrow" aria-hidden="true">↗</span>
                    <h3>{{ __('Image Studio') }}</h3>
                    <p>{{ __('Upload, bewerk en exporteer afbeeldingen. Je origineel en iedere nieuwe versie blijven behouden.') }}</p>
                </a>
                @if (\Illuminate\Support\Facades\Route::has('video-optimizer.index'))
                    <a class="ms-service-card" href="{{ route('video-optimizer.index') }}">
                        <span class="ms-service-icon" aria-hidden="true">⚡</span>
                        <span class="ms-service-arrow" aria-hidden="true">↗</span>
                        <h3>{{ __('Video Optimizer') }}</h3>
                        <p>{{ __('Optimaliseer je video voor een scherp resultaat en een efficiënte export.') }}</p>
                    </a>
                @endif
                @if (\Illuminate\Support\Facades\Route::has('live-counts.index'))
                    <a class="ms-service-card" href="{{ route('live-counts.index') }}">
                        <span class="ms-service-icon" aria-hidden="true">◉</span>
                        <span class="ms-service-arrow" aria-hidden="true">↗</span>
                        <h3>{{ __('Live Counts') }}</h3>
                        <p>{{ __('Volg je counters en statistieken vanuit je bestaande live-overzicht.') }}</p>
                    </a>
                @endif
                @if (\Illuminate\Support\Facades\Route::has('tiktok-downloader.index'))
                    <a class="ms-service-card" href="{{ route('tiktok-downloader.index') }}">
                        <span class="ms-service-icon" aria-hidden="true">↓</span>
                        <span class="ms-service-arrow" aria-hidden="true">↗</span>
                        <h3>TikTok Downloader</h3>
                        <p>{{ __('Download beschikbare publieke TikTok-video’s, MP3-audio en foto’s.') }}</p>
                    </a>
                @endif
                @auth
                    @if (\Illuminate\Support\Facades\Route::has('images.index'))
                        <a class="ms-service-card" href="{{ route('images.index') }}">
                            <span class="ms-service-icon" aria-hidden="true">▦</span>
                            <span class="ms-service-arrow" aria-hidden="true">↗</span>
                            <h3>{{ __('Mijn bibliotheek') }}</h3>
                            <p>{{ __('Beheer je opgeslagen afbeeldingen en versies in jouw persoonlijke workspace.') }}</p>
                        </a>
                    @endif
                @endauth
            </div>
            <div class="ms-corporate-note">{{ __('Ontworpen voor overzicht, kwaliteit en snelheid.') }}</div>
        </div>
    </section>

    <section class="ms-signal">
        <div class="ms-shell">
            <div class="ms-signal-grid" data-stagger>
                <div class="ms-signal-item">
                    <div class="ms-signal-icon">↔</div>
                    <div>
                        <strong>{{ __('Resize') }}</strong>
                        <span>{{ __('Exacte afmetingen') }}</span>
                    </div>
                </div>

                <div class="ms-signal-item">
                    <div class="ms-signal-icon">⌗</div>
                    <div>
                        <strong>{{ __('Crop') }}</strong>
                        <span>{{ __('Snijd gericht uit') }}</span>
                    </div>
                </div>

                <div class="ms-signal-item">
                    <div class="ms-signal-icon">↻</div>
                    <div>
                        <strong>{{ __('Rotate') }}</strong>
                        <span>{{ __('Draai zonder verlies') }}</span>
                    </div>
                </div>

                <div class="ms-signal-item">
                    <div class="ms-signal-icon">⇆</div>
                    <div>
                        <strong>{{ __('Flip') }}</strong>
                        <span>{{ __('Horizontaal / verticaal') }}</span>
                    </div>
                </div>

                <div class="ms-signal-item">
                    <div class="ms-signal-icon">↓</div>
                    <div>
                        <strong>{{ __('Compress') }}</strong>
                        <span>{{ __('Kleinere export') }}</span>
                    </div>
                </div>

                <div class="ms-signal-item">
                    <div class="ms-signal-icon">◇</div>
                    <div>
                        <strong>{{ __('Convert') }}</strong>
                        <span>JPG · PNG · WEBP</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="ms-section">
        <div class="ms-shell">
            <header class="ms-showcase-head" data-reveal>
                <span class="ms-kicker">
                    {{ __('Product experience') }}
                </span>

                <h2 class="ms-heading">
                    {{ __('Niet zes losse tools.') }}
                    <em>{{ __('Eén editor.') }}</em>
                </h2>

                <p class="ms-copy">
                    {{ __('De interface voelt als één echte beeldworkspace: bron selecteren, bewerking kiezen, instellingen aanpassen en een nieuwe versie opslaan.') }}
                </p>
            </header>

            <div class="ms-editor-shell" data-reveal>
                <aside class="ms-editor-sidebar">
                    <div class="ms-editor-label">
                        {{ __('Tools') }}
                    </div>

                    <div class="ms-editor-tool active">
                        <span class="ms-editor-tool-icon">↔</span>
                        {{ __('Resize') }}
                    </div>

                    <div class="ms-editor-tool">
                        <span class="ms-editor-tool-icon">⌗</span>
                        {{ __('Crop') }}
                    </div>

                    <div class="ms-editor-tool">
                        <span class="ms-editor-tool-icon">↻</span>
                        {{ __('Rotate') }}
                    </div>

                    <div class="ms-editor-tool">
                        <span class="ms-editor-tool-icon">⇆</span>
                        {{ __('Flip') }}
                    </div>

                    <div class="ms-editor-tool">
                        <span class="ms-editor-tool-icon">↓</span>
                        {{ __('Compress') }}
                    </div>

                    <div class="ms-editor-tool">
                        <span class="ms-editor-tool-icon">◇</span>
                        {{ __('Convert') }}
                    </div>
                </aside>

                <div class="ms-editor-canvas" id="msEditorCanvas">
                    <div class="ms-canvas-toolbar" aria-hidden="true">
                        <span class="ms-canvas-tool">−</span>
                        <span class="ms-canvas-tool active">100%</span>
                        <span class="ms-canvas-tool">+</span>
                    </div>

                    <div class="ms-demo-image" id="msDemoImage">
                        <div class="ms-crop-guide"></div>
                    </div>
                </div>

                <aside class="ms-editor-inspector">
                    <div class="ms-inspector-title">
                        {{ __('Resize image') }}
                    </div>

                    <div class="ms-field">
                        <label>{{ __('Width') }}</label>

                        <div class="ms-fake-input">
                            <span>1920</span>
                            <small>px</small>
                        </div>
                    </div>

                    <div class="ms-field">
                        <label>{{ __('Height') }}</label>

                        <div class="ms-fake-input">
                            <span>1080</span>
                            <small>px</small>
                        </div>
                    </div>

                    <div class="ms-field">
                        <label>{{ __('Aspect ratio') }}</label>

                        <div class="ms-fake-toggle">
                            <span>{{ __('Keep ratio') }}</span>
                            <span class="ms-toggle-dot"></span>
                        </div>
                    </div>

                    <div class="ms-field">
                        <label>{{ __('Source') }}</label>

                        <div class="ms-fake-input">
                            <span>{{ __('Original') }}</span>
                            <small>⌄</small>
                        </div>
                    </div>

                    <button
                        class="ms-create-version"
                        type="button"
                        tabindex="-1"
                    >
                        {{ __('Create version') }}
                    </button>
                </aside>
            </div>
        </div>
    </section>

    <section class="ms-section ms-section--soft">
        <div class="ms-shell">
            <header class="ms-showcase-head" data-reveal>
                <span class="ms-kicker">
                    {{ __('Version-first') }}
                </span>

                <h2 class="ms-heading">
                    {{ __('Bewerk vrij.') }}
                    <em>{{ __('Verlies niets.') }}</em>
                </h2>

                <p class="ms-copy">
                    {{ __('Mashal Studio behandelt elke bewerking als een nieuwe versie. Daardoor kun je blijven experimenteren zonder je bron te overschrijven.') }}
                </p>
            </header>

            <div class="ms-bento" data-stagger>
                <article class="ms-bento-card">
                    <span class="ms-bento-index">01 / ORIGINAL</span>

                    <h3>
                        {{ __('Eén origineel als veilige basis.') }}
                    </h3>

                    <p>
                        {{ __('Je upload blijft beschikbaar terwijl je nieuwe varianten maakt. Geen destructieve edits, geen twijfel over welke versie de bron was.') }}
                    </p>

                    <div class="ms-bento-visual" aria-hidden="true">
                        <div class="ms-version-stack">
                            <span></span>
                            <span></span>
                            <span></span>
                        </div>
                    </div>
                </article>

                <article class="ms-bento-card">
                    <span class="ms-bento-index">02 / HISTORY</span>

                    <h3>
                        {{ __('Bouw verder op eerdere versies.') }}
                    </h3>

                    <p>
                        {{ __('Gebruik later opnieuw het origineel of een bestaande versie als bron voor je volgende edit.') }}
                    </p>

                    <div class="ms-bento-orbit" aria-hidden="true"></div>
                </article>

                <article class="ms-bento-card">
                    <span class="ms-bento-index">03 / EXPORT</span>

                    <h3>
                        {{ __('JPG, PNG en WEBP.') }}
                    </h3>

                    <p>
                        {{ __('Kies het formaat dat bij je volgende gebruiksmoment past.') }}
                    </p>
                </article>

                <article class="ms-bento-card">
                    <span class="ms-bento-index">04 / PRIVATE</span>

                    <h3>
                        {{ __('Persoonlijke workspace.') }}
                    </h3>

                    <p>
                        {{ __('Projecten worden gekoppeld aan jouw account en blijven overzichtelijk bij elkaar.') }}
                    </p>
                </article>

                <article class="ms-bento-card">
                    <span class="ms-bento-index">05 / DOWNLOAD</span>

                    <h3>
                        {{ __('Elke versie apart downloaden.') }}
                    </h3>

                    <p>
                        {{ __('Pak precies het bestand dat je nodig hebt zonder het project te verliezen.') }}
                    </p>
                </article>
            </div>
        </div>
    </section>

    <section class="ms-section">
        <div class="ms-shell">
            <div class="ms-flow">
                <div class="ms-flow-copy" data-reveal="left">
                    <span class="ms-kicker">
                        Workflow
                    </span>

                    <h2>
                        {{ __('Van upload naar versie zonder omwegen.') }}
                    </h2>

                    <p>
                        {{ __('De workflow is bewust lineair. Upload, kies een bewerking, maak een nieuwe versie en ga verder vanuit je bibliotheek.') }}
                    </p>
                </div>

                <div class="ms-flow-list" data-stagger>
                    <article class="ms-flow-step">
                        <div class="ms-flow-number">01</div>
                        <h3>{{ __('Upload je bronbestand') }}</h3>
                        <p>
                            {{ __('Kies een JPG, PNG of WEBP-afbeelding tot maximaal 20 MB.') }}
                        </p>
                    </article>

                    <article class="ms-flow-step">
                        <div class="ms-flow-number">02</div>
                        <h3>{{ __('Koppel aan je workspace') }}</h3>
                        <p>
                            {{ __('Wanneer login nodig is, wordt je tijdelijke upload na authenticatie aan je account gekoppeld.') }}
                        </p>
                    </article>

                    <article class="ms-flow-step">
                        <div class="ms-flow-number">03</div>
                        <h3>{{ __('Bewerk in de editor') }}</h3>
                        <p>
                            {{ __('Resize, crop, rotate, flip, compress of convert vanuit één consistente editorflow.') }}
                        </p>
                    </article>

                    <article class="ms-flow-step">
                        <div class="ms-flow-number">04</div>
                        <h3>{{ __('Maak een nieuwe versie') }}</h3>
                        <p>
                            {{ __('Het resultaat komt naast je bestaande bestanden te staan en kan later opnieuw als bron dienen.') }}
                        </p>
                    </article>
                </div>
            </div>
        </div>
    </section>

    <section class="ms-section ms-section--soft">
        <div class="ms-shell">
            <div class="ms-workspace" data-reveal>
                <div>
                    <span class="ms-kicker">
                        {{ __('Personal workspace') }}
                    </span>

                    <h2>
                        {{ __('Al je beeldprojecten op één plek.') }}
                    </h2>

                    <p>
                        {{ __('Open je originelen, bekijk gemaakte versies, download specifieke bestanden of ga terug de editor in wanneer je verder wilt werken.') }}
                    </p>

                    <div class="ms-workspace-actions">
                        @auth
                            @if (\Illuminate\Support\Facades\Route::has('images.index'))
                                <a
                                    class="ms-button ms-button--primary js-magnetic"
                                    href="{{ route('images.index') }}"
                                >
                                    {{ __('Mijn afbeeldingen') }}
                                </a>
                            @endif

                            @if (\Illuminate\Support\Facades\Route::has('account'))
                                <a
                                    class="ms-button js-magnetic"
                                    href="{{ route('account') }}"
                                >
                                    {{ __('Mijn account') }}
                                </a>
                            @endif
                        @else
                            @if (\Illuminate\Support\Facades\Route::has('register'))
                                <a
                                    class="ms-button ms-button--primary js-magnetic"
                                    href="{{ route('register') }}"
                                >
                                    {{ __('Gratis registreren') }}
                                </a>
                            @endif

                            @if (\Illuminate\Support\Facades\Route::has('login'))
                                <a
                                    class="ms-button js-magnetic"
                                    href="{{ route('login') }}"
                                >
                                    {{ __('Inloggen') }}
                                </a>
                            @endif
                        @endauth
                    </div>
                </div>

                <div class="ms-library-window" aria-hidden="true">
                    <div class="ms-library-head">
                        <strong>{{ __('Mijn afbeeldingen') }}</strong>
                        <span>{{ __('Private library') }}</span>
                    </div>

                    <div class="ms-library-grid">
                        @for ($i = 1; $i <= 6; $i++)
                            <div class="ms-library-thumb">
                                <span class="ms-library-tag">
                                    Project {{ str_pad((string) $i, 2, '0', STR_PAD_LEFT) }}
                                </span>
                            </div>
                        @endfor
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="ms-section">
        <div class="ms-shell">
            <div class="ms-faq-layout">
                <div class="ms-faq-side" data-reveal="left">
                    <span class="ms-kicker">
                        FAQ
                    </span>

                    <h2>
                        {{ __('Kort. Duidelijk.') }}
                    </h2>

                    <p>
                        {{ __('Alles wat je moet weten over bestanden, versies en je persoonlijke workspace.') }}
                    </p>
                </div>

                <div class="ms-faq-list" data-stagger>
                    <article class="ms-faq-item open">
                        <button
                            class="ms-faq-question"
                            type="button"
                            aria-expanded="true"
                        >
                            <span>{{ __('Welke bestanden kan ik uploaden?') }}</span>
                            <span class="ms-faq-icon" aria-hidden="true"></span>
                        </button>

                        <div class="ms-faq-answer">
                            <div>
                                <div class="ms-faq-answer-inner">
                                    {{ __('JPG/JPEG, PNG en WEBP tot maximaal 20 MB.') }}
                                </div>
                            </div>
                        </div>
                    </article>

                    <article class="ms-faq-item">
                        <button
                            class="ms-faq-question"
                            type="button"
                            aria-expanded="false"
                        >
                            <span>{{ __('Wordt mijn origineel overschreven?') }}</span>
                            <span class="ms-faq-icon" aria-hidden="true"></span>
                        </button>

                        <div class="ms-faq-answer">
                            <div>
                                <div class="ms-faq-answer-inner">
                                    {{ __('Nee. Elke edit wordt als aparte versie opgeslagen.') }}
                                </div>
                            </div>
                        </div>
                    </article>

                    <article class="ms-faq-item">
                        <button
                            class="ms-faq-question"
                            type="button"
                            aria-expanded="false"
                        >
                            <span>{{ __('Kan ik een eerdere versie opnieuw bewerken?') }}</span>
                            <span class="ms-faq-icon" aria-hidden="true"></span>
                        </button>

                        <div class="ms-faq-answer">
                            <div>
                                <div class="ms-faq-answer-inner">
                                    {{ __('Ja. Zowel je origineel als bestaande versies kunnen opnieuw als bron worden gebruikt.') }}
                                </div>
                            </div>
                        </div>
                    </article>

                    <article class="ms-faq-item">
                        <button
                            class="ms-faq-question"
                            type="button"
                            aria-expanded="false"
                        >
                            <span>{{ __('Waar vind ik mijn projecten terug?') }}</span>
                            <span class="ms-faq-icon" aria-hidden="true"></span>
                        </button>

                        <div class="ms-faq-answer">
                            <div>
                                <div class="ms-faq-answer-inner">
                                    {{ __('Na login vind je ze onder “Mijn afbeeldingen”.') }}
                                </div>
                            </div>
                        </div>
                    </article>
                </div>
            </div>
        </div>
    </section>

    <section class="ms-final">
        <div class="ms-shell">
            <div class="ms-final-panel" data-reveal>
                <div class="ms-final-copy">
                    <span class="ms-kicker">
                        {{ __('Start editing') }}
                    </span>

                    <h2>
                        {{ __('Eén upload. Daarna ben je vertrokken.') }}
                    </h2>

                    <p>
                        {{ __('Upload je afbeelding, open de editor en bouw je eigen versiegeschiedenis op binnen Mashal Studio.') }}
                    </p>

                    <div class="ms-final-actions">
                        <a
                            class="ms-button ms-button--primary js-magnetic"
                            href="#upload"
                        >
                            {{ __('Upload afbeelding') }}
                        </a>

                        @guest
                            @if (\Illuminate\Support\Facades\Route::has('register'))
                                <a
                                    class="ms-button js-magnetic"
                                    href="{{ route('register') }}"
                                >
                                    {{ __('Account maken') }}
                                </a>
                            @endif
                        @else
                            @if (\Illuminate\Support\Facades\Route::has('images.index'))
                                <a
                                    class="ms-button js-magnetic"
                                    href="{{ route('images.index') }}"
                                >
                                    {{ __('Mijn bibliotheek') }}
                                </a>
                            @endif
                        @endguest
                    </div>
                </div>
            </div>
        </div>
    </section>

</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const doc =
        document;

    const root =
        doc.documentElement;

    const home =
        doc.getElementById('msHome');

    const form =
        doc.getElementById('imageUploadForm');

    const input =
        doc.getElementById('imageInput');

    const dropzone =
        doc.getElementById('imageDropzone');

    const preview =
        doc.getElementById('imagePreview');

    const previewBadge =
        doc.getElementById('previewBadge');

    const fileName =
        doc.getElementById('previewFileName');

    const fileMeta =
        doc.getElementById('previewFileMeta');

    const chooseButton =
        doc.getElementById('chooseImageButton');

    const changeButton =
        doc.getElementById('changeImageButton');

    const submitButton =
        doc.getElementById('submitImageButton');

    const scrollProgress =
        doc.getElementById('msScrollProgress');

    const studioCard =
        doc.getElementById('msStudioCard');

    const editorCanvas =
        doc.getElementById('msEditorCanvas');

    const demoImage =
        doc.getElementById('msDemoImage');

    const prefersReducedMotion =
        window.matchMedia(
            '(prefers-reduced-motion: reduce)'
        );

    const maxBytes =
        20 * 1024 * 1024;

    const allowedTypes = [
        'image/jpeg',
        'image/png',
        'image/webp'
    ];

    let previewUrl =
        null;

    let rafPending =
        false;

    /* =========================================================
       Helpers
       ========================================================= */

    function clamp(value, min, max) {
        return Math.min(
            Math.max(
                value,
                min
            ),
            max
        );
    }

    function lerp(start, end, amount) {
        return (
            start +
            (end - start) *
            amount
        );
    }

    function formatBytes(bytes) {
        if (
            !Number.isFinite(bytes) ||
            bytes <= 0
        ) {
            return '0 KB';
        }

        const mb =
            bytes /
            (1024 * 1024);

        if (mb >= 1) {
            return (
                mb.toFixed(
                    mb >= 10
                        ? 1
                        : 2
                ) +
                ' MB'
            );
        }

        return (
            Math.max(
                1,
                Math.round(
                    bytes / 1024
                )
            ) +
            ' KB'
        );
    }

    function mimeLabel(type) {
        if (type === 'image/jpeg') {
            return 'JPG';
        }

        if (type === 'image/png') {
            return 'PNG';
        }

        if (type === 'image/webp') {
            return 'WEBP';
        }

        return 'IMAGE';
    }

    function clearClientError() {
        doc
            .getElementById(
                'clientUploadError'
            )
            ?.remove();
    }

    function showClientError(message) {
        clearClientError();

        if (!form) {
            return;
        }

        const alert =
            doc.createElement(
                'div'
            );

        alert.id =
            'clientUploadError';

        alert.className =
            'ms-alert ms-alert--error';

        alert.setAttribute(
            'role',
            'alert'
        );

        alert.textContent =
            message;

        form.parentNode?.insertBefore(
            alert,
            form
        );

        animateError(
            alert
        );
    }

    function animateError(element) {
        if (
            !element ||
            prefersReducedMotion.matches
        ) {
            return;
        }

        element.animate(
            [
                {
                    opacity: 0,
                    transform: 'translateY(-8px)'
                },
                {
                    opacity: 1,
                    transform: 'translateY(0)'
                }
            ],
            {
                duration: 260,
                easing: 'cubic-bezier(.16,1,.3,1)'
            }
        );
    }

    function revokePreviewUrl() {
        if (!previewUrl) {
            return;
        }

        URL.revokeObjectURL(
            previewUrl
        );

        previewUrl =
            null;
    }

    function clearSelection() {
        revokePreviewUrl();

        if (input) {
            input.value =
                '';
        }

        if (preview) {
            preview.removeAttribute(
                'src'
            );
        }

        dropzone?.classList.remove(
            'has-file'
        );
    }

    function animatePreviewIn() {
        const panel =
            dropzone?.querySelector(
                '.ms-preview'
            );

        if (
            !panel ||
            prefersReducedMotion.matches
        ) {
            return;
        }

        panel.animate(
            [
                {
                    opacity: 0,
                    transform: 'scale(.985) translateY(8px)'
                },
                {
                    opacity: 1,
                    transform: 'scale(1) translateY(0)'
                }
            ],
            {
                duration: 420,
                easing: 'cubic-bezier(.16,1,.3,1)'
            }
        );
    }

    function renderFile(file) {
        clearClientError();

        if (!file) {
            return;
        }

        if (
            !allowedTypes.includes(
                file.type
            )
        ) {
            clearSelection();

            showClientError(
                'Gebruik alleen een JPG, PNG of WEBP-afbeelding.'
            );

            return;
        }

        if (
            file.size >
            maxBytes
        ) {
            clearSelection();

            showClientError(
                'Deze afbeelding is groter dan 20 MB.'
            );

            return;
        }

        revokePreviewUrl();

        previewUrl =
            URL.createObjectURL(
                file
            );

        if (preview) {
            preview.src =
                previewUrl;
        }

        if (fileName) {
            fileName.textContent =
                file.name;
        }

        if (fileMeta) {
            fileMeta.textContent =
                formatBytes(
                    file.size
                ) +
                ' · ' +
                mimeLabel(
                    file.type
                );
        }

        if (previewBadge) {
            previewBadge.textContent =
                mimeLabel(
                    file.type
                );
        }

        dropzone?.classList.add(
            'has-file'
        );

        animatePreviewIn();
    }

    function openFilePicker() {
        input?.click();
    }

    /* =========================================================
       Upload interactions
       ========================================================= */

    chooseButton?.addEventListener(
        'click',
        function (event) {
            event.preventDefault();
            event.stopPropagation();

            openFilePicker();
        }
    );

    changeButton?.addEventListener(
        'click',
        function (event) {
            event.preventDefault();
            event.stopPropagation();

            openFilePicker();
        }
    );

    input?.addEventListener(
        'change',
        function () {
            renderFile(
                input.files?.[0] ??
                null
            );
        }
    );

    dropzone?.addEventListener(
        'click',
        function (event) {
            if (
                event.target.closest(
                    'button, a, input, label'
                )
            ) {
                return;
            }

            openFilePicker();
        }
    );

    dropzone?.addEventListener(
        'keydown',
        function (event) {
            if (
                event.key !== 'Enter' &&
                event.key !== ' '
            ) {
                return;
            }

            event.preventDefault();

            openFilePicker();
        }
    );

    [
        'dragenter',
        'dragover'
    ].forEach(
        function (eventName) {
            dropzone?.addEventListener(
                eventName,
                function (event) {
                    event.preventDefault();
                    event.stopPropagation();

                    dropzone.classList.add(
                        'is-dragging'
                    );
                }
            );
        }
    );

    [
        'dragleave',
        'drop'
    ].forEach(
        function (eventName) {
            dropzone?.addEventListener(
                eventName,
                function (event) {
                    event.preventDefault();
                    event.stopPropagation();

                    dropzone.classList.remove(
                        'is-dragging'
                    );
                }
            );
        }
    );

    dropzone?.addEventListener(
        'drop',
        function (event) {
            const file =
                event.dataTransfer
                    ?.files
                    ?.[0];

            if (
                !file ||
                !input
            ) {
                return;
            }

            try {
                const transfer =
                    new DataTransfer();

                transfer.items.add(
                    file
                );

                input.files =
                    transfer.files;
            } catch (error) {
                //
            }

            if (
                !input.files ||
                !input.files.length
            ) {
                showClientError(
                    'Drag & drop wordt in deze browser niet volledig ondersteund. Kies het bestand via de knop.'
                );

                return;
            }

            renderFile(
                file
            );
        }
    );

    form?.addEventListener(
        'submit',
        function (event) {
            if (
                !input?.files ||
                !input.files.length
            ) {
                event.preventDefault();

                showClientError(
                    'Kies eerst een afbeelding.'
                );

                openFilePicker();

                return;
            }

            if (submitButton) {
                submitButton.disabled =
                    true;

                submitButton.textContent =
                    'Uploaden…';
            }
        }
    );

    /* =========================================================
       FAQ
       ========================================================= */

    doc
        .querySelectorAll(
            '.ms-faq-item'
        )
        .forEach(
            function (item) {
                const question =
                    item.querySelector(
                        '.ms-faq-question'
                    );

                question?.addEventListener(
                    'click',
                    function () {
                        const isOpen =
                            item.classList.contains(
                                'open'
                            );

                        doc
                            .querySelectorAll(
                                '.ms-faq-item'
                            )
                            .forEach(
                                function (other) {
                                    other.classList.remove(
                                        'open'
                                    );

                                    other
                                        .querySelector(
                                            '.ms-faq-question'
                                        )
                                        ?.setAttribute(
                                            'aria-expanded',
                                            'false'
                                        );
                                }
                            );

                        if (!isOpen) {
                            item.classList.add(
                                'open'
                            );

                            question.setAttribute(
                                'aria-expanded',
                                'true'
                            );
                        }
                    }
                );
            }
        );

    /* =========================================================
       Reveal engine
       ========================================================= */

    const revealTargets =
        [
            ...doc.querySelectorAll(
                '[data-reveal], [data-stagger]'
            )
        ];

    if (
        'IntersectionObserver' in window &&
        !prefersReducedMotion.matches
    ) {
        const revealObserver =
            new IntersectionObserver(
                function (entries) {
                    entries.forEach(
                        function (entry) {
                            if (
                                !entry.isIntersecting
                            ) {
                                return;
                            }

                            entry.target.classList.add(
                                'is-visible'
                            );

                            revealObserver.unobserve(
                                entry.target
                            );
                        }
                    );
                },
                {
                    rootMargin:
                        '0px 0px -8% 0px',
                    threshold:
                        .12
                }
            );

        revealTargets.forEach(
            function (target) {
                revealObserver.observe(
                    target
                );
            }
        );
    } else {
        revealTargets.forEach(
            function (target) {
                target.classList.add(
                    'is-visible'
                );
            }
        );
    }

    /* =========================================================
       Scroll progress + sticky upload
       ========================================================= */

    function updateScrollProgress() {
        if (!scrollProgress) {
            return;
        }

        const scrollTop =
            window.scrollY ||
            doc.documentElement.scrollTop;

        const maxScroll =
            doc.documentElement.scrollHeight -
            window.innerHeight;

        const progress =
            maxScroll > 0
                ? clamp(
                    scrollTop /
                    maxScroll,
                    0,
                    1
                )
                : 0;

        scrollProgress.style.width =
            (
                progress *
                100
            ) +
            '%';
    }


    function scheduleScrollWork() {
        if (rafPending) {
            return;
        }

        rafPending =
            true;

        window.requestAnimationFrame(
            function () {
                updateScrollProgress();

                rafPending =
                    false;
            }
        );
    }

    window.addEventListener(
        'scroll',
        scheduleScrollWork,
        {
            passive: true
        }
    );

    /* =========================================================
       Pointer glow
       ========================================================= */

    if (
        home &&
        !prefersReducedMotion.matches
    ) {
        let targetX =
            window.innerWidth *
            .7;

        let targetY =
            120;

        let currentX =
            targetX;

        let currentY =
            targetY;

        window.addEventListener(
            'pointermove',
            function (event) {
                targetX =
                    event.clientX;

                targetY =
                    event.clientY;
            },
            {
                passive: true
            }
        );

        function updatePointerGlow() {
            currentX =
                lerp(
                    currentX,
                    targetX,
                    .08
                );

            currentY =
                lerp(
                    currentY,
                    targetY,
                    .08
                );

            root.style.setProperty(
                '--mx',
                currentX +
                'px'
            );

            root.style.setProperty(
                '--my',
                currentY +
                'px'
            );

            window.requestAnimationFrame(
                updatePointerGlow
            );
        }

        updatePointerGlow();
    }

    /* =========================================================
       Studio 3D tilt
       ========================================================= */

    if (
        studioCard &&
        !prefersReducedMotion.matches &&
        window.matchMedia(
            '(pointer: fine)'
        ).matches
    ) {
        let targetRX =
            0;

        let targetRY =
            0;

        let currentRX =
            0;

        let currentRY =
            0;

        studioCard.addEventListener(
            'pointermove',
            function (event) {
                const rect =
                    studioCard.getBoundingClientRect();

                const x =
                    (
                        event.clientX -
                        rect.left
                    ) /
                    rect.width;

                const y =
                    (
                        event.clientY -
                        rect.top
                    ) /
                    rect.height;

                targetRY =
                    (
                        x -
                        .5
                    ) *
                    5.5;

                targetRX =
                    (
                        .5 -
                        y
                    ) *
                    4.5;
            }
        );

        studioCard.addEventListener(
            'pointerleave',
            function () {
                targetRX =
                    0;

                targetRY =
                    0;
            }
        );

        function animateStudioTilt() {
            currentRX =
                lerp(
                    currentRX,
                    targetRX,
                    .08
                );

            currentRY =
                lerp(
                    currentRY,
                    targetRY,
                    .08
                );

            studioCard.style.transform =
                'rotateX(' +
                currentRX +
                'deg) rotateY(' +
                currentRY +
                'deg)';

            window.requestAnimationFrame(
                animateStudioTilt
            );
        }

        animateStudioTilt();
    }

    /* =========================================================
       Magnetic buttons
       ========================================================= */

    if (
        !prefersReducedMotion.matches &&
        window.matchMedia(
            '(pointer: fine)'
        ).matches
    ) {
        doc
            .querySelectorAll(
                '.js-magnetic'
            )
            .forEach(
                function (button) {
                    let x =
                        0;

                    let y =
                        0;

                    let tx =
                        0;

                    let ty =
                        0;

                    button.addEventListener(
                        'pointermove',
                        function (event) {
                            const rect =
                                button.getBoundingClientRect();

                            tx =
                                (
                                    event.clientX -
                                    (
                                        rect.left +
                                        rect.width /
                                        2
                                    )
                                ) *
                                .12;

                            ty =
                                (
                                    event.clientY -
                                    (
                                        rect.top +
                                        rect.height /
                                        2
                                    )
                                ) *
                                .12;
                        }
                    );

                    button.addEventListener(
                        'pointerleave',
                        function () {
                            tx =
                                0;

                            ty =
                                0;
                        }
                    );

                    function animateMagnetic() {
                        x =
                            lerp(
                                x,
                                tx,
                                .12
                            );

                        y =
                            lerp(
                                y,
                                ty,
                                .12
                            );

                        button.style.transform =
                            'translate3d(' +
                            x +
                            'px,' +
                            y +
                            'px,0)';

                        window.requestAnimationFrame(
                            animateMagnetic
                        );
                    }

                    animateMagnetic();
                }
            );
    }

    /* =========================================================
       Product demo parallax
       ========================================================= */

    if (
        editorCanvas &&
        demoImage &&
        !prefersReducedMotion.matches &&
        window.matchMedia(
            '(pointer: fine)'
        ).matches
    ) {
        let demoX =
            0;

        let demoY =
            0;

        let targetDemoX =
            0;

        let targetDemoY =
            0;

        editorCanvas.addEventListener(
            'pointermove',
            function (event) {
                const rect =
                    editorCanvas.getBoundingClientRect();

                const nx =
                    (
                        event.clientX -
                        rect.left
                    ) /
                    rect.width -
                    .5;

                const ny =
                    (
                        event.clientY -
                        rect.top
                    ) /
                    rect.height -
                    .5;

                targetDemoX =
                    nx *
                    10;

                targetDemoY =
                    ny *
                    10;
            }
        );

        editorCanvas.addEventListener(
            'pointerleave',
            function () {
                targetDemoX =
                    0;

                targetDemoY =
                    0;
            }
        );

        function animateDemo() {
            demoX =
                lerp(
                    demoX,
                    targetDemoX,
                    .08
                );

            demoY =
                lerp(
                    demoY,
                    targetDemoY,
                    .08
                );

            demoImage.style.transform =
                'translate3d(' +
                demoX +
                'px,' +
                demoY +
                'px,0)';

            window.requestAnimationFrame(
                animateDemo
            );
        }

        animateDemo();
    }

    /* =========================================================
       Smooth internal anchors
       ========================================================= */

    doc
        .querySelectorAll(
            'a[href^="#"]'
        )
        .forEach(
            function (anchor) {
                anchor.addEventListener(
                    'click',
                    function (event) {
                        const href =
                            anchor.getAttribute(
                                'href'
                            );

                        if (
                            !href ||
                            href === '#'
                        ) {
                            return;
                        }

                        const target =
                            doc.querySelector(
                                href
                            );

                        if (!target) {
                            return;
                        }

                        event.preventDefault();

                        target.scrollIntoView({
                            behavior:
                                prefersReducedMotion.matches
                                    ? 'auto'
                                    : 'smooth',
                            block:
                                'start'
                        });
                    }
                );
            }
        );

    /* =========================================================
       Lifecycle
       ========================================================= */

    window.addEventListener(
        'beforeunload',
        revokePreviewUrl
    );

    window.addEventListener(
        'pageshow',
        function () {
            if (!submitButton) {
                return;
            }

            submitButton.disabled =
                false;

            submitButton.textContent =
                'Open editor';
        }
    );

    updateScrollProgress();
});
</script>
@endpush
