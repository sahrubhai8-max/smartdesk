@extends('layouts.site-layout')

@section('title', 'YouTube Downloader | Mashal Studio')
@section('meta_description', 'Analyseer openbare YouTube-video’s en download beschikbare MP4-resoluties of MP3-audio.')

@push('styles')
<style>
:root{color-scheme:dark}
.ytd-page{--gold:#c99a69;--gold2:#e4c29b;--ink:#11100e;--panel:#1b1815;--line:rgba(222,185,145,.17);position:relative;isolation:isolate;min-height:calc(100vh - 70px);padding:clamp(34px,6vw,76px) 18px 90px;background:radial-gradient(ellipse at 50% -12%,rgba(191,139,87,.19),transparent 38rem),radial-gradient(ellipse at 100% 45%,rgba(129,91,55,.09),transparent 30rem),#100e0c;color:#f5eee6}
.ytd-wrap{width:min(100%,940px);margin:0 auto}
.ytd-hero{max-width:820px;margin:0 auto 30px;text-align:center}
.ytd-pill{display:inline-flex;align-items:center;gap:9px;padding:8px 13px;border:1px solid rgba(201,154,105,.3);border-radius:999px;background:rgba(201,154,105,.09);color:#e0bb91;font-size:10px;font-weight:800;letter-spacing:.16em;text-transform:uppercase}
.ytd-pill:before{content:"";width:6px;height:6px;border-radius:50%;background:var(--gold);box-shadow:0 0 12px rgba(201,154,105,.75)}
.ytd-title{margin:19px 0 12px;color:#fbf4ec!important;font-size:clamp(36px,6.6vw,64px);font-weight:850;letter-spacing:-.06em;line-height:1.04}
.ytd-title span{color:var(--gold2);background:linear-gradient(110deg,#f1d7b6,#b77d4e);background-clip:text;-webkit-background-clip:text;-webkit-text-fill-color:transparent}
.ytd-sub{max-width:680px;margin:0 auto;color:#b9aa9b;font-size:14px;line-height:1.8}
.ytd-panel,.ytd-page .yd-howto{position:relative;overflow:hidden;max-width:900px;margin:0 auto;padding:clamp(19px,4vw,32px);border:1px solid var(--line)!important;border-radius:24px!important;background:linear-gradient(145deg,rgba(37,29,23,.98),rgba(24,20,17,.99))!important;box-shadow:0 28px 80px rgba(0,0,0,.32),inset 0 1px rgba(255,235,211,.035);color:#f5eee6}
.ytd-panel:before{content:"";position:absolute;top:0;left:12%;right:12%;height:1px;background:linear-gradient(90deg,transparent,rgba(228,194,155,.75),transparent)}
.ytd-panel h2,.ytd-panel h3,.ytd-video-meta h3,.yd-title,.yd-howto h2{color:#f5eee6!important}
.ytd-inputrow{display:flex;gap:10px;align-items:stretch}
.ytd-input{box-sizing:border-box;min-width:0;flex:1;height:56px;padding:0 17px;border:1px solid rgba(222,185,145,.22)!important;border-radius:14px!important;outline:none;background:#120f0d!important;color:#fff8f0!important;font-size:14px;transition:border-color .2s,box-shadow .2s}
.ytd-input::placeholder{color:#8e7d6c}
.ytd-input:focus{border-color:var(--gold)!important;box-shadow:0 0 0 4px rgba(201,154,105,.13)}
.ytd-utility,.ytd-btn{display:inline-flex;align-items:center;justify-content:center;min-height:56px;padding:0 19px;border-radius:14px;font-size:12px;font-weight:850;cursor:pointer;transition:transform .2s,filter .2s,border-color .2s}
.ytd-utility{border:1px solid rgba(222,185,145,.22);background:#292019;color:#e7d4c1}
.ytd-utility:hover{border-color:var(--gold);color:#fff}
.ytd-btn{border:1px solid rgba(237,198,155,.38);background:linear-gradient(135deg,#d0a477,#98643d);color:#1b130d;box-shadow:0 9px 24px rgba(119,76,43,.22)}
.ytd-btn:hover,.ytd-download:hover{filter:brightness(1.09);transform:translateY(-1px)}
.ytd-btn:disabled,.ytd-download:disabled{opacity:.55;cursor:wait;transform:none}
.ytd-hint{margin:12px 2px 0;color:#a99784;font-size:11px;line-height:1.7}
.ytd-error{display:none;margin-top:14px;padding:13px 15px;border:1px solid rgba(226,116,107,.3);border-radius:13px;background:rgba(155,57,51,.13);color:#ffb5ad;font-size:12px;line-height:1.55}
.ytd-error.show{display:block}
.ytd-result{display:none;margin-top:24px;padding-top:22px;border-top:1px solid var(--line)}
.ytd-result.show{display:block}
.ytd-result-grid{display:grid;grid-template-columns:minmax(0,1.12fr) minmax(280px,.88fr);gap:18px;align-items:start}
.ytd-preview-panel,.ytd-format-panel{min-width:0;padding:16px;border:1px solid var(--line);border-radius:18px;background:rgba(12,10,9,.48)}
.ytd-videohead{display:flex;gap:16px;align-items:center;margin-bottom:20px}
.ytd-thumb{display:block;width:190px;aspect-ratio:16/9;object-fit:cover;border:1px solid var(--line);border-radius:13px;background:#211912}
.ytd-videohead h3{margin:0 0 7px;font-size:15px;line-height:1.45}
.ytd-videohead p{margin:0;color:#ae9e8d;font-size:12px}
.ytd-tabs{display:flex;gap:8px;margin:18px 0 13px}
.ytd-tab{display:inline-flex;align-items:center;justify-content:center;min-height:42px;padding:0 16px;border:1px solid var(--line);border-radius:12px;background:#211a15;color:#c5b19d;font-size:12px;font-weight:800;cursor:pointer}
.ytd-tab.active{border-color:rgba(201,154,105,.6);background:rgba(201,154,105,.16);color:#ffe7ca}
.ytd-table-wrap{overflow:auto;border:1px solid var(--line);border-radius:14px;background:#100e0c}
.ytd-table{width:100%;border-collapse:collapse;color:#f0e5d9}
.ytd-table th{padding:13px 14px;background:#251d17;color:#b9a58f;font-size:10px;font-weight:850;letter-spacing:.1em;text-align:left}
.ytd-table td{padding:13px 14px;border-top:1px solid rgba(222,185,145,.12);font-size:13px}
.ytd-table tbody tr:hover{background:rgba(201,154,105,.08)}
.ytd-download{display:inline-flex;align-items:center;justify-content:center;min-width:116px;min-height:40px;padding:0 15px;border:1px solid rgba(230,190,145,.35);border-radius:11px;background:linear-gradient(135deg,#bd8b5a,#85552f);color:#fff8ef;font-size:11px;font-weight:850;cursor:pointer;transition:transform .2s,filter .2s}
.ytd-status{position:relative;display:flex;align-items:center;gap:9px;min-height:22px;margin:12px 2px 0;color:#d4b895;font-size:11px}
.ytd-status:empty{display:none}
.ytd-status:not(:empty):before{content:"";width:7px;height:7px;flex:0 0 7px;border-radius:50%;background:var(--gold);box-shadow:0 0 11px rgba(201,154,105,.65);animation:ytdPulse 1.3s infinite}
.ytd-info{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:13px;margin-top:19px}
.ytd-info article{min-height:100px;padding:17px;border:1px solid var(--line);border-radius:16px;background:linear-gradient(145deg,#211a15,#171310)}
.ytd-info strong{display:flex;align-items:center;gap:9px;margin-bottom:8px;color:#f0dfcd;font-size:12px}
.ytd-info strong:before{content:"";width:6px;height:6px;border-radius:50%;background:var(--gold)}
.ytd-info span,.ytd-faq p{color:#ad9c89;font-size:11px;line-height:1.75}
.ytd-faq{display:grid;gap:9px}
.ytd-faq details{padding:15px 16px;border:1px solid var(--line);border-radius:13px;background:rgba(12,10,9,.35)}
.ytd-faq summary{color:#f0dfcd;font-size:13px;font-weight:750;cursor:pointer}
.ytd-faq p{margin:10px 0 0}
.ytd-note{max-width:850px;margin:18px auto 0;color:#8f7e6d;font-size:10px;line-height:1.8;text-align:center}
.yd-card{padding:5px 0 0}
.yd-review{display:flex;gap:12px;align-items:center;margin:0 0 22px;color:#c2ad97;font-size:13px;line-height:1.5}
.yd-video-image{position:relative;overflow:hidden;border:1px solid var(--line);border-radius:17px;background:#211912;aspect-ratio:16/9}
.yd-video-image img{display:block;width:100%;height:100%;object-fit:cover}
.yd-play{position:absolute;top:50%;left:50%;display:grid;width:58px;height:58px;place-items:center;transform:translate(-50%,-50%);border:1px solid #ffffff55;border-radius:50%;background:#130f0bcc;color:#fff;font-size:21px}
.yd-title{margin:17px 0;color:#f5eee6;font-size:clamp(21px,4vw,28px);font-weight:850;letter-spacing:-.035em;line-height:1.25}
.yd-stats{display:flex;gap:8px;flex-wrap:wrap;margin:0 0 23px}
.yd-stat{display:inline-flex;align-items:center;gap:7px;padding:8px 12px;border:1px solid var(--line);border-radius:99px;background:#211a15;color:#ddc8b1;font-size:12px;font-weight:750}
.yd-select-wrap{position:relative;display:block;margin-bottom:12px}
.yd-select-wrap select{appearance:none;width:100%;height:62px;padding:0 48px 0 20px;border:1px solid var(--line);border-radius:15px;background:#120f0d;color:#f5e8d9;font-size:18px;font-weight:800}
.yd-chevron{position:absolute;top:50%;right:20px;transform:translateY(-50%);color:var(--gold2);font-size:22px;pointer-events:none}
.yd-download-card{display:flex;align-items:center;justify-content:space-between;gap:14px;padding:16px;border:1px solid var(--line);border-radius:15px;background:#241c16}
.yd-download-info{display:flex;flex-direction:column;gap:8px;color:#e4d1bd;font-size:14px}
.yd-process{align-self:flex-start;padding:6px 11px;border-radius:99px;background:rgba(201,154,105,.13);color:#e2b98e;font-size:11px;font-weight:800}
.yd-download{min-height:48px;padding:0 22px;border:0;border-radius:12px;background:linear-gradient(135deg,#d0a477,#98643d);color:#1b130d;font-size:14px;font-weight:850;white-space:nowrap;cursor:pointer}
.yd-another{width:100%;min-height:58px;margin-top:18px;border:1px solid var(--line);border-radius:15px;background:#211a15;color:#f0dfcd;font-size:15px;font-weight:800;cursor:pointer}
.yd-another:hover{border-color:var(--gold)}
.yd-sr{position:absolute;width:1px;height:1px;overflow:hidden;clip:rect(0,0,0,0)}
.yd-howto{margin:22px auto 0}
.yd-howto h2{margin:0 0 15px;font-size:22px}
.yd-howto p{color:#b9aa9b;line-height:1.7}
#ytd-file{padding:10px 12px}
#ytd-file::file-selector-button{margin-right:12px;padding:9px 12px;border:0;border-radius:9px;background:#3a2a1e;color:#f3dfc9;font-weight:700}
#ytd-file-result{border-color:var(--line)!important}
@keyframes ytdPulse{50%{opacity:.35;transform:scale(.8)}}
@media(max-width:760px){.ytd-result-grid{grid-template-columns:1fr}.ytd-preview-panel,.ytd-format-panel{padding:13px}}
@media(max-width:620px){.ytd-page{padding:30px 13px 60px}.ytd-hero{margin-bottom:22px}.ytd-title{font-size:clamp(34px,10vw,46px)}.ytd-inputrow{flex-wrap:wrap}.ytd-inputrow>.ytd-input{flex-basis:100%}.ytd-inputrow>.ytd-btn{flex:1}.ytd-utility{flex:1}.ytd-btn{min-height:52px}.ytd-info{grid-template-columns:1fr;gap:9px}.ytd-info article{min-height:0;padding:14px}.yd-download-card{padding:13px}.yd-download{padding:0 15px}.yd-videohead{align-items:flex-start}.yd-thumb{width:120px}.ytd-tabs{display:grid;grid-template-columns:1fr 1fr}.ytd-tab{padding:0 9px}.ytd-table th,.ytd-table td{padding:10px 8px;font-size:11px}}
@media(max-width:390px){.ytd-inputrow{gap:7px}.ytd-utility{padding:0 10px}.yd-download-card{align-items:flex-start;flex-direction:column}.yd-download{width:100%}}
@media(prefers-reduced-motion:reduce){.ytd-status:not(:empty):before{animation:none}.ytd-btn,.ytd-download{transition:none}}
</style>
@endpush

@section('content')
<div class="yd-sitebar"><div class="yd-brand"><span class="yd-brand-icon">⬇</span><strong>YTDown</strong></div><div class="yd-tools"><span>◎ EN</span><button type="button" id="yd-theme" aria-label="Thema wijzigen">◐</button><button type="button" id="yd-menu">☰ Menu</button></div></div>
<main class="ytd-page"><div class="ytd-wrap">
<header class="ytd-hero"><div class="ytd-pill">MASHAL STUDIO · VIDEO TOOLS</div><h1 class="ytd-title">YouTube Video Downloader</h1><p class="ytd-sub">Plak een openbare YouTube-link, bekijk de beschikbare kwaliteiten en kies je MP4-video of MP3-audio.</p></header>
<section class="ytd-panel" aria-label="YouTube downloader"><h2 style="margin:0 0 16px;color:#f5f6fa;font-size:clamp(21px,3vw,28px)">Download een YouTube-video</h2>
<form id="ytd-form">@csrf<div class="ytd-inputrow"><label for="ytd-url" style="display:block;position:absolute;width:1px;height:1px;overflow:hidden;clip:rect(0,0,0,0)">YouTube link</label><input class="ytd-input" id="ytd-url" type="url" placeholder="https://www.youtube.com/watch?v=..." autocomplete="url" required><button class="ytd-utility" id="ytd-paste" type="button">Plakken</button><button class="ytd-utility" id="ytd-clear" type="button">Wissen</button><button class="ytd-btn" id="ytd-submit" type="submit">Download</button></div><p class="ytd-hint">YouTube-video’s en Shorts-links worden ondersteund. Plak de link en analyseer de beschikbare formaten.</p><p class="ytd-hint" style="text-align:center;margin-top:14px">How did YTDown work for you? Leave a review on Trustpilot.</p></form>
<p class="ytd-error" id="ytd-error" role="alert"></p>
<div id="ytd-entry-stage"><p class="ytd-hint" style="margin:15px 2px 0;text-align:center">Free · No signup · Download now</p></div>
<div class="ytd-result" id="ytd-result">
 <div class="yd-card">
  <div class="yd-review">♡ <span>How did YTDown work for you? <u>Leave a review on Trustpilot</u></span></div>
  <div class="yd-video-image"><img id="ytd-preview-image" alt="Videominiatuur" loading="lazy"><span class="yd-play">▶</span></div>
  <h2 class="yd-title" id="ytd-video-title"></h2>
  <div class="yd-stats" id="ytd-stats"></div>
  <label class="yd-select-wrap"><span class="yd-sr">Kies videokwaliteit</span><select id="ytd-quality-select" aria-label="Videokwaliteit"></select><span class="yd-chevron">⌄</span></label>
  <div class="yd-download-card"><div class="yd-download-info"><span class="yd-process" id="ytd-process">Needs processing</span><span id="ytd-format-description">MP4 · HD</span></div><button class="yd-download" id="ytd-card-download" type="button">↓ Download</button></div>
  <p class="ytd-status" id="ytd-status" aria-live="polite"></p>
  <button type="button" class="yd-another" id="ytd-another">↗　Download another video</button>
 </div>
</div>
</section>
<section class="ytd-info"><article><strong>1. Link plakken</strong><span>Gebruik een YouTube- of Shorts-link.</span></article><article><strong>2. Kwaliteit ophalen</strong><span>De backend leest de beschikbare streamformaten uit.</span></article><article><strong>3. Downloaden</strong><span>Kies een echte beschikbare resolutie of MP3-audio.</span></article></section>

<section class="ytd-panel" style="margin:22px auto 0" aria-label="Eigen videobestand converteren">
 <div style="display:flex;align-items:center;gap:12px;margin-bottom:8px"><span class="ytd-pill">MASHAL STUDIO · LOCAL FILE</span></div>
 <h2 style="margin:12px 0 8px;color:#f5f6fa;font-size:clamp(21px,4vw,29px);letter-spacing:-.035em">Download je eigen videobestand</h2>
 <p class="ytd-sub" style="text-align:left;margin:0 0 18px">Upload een video die van jou is of waarvoor je toestemming hebt. De bronresolutie wordt automatisch gelezen; de hoogste passende MP4-kwaliteit wordt voorgeselecteerd.</p>
 <div class="ytd-inputrow" style="align-items:center"><input class="ytd-input" id="ytd-file" type="file" accept="video/mp4,video/quicktime,video/webm,video/x-matroska,video/x-msvideo,audio/*"><button class="ytd-btn" id="ytd-file-analyze" type="button">Bestand analyseren →</button></div>
 <p class="ytd-hint">Maximaal 500 MB. De browser uploadt het bestand veilig naar je SmartDesk-server voor verwerking.</p>
 <div class="ytd-error" id="ytd-file-error" role="alert"></div>
 <div id="ytd-file-result" style="display:none;margin-top:18px;padding-top:18px;border-top:1px solid rgba(255,255,255,.08)">
  <div style="display:flex;justify-content:space-between;gap:12px;flex-wrap:wrap;margin-bottom:14px"><div><strong id="ytd-file-name" style="display:block;color:#f5f6fa;font-size:14px;overflow-wrap:anywhere"></strong><span id="ytd-file-meta" class="ytd-hint"></span></div><span id="ytd-file-source" class="ytd-pill"></span></div>
  <div class="ytd-inputrow"><select id="ytd-file-format" class="ytd-input" aria-label="Bestandsformaat"><option value="mp4">MP4-video</option><option value="mp3">MP3-audio</option></select><select id="ytd-file-quality" class="ytd-input" aria-label="MP4-resolutie"></select><button class="ytd-btn" id="ytd-file-download" type="button">MP4 downloaden ↓</button></div>
  <p class="ytd-status" id="ytd-file-status" aria-live="polite"></p>
 </div>
</section>
<section class="ytd-panel" style="margin:22px auto 0" aria-label="Downloader informatie">
 <div class="ytd-pill">YTDOWN-STYLE · NOTICES</div>
 <h2 style="margin:13px 0 9px;color:#f5f6fa;font-size:clamp(21px,4vw,29px)">Best YouTube Downloader</h2>
 <p class="ytd-sub" style="text-align:left;margin:0">Mashal Studio biedt een eenvoudige downloader-interface voor video’s en audio. Plak een link, controleer de beschikbare formaten en kies zelf de kwaliteit. De werkelijke opties zijn afhankelijk van de bron en de technische beschikbaarheid.</p>
 <div class="ytd-info" style="margin-top:18px">
  <article><strong>Fast and simple</strong><span>Geen account of aparte software nodig om de link te analyseren.</span></article>
  <article><strong>Android and iOS</strong><span>De pagina past zich aan mobiele telefoons, tablets en desktop aan.</span></article>
  <article><strong>HD video options</strong><span>Beschikbare resoluties worden uit de broninformatie gelezen; niet iedere video biedt dezelfde kwaliteit.</span></article>
 </div>
 <h3 style="margin:25px 0 12px;color:#f5f6fa;font-size:18px">Frequently Asked Questions</h3>
 <div class="ytd-faq">
  <details><summary>Where are downloads saved?</summary><p>Downloads worden doorgaans opgeslagen in de standaard Downloads-map van je browser of apparaat. Op iPhone kun je ze terugvinden in Bestanden, afhankelijk van je browserinstellingen.</p></details>
  <details><summary>How do I download audio?</summary><p>Plak de link, druk op Download en kies daarna Audio (MP3), als de bron een geschikte audiostream aanbiedt.</p></details>
  <details><summary>How long does processing take?</summary><p>Dat hangt af van de lengte, kwaliteit, bestandsgrootte en de bereikbaarheid van de bron. De voortgang verschijnt tijdens de verwerking.</p></details>
  <details><summary>Why is a video or quality unavailable?</summary><p>Niet elke video biedt dezelfde formaten. Leeftijdsbeperkingen, privacy-instellingen, regiobeperkingen, auteursrechtelijke beperkingen of weigering door de bron kunnen downloads verhinderen.</p></details>
  <details><summary>Can I use this on iPhone or Android?</summary><p>Ja, de interface is responsive. De browser bepaalt hoe het bestand na een succesvolle download wordt opgeslagen.</p></details>
 </div>
 <h3 style="margin:25px 0 10px;color:#f5f6fa;font-size:18px">Notices</h3>
 <p class="ytd-hint" style="margin:0">Mashal Studio is geen onderdeel van YouTube en wordt niet door YouTube onderschreven. Download alleen materiaal dat van jou is of waarvoor je toestemming hebt. Auteursrechtelijk beschermde content waarvoor je geen toestemming hebt, is niet bedoeld om via deze tool te downloaden. De gebruiker is verantwoordelijk voor naleving van toepasselijke wetgeving en platformvoorwaarden.</p>
</section>
<section class="yd-howto"><h2>How to download a YouTube video</h2><p>1. Open YouTube and copy the link of a public video.</p><p>2. Paste the link in the downloader above and press Download.</p><p>3. Choose an available resolution and press Download to process your file.</p></section>
<p class="ytd-note">Gebruik downloads alleen voor content die van jou is of waarvoor je toestemming hebt. Privévideo’s, DRM en accountbeperkingen worden niet omzeild. Beschikbaarheid kan veranderen door YouTube.</p>
</div></main>
@endsection

@push('scripts')
<script>
(() => {
 const form=document.getElementById('ytd-form'), input=document.getElementById('ytd-url'), submit=document.getElementById('ytd-submit');
 const error=document.getElementById('ytd-error'), result=document.getElementById('ytd-result'), entryStage=document.getElementById('ytd-entry-stage'), rows=document.getElementById('ytd-rows'), empty=document.getElementById('ytd-empty'), status=document.getElementById('ytd-status');
 const csrf=form.querySelector('input[name="_token"]').value;
 const pasteButton=document.getElementById('ytd-paste'),clearButton=document.getElementById('ytd-clear'),anotherButton=document.getElementById('ytd-another');
 pasteButton.addEventListener('click',async()=>{try{const value=await navigator.clipboard.readText();if(value){input.value=value;input.focus();}}catch(_){showError('Plakken is niet beschikbaar. Houd het invoerveld ingedrukt en kies Plak.');}});
 clearButton.addEventListener('click',()=>{input.value='';input.focus();error.classList.remove('show');result.classList.remove('show');entryStage.style.display='block';status.textContent='';});
 anotherButton.addEventListener('click',()=>{input.value='';token=null;qualities=[];result.classList.remove('show');entryStage.style.display='block';form.style.display='block';document.querySelector('.ytd-hint').style.display='block';error.classList.remove('show');status.textContent='';submit.disabled=false;submit.textContent='Download';input.focus();window.scrollTo({top:0,behavior:'smooth'});});
 const bestWrap=document.getElementById('ytd-best-wrap'), bestButton=document.getElementById('ytd-best-button'), bestLabel=document.getElementById('ytd-best-label');

 const fileInput=document.getElementById('ytd-file'), fileAnalyze=document.getElementById('ytd-file-analyze');
 const fileError=document.getElementById('ytd-file-error'), fileResult=document.getElementById('ytd-file-result');
 const fileQuality=document.getElementById('ytd-file-quality'), fileFormat=document.getElementById('ytd-file-format'), fileDownload=document.getElementById('ytd-file-download');
 const fileStatus=document.getElementById('ytd-file-status');
 const syncFileFormat=()=>{const mp4=fileFormat.value==='mp4';fileQuality.style.display=mp4?'':'none';fileDownload.textContent=mp4?'MP4 downloaden ↓':'MP3 downloaden ↓';};
 fileFormat.addEventListener('change',syncFileFormat);
 let uploadToken=null, uploadBusy=false;
 const fileFail=(message)=>{fileError.textContent=message;fileError.classList.add('show');};
 fileAnalyze.addEventListener('click',async()=>{
  fileError.classList.remove('show');fileResult.style.display='none';
  const file=fileInput.files&&fileInput.files[0];
  if(!file){fileFail('Kies eerst een video- of audiobestand.');return;}
  if(file.size>500*1024*1024){fileFail('Dit bestand is groter dan 500 MB.');return;}
  fileAnalyze.disabled=true;fileAnalyze.textContent='Analyseren…';
  try{
   const body=new FormData();body.append('_token',csrf);body.append('media',file);
   const response=await fetch(@json(route('youtube-downloader.upload')),{method:'POST',headers:{'Accept':'application/json','X-CSRF-TOKEN':csrf},body});
   const data=await response.json();if(!response.ok)throw new Error(data.message||'Bestand kon niet worden geanalyseerd.');
   uploadToken=data.token;
   document.getElementById('ytd-file-name').textContent=data.name||file.name;
   document.getElementById('ytd-file-meta').textContent=data.width&&data.height?data.width+' × '+data.height+' px':'Audiobestand';
   document.getElementById('ytd-file-source').textContent=data.width&&data.height?'BRON '+Math.min(data.width,data.height)+'p':'AUDIO';
   fileQuality.innerHTML='';fileFormat.innerHTML='';
   const qualities=(data.qualities||[]).slice().sort((a,b)=>b-a), hasVideo=Boolean(data.has_video&&qualities.length), hasAudio=Boolean(data.has_audio);
   if(!hasVideo&&!hasAudio)throw new Error('Dit bestand bevat geen ondersteunde video- of audiostream.');
   if(hasVideo){const mp4=document.createElement('option');mp4.value='mp4';mp4.textContent='MP4-video';fileFormat.appendChild(mp4);}
   if(hasAudio){const mp3=document.createElement('option');mp3.value='mp3';mp3.textContent='MP3-audio';fileFormat.appendChild(mp3);}
   qualities.forEach((q,index)=>{
    const option=document.createElement('option');option.value=String(q);option.textContent=q+'p MP4'+(index===0?' · hoogste bronkwaliteit':'');fileQuality.appendChild(option);
   });
   fileFormat.value=hasVideo?'mp4':'mp3';
   if(qualities.length)fileQuality.value=String(Math.max(...qualities));
   syncFileFormat();
   fileResult.style.display='block';fileStatus.textContent=hasVideo?'Bron gecontroleerd. Kies MP4 of MP3 en selecteer de gewenste resolutie.':'Audiobestand herkend. MP3-conversie is beschikbaar.';
  }catch(e){fileFail(e.message||'Analyseren mislukt.');}
  finally{fileAnalyze.disabled=false;fileAnalyze.textContent='Bestand analyseren →';}
 });
 fileDownload.addEventListener('click',async()=>{
  if(!uploadToken||uploadBusy)return;uploadBusy=true;fileDownload.disabled=true;fileDownload.textContent='Converteren…';fileError.classList.remove('show');
  try{
   const format=fileFormat.value||'mp4';
   const body=new FormData();body.append('_token',csrf);body.append('token',uploadToken);body.append('format',format);if(format==='mp4')body.append('quality',fileQuality.value);
   fileStatus.textContent=(format==='mp4'?'MP4':'MP3')+' wordt opgebouwd en gecontroleerd…';
   const response=await fetch(@json(route('youtube-downloader.convert')),{method:'POST',headers:{'Accept':'application/json','X-CSRF-TOKEN':csrf},body});
   if(!response.ok){let data={};try{data=await response.json();}catch(_){}throw new Error(data.message||'Conversie mislukt.');}
   const blob=await response.blob();if(!blob.size)throw new Error('De server heeft een leeg bestand teruggegeven.');
   const disposition=response.headers.get('Content-Disposition')||'';const match=disposition.match(/filename="?([^";]+)"?/i);
   const name=match?match[1]:(format==='mp3'?'mashal-studio-audio.mp3':'mashal-studio-'+fileQuality.value+'p.mp4');
   const objectUrl=URL.createObjectURL(blob),link=document.createElement('a');link.href=objectUrl;link.download=name;document.body.appendChild(link);link.click();link.remove();setTimeout(()=>URL.revokeObjectURL(objectUrl),60000);
   fileStatus.textContent='Klaar. '+format.toUpperCase()+'-bestand is gegenereerd en de download is gestart.';
  }catch(e){fileFail(e.message||'Download mislukt.');fileStatus.textContent='';}
  finally{uploadBusy=false;fileDownload.disabled=false;syncFileFormat();}
 });

 let token=null, qualities=[], hasAudio=false, mode='video', busy=false, currentDuration=0, currentViews=null, currentLikes=null, currentComments=null, currentSizes={};
 const showError=(message)=>{error.textContent=message;error.classList.add('show');};
 const duration=(s)=>{s=Number(s||0);if(!s)return '';const h=Math.floor(s/3600),m=Math.floor((s%3600)/60),sec=s%60;return [h,m,sec].map((n,i)=>i===0&&h===0?null:String(n).padStart(2,'0')).filter(Boolean).join(':');};
 document.getElementById('yd-theme').addEventListener('click',()=>document.querySelector('.ytd-page').classList.toggle('yd-dark'));
 document.getElementById('yd-menu').addEventListener('click',()=>document.querySelector('.yd-howto')?.scrollIntoView({behavior:'smooth'}));
 const qualitySelect=document.getElementById('ytd-quality-select'), cardDownload=document.getElementById('ytd-card-download'), formatDescription=document.getElementById('ytd-format-description');
 const render=()=>{
  qualitySelect.innerHTML='';
  qualities.slice().sort((a,b)=>b-a).forEach(q=>{const option=document.createElement('option');option.value=String(q);const size=currentSizes[q];option.textContent=q+'p · MP4'+(q>=2160?' · 4K':q>=1440?' · 2K':q>=1080?' · FHD':q>=720?' · HD':'')+(size&&size.bytes?' · '+(size.approx?'~':'')+(Number(size.bytes)/1000000).toFixed(2)+' MB':'');qualitySelect.appendChild(option);});
  if(hasAudio){const audio=document.createElement('option');audio.value='audio';audio.textContent='Audio · MP3';qualitySelect.appendChild(audio);}
  updateSelected();
  const stats=document.getElementById('ytd-stats');stats.innerHTML='';
  [[ '◷',duration(currentDuration) ],[ '◉',formatCount(currentViews) ],[ '♡',formatCount(currentLikes) ],[ '◯',formatCount(currentComments) ]].forEach(([icon,value])=>{if(!value)return;const item=document.createElement('span');item.className='yd-stat';item.textContent=icon+' '+value;stats.appendChild(item);});
 };
 function formatCount(value){const n=Number(value||0);if(!n)return '';if(n>=1000000)return (n/1000000).toFixed(1).replace('.0','')+'M';if(n>=1000)return (n/1000).toFixed(1).replace('.0','')+'K';return String(n);}
 function updateSelected(){
  const value=qualitySelect.value;
  if(value==='audio'){formatDescription.textContent='MP3 · Audio';cardDownload.onclick=()=>startDownload({label:'Audio',format:'mp3',quality:null},cardDownload);return;}
  const q=Number(value||qualities[0]||0),label=q>=2160?'4K':q>=1440?'2K':q>=1080?'FHD':q>=720?'HD':q+'p';
  const size=currentSizes[q];formatDescription.textContent='MP4 · '+label+(size&&size.bytes?' · '+(size.approx?'~':'')+(Number(size.bytes)/1000000).toFixed(2)+' MB':'');
  cardDownload.onclick=()=>startDownload({label:q+'p',format:'mp4',quality:q},cardDownload);
 }
 qualitySelect.addEventListener('change',updateSelected);

 document.querySelectorAll('.ytd-tab').forEach(t=>t.addEventListener('click',()=>{mode=t.dataset.mode;render();}));
 async function startDownload(item,button){
  if(busy||!token)return;busy=true;cardDownload.disabled=true;button.textContent='Starten…';status.textContent='Download wordt voorbereid…';document.getElementById('ytd-process').textContent='Needs processing';
  try{
   const body=new FormData();body.append('_token',csrf);body.append('token',token);body.append('format',item.format);if(item.quality)body.append('quality',String(item.quality));
   const response=await fetch(@json(route('youtube-downloader.prepare')),{method:'POST',headers:{'Accept':'application/json','X-CSRF-TOKEN':csrf},body});
   const data=await response.json();if(!response.ok)throw new Error(data.message||'Download kon niet starten.');
   status.textContent='Video wordt verwerkt. Dit kan even duren…';document.getElementById('ytd-process').textContent='Processing…';
   let finished=false;
   for(let i=0;i<180;i++){
    await new Promise(resolve=>setTimeout(resolve,2000));
    const poll=await fetch(data.status_url,{headers:{'Accept':'application/json'},credentials:'same-origin',cache:'no-store'});
    let state={};try{state=await poll.json();}catch(_){throw new Error('De server gaf geen geldige downloadstatus terug (HTTP '+poll.status+').');}
    if(!poll.ok)throw new Error(state.message||'Downloadstatus kon niet worden opgehaald (HTTP '+poll.status+').');
    if(state.status==='failed')throw new Error(state.message||'Download mislukt.');
    if(state.status==='queued'||state.status==='processing'){
     status.textContent=state.status==='queued'?'Download staat in de wachtrij…':'Video wordt verwerkt…';
     document.getElementById('ytd-process').textContent=state.status==='queued'?'Queued…':'Processing…';
    }
    if(state.status==='ready'&&state.download_url){window.location.assign(state.download_url);status.textContent='Bestand klaar — de download wordt geopend.';document.getElementById('ytd-process').textContent='Ready';finished=true;break;}
   }
   if(!finished)throw new Error('De download duurt te lang. Probeer het opnieuw.');
  }catch(e){
   const message=e&&e.message?e.message:'Download mislukt.';
   status.textContent=message;
   document.getElementById('ytd-process').textContent='Download mislukt';
   showError(message);
   error.scrollIntoView({behavior:'smooth',block:'center'});
  }
  finally{busy=false;cardDownload.disabled=false;button.textContent='↓ Opnieuw proberen';}
 }
 form.addEventListener('submit',async e=>{
  e.preventDefault();error.classList.remove('show');result.classList.remove('show');status.textContent='YouTube-formaten ophalen…';submit.disabled=true;submit.textContent='Analyseren…';token=null;
  try{
   const response=await fetch(@json(route('youtube-downloader.analyze')),{method:'POST',headers:{'Content-Type':'application/json','Accept':'application/json','X-CSRF-TOKEN':csrf},body:JSON.stringify({url:input.value.trim()})});
   const data=await response.json();if(!response.ok)throw new Error(data.message||'De YouTube-link kon niet worden geanalyseerd.');
   token=data.token;qualities=data.qualities||[];hasAudio=!!data.has_audio;currentDuration=Number(data.duration||0);currentViews=data.view_count;currentLikes=data.like_count;currentComments=data.comment_count;currentSizes=data.quality_sizes||{};
   document.getElementById('ytd-preview-image').src=data.thumbnail||'';document.getElementById('ytd-video-title').textContent=data.title||'YouTube-video';
   mode='video';render();entryStage.style.display='none';form.style.display='none';document.querySelector('.ytd-hint').style.display='none';result.classList.add('show');status.textContent=qualities.length+' beschikbare videokwaliteiten gevonden'+(hasAudio?' · audio beschikbaar':'');result.scrollIntoView({behavior:'smooth',block:'start'});
  }catch(e){
   status.textContent='';
   const message=e&&e.message?e.message:'Er ging iets mis.';
   const blocked=/sign in to confirm|not a bot|aanmelding|automatische toegang|http 403|weigert toegang/i.test(message);
   if(blocked){
    showError('YouTube blokkeert automatische toegang vanaf deze server. Gebruik hieronder “Download je eigen videobestand”: upload je eigen video uit YouTube Studio of Google Takeout. SmartDesk kan die daarna naar MP4 of MP3 converteren.');
    const localImport=document.querySelector('[aria-label="Eigen videobestand converteren"]');
    if(localImport){localImport.scrollIntoView({behavior:'smooth',block:'center'});fileInput.focus({preventScroll:true});}
   }else{showError(message);}
  }
  finally{submit.disabled=false;submit.textContent='Download';}
 });
})();
</script>
@endpush
