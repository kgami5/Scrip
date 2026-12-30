<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1,viewport-fit=cover">
<title>Boost3000 • Order</title>
<meta name="description" content="Boost3000 : le film dont tu choisis la suite. Chaque choix mène à un service : TikTok, Instagram, Twitch, X, Telegram, YouTube.">
<meta name="theme-color" content="#000000">
<link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Barlow+Condensed:wght@500;600;700&family=Barlow:wght@500;600&display=swap">
<style>
/* Tout est rangé sous #b3u : rien ne déborde sur le reste du site */
#b3u,#b3u *,#b3uOpen{box-sizing:border-box;margin:0;padding:0;-webkit-tap-highlight-color:transparent}
#b3u{--c:#f2c27a;--on:#17110a;--d:"Barlow Condensed","Arial Narrow",system-ui,sans-serif;--b:Barlow,system-ui,-apple-system,"Segoe UI",sans-serif;--bt:56px;position:fixed;inset:0;height:var(--vh,100%);z-index:2147483000;overflow:hidden;background:#000;color:#f4efe6;font:500 16px/1.4 var(--b);user-select:none;-webkit-user-select:none}
#b3u[hidden],#b3u [hidden],#b3uOpen[hidden]{display:none!important}
#b3u button,#b3u a{font:inherit;color:inherit;border:0;background:none;cursor:pointer;text-decoration:none}
#b3u :focus-visible,#b3uOpen:focus-visible{outline:2px solid #fff;outline-offset:2px}
#b3u video{position:absolute;inset:0;width:100%;height:100%;object-fit:cover;opacity:0;transition:opacity .55s}#b3u video.on{opacity:1}#b3u{background:radial-gradient(120% 70% at 70% 20%,#6b4a2c,#1c130c 60%,#000)}
/* bandes noires de cinéma */
#b3u::before{content:"";position:absolute;left:0;right:0;top:0;height:calc(var(--bt) + env(safe-area-inset-top));background:#000;z-index:1;pointer-events:none}
#b3u .foot{position:absolute;left:0;right:0;bottom:0;padding:16px 16px calc(16px + env(safe-area-inset-bottom));background:#000;z-index:2;transition:transform .5s cubic-bezier(.2,.8,.2,1)}
#b3u .fade{position:absolute;left:0;right:0;bottom:100%;height:120px;background:linear-gradient(rgba(0,0,0,0),rgba(0,0,0,.72));pointer-events:none}
#b3u .ui{position:absolute;inset:0;z-index:2;pointer-events:none;opacity:0;transition:opacity 1.2s .4s}#b3u.live .ui{opacity:1}#b3u.live .ui a,#b3u.live .ui button{pointer-events:auto}#b3u.land .ui{opacity:0;transition:opacity .3s}
#b3u svg{display:block}#b3u .i{width:20px;height:20px;fill:none;stroke:currentColor;stroke-width:1.9;stroke-linecap:round;stroke-linejoin:round}
#b3u .top{position:absolute;right:0;left:0;top:0;padding:calc(6px + env(safe-area-inset-top)) 8px 0 16px;display:flex;align-items:center;height:calc(var(--bt) + env(safe-area-inset-top));z-index:3}
#b3u .top b{flex:1;font:700 22px/1 var(--d);letter-spacing:.04em}
#b3u .top .tb{width:44px;height:44px;display:grid;place-items:center;color:#cfc7ba}#b3u .tb:hover{color:#fff}
#b3u .sub{position:absolute;left:18px;right:18px;bottom:calc(100% + 14px);text-align:center;font-size:19px;line-height:1.35;text-shadow:0 1px 3px #000,0 0 10px #000;text-wrap:balance;transition:opacity .35s}
#b3u .sub.off{opacity:0}
/* choix */
#b3u .ch{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:6px}
#b3u .ch a{display:flex;align-items:center;gap:9px;min-height:54px;padding:5px 8px;border-radius:4px;background:#1c1a18;transition:background .2s}
#b3u .ch a:hover{background:#322e29}#b3u .ch a:active{background:#443d35}
#b3u .ic{flex:none;width:34px;height:34px;border-radius:8px;display:grid;place-items:center;background:var(--p);color:var(--o)}#b3u .ic svg{width:60%;height:60%}
#b3u .ch b{display:block;font:600 min(18px,4.5vw)/1.1 var(--d)}#b3u .ch small{display:block;font-size:13.5px;line-height:1.25;color:#b9b0a2}
#b3u .act{display:flex;gap:8px}#b3u .act a,#b3u .act button{min-height:54px;border-radius:4px;display:flex;align-items:center;justify-content:center;gap:12px;font:600 min(20px,4.5vw)/1.1 var(--d);padding:6px 10px;white-space:nowrap}
#b3u .act a{flex:1;background:var(--c);color:var(--on)}#b3u .act a:hover{filter:brightness(1.12)}#b3u .act a svg{width:22px;height:22px}#b3u .act button{background:#1c1a18}#b3u .act button:hover{background:#322e29}
#b3u .plus{display:none;position:absolute;right:8px;top:calc(var(--bt) + 6px + env(safe-area-inset-top));background:#121110;border-radius:4px;padding:2px 16px;z-index:4}#b3u .plus.in{display:block}#b3u .plus a{display:flex;gap:12px;align-items:center;min-height:50px;font-weight:600}#b3u .plus a+a{border-top:1px solid #35302a}
#b3uOpen{position:fixed;right:18px;bottom:calc(22px + env(safe-area-inset-bottom,0px));width:60px;height:60px;border:0;border-radius:50%;z-index:2147483000;cursor:pointer;background:#111;color:#fff;display:grid;place-items:center;box-shadow:0 0 0 2px #f2c27a,0 8px 22px rgba(0,0,0,.5)}#b3uOpen svg{width:26px;height:26px;fill:#f2c27a}
/* secours sans WebGL : les choix restent utilisables */
#b3u.flat{overflow:auto}#b3u.flat>canvas,#b3u.flat .tb:not([data-r=close]),#b3u.flat .fade{display:none}#b3u.flat .ui{opacity:1;pointer-events:auto}#b3u.flat .foot{top:110px;bottom:auto}
@media(min-width:800px) and (min-aspect-ratio:1/1){#b3u{--bt:64px}#b3u .foot{padding:16px 4vw 18px}#b3u .ch{grid-template-columns:repeat(4,minmax(0,1fr));gap:8px;max-width:1150px;margin:auto}#b3u .act{max-width:560px;margin:auto}#b3u .top{padding-left:4vw;padding-right:3vw}#b3u .sub{font-size:23px}}
@media(max-height:520px){#b3u{--bt:46px}#b3u .foot{padding:8px 12px}#b3u .ch{grid-template-columns:repeat(4,minmax(0,1fr));gap:5px}#b3u .ch a{min-height:44px}#b3u .ch small{display:none}#b3u .act a,#b3u .act button{min-height:44px}}
@media(prefers-reduced-motion:reduce){#b3u *,#b3u{animation-duration:.01s!important;transition-duration:.01s!important}}
#b3u .wait{position:absolute;left:0;top:calc(var(--bt) + env(safe-area-inset-top));height:2px;width:35%;background:#f2c27a;z-index:3;opacity:0}#b3u.busy .wait{opacity:1;animation:b3w 1.1s linear infinite}@keyframes b3w{from{transform:translateX(-100%)}to{transform:translateX(300%)}}
#b3u .fade{display:none}#b3u .foot{background:linear-gradient(rgba(0,0,0,0),rgba(0,0,0,.8) 26px,#000 80%);padding-top:34px}#b3u .sub{bottom:calc(100% - 18px)}#b3u::before{background:linear-gradient(rgba(0,0,0,.75),rgba(0,0,0,0))}
#b3u .ch a{background:rgba(30,27,24,.92)}
</style>
</head>
<body>
<div id="b3u" role="region" aria-label="Boost3000, le film interactif">
 <video muted playsinline webkit-playsinline preload="auto" aria-hidden="true" tabindex="-1"></video><video muted playsinline webkit-playsinline preload="none" aria-hidden="true" tabindex="-1"></video>
 <div class="wait" aria-hidden="true"></div>
 <div class="ui">
  <div class="top"><b>BOOST3000</b><button class="tb" data-r="snd" aria-label="Son"></button><button class="tb" data-r="menu" aria-label="Compte" aria-expanded="false"></button><button class="tb" data-r="close" aria-label="Fermer le film"></button></div>
  <div class="plus" data-r="plus"></div>
  <div class="foot"><div class="fade"></div><p class="sub" data-r="sub" aria-live="polite"></p><nav class="ch" data-r="ch" aria-label="Choisis la suite"></nav><div class="act" data-r="act" hidden></div></div>
 </div>
</div>
<button id="b3uOpen" hidden aria-label="Rouvrir le film Boost3000"><svg viewBox="0 0 24 24"><path d="M7 4.5v15a1 1 0 001.5.86l12.5-7.5a1 1 0 000-1.72L8.5 3.64A1 1 0 007 4.5z"/></svg></button>
<noscript><style>#b3u{display:none!important}</style><p><a href="https://boost3000.fr/order/tiktok">TikTok</a> <a href="https://boost3000.fr/order/instagram">Instagram</a> <a href="https://boost3000.fr/order/own-twitch-followers">Twitch</a> <a href="https://boost3000.fr/order/x">X</a> <a href="https://boost3000.fr/order/telegram">Telegram</a> <a href="https://boost3000.fr/order/youtube">YouTube</a> <a href="https://boost3000.fr/order/free-services">Services gratuits</a></p></noscript>
<script>
(function(){
if(window.__b3u)return;window.__b3u=1;
/* ============================================================
   1. LES CHOIX ET LEURS LIENS — tout se règle ici
   v : nom du clip, ch : texte du choix, w puis a : les deux sous-titres
   par : trajet joué avant la scène ('monte' = l'escalier, 'marche' = vers le salon et la cuisine)
   ============================================================ */
const O='https://boost3000.fr/order/';
const PL=[
 {n:'TikTok',v:'tiktok',par:'monte',url:O+'tiktok',c:'#f4f1ea',on:'#111',p:'#000',ch:'Scroller au lit',w:'Encore cinq minutes au lit.',a:'Une vidéo. Puis une autre.'},
 {n:'Instagram',v:'instagram',par:'monte',url:O+'instagram',c:'#d62f86',on:'#fff',ch:'Prendre un selfie',w:'La lumière est parfaite, là.',a:'Celle-là, elle est bonne.'},
 {n:'Twitch',v:'twitch',par:'monte',url:O+'own-twitch-followers',c:'#7d3df0',on:'#fff',ch:'Lancer un live',w:'Le chat attend déjà.',a:'On est en direct.'},
 {n:'X',v:'x',par:'marche',url:O+'x',c:'#f4f1ea',on:'#111',p:'#000',ch:'Lire les actus',w:"D'abord, un café.",a:'Café chaud, actus fraîches.'},
 {n:'Telegram',v:'telegram',par:'monte',url:O+'telegram',c:'#1b86c4',on:'#fff',ch:'Envoyer un message',w:'Un mot, et il part.',a:'Message envoyé.'},
 {n:'YouTube',v:'youtube',par:'marche',url:O+'youtube',c:'#d30f20',on:'#fff',ch:'Regarder la télé',w:'Silence, ça commence.',a:'Tout le monde sur le canapé.'},
 {n:'Gratuit',v:'gratuit',url:O+'free-services',c:'#ffb92e',on:'#2a1600',ch:'Ouvrir le cadeau',w:'Il y a une boîte dans le couloir.',a:"C'est cadeau.",cta:'Voir les offres'},
 {n:'Zeus Treasures',v:'zeus',par:'monte',url:'https://t.me/GiftsLuxuryBot',c:'#3a63e8',on:'#fff',ch:'Jouer à la borne',w:'La borne du grenier est allumée.',a:'Une dernière partie.',cta:'Jouer sur Telegram'}
];
/* Dossier des clips : intro.mp4, tiktok.mp4, instagram.mp4, twitch.mp4, x.mp4, telegram.mp4, youtube.mp4, gratuit.mp4, zeus.mp4 */
const CLIPS=['https://cdn.jsdelivr.net/gh/kgami5/Scrip@main/film/','https://raw.githubusercontent.com/kgami5/Scrip/refs/heads/main/film/'];
/* Trajets : monte.mp4, descend.mp4 (retour depuis l'étage), marche.mp4. Un trajet absent est simplement sauté. */
const TRAJETS=['monte','descend','marche'];
const INTRO='Une maison, huit histoires. Choisis la suite.';
const UTIL=[['Wallet','https://boost3000.fr/pay','wallet'],['Mes commandes','https://boost3000.fr/orders/all','bag'],['Utiliser un code','https://boost3000.fr/pay','ticket'],['Réglages du compte','https://boost3000.fr/menu','sliders']];
/* Pages du site où le film ne doit jamais s'afficher */
const isLinkPage=()=>{const p=location.pathname;return/^\/order\/.+/.test(p)||/^\/(orders|pay|menu|reg|login)/.test(p)||p.includes('/pages/2-privacy')||p.includes('/pages/1-terms-of-service')};
const LOGO={"TikTok": "M12.525.02c1.31-.02 2.61-.01 3.91-.02.08 1.53.63 3.09 1.75 4.17 1.12 1.11 2.7 1.62 4.24 1.79v4.03c-1.44-.05-2.89-.35-4.2-.97-.57-.26-1.1-.59-1.62-.93-.01 2.92.01 5.84-.02 8.75-.08 1.4-.54 2.79-1.35 3.94-1.31 1.92-3.58 3.17-5.91 3.21-1.43.08-2.86-.31-4.08-1.03-2.02-1.19-3.44-3.37-3.65-5.71-.02-.5-.03-1-.01-1.49.18-1.9 1.12-3.72 2.58-4.96 1.66-1.44 3.98-2.13 6.15-1.72.02 1.48-.04 2.96-.04 4.44-.99-.32-2.15-.23-3.02.37-.63.41-1.11 1.04-1.36 1.75-.21.51-.15 1.07-.14 1.61.24 1.64 1.82 3.02 3.5 2.87 1.12-.01 2.19-.66 2.77-1.61.19-.33.4-.67.41-1.06.1-1.79.06-3.57.07-5.36.01-4.03-.01-8.05.02-12.07z", "Twitch": "M11.571 4.714h1.715v5.143H11.57zm4.715 0H18v5.143h-1.714zM6 0L1.714 4.286v15.428h5.143V24l4.286-4.286h3.428L22.286 12V0zm14.571 11.143l-3.428 3.428h-3.429l-3 3v-3H6.857V1.714h13.714z", "X": "M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z", "Telegram": "M11.944 0A12 12 0 000 12a12 12 0 0012 12 12 12 0 0012-12A12 12 0 0012 0a12 12 0 00-.056 0zm4.962 7.224c.1-.002.321.023.465.14a.506.506 0 01.171.325c.016.093.036.306.02.472-.18 1.898-.962 6.502-1.36 8.627-.168.9-.499 1.201-.82 1.23-.696.065-1.225-.46-1.9-.902-1.056-.693-1.653-1.124-2.678-1.8-1.185-.78-.417-1.21.258-1.91.177-.184 3.247-2.977 3.307-3.23.007-.032.014-.15-.056-.212s-.174-.041-.249-.024c-.106.024-1.793 1.14-5.061 3.345-.48.33-.913.49-1.302.48-.428-.008-1.252-.241-1.865-.44-.752-.245-1.349-.374-1.297-.789.027-.216.325-.437.893-.663 3.498-1.524 5.83-2.529 6.998-3.014 3.332-1.386 4.025-1.627 4.476-1.635z", "YouTube": "M23.5 6.2a3 3 0 00-2.1-2.1C19.5 3.6 12 3.6 12 3.6s-7.5 0-9.4.5A3 3 0 00.5 6.2C0 8.1 0 12 0 12s0 3.9.5 5.8a3 3 0 002.1 2.1c1.9.5 9.4.5 9.4.5s7.5 0 9.4-.5a3 3 0 002.1-2.1c.5-1.9.5-5.8.5-5.8s0-3.9-.5-5.8zM9.6 15.6V8.4l6.2 3.6z"},GIFT="M20 12v9H4v-9M2 7h20v5H2zM12 22V7M12 7H7.5a2.5 2.5 0 110-5C11 2 12 7 12 7zM12 7h4.5a2.5 2.5 0 100-5C13 2 12 7 12 7z";

/* ============================================================
   2. LE LECTEUR — deux vidéos superposées pour des fondus sans coupure
   ============================================================ */
const root=document.getElementById('b3u'),opener=document.getElementById('b3uOpen'),$={};root.querySelectorAll('[data-r]').forEach(e=>$[e.dataset.r]=e);
const V=[...root.querySelectorAll('video')],calm=matchMedia('(prefers-reduced-motion:reduce)').matches;
const store={get:k=>{try{return localStorage.getItem('b3f_'+k)}catch(e){}},set:(k,v)=>{try{localStorage.setItem('b3f_'+k,v)}catch(e){}}};
const el=(t,a={},...k)=>{const e=document.createElement(t);for(const n in a)n.startsWith('on')?e.addEventListener(n.slice(2),a[n]):n=='html'?e.innerHTML=a[n]:e.setAttribute(n,a[n]);e.append(...k);return e};
const IC={close:'M6 6l12 12M18 6L6 18',user:'M12 12a4 4 0 100-8 4 4 0 000 8zM4 21c0-4 3.5-7 8-7s8 3 8 7',snd:'M4 9v6h4l5 4V5L8 9zM16 9a4 4 0 010 6M18.5 6.5a8 8 0 010 11',mute:'M4 9v6h4l5 4V5L8 9zM17 9.5l5 5M22 9.5l-5 5',home:'M3 11l9-8 9 8M5 10v10h5v-6h4v6h5V10',
 s0:'M12 8a4 4 0 100 8 4 4 0 000-8zM12 2v2M12 20v2M2 12h2M20 12h2M5 5l1.4 1.4M17.6 17.6L19 19M5 19l1.4-1.4M17.6 6.4L19 5',s1:'M7 16a5 5 0 0110 0M2 20h20M12 5v3M4 9l2 2M20 9l-2 2M2 16h2M20 16h2',s2:'M20 14.5A8.5 8.5 0 119.5 4 7 7 0 0020 14.5z',
 wallet:'M3 7a2 2 0 012-2h13v4M3 7v11a2 2 0 002 2h15a1 1 0 001-1v-9a1 1 0 00-1-1H5a2 2 0 01-2-2zM17 14.5h.01',bag:'M6 2L3 6v14a2 2 0 002 2h14a2 2 0 002-2V6l-3-4zM3 6h18M16 10a4 4 0 01-8 0',sliders:'M4 7h9M17 7h3M4 17h3M11 17h9M15 5v4M9 15v4',ticket:'M3 7.5A2.5 2.5 0 015.5 5h13A2.5 2.5 0 0121 7.5V10a2 2 0 000 4v2.5a2.5 2.5 0 01-2.5 2.5h-13A2.5 2.5 0 013 16.5V14a2 2 0 000-4zM14 5v2.5M14 10.8v2.4M14 16.5V19'};
const ico=n=>`<svg class="i" viewBox="0 0 24 24" aria-hidden="true"><path d="${IC[n]}"/></svg>`;
const BOLT='M14 1L4 14h6.5L9 23 20 9.5h-7z';
const logo=n=>n=='Instagram'?'<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1"><rect x="3" y="3" width="18" height="18" rx="5.2"/><circle cx="12" cy="12" r="4.1"/><circle cx="17.5" cy="6.5" r="1.15" fill="currentColor" stroke="none"/></svg>':n=='Gratuit'?`<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="${GIFT}"/></svg>`:`<svg viewBox="0 0 24 24" fill="currentColor"><path fill-rule="${n=='YouTube'?'evenodd':'nonzero'}" d="${LOGO[n]||BOLT}"/></svg>`;

let on=0,cur=-1,job=0,sound=store.get('snd')!=='0',shown=false,closed=false,timers=[];
const urls={};
/* prépare un clip : lecture directe, sinon téléchargement complet depuis GitHub */
function load(v,name,id){return new Promise((ok,ko)=>{let step=0;const clean=()=>{v.oncanplay=v.onerror=null;clearTimeout(t)};const next=async()=>{clearTimeout(t);if(id!=job)return ko();if(step==0){step=1;t=setTimeout(next,9000);v.src=urls[name]||CLIPS[0]+name+'.mp4';v.load();if(!calm){const q=v.play();q&&q.catch(()=>{})}/* lancé dans le toucher : le son est autorisé sur iPhone */}else if(step==1){step=2;t=setTimeout(()=>{clean();ko()},30000);try{const r=await fetch(CLIPS[1]+name+'.mp4');if(!r.ok)throw 0;const b=await r.blob();urls[name]=URL.createObjectURL(new Blob([b],{type:'video/mp4'}));if(id!=job)return ko();v.src=urls[name];v.load()}catch(e){clean();ko()}}else{clean();ko()}};let t;v.oncanplay=()=>{clean();ok()};v.onerror=next;next()})}
const wait=t=>new Promise(r=>setTimeout(r,t));
/* les trajets sont téléchargés d'avance, pour partir dès le toucher */
const pre={};let now='',skip=null;
function fetchPaths(){if(calm||pre.monte||(navigator.connection&&navigator.connection.saveData))return;TRAJETS.forEach(n=>pre[n]=(async()=>{for(const c of CLIPS)try{const r=await fetch(c+n+'.mp4');if(r.ok){urls[n]=URL.createObjectURL(new Blob([await r.blob()],{type:'video/mp4'}));return true}}catch(e){}return false})())}
/* dans le toucher : autorise le son sur les deux vidéos (iPhone) */
function bless(){if(!sound||calm)return;const h=V[1-on];h.muted=false;const q=h.play();q&&q.catch(()=>{});h.pause();V[on].muted=false}
/* affiche la vidéo cachée v, déjà chargée */
async function swap(v,name,id){v.currentTime=0;v.loop=name=='intro';v.muted=name=='intro'||!sound;if(!calm)await v.play().catch(()=>{v.muted=true;return v.play()});if(id!=job)return v.pause();const o=V[on];on=1-on;now=name;v.classList.add('on');o.classList.remove('on');setTimeout(()=>{if(o!=V[on])o.pause()},650)}
/* attend la fin d'un trajet ; toucher l'image le passe */
const finish=(v,id)=>new Promise(ok=>{let last=-1,still=0;const end=()=>{clearInterval(k);skip=null;ok()},k=setInterval(()=>{if(id!=job)return end();if(document.hidden||root.hidden)return;still=v.currentTime==last?still+1:0;last=v.currentTime;if(v.ended||v.currentTime>=v.duration-.3||still>40)end()},80);skip=end});
async function play(i,via,begin){const id=++job,name=i<0?'intro':PL[i].v;cur=i;skip=null;root.classList.add('busy');
 try{
  let v=V[1-on];v.preload='auto';
  if(via&&!calm&&pre[via]&&await Promise.race([pre[via],wait(1500)])===true){
   if(id!=job)return;v.muted=!sound;await load(v,via,id);if(id!=job)return;await swap(v,via,id);if(id!=job)return;root.classList.remove('busy');
   const done=finish(v,id);await wait(700);if(id!=job)return;
   /* la scène se charge en silence pendant le trajet */
   v=V[1-on];v.preload='auto';v.muted=true;v.loop=false;let ready=false;const l=load(v,name,id).then(()=>{ready=true;if(id==job)v.pause()});l.catch(()=>{});await done;if(id!=job)return;if(!ready)root.classList.add('busy');await l
  }else{if(id!=job)return;v.muted=i<0||!sound;await load(v,name,id)}
  if(id!=job)return;await swap(v,name,id)
 }catch(e){if(id==job&&i>=0){V[on].classList.remove('on');V[on].pause()}}
 if(id==job){root.classList.remove('busy');begin&&begin();if(i<0)setTimeout(fetchPaths,800)}}
const later=(f,t)=>timers.push(setTimeout(f,t));
function sub(t){$.sub.classList.add('off');later(()=>{$.sub.textContent=t;$.sub.classList.remove('off')},260)}
/* ============================================================
   3. LES CHOIX
   ============================================================ */
function choices(v){$.ch.hidden=!v;$.act.hidden=v||cur<0}
function go(i){timers.forEach(clearTimeout);timers=[];plus(false);const p=PL[i];root.style.setProperty('--c',p.c);root.style.setProperty('--on',p.on);bless();play(i,p.par,()=>later(()=>sub(p.a),3600));$.act.textContent='';$.act.append(el('a',{href:p.url,html:logo(p.n)+'<span>'+(p.cta||'Rejoindre '+p.n)+'</span>',onclick:e=>leave(p.url,e)}),el('button',{type:'button',onclick:home},'Autre choix'));choices(false);sub(p.w);if(navigator.vibrate)navigator.vibrate(10)}
function home(){timers.forEach(clearTimeout);timers=[];const up=cur>=0&&PL[cur].par=='monte';if(up)bless();play(-1,up?'descend':'');choices(true);sub(INTRO)}
root.addEventListener('click',e=>{if(skip&&e.target.tagName=='VIDEO')skip()});
let nt;function leave(u,e){if(e.metaKey||e.ctrlKey||e.shiftKey||e.button)return;e.preventDefault();root.classList.add('land');clearTimeout(nt);nt=setTimeout(()=>{location.href=u;nt=setTimeout(()=>root.classList.remove('land'),2600)},calm?0:320)}
addEventListener('pageshow',e=>{if(e.persisted){clearTimeout(nt);root.classList.remove('land');if(shown&&!calm)V[on].play().catch(()=>{})}});
function plus(v){$.plus.classList.toggle('in',v);$.menu.setAttribute('aria-expanded',v)}
$.close.innerHTML=ico('close');$.menu.innerHTML=ico('user');$.menu.onclick=()=>plus(!$.plus.classList.contains('in'));
const so=()=>{$.snd.innerHTML=ico(sound?'snd':'mute');$.snd.setAttribute('aria-pressed',sound)};so();$.snd.onclick=()=>{sound=!sound;store.set('snd',sound?'1':'0');if(now!='intro')V[on].muted=!sound;so()};
PL.forEach((p,i)=>$.ch.append(el('a',{href:p.url,style:`--p:${p.p||p.c};--o:${p.p?'#fff':p.on}`,html:`<span class="ic">${logo(p.n)}</span><span><b>${p.ch}</b><small>${p.n}</small></span>`,onclick:e=>{if(e.metaKey||e.ctrlKey||e.shiftKey)return;e.preventDefault();go(i)}})));
UTIL.forEach(([n,u,i])=>$.plus.append(el('a',{href:u,html:ico(i)+'<span>'+n+'</span>'})));
addEventListener('keydown',e=>{if(shown&&e.key=='Escape'){if($.plus.classList.contains('in'))plus(false);else if(cur>=0)home()}});
/* ============================================================
   4. AFFICHAGE SELON LA PAGE
   ============================================================ */
const alone=()=>![...document.body.children].some(e=>e!=root&&e!=opener&&!/^(SCRIPT|STYLE|NOSCRIPT|LINK|TEMPLATE)$/.test(e.tagName));
let begun=false;function update(){const lk=isLinkPage();shown=!lk&&!closed;root.hidden=!shown;opener.hidden=lk||!closed;$.close.hidden=alone();if(shown&&!begun){begun=true;root.classList.add('live');home()}else if(!shown||document.hidden)V.forEach(v=>v.pause());else if(!calm&&!V[on].ended&&V[on].classList.contains('on'))V[on].play().catch(()=>{})}
document.addEventListener('visibilitychange',update);$.close.onclick=()=>{closed=true;update()};opener.onclick=()=>{closed=false;update()};
['pushState','replaceState'].forEach(m=>{const o=history[m];history[m]=function(){const r=o.apply(this,arguments);update();return r}});addEventListener('popstate',update);let last=location.href;setInterval(()=>{if(location.href!=last){last=location.href;update()}},400);addEventListener('load',update);
const size=()=>root.style.setProperty('--vh',innerHeight+'px');size();addEventListener('resize',size);update();
})();
</script>
</body>
</html>
