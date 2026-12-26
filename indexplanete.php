<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1,viewport-fit=cover">
<title>Boost3000 • Order</title>
<meta name="description" content="Boost3000 : choisis ta planète (TikTok, Instagram, Twitch, X, Telegram, YouTube) et rejoins le service à la vitesse de la lumière.">
<meta name="theme-color" content="#05040d">
<link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Michroma&family=Exo+2:wght@500;600;700&display=swap">
<style>
/* Tout est rangé sous #b3u : rien ne déborde sur le reste du site */
#b3u,#b3u *,#b3uOpen{box-sizing:border-box;margin:0;padding:0;-webkit-tap-highlight-color:transparent}
#b3u{--c:#8fd0ff;--on:#04060f;--ink:#05040d;--txt:#f3f5ff;--mut:#b9c0de;--d:Michroma,"Eurostile Extended","Arial Black",system-ui,sans-serif;--b:"Exo 2",system-ui,-apple-system,"Segoe UI",sans-serif;
 position:fixed;inset:0;height:var(--vh,100%);z-index:2147483000;overflow:hidden;background:var(--ink);color:var(--txt);font:500 16px/1.45 var(--b);user-select:none;-webkit-user-select:none}
#b3u[hidden],#b3u [hidden],#b3uOpen[hidden]{display:none!important}
#b3u button,#b3u a{font:inherit;color:inherit;border:0;background:none;cursor:pointer;text-decoration:none}
#b3u :focus-visible,#b3uOpen:focus-visible{outline:2px solid #fff;outline-offset:3px}
#b3u canvas{position:absolute;inset:0;width:100%;height:100%;touch-action:none;cursor:grab}#b3u canvas.hit{cursor:pointer}
#b3u .ui{position:absolute;inset:0;pointer-events:none;opacity:0;transition:opacity .9s .5s}#b3u.live .ui{opacity:1}#b3u.live .ui a,#b3u.live .ui button{pointer-events:auto}
#b3u.land .ui{opacity:0;transition:opacity .25s}
#b3u .i{width:20px;height:20px;fill:none;stroke:currentColor;stroke-width:2;stroke-linecap:round;stroke-linejoin:round;display:block}
#b3u .top{position:absolute;left:0;right:0;top:0;padding:calc(14px + env(safe-area-inset-top)) 16px 0;display:flex;align-items:flex-start;gap:12px}
#b3u .where{flex:1;min-width:0;padding-top:3px}
#b3u .where b{display:block;font-weight:600;font-size:15px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
#b3u .bar{height:3px;width:min(180px,90%);margin-top:7px;background:rgba(255,255,255,.18);border-radius:3px;overflow:hidden}
#b3u .bar i{display:block;height:100%;width:0;background:var(--c);transition:width 1.6s cubic-bezier(.2,.8,.2,1),background .6s}
#b3u .tb{width:44px;height:44px;border-radius:50%;display:grid;place-items:center;background:rgba(8,8,24,.55);box-shadow:inset 0 0 0 1px rgba(255,255,255,.22);transition:background .2s}
#b3u .tb:hover{background:rgba(255,255,255,.18)}#b3u .tb:active{transform:scale(.93)}
#b3u .hero{position:absolute;left:0;right:0;top:calc(84px + env(safe-area-inset-top));padding:0 18px;text-align:center;transition:opacity .4s,transform .7s cubic-bezier(.6,0,.9,.4)}
#b3u .hero.off{opacity:0;transform:scale(1.5);visibility:hidden;transition:opacity .4s,transform .7s cubic-bezier(.6,0,.9,.4),visibility 0s .7s}
#b3u h1{font:400 min(11.4vw,92px)/1.05 var(--d);letter-spacing:-.02em;text-shadow:0 0 34px rgba(120,170,255,.55);white-space:nowrap}
#b3u .hero p{margin:10px auto 0;max-width:23em;font-size:17px;color:#dfe5ff;text-wrap:balance;text-shadow:0 1px 8px #000}
#b3u .card{position:absolute;left:18px;right:18px;bottom:calc(84px + env(safe-area-inset-bottom));text-align:center;transition:opacity .3s,transform .5s cubic-bezier(.2,.9,.3,1)}
#b3u .card.go{opacity:0;transform:translateY(26px)}
#b3u .card h2{font:400 34px/1.1 var(--d);white-space:nowrap;text-shadow:0 2px 18px #000,0 0 30px var(--c)}
#b3u .card p{margin:6px 0 14px;color:#dfe5ff;text-shadow:0 1px 6px #000,0 0 12px #000}
#b3u .row{display:flex;gap:10px;justify-content:center}
#b3u .cta{min-height:52px;padding:8px 24px;border-radius:26px;display:inline-flex;align-items:center;justify-content:center;gap:10px;background:var(--c);color:var(--on);font-weight:700;font-size:17px;box-shadow:0 0 34px -4px var(--c);transition:transform .2s,box-shadow .2s}
#b3u .cta:hover{box-shadow:0 0 48px 0 var(--c)}#b3u .cta:active{transform:scale(.96)}
#b3u .cta.alt{background:rgba(8,8,24,.6);color:var(--txt);box-shadow:inset 0 0 0 1.5px rgba(255,255,255,.4);padding:8px 18px}
#b3u .orb{position:absolute;left:0;right:0;bottom:calc(16px + env(safe-area-inset-bottom));display:flex;justify-content:center}
#b3u .orb button{width:min(10.6vw,50px);height:48px;display:grid;place-items:center}
#b3u .orb span{width:20px;height:20px;border-radius:50%;background:radial-gradient(circle at 32% 28%,#fff,var(--p) 38%,#05040d 105%);opacity:.72;transition:transform .35s cubic-bezier(.3,1.5,.5,1),opacity .3s,box-shadow .3s}
#b3u .orb button:first-child span{background:radial-gradient(circle,#05040d 42%,#fff 50%,var(--p) 62%,transparent 72%);transform:scale(1.2)}
#b3u .orb button:hover span{opacity:1}#b3u .orb [aria-current=step] span{opacity:1;transform:scale(1.55);box-shadow:0 0 18px var(--p)}
#b3u .combo{position:absolute;right:20px;top:22%;text-align:right;font:400 40px/1 var(--d);color:var(--c);opacity:0;text-shadow:0 0 24px var(--c)}
#b3u .combo small{display:block;font:600 15px/1.4 var(--b);color:#fff}
#b3u .combo.run{animation:b3cb 1.4s forwards}@keyframes b3cb{0%{opacity:1;transform:scale(1.6)}14%,70%{opacity:1;transform:none}100%{opacity:0}}
/* carte stellaire */
#b3u .map{position:absolute;inset:0;background:rgba(5,4,15,.93);overflow:auto;overscroll-behavior:contain;padding:calc(16px + env(safe-area-inset-top)) 18px calc(30px + env(safe-area-inset-bottom));z-index:3;opacity:0;visibility:hidden;transition:opacity .3s,visibility 0s .3s}
#b3u .map.in{opacity:1;visibility:visible;transition:opacity .3s}
#b3u .mi{max-width:860px;margin:auto}#b3u .mh{display:flex;justify-content:space-between;align-items:center;margin-bottom:14px}#b3u .mh h2{font:400 21px/1.2 var(--d)}
#b3u .grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(148px,1fr));gap:6px 10px}
#b3u .grid a{display:block;text-align:center;padding:6px 0 12px;border-radius:18px}#b3u .grid a:hover{background:rgba(255,255,255,.07)}
#b3u .grid canvas{position:static;width:112px;height:112px;margin:auto;display:block;cursor:pointer;touch-action:auto}#b3u .grid b{display:block;font-weight:700;font-size:17px}
#b3u .util{margin-top:18px;border-top:1px solid rgba(255,255,255,.18);display:grid;grid-template-columns:repeat(auto-fit,minmax(240px,1fr));column-gap:28px}
#b3u .util a{display:flex;align-items:center;gap:14px;min-height:56px;border-bottom:1px solid rgba(255,255,255,.18);font-weight:600;font-size:17px}#b3u .util a:hover{color:#8fd0ff}
#b3uOpen{position:fixed;right:18px;bottom:calc(22px + env(safe-area-inset-bottom,0px));width:62px;height:62px;border:0;border-radius:50%;z-index:2147483000;cursor:pointer;background:radial-gradient(circle,#05040d 38%,#fff 45%,#7aa8ff 54%,#6a3cff 66%,rgba(106,60,255,0) 72%);filter:drop-shadow(0 0 12px #6a3cff)}
/* secours sans WebGL */
#b3u.flat{overflow:auto;background:radial-gradient(circle at 50% 20%,#2a1a6b,#05040d 65%)}#b3u.flat .ui,#b3u.flat>canvas,#b3u.flat .grid canvas,#b3u.flat .mh button{display:none}#b3u.flat .map{opacity:1;visibility:visible;background:none}
@media(min-width:800px) and (min-aspect-ratio:1/1){#b3u .hero{top:auto;bottom:calc(5vh + 172px);left:5vw;right:auto;padding:0;text-align:left}#b3u h1{font-size:min(5.6vw,92px)}#b3u .hero p{margin-left:0;font-size:20px}
 #b3u .card{left:5vw;right:auto;bottom:calc(5vh + 70px);text-align:left;max-width:46vw}#b3u .card h2{font-size:min(4.6vw,66px)}#b3u .card p{font-size:19px;margin:10px 0 20px}#b3u .row{justify-content:flex-start}#b3u .orb{left:calc(5vw - 14px);bottom:5vh;justify-content:flex-start}}
@media(max-height:520px){#b3u .hero p{display:none}#b3u .card p{margin:2px 0 8px}#b3u .hero{top:auto;bottom:150px}#b3u .card{bottom:62px}#b3u .orb{bottom:6px}}
@media(prefers-reduced-motion:reduce){#b3u *,#b3u{animation-duration:.01s!important;transition-duration:.01s!important}}
</style>
</head>
<body>
<div id="b3u" role="region" aria-label="Boost3000, univers des services">
 <canvas aria-hidden="true"></canvas>
 <div class="ui">
  <div class="top"><div class="where"><b data-r="where" aria-live="polite"></b><div class="bar"><i data-r="bar"></i></div></div>
   <button class="tb" data-r="snd" aria-label="Son"></button><button class="tb" data-r="menu" aria-label="Carte des planètes"></button><button class="tb" data-r="close" aria-label="Fermer l'univers"></button></div>
  <div class="hero" data-r="hero"><h1>BOOST3000</h1><p>Choisis ta planète, on t'y emmène à la vitesse de la lumière.</p></div>
  <div class="card" data-r="card"></div>
  <nav class="orb" data-r="nav" aria-label="Destinations"></nav>
  <div class="combo" data-r="combo" aria-hidden="true"></div>
 </div>
 <div class="map" data-r="map" role="dialog" aria-label="Carte des planètes"><div class="mi"><div class="mh"><h2>Carte des planètes</h2><button class="tb" data-r="mclose" aria-label="Fermer la carte"></button></div>
  <div class="grid" data-r="grid"></div><div class="util" data-r="util"></div></div></div>
</div>
<button id="b3uOpen" hidden aria-label="Rouvrir l'univers Boost3000"></button>
<noscript><style>#b3u{display:none!important}</style><p><a href="https://boost3000.fr/order/tiktok">TikTok</a> <a href="https://boost3000.fr/order/instagram">Instagram</a> <a href="https://boost3000.fr/order/own-twitch-followers">Twitch</a> <a href="https://boost3000.fr/order/x">X</a> <a href="https://boost3000.fr/order/telegram">Telegram</a> <a href="https://boost3000.fr/order/youtube">YouTube</a> <a href="https://boost3000.fr/order/free-services">Services gratuits</a></p></noscript>
<script>
(function(){
if(window.__b3u)return;window.__b3u=1;
/* ============================================================
   1. DESTINATIONS — tout se règle ici
   c : couleur, on : texte sur le bouton, t : relief de la planète (0 à 7),
   p : 5 couleurs du sol, e : 2 couleurs des lueurs, u : 3 couleurs de l'univers,
   ring : anneau, at : atmosphère, ship : vaisseau qui patrouille
   ============================================================ */
const LOGO={"TikTok": "M12.525.02c1.31-.02 2.61-.01 3.91-.02.08 1.53.63 3.09 1.75 4.17 1.12 1.11 2.7 1.62 4.24 1.79v4.03c-1.44-.05-2.89-.35-4.2-.97-.57-.26-1.1-.59-1.62-.93-.01 2.92.01 5.84-.02 8.75-.08 1.4-.54 2.79-1.35 3.94-1.31 1.92-3.58 3.17-5.91 3.21-1.43.08-2.86-.31-4.08-1.03-2.02-1.19-3.44-3.37-3.65-5.71-.02-.5-.03-1-.01-1.49.18-1.9 1.12-3.72 2.58-4.96 1.66-1.44 3.98-2.13 6.15-1.72.02 1.48-.04 2.96-.04 4.44-.99-.32-2.15-.23-3.02.37-.63.41-1.11 1.04-1.36 1.75-.21.51-.15 1.07-.14 1.61.24 1.64 1.82 3.02 3.5 2.87 1.12-.01 2.19-.66 2.77-1.61.19-.33.4-.67.41-1.06.1-1.79.06-3.57.07-5.36.01-4.03-.01-8.05.02-12.07z", "Twitch": "M11.571 4.714h1.715v5.143H11.57zm4.715 0H18v5.143h-1.714zM6 0L1.714 4.286v15.428h5.143V24l4.286-4.286h3.428L22.286 12V0zm14.571 11.143l-3.428 3.428h-3.429l-3 3v-3H6.857V1.714h13.714z", "X": "M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z", "Telegram": "M11.944 0A12 12 0 000 12a12 12 0 0012 12 12 12 0 0012-12A12 12 0 0012 0a12 12 0 00-.056 0zm4.962 7.224c.1-.002.321.023.465.14a.506.506 0 01.171.325c.016.093.036.306.02.472-.18 1.898-.962 6.502-1.36 8.627-.168.9-.499 1.201-.82 1.23-.696.065-1.225-.46-1.9-.902-1.056-.693-1.653-1.124-2.678-1.8-1.185-.78-.417-1.21.258-1.91.177-.184 3.247-2.977 3.307-3.23.007-.032.014-.15-.056-.212s-.174-.041-.249-.024c-.106.024-1.793 1.14-5.061 3.345-.48.33-.913.49-1.302.48-.428-.008-1.252-.241-1.865-.44-.752-.245-1.349-.374-1.297-.789.027-.216.325-.437.893-.663 3.498-1.524 5.83-2.529 6.998-3.014 3.332-1.386 4.025-1.627 4.476-1.635z", "YouTube": "M23.5 6.2a3 3 0 00-2.1-2.1C19.5 3.6 12 3.6 12 3.6s-7.5 0-9.4.5A3 3 0 00.5 6.2C0 8.1 0 12 0 12s0 3.9.5 5.8a3 3 0 002.1 2.1c1.9.5 9.4.5 9.4.5s7.5 0 9.4-.5a3 3 0 002.1-2.1c.5-1.9.5-5.8.5-5.8s0-3.9-.5-5.8zM9.6 15.6V8.4l6.2 3.6z"},GIFT="M20 12v9H4v-9M2 7h20v5H2zM12 22V7M12 7H7.5a2.5 2.5 0 110-5C11 2 12 7 12 7zM12 7h4.5a2.5 2.5 0 100-5C13 2 12 7 12 7z";
const O='https://boost3000.fr/order/';
const PL=[
 {id:'tiktok',n:'TikTok',url:O+'tiktok',c:'#ff3b62',on:'#fff',t:0,p:['#07070c','#14141d','#23232f','#0b0b12','#34343f'],e:['#25f4ee','#fe2c55'],u:['#ff2f6e','#0fb8c9','#190a2e'],at:'#5fe9f0',ring:0,ship:0,un:'Univers Néon'},
 {id:'instagram',n:'Instagram',url:O+'instagram',c:'#e13a9d',on:'#fff',t:1,p:['#ffd67a','#fd6b3f','#e22f6d','#a62bb0','#4f4fe0'],e:['#ffd67a','#ff5fa8'],u:['#ff6fae','#7b3cff','#2b0b2f'],at:'#ff8fc0',ring:'#ffc7a8',ship:3,un:'Univers Sakura'},
 {id:'twitch',n:'Twitch',url:O+'own-twitch-followers',c:'#9a5cff',on:'#fff',t:2,p:['#1d0b45','#43209a','#6d39dc','#2a1163','#b18cff'],e:['#c9a4ff','#7af0ff'],u:['#7a3cff','#2a5cff','#0c0628'],at:'#a77bff',ring:0,ship:4,un:'Univers Cosmos'},
 {id:'x',n:'X',url:O+'x',c:'#f2f4fb',on:'#07080f',t:3,p:['#16171c','#3b3d45','#6d7079','#26272d','#a5a8b0'],e:['#ffffff','#cfe2ff'],u:['#8fa3c7','#3a4a6b','#07080f'],at:'#dfe8ff',ring:'#e8ecf5',ship:2,un:'Univers Zéro'},
 {id:'telegram',n:'Telegram',url:O+'telegram',c:'#35b4f2',on:'#03101c',t:4,p:['#063a78','#0d74bd','#dcebf2','#5fa7a0','#ffffff'],e:['#ffe3a6','#9fe4ff'],u:['#29a9ff','#5a6cff','#04142c'],at:'#6fd0ff',ring:0,ship:1,un:'Univers Glace'},
 {id:'youtube',n:'YouTube',url:O+'youtube',c:'#ff2d3c',on:'#fff',t:5,p:['#2a0706','#6e130d','#b3291a','#3d0b08','#e0643c'],e:['#ff7a1a','#ff2010'],u:['#ff4a1f','#a3124a','#1c0508'],at:'#ff6a4a',ring:0,ship:2,un:'Univers Solaire'},
 {id:'gratuit',n:'Gratuit',sub:'Les services offerts',cta:'Voir les offres',url:O+'free-services',c:'#ffc53d',on:'#241300',t:6,p:['#6b2f08','#c46a14','#ffb83a','#8f4a10','#fff0b8'],e:['#fff0b0','#8dffb0'],u:['#ffb02e','#1fae7a','#141004'],at:'#ffd98a',ring:'#ffd36b',ship:1,un:'Univers Doré'},
 {id:'zeus',n:'Zeus Treasures',sub:'Le jeu, sur Telegram',cta:'Jouer',url:'https://t.me/GiftsLuxuryBot',c:'#6f9bff',on:'#030714',t:7,p:['#080d2a','#1a2a6e','#3e5cc0','#101844','#a8bcff'],e:['#ffe28a','#9fc2ff'],u:['#3f6bff','#c9962a','#050a22'],at:'#8fb0ff',ring:0,ship:4,un:'Univers Foudre'}
];
const HOME={c:'#9db8ff',on:'#04060f',u:['#5a4bff','#1aa6c9','#0b0726'],un:'Porte du multivers',at:'#9db8ff'};
const UTIL=[['Wallet','https://boost3000.fr/pay','wallet'],['Mes commandes','https://boost3000.fr/orders/all','bag'],['Utiliser un code','https://boost3000.fr/pay','ticket'],['Réglages du compte','https://boost3000.fr/menu','sliders']];
/* Pages du site où l'univers ne doit jamais s'afficher */
const isLinkPage=()=>{const p=location.pathname;return/^\/order\/.+/.test(p)||/^\/(orders|pay|menu|reg|login)/.test(p)||p.includes('/pages/2-privacy')||p.includes('/pages/1-terms-of-service')};

/* ---------- outils ---------- */
const root=document.getElementById('b3u'),cv=root.querySelector('canvas'),opener=document.getElementById('b3uOpen'),$={};root.querySelectorAll('[data-r]').forEach(e=>$[e.dataset.r]=e);
const N=PL.length,at=i=>i?PL[i-1]:HOME,PI=Math.PI,{sin,cos,abs,min,max,hypot,exp,random:rnd}=Math;
const clamp=(x,a=0,b=1)=>x<a?a:x>b?b:x,lerp=(a,b,t)=>a+(b-a)*t,sm=(a,b,x)=>{x=clamp((x-a)/(b-a));return x*x*(3-2*x)};
const hex=h=>[1,3,5].map(i=>Math.pow(parseInt(h.substr(i,2),16)/255,2.2));
const add=(a,b)=>[a[0]+b[0],a[1]+b[1],a[2]+b[2]],sub=(a,b)=>[a[0]-b[0],a[1]-b[1],a[2]-b[2]],mul=(a,s)=>[a[0]*s,a[1]*s,a[2]*s],dot=(a,b)=>a[0]*b[0]+a[1]*b[1]+a[2]*b[2],cross=(a,b)=>[a[1]*b[2]-a[2]*b[1],a[2]*b[0]-a[0]*b[2],a[0]*b[1]-a[1]*b[0]],norm=a=>mul(a,1/(hypot(...a)||1)),mix3=(a,b,t)=>a.map((v,i)=>lerp(v,b[i],t));
const mm=(a,b)=>{const o=new Float32Array(16);for(let c=0;c<4;c++)for(let r=0;r<4;r++)o[c*4+r]=a[r]*b[c*4]+a[4+r]*b[c*4+1]+a[8+r]*b[c*4+2]+a[12+r]*b[c*4+3];return o};
const model=(p,y=0,x=0,z=0,s=1)=>{const cy=cos(y),sy=sin(y),cx=cos(x),sx=sin(x),cz=cos(z),sz=sin(z);return new Float32Array([(cy*cz+sy*sx*sz)*s,cx*sz*s,(-sy*cz+cy*sx*sz)*s,0,(-cy*sz+sy*sx*cz)*s,cx*cz*s,(sy*sz+cy*sx*cz)*s,0,sy*cx*s,-sx*s,cy*cx*s,0,...p,1])};
const xf=(m,p)=>[m[0]*p[0]+m[4]*p[1]+m[8]*p[2]+m[12],m[1]*p[0]+m[5]*p[1]+m[9]*p[2]+m[13],m[2]*p[0]+m[6]*p[1]+m[10]*p[2]+m[14]];
const calm=matchMedia('(prefers-reduced-motion:reduce)').matches;
const store={get:k=>{try{return localStorage.getItem('b3u_'+k)}catch(e){}},set:(k,v)=>{try{localStorage.setItem('b3u_'+k,v)}catch(e){}}};
const el=(t,a={},...k)=>{const e=document.createElement(t);for(const n in a)n.startsWith('on')?e.addEventListener(n.slice(2),a[n]):n=='html'?e.innerHTML=a[n]:e.setAttribute(n,a[n]);e.append(...k);return e};
const IC={close:'M6 6l12 12M18 6L6 18',map:'M12 8a4 4 0 100 8 4 4 0 000-8zM3.5 16.5C1 14 6 8.500 12 6s10-2 8.500 1.500S15 16.500 9.500 18.500 4.500 18 3.500 16.500z',snd:'M4 9v6h4l5 4V5L8 9zM16 9a4 4 0 010 6M18.500 6.500a8 8 0 010 11',mute:'M4 9v6h4l5 4V5L8 9zM17 9.500l5 5M22 9.500l-5 5',
 wallet:'M3 7a2 2 0 012-2h13v4M3 7v11a2 2 0 002 2h15a1 1 0 001-1v-9a1 1 0 00-1-1H5a2 2 0 01-2-2zM17 14.500h.01',bag:'M6 2L3 6v14a2 2 0 002 2h14a2 2 0 002-2V6l-3-4zM3 6h18M16 10a4 4 0 01-8 0',sliders:'M4 7h9M17 7h3M4 17h3M11 17h9M15 5v4M9 15v4',ticket:'M3 7.500A2.500 2.500 0 015.500 5h13A2.500 2.500 0 0121 7.500V10a2 2 0 000 4v2.500a2.500 2.500 0 01-2.500 2.500h-13A2.500 2.500 0 013 16.500V14a2 2 0 000-4zM14 5v2.500M14 10.800v2.400M14 16.500V19'};
const ico=n=>`<svg class="i" viewBox="0 0 24 24" aria-hidden="true"><path d="${IC[n]}"/></svg>`;

/* ============================================================
   2. SHADERS
   ============================================================ */
const H='#version 300 es\nprecision highp float;precision highp int;\nfloat sst(float a,float b,float x){x=clamp((x-a)/(b-a),0.,1.);return x*x*(3.-2.*x);}\n';
const NOISE=`float h31(vec3 p){p=fract(p*.1031);p+=dot(p,p.zyx+31.32);return fract((p.x+p.y)*p.z);}
vec3 h33(vec3 p){p=fract(p*vec3(.1031,.1030,.0973));p+=dot(p,p.yxz+33.33);return fract((p.xxy+p.yxx)*p.zyx);}
float vn(vec3 p){vec3 i=floor(p),f=fract(p);f=f*f*f*(f*(f*6.-15.)+10.);return mix(mix(mix(h31(i),h31(i+vec3(1,0,0)),f.x),mix(h31(i+vec3(0,1,0)),h31(i+vec3(1,1,0)),f.x),f.y),mix(mix(h31(i+vec3(0,0,1)),h31(i+vec3(1,0,1)),f.x),mix(h31(i+vec3(0,1,1)),h31(i+vec3(1,1,1)),f.x),f.y),f.z);}
float fbm(vec3 p,int o){float a=.5,s=0.;for(int i=0;i<o;i++){s+=a*vn(p);p=p*2.03+vec3(17.1,9.2,5.7);a*=.5;}return s;}
float rid(vec3 p,int o){float a=.5,s=0.;for(int i=0;i<o;i++){float n=1.-abs(vn(p)*2.-1.);s+=a*n*n;p=p*2.07+vec3(11.3,4.2,7.7);a*=.5;}return s;}
vec4 vor(vec3 p){vec3 i=floor(p),f=fract(p);float a=9.,b=9.;float id=0.;for(int z=-1;z<=1;z++)for(int y=-1;y<=1;y++)for(int x=-1;x<=1;x++){vec3 g=vec3(x,y,z),r=g+h33(i+g)*.9-f;float d=dot(r,r);if(d<a){b=a;a=d;id=h31(i+g+7.);}else if(d<b)b=d;}return vec4(sqrt(a),sqrt(b),id,0.);}
`;
const QV=H+`layout(location=0)in vec2 q;out vec2 v;void main(){v=q;gl_Position=vec4(q,0,1);}`;
/* ciel de chaque univers : nébuleuse cuite dans un cubemap */
const NEB=H+NOISE+`in vec2 v;uniform mat3 uF;uniform vec3 uA,uB,uC;uniform float uS;out vec4 o;void main(){vec3 d=normalize(uF*vec3(v,1.)),p=d*1.7+uS;
vec3 w=vec3(fbm(p+3.,4),fbm(p*1.1+9.,4),fbm(p+21.,4))-.5;float n=fbm(p+w*2.2,6),m=fbm(p*1.5-w*1.6+40.,6),r=rid(p*1.3+w*1.8+8.,6);
float a=smoothstep(.42,.82,n),b=smoothstep(.45,.85,m);vec3 c=uC*.35+uA*a*a*1.5+uB*b*b*1.4+mix(uA,uB,m)*pow(r,3.)*.9*smoothstep(.35,.6,n);
c+=mix(uA,vec3(1),.5)*pow(a*b,2.)*2.2;float du=smoothstep(.5,.78,fbm(p*2.2+w*3.+70.,6));c*=1.-du*.85;o=vec4(sqrt(clamp(c*.5,0.,1.)),1);}`;
/* sol des planètes : cuit une seule fois dans deux textures */
const BAKE=H+NOISE+`in vec2 v;uniform int uT;uniform vec3 uP[5];layout(location=0)out vec4 o0;layout(location=1)out vec4 o1;
void main(){vec2 u=v*.5+.5;float la=(u.y-.5)*3.14159265,lo=u.x*6.2831853;vec3 p=vec3(cos(la)*cos(lo),sin(la),cos(la)*sin(lo));vec3 c;float h=.5,cl=0.,em=0.,sp=.2,mx=0.;
vec3 w=vec3(fbm(p*2.+5.,4),fbm(p*2.+15.,4),fbm(p*2.+25.,4))-.5;
if(uT==0){float n=fbm(p*3.+w*2.,7),r=rid(p*2.2+w*1.4,5);h=n;c=mix(uP[0],uP[2],smoothstep(.3,.7,n));c=mix(c,uP[4],smoothstep(.62,.8,n)*.6);float k=smoothstep(.7,.92,r);em=k*k+smoothstep(.6,.85,r)*.05;mx=smoothstep(.44,.56,fbm(p*1.6+33.,4));h-=k*.35;sp=.9;}
else if(uT==1||uT==6){float s=uT==1?1.:1.4;float y=p.y*s+(fbm(vec3(p.xz*1.6,p.y*5.)+w*1.8,6)-.5)*.75;float t=clamp(y*.5+.5,0.,1.)*4.;float b=fbm(vec3(p.x*2.5,y*16.,p.z*2.5)+w*3.,6);t=clamp(t+(b-.5)*1.7,0.,3.999);int i=int(t);c=mix(uP[i],uP[min(i+1,4)],smoothstep(0.,1.,fract(t)));float e=length((p-normalize(vec3(.75,-.3,.6)))*vec3(1.,1.9,1.));float sw=fbm(vec3(e*16.,atan(p.y+.3,p.x-.75)*1.,3.),4);c=mix(c,uP[uT==1?0:4],smoothstep(.34,.1,e)*(.45+.5*sw));c*=.72+.56*b;h=b*.35;sp=.12;if(uT==6){float g=pow(vn(p*70.),9.);em=g*.9;mx=vn(p*4.);sp=.7;}}
else if(uT==2){vec4 a=vor(p*4.5+w*.6),b=vor(p*13.);float e=a.y-a.x;h=a.z*.7+b.z*.25;c=mix(uP[0],uP[2],a.z);c=mix(c,uP[4],pow(b.z,4.)*.7);c*=.6+.5*b.z;em=smoothstep(.09,.0,e)+smoothstep(.05,.0,b.y-b.x)*.16;mx=smoothstep(.75,.95,a.z);sp=1.;}
else if(uT==3){float n=fbm(p*4.+w,7);h=n*.6;c=mix(uP[0],uP[2],smoothstep(.25,.75,n));float s=2.6,k=1.;for(int i=0;i<4;i++){vec4 a=vor(p*s+float(i)*9.);float r=.18+a.z*.32,d=a.x/r;float cr=smoothstep(1.,.75,d);h+=(smoothstep(1.35,1.,d)*smoothstep(.8,1.,d)*.3-cr*.35)*k*.6;c=mix(c,uP[4],smoothstep(1.3,1.,d)*smoothstep(.85,1.,d)*.5*k);c*=1.-cr*.35*k;s*=2.1;k*=.75;}vec2 g=abs(fract(vec2(lo*24.,la*24.)/3.14159)-.5);em=smoothstep(.47,.5,max(g.x,g.y))*step(.6,vn(p*14.))*smoothstep(.5,.62,fbm(p*2.4+50.,4));sp=.25;}
else if(uT==4){float n=fbm(p*2.1+w*1.5,7);float ld=smoothstep(.5,.52,n);h=ld*(.35+(n-.5)*2.2);c=mix(uP[0],uP[1],smoothstep(.32,.5,n));vec3 g=mix(uP[3],uP[2],smoothstep(.53,.66,n+fbm(p*9.,4)*.08));c=mix(c,g,ld);float ic=smoothstep(.72,.8,abs(p.y)+fbm(p*6.,4)*.14);c=mix(c,uP[4],ic);cl=smoothstep(.48,.78,fbm(p*vec3(2.6,4.2,2.6)+w*3.4+60.,7));em=pow(vn(p*46.),5.)*ld*(1.-ic)*2.;sp=(1.-ld)*(1.-ic);}
else if(uT==5){float n=fbm(p*2.6+w*2.2,7),r=rid(p*3.1+w*1.6+4.,6);h=n*.9+r*.3;c=mix(uP[0],uP[2],smoothstep(.28,.68,n));c=mix(c,uP[4],smoothstep(.55,.85,r)*.45);float k=smoothstep(.46,.3,n);em=k*(.25+1.3*pow(rid(p*7.+w*5.,5),2.))+pow(smoothstep(.72,.93,r),2.)*.6;mx=fbm(p*5.,3);sp=.25;}
else{float n=fbm(p*vec3(2.,4.5,2.)+w*3.,7),r=rid(p*2.6+w*2.4,6);h=n*.4;c=mix(uP[0],uP[2],smoothstep(.3,.72,n));c=mix(c,uP[4],smoothstep(.62,.85,n)*.7);em=pow(smoothstep(.74,.97,r),1.6)*1.4;mx=step(.5,vn(p*1.7+3.));cl=smoothstep(.55,.85,fbm(p*vec3(3.,6.,3.)+w*4.+20.,6))*.6;sp=.3;}
o0=vec4(sqrt(clamp(c,0.,1.)),clamp(h,0.,1.));o1=vec4(cl,clamp(em,0.,1.),clamp(sp,0.,1.),mx);}`;
/* fond : étoiles, trou de ver avec lentille gravitationnelle, tunnel de lumière */
const SKY=H+`in vec2 v;uniform vec3 uX,uY,uZ;uniform vec4 uL;uniform samplerCube uA,uB;uniform sampler2D uN;uniform vec4 uW;uniform float uT,uBv,uWarp,uWorm,uTr;uniform vec3 uC1,uC2,uC3,uC4;out vec4 o;
float h21(vec2 p){vec3 q=fract(p.xyx*.1031);q+=dot(q,q.yzx+33.33);return fract((q.x+q.y)*q.z);}
vec3 stars(vec3 d){vec3 a=abs(d);vec2 u;float f;if(a.x>a.y&&a.x>a.z){u=d.yz/a.x;f=d.x>0.?1.:2.;}else if(a.y>a.z){u=d.xz/a.y;f=d.y>0.?3.:4.;}else{u=d.xy/a.z;f=d.z>0.?5.:6.;}
vec3 c=vec3(0);for(int i=0;i<3;i++){float n=i==0?14.:i==1?34.:70.;vec2 g=u*n,id=floor(g);float h=h21(id+f*37.+float(i)*91.);if(h>(i==0?.72:.55)){vec2 j=.25+.5*vec2(h21(id+f+3.1),h21(id+f+8.7));vec2 r=fract(g)-j;float s=(i==0?.055:.09)*(.4+.6*h21(id+1.7));float l=length(r);float b=smoothstep(s,0.,l);b=b*b*(i==0?3.5:i==1?1.6:.7);if(i==0)b+=exp(-l*l*90.)*.12+smoothstep(.012,0.,min(abs(r.x),abs(r.y)))*smoothstep(.24,0.,l)*.35;c+=b*mix(vec3(.65,.78,1.),vec3(1.,.82,.66),h21(id+5.))*(.8+.2*sin(uT*2.+h*90.));}}return c;}
vec3 sky(samplerCube s,vec3 d){vec3 c=texture(s,d).rgb;return c*c*1.35+stars(d);}
float N(vec2 p){return textureLod(uN,p,0.).r;}
void main(){vec2 r2=(v+uL.zw)*uL.xy;vec3 d=normalize(uX*r2.x+uY*r2.y-uZ);vec3 c;
if(uWarp<.995){if(uW.w>0.){float L=length(uW.xyz);vec3 n=uW.xyz/L;float ct=clamp(dot(d,n),-1.,1.),th=acos(ct),tE=L>uW.w?asin(uW.w/L):3.14159-asin(L/uW.w);vec3 q=d-n*ct;q/=max(length(q),1e-5);float x=(th-tE)/tE;vec3 up=abs(n.y)<.99?vec3(0,1,0):vec3(1,0,0),e1=normalize(cross(up,n)),e2=cross(n,e1);float a=atan(dot(q,e2),dot(q,e1))/6.2831853;
if(x<0.){float u=th/tE,b=.5*u+2.5*pow(u,5.);vec3 k=n*cos(b)+q*sin(b);c=sky(uB,k.zyx*vec3(1,1,-1))*uBv*1.5;float s=N(vec2(a*2.+u*.35-uT*.03,u*.5+uT*.06))*N(vec2(a*4.-u*.6+uT*.05,u*.9));c+=mix(uC3,uC4,u)*s*pow(u,3.)*1.8;c+=mix(uC3,vec3(1),.5)*exp(-u*u*14.)*.22;}
else{float b=th-tE*tE/th*.92;c=sky(uA,n*cos(b)+q*sin(b));float f=exp(-x*2.6);float s=N(vec2(a*2.+log(1.+x)*.9-uT*.045,x*.45-uT*.02)),s2=N(vec2(a*6.+log(1.+x)*2.2-uT*.1,x*1.1+.3));float k=smoothstep(.38,.85,s*.62+s2*.5);c+=mix(uC1,uC2,s2)*k*k*f*2.6;c+=uC1*exp(-x*6.)*.22;}
c+=mix(uC1,vec3(1),.6)*exp(-abs(x)*60.)*2.+mix(uC1,vec3(1),.2)*exp(-abs(x)*13.)*.3;}
else c=sky(uA,d);}
if(uWarp>.003){float r=length(r2)+1e-4,a=atan(r2.y,r2.x)/6.2831853;vec3 L=vec3(0),W=vec3(0);
if(uWorm<.99){float z=.3/r;L=mix(uC4*.05,uC2*.10,N(vec2(a*2.,z*.2+uTr*.02)));for(int i=0;i<3;i++){float n=50.+60.*float(i),g=a*n+n,id=mod(floor(g),n),h=h21(vec2(id,float(i)*7.+1.));float f=fract(g)-.5;float w=smoothstep(.5,.05,abs(f+(h-.5)*.4));float s=fract(h*17.3+z*(.10+.12*h)+uTr*(.05+.06*h));float b=smoothstep(.45,.95,s)*smoothstep(1.,.96,s);L+=w*b*step(.35,h)*mix(mix(uC2,uC1,h),vec3(1),.55)*(1.5+1.2*float(i==0))*smoothstep(.0,.35,r);}L+=mix(uC2,vec3(1),.8)*(.005/(r*r+.005))*1.3;}
if(uWorm>.01){float z=.42/r,s=a+z*.09;float n1=N(vec2(s*2.+uTr*.004,z*.22+uTr*.035)),n2=N(vec2(s*5.-uTr*.006,z*.5+uTr*.06)),n3=N(vec2(s*12.,z*.9+uTr*.1));float k=n1*.55+n2*.4+n3*.25;float ri=pow(1.-abs(sin(k*9.+uT*.4)),3.);W=mix(uC4,uC1,smoothstep(.35,.75,k))*.55;W=W*.45+mix(uC2,uC3,n2)*ri*.75;W+=vec3(1)*pow(ri,7.)*n3*.9;W*=smoothstep(0.,.6,r)*(.35+1.1*n2*n2);W+=mix(uC3,vec3(1),.6)*(.007/(r*r+.006));}
vec3 T=mix(L*.5,W,uWorm);c=mix(c,T,uWarp);}
o=vec4(max(c,0.),1);}`;
const PV=H+`layout(location=0)in vec3 p;uniform mat4 uVP;uniform vec4 uR;out vec3 n;void main(){n=p;gl_Position=uVP*vec4(p*uR.w+uR.xyz,1);}`;
const PF=H+`in vec3 n;uniform sampler2D uA,uB,uG;uniform mat3 uO;uniform vec3 uE,uS,uE1,uE2,uAt,uCR,uCU,uCF,uCol;uniform vec4 uR;uniform float uT,uRev,uHov,uTone;uniform int uTy;out vec4 o;
void main(){vec3 N=normalize(n),P=N*uR.w+uR.xyz,V=normalize(uE-P),q=normalize(uO*N);float u1=atan(q.z,q.x)/6.2831853,u2=fract(u1);float u=fwidth(u1)<=fwidth(u2)+1e-6?u1:u2;vec2 uv=vec2(u,asin(clamp(q.y,-1.,1.))/3.14159265+.5);
vec4 a=texture(uA,uv),b=texture(uB,uv);vec2 e=vec2(1.5)/vec2(textureSize(uA,0));float hx=texture(uA,uv+vec2(e.x,0)).a-texture(uA,uv-vec2(e.x,0)).a,hy=texture(uA,uv+vec2(0,e.y)).a-texture(uA,uv-vec2(0,e.y)).a;
vec3 ob=normalize(vec3(-q.z,1e-4,q.x)),no=cross(ob,q);no*=sign(no.y+1e-6);vec3 qb=normalize(q-(ob*hx+no*hy)*3.2*smoothstep(1.,.85,abs(q.y)));vec3 M=normalize(transpose(uO)*qb);
vec3 al=a.rgb*a.rgb;float dl=dot(M,uS),g=dot(N,uS);float l=max(dl,0.)*smoothstep(-.12,.2,g);
if(b.r>0.){vec2 cu=uv+vec2(uT*.0022,0.);float cl=texture(uB,cu).r,sh=texture(uB,cu+vec2(.004,-.003)).r;l*=1.-sh*.45;al=mix(al,vec3(.95),cl*.92);b.b*=1.-cl;b.g*=1.-cl*.8;}
vec3 c=al*(l*vec3(1.75,1.68,1.58)+uAt*.075+.03);vec3 Hf=normalize(uS+V);c+=pow(max(dot(M,Hf),0.),mix(18.,140.,b.b))*b.b*smoothstep(0.,.2,g)*.55;
float fl=uTy==7?.35+1.5*step(.86,fract(sin(floor(uT*9.)+floor(q.x*2.)*7.)*437.5))+.4*sin(uT*3.):1.+.25*sin(uT*1.4+q.y*6.);vec3 em=mix(uE1,uE2,b.a)*b.g;float ni=uTy==3||uTy==4?smoothstep(.15,-.15,g):1.;c+=em*ni*fl*(uTy==1?0.:uTy==6?.9:uTy==2?1.15:2.1);
float f=pow(1.-max(dot(N,V),0.),2.6);c+=uAt*f*(.06+1.*smoothstep(-.35,.6,g));
float z=dot(N,uCF);if(z>0.&&uRev>0.){vec2 k=vec2(dot(N,uCR),dot(N,uCU))/1.04;vec2 t=vec2(.5+k.x,.5-k.y);if(abs(k.x)<.5&&abs(k.y)<.5){float w=smoothstep(k.y-.02,k.y+.1,uRev*1.3-.65);vec4 s=texture(uG,t);float lg=s.r,gl=s.g;vec3 lc=vec3(lg);if(uTy==0){float r1=texture(uG,t-vec2(.018,.014)).r,r2=texture(uG,t+vec2(.018,.014)).r;lc=max(lc,max(r1*uE2*1.6,r2*uE1*1.1));lg=max(lg,max(r1,r2));}
float li=.86+.14*sin(k.y*260.);c*=1.-max(gl*.8,lg)*.8*w;c+=(lc*(1.05+.9*uHov)*li+uCol*gl*(1.-lg)*(.55+uHov))*w;c+=uCol*4.*exp(-pow((k.y-(uRev*1.3-.65))*26.,2.))*step(uRev,.999)*gl;}}
if(uTone>0.){c=c*(2.51*c+.03)/(c*(2.43*c+.59)+.14);c=pow(clamp(c,0.,1.),vec3(1./2.2));}o=vec4(c,1);}`;
const BV=H+`layout(location=0)in vec2 q;uniform mat4 uVP;uniform vec3 uX,uY;uniform vec4 uR;uniform float uK;out vec2 k;void main(){k=q*uK;gl_Position=uVP*vec4(uR.xyz+(uX*q.x+uY*q.y)*uR.w*uK,1);}`;
const AF=H+`in vec2 k;uniform vec3 uX,uY,uZ,uS,uAt;uniform float uI;out vec4 o;void main(){float r=length(k);if(r<.97)discard;vec3 n=(uX*k.x+uY*k.y)/r;float g=dot(n,uS);float a=exp(-(r-1.)*20.)*.5+exp(-(r-1.)*5.)*.07;a*=smoothstep(-.75,.75,g)*1.25+.1;a*=smoothstep(1.7,1.2,r);o=vec4(uAt*a*uI,0);}`;
const RV=H+`layout(location=0)in vec3 p;uniform mat4 uVP,uM;out vec3 w;out vec2 k;void main(){k=p.xy;w=(uM*vec4(cos(p.x)*p.y,0.,sin(p.x)*p.y,1)).xyz;gl_Position=uVP*vec4(w,1);}`;
const RF=H+`in vec3 w;in vec2 k;uniform sampler2D uN;uniform vec3 uCol,uS;uniform float uRad;out vec4 o;void main(){float t=(k.y-1.35)/.95;float a=textureLod(uN,vec2(.31,t*.9),0.).r*.7+textureLod(uN,vec2(.77,t*4.),0.).r*.5;a=smoothstep(.34,.8,a)*smoothstep(0.,.06,t)*smoothstep(1.,.8,t);a*=.8+.4*textureLod(uN,vec2(k.x*3.,t*6.),0.).r;float d=dot(w,uS);vec3 pr=w-uS*d;float sh=d<0.?smoothstep(uRad*.94,uRad*1.06,length(pr)):1.;vec3 c=uCol*(.7+.6*textureLod(uN,vec2(.1,t*2.),0.).r)*(sh*.42+.02);o=vec4(c*a,a);}`;
const TV=H+`layout(location=0)in vec3 p;uniform mat4 uVP,uM;uniform float uK,uHh;out vec2 t;out vec3 w,n;void main(){t=vec2(p.x*uK/6.2831853,p.z);vec3 l=vec3(cos(p.x),0.,-sin(p.x));n=mat3(uM)*l;w=(uM*vec4(l+vec3(0,(p.z-.5)*uHh,0),1)).xyz;gl_Position=uVP*vec4(w,1);}`;
const TF=H+`in vec2 t;in vec3 w,n;uniform sampler2D uTx;uniform vec3 uCol,uE;uniform float uT,uI;out vec4 o;void main(){float f=dot(normalize(n),normalize(uE-w));vec2 u=vec2(t.x+uT,1.-t.y);if(f<0.)f=-f*.3;float a=texture(uTx,u).r;float e=smoothstep(.07,.0,min(t.y,1.-t.y));vec3 c=mix(uCol,vec3(1),.55)*a*1.6+uCol*(e*.9+.05);o=vec4(c*uI*(.12+.88*smoothstep(.0,.5,f)),0);}`;
/* coque des vaisseaux, portail et astéroïdes */
const SV=H+`layout(location=0)in vec3 p;layout(location=1)in vec3 n;layout(location=2)in float m;uniform mat4 uVP,uM;out vec3 w,N,l,ln;flat out float mt;void main(){w=(uM*vec4(p,1)).xyz;N=mat3(uM)*n;l=p;ln=n;mt=m;gl_Position=uVP*vec4(w,1);}`;
const SF=H+`in vec3 w,N,l,ln;flat in float mt;uniform samplerCube uA;uniform sampler2D uN;uniform vec3 uE,uS,uCol,uBo;uniform float uT,uTh,uPs,uFl;out vec4 o;
float h2(vec2 p){vec3 q=fract(p.xyx*.1031);q+=dot(q,q.yzx+33.33);return fract((q.x+q.y)*q.z);}
void main(){vec3 n=normalize(N),V=normalize(uE-w);if(dot(n,V)<0.)n=-n;int m=int(mt+.5);vec3 a=vec3(.62,.65,.7);float ro=.42,me=.55;vec3 em=vec3(0);
if(m==1){a=vec3(.085,.092,.11);ro=.5;}if(m==2){a=uCol*.75;ro=.32;me=.3;}if(m==3){a=vec3(.015,.02,.035);ro=.04;me=.9;}if(m==4)em=uCol*3.;if(m==5)em=mix(uCol,vec3(1),.55)*(1.5+uTh*7.);if(m==6){a=vec3(.85,.58,.26);ro=.28;me=1.;}
vec3 d=abs(ln);vec2 q=(d.x>d.y&&d.x>d.z?l.zy:d.y>d.z?l.xz:l.xy)*uPs;float dir=0.;
if(m==0||m==1||m==2||m==6){float rw=floor(q.y*2.);vec2 g=vec2(q.x*1.1+h2(vec2(rw,3.))*5.,q.y*2.);vec2 id=floor(g),f=fract(g);float fw=max(fwidth(g.x),fwidth(g.y));vec2 e=min(f,1.-f);float li=smoothstep(.028+fw,.012,e.x)+smoothstep(.05+fw,.02,e.y);li=clamp(li,0.,1.)*smoothstep(.55,.1,fw);float t=h2(id);a*=mix(1.,.78+.34*t,.9);ro=clamp(ro+(t-.5)*.22,.08,.9);a*=1.-.72*li;float gr=textureLod(uN,q*.07,0.).r;a*=.8+.35*gr;vec2 s=g*vec2(5.,3.);float gb=step(.86,h2(id+9.))*step(.5,fract(s.x))*smoothstep(.4,.1,fw);a*=1.-gb*.45;}
if(m==7){vec2 g=q*vec2(9.,7.);float k=step(.42,h2(floor(g)))*step(.25,fract(g.x))*step(.3,fract(g.y));float fw=fwidth(g.x);em=mix(vec3(1.,.82,.52),uCol,.25)*mix(k,.4,smoothstep(.3,1.,fw))*1.5;a=vec3(.06);}
if(m==8){float r=textureLod(uN,q*.5,0.).r*textureLod(uN,q*1.7+.3,0.).r;a=mix(vec3(.12,.1,.1),vec3(.42,.37,.34),r*1.6);n=normalize(n+(textureLod(uN,q*1.3,0.).r-.5)*1.1*vec3(d.y,d.z,d.x));ro=.95;me=0.;}
float nl=max(dot(n,uS),0.),nv=max(dot(n,V),1e-3);vec3 hf=normalize(uS+V);float nh=max(dot(n,hf),0.);float al=ro*ro,dn=nh*nh*(al*al-1.)+1.,D=al*al/(3.14159*dn*dn);vec3 F0=mix(vec3(.04),a,me),F=F0+(1.-F0)*pow(1.-nv,5.);vec3 di=a*(1.-me*.8);
vec3 c=(di/3.14+F0*min(D,24.)*.25/(mix(nl,1.,.3)*mix(nv,1.,.3)+.05))*nl*5.2;vec3 R=reflect(-V,n);vec3 ev=textureLod(uA,R,ro*7.).rgb;ev*=ev;vec3 am=textureLod(uA,n,6.).rgb;am*=am;c+=ev*F*3.2+am*di*2.6+di*(.035+.03*n.y);c+=uBo*(max(dot(n,normalize(-w)),0.)*di*1.6+F*pow(1.-nv,3.)*.8);
o=vec4(c+em+uFl*vec3(1.),1);}`;
/* traits lumineux : étoiles filées, lasers, réacteurs, étincelles */
const LV=H+`layout(location=0)in vec2 q;layout(location=1)in vec4 a;layout(location=2)in vec4 b;layout(location=3)in vec4 c;uniform mat4 uV,uPj;out vec4 k;out vec3 g;out float tl;void main(){vec3 A=(uV*vec4(a.xyz,1)).xyz,B=(uV*vec4(b.xyz,1)).xyz;const float nz=-.3;if(A.z>nz&&B.z>nz){gl_Position=vec4(2,2,2,1);return;}if(A.z>nz)A=mix(B,A,(nz-B.z)/(A.z-B.z));if(B.z>nz)B=mix(A,B,(nz-A.z)/(B.z-A.z));
vec2 s=B.xy/-B.z-A.xy/-A.z;float l=length(s);vec2 d=l>1e-5?s/l:vec2(1,0);vec3 P=q.x<0.?A:B;float w=max(a.w,-P.z*.0011);P.xy+=d*w*q.x+vec2(-d.y,d.x)*w*q.y;float hl=l*-(A.z+B.z)*.25/w;g=vec3(q.x*(hl+1.),q.y,hl);tl=mix(1.,b.w,q.x*.5+.5);k=c*vec4(vec3(1),min(1.,a.w/w));gl_Position=uPj*vec4(P,1);}`;
const LF=H+`in vec4 k;in vec3 g;in float tl;out vec4 o;void main(){float d=length(vec2(max(abs(g.x)-g.z,0.),g.y));float a=max(0.,1.-d);a=a*a;o=vec4((k.rgb*a+vec3(1)*pow(a,5.)*.6*dot(k.rgb,vec3(.33)))*k.a*tl,0);}`;
const DN=H+`in vec2 v;uniform sampler2D uS;uniform vec2 uP;uniform float uF;out vec4 o;void main(){vec2 u=v*.5+.5;vec3 c=texture(uS,u).rgb*4.;for(int i=0;i<4;i++){vec2 d=vec2(i<2?-1.:1.,i%2==0?-1.:1.);c+=texture(uS,u+d*uP).rgb;}c/=8.;if(uF>0.){c=min(c,vec3(9.));float l=max(c.r,max(c.g,c.b));c*=smoothstep(.55,1.6,l);}o=vec4(c,1);}`;
const UP=H+`in vec2 v;uniform sampler2D uS;uniform vec2 uP;out vec4 o;void main(){vec2 u=v*.5+.5;vec3 c=vec3(0);c+=texture(uS,u+vec2(-2,0)*uP).rgb+texture(uS,u+vec2(2,0)*uP).rgb+texture(uS,u+vec2(0,2)*uP).rgb+texture(uS,u+vec2(0,-2)*uP).rgb;c+=2.*(texture(uS,u+uP).rgb+texture(uS,u-uP).rgb+texture(uS,u+vec2(1,-1)*uP).rgb+texture(uS,u+vec2(-1,1)*uP).rgb);o=vec4(c/12.,1);}`;
const CO=H+`in vec2 v;uniform sampler2D uS,uB;uniform float uCa,uT,uAs,uFl;uniform vec3 uFc;uniform vec2 uC;out vec4 o;void main(){vec2 u=v*.5+.5,d=(v-uC)*uCa;vec3 c;if(uCa>.0005)c=vec3(texture(uS,u-d).r,texture(uS,u-d*.4).g,texture(uS,u+d*.5).b);else c=texture(uS,u).rgb;c+=texture(uB,u).rgb*.3;c=mix(c,uFc,uFl);
vec2 q=v*vec2(min(uAs,1.),min(1./uAs,1.));c*=1.-dot(q,q)*.28;c=c*(2.51*c+.03)/(c*(2.43*c+.59)+.14);c=pow(clamp(c,0.,1.),vec3(1./2.2));vec3 g=fract(vec3(gl_FragCoord.xyx+uT*61.)*.1031);g+=dot(g,g.yzx+33.33);c+=(fract((g.x+g.y)*g.z)-.5)*.022;o=vec4(c,1);}`;

/* ============================================================
   3. CHANTIER NAVAL — maillages des vaisseaux
   ============================================================ */
class Hull{constructor(){this.d=[];this.i=[];this.en=[];this.k=0}
 v(p,n,m){this.d.push(...p,...n,m);return this.k++}
 pr(c,m){const o=mul(c.reduce(add),1/8);for(const f of[[0,1,2,3],[4,5,6,7],[0,1,5,4],[1,2,6,5],[2,3,7,6],[3,0,4,7]]){const q=f.map(i=>c[i]);let n=cross(sub(q[2],q[0]),sub(q[3],q[1]));if(hypot(...n)<1e-7)continue;n=norm(n);if(dot(n,sub(mul(q.reduce(add),.25),o))<0)n=mul(n,-1);const b=q.map(p=>this.v(p,n,m));this.i.push(b[0],b[1],b[2],b[0],b[2],b[3])}}
 box(x,y,z,w,h,l,m){w/=2;h/=2;l/=2;this.pr([[x-w,y-h,z-l],[x+w,y-h,z-l],[x+w,y-h,z+l],[x-w,y-h,z+l],[x-w,y+h,z-l],[x+w,y+h,z-l],[x+w,y+h,z+l],[x-w,y+h,z+l]],m)}
 wing(a,b,m){/* a,b : [x,y,z0,z1,ép.] */const f=(q,s)=>{const t=q[4]/2*s;return[[q[0],q[1]+t,q[2]],[q[0],q[1]+t,q[3]]]};const[A,B]=f(a,-1),[C,D]=f(b,-1),[E,F]=f(a,1),[G,I]=f(b,1);this.pr([A,B,D,C,E,F,I,G],m)}
 fin(a,b,m){/* dérive : épaisseur en x */const f=(q,s)=>{const t=q[4]/2*s;return[[q[0]+t,q[1],q[2]],[q[0]+t,q[1],q[3]]]};const[A,B]=f(a,-1),[C,D]=f(b,-1),[E,F]=f(a,1),[G,I]=f(b,1);this.pr([A,B,D,C,E,F,I,G],m)}
 skin(f,nu,nv,m,ctr){const P=[];for(let j=0;j<=nv;j++)for(let i=0;i<=nu;i++)P.push(f(i/nu,j/nv));const g=(i,j)=>P[j*(nu+1)+i],b=this.k;for(let j=0;j<=nv;j++)for(let i=0;i<=nu;i++){const p=g(i,j),w=(i==0||i==nu);let n=cross(sub(g(i==nu?1:i+1,j),g(i==0?nu-1:i-1,j)),sub(g(i,min(nv,j+1)),g(i,max(0,j-1))));if(!w)0;n=hypot(...n)<1e-9?[0,0,1]:norm(n);if(dot(n,sub(p,ctr(j/nv,i/nu)))<0)n=mul(n,-1);this.v(p,n,m)}for(let j=0;j<nv;j++)for(let i=0;i<nu;i++){const a=b+j*(nu+1)+i,c=a+nu+1;this.i.push(a,a+1,c,a+1,c+1,c)}}
 loft(S,m,x=0,nu=28){/* sections [z,demi-largeur,demi-hauteur,y,exposant] */const at=t=>{const u=t*(S.length-1),i=min(S.length-2,u|0),k=u-i,s=k*k*(3-2*k)*.35+k*.65;return S[i].map((v,q)=>lerp(v,S[i+1][q],q?s:k))};const sg=(c,e)=>Math.sign(c)*Math.pow(abs(c),2/e);this.skin((u,t)=>{const s=at(t),a=u*2*PI;return[x+s[1]*sg(cos(a),s[4]||2),(s[3]||0)+s[2]*sg(sin(a),s[4]||2),s[0]]},nu,(S.length-1)*4,m,t=>{const s=at(t);return[x,s[3]||0,s[0]]});for(const s of[S[0],S[S.length-1]])if(s[1]>.03){const n=[0,0,s==S[0]?-1:1],c=this.v([x,s[3]||0,s[0]],n,1);let p;for(let i=0;i<=nu;i++){const a=i/nu*2*PI,q=this.v([x+s[1]*sg(cos(a),s[4]||2),(s[3]||0)+s[2]*sg(sin(a),s[4]||2),s[0]],n,1);if(i)this.i.push(c,p,q);p=q}}}
 cyl(x,y,z0,z1,r0,r1,m,n=18){this.skin((u,t)=>{const a=u*2*PI,r=lerp(r0,r1,t);return[x+cos(a)*r,y+sin(a)*r,lerp(z0,z1,t)]},n,1,m,t=>[x,y,lerp(z0,z1,t)])}
 disc(x,y,z,r,m,n=18){const c=this.v([x,y,z],[0,0,1],m);let p;for(let i=0;i<=n;i++){const a=i/n*2*PI,q=this.v([x+cos(a)*r,y+sin(a)*r,z],[0,0,1],m);if(i)this.i.push(c,p,q);p=q}}
 eng(x,y,z,r,l=1){this.cyl(x,y,z-l,z-l*.35,r*.82,r*1.04,0);this.cyl(x,y,z-l*.35,z-l*.28,r*1.1,r*1.1,2);this.cyl(x,y,z-l*.28,z,r*1.02,r*.86,1);this.cyl(x,y,z-.02,z-l*.25,r*.82,r*.5,6);this.disc(x,y,z-l*.2,r*.74,5);this.en.push([x,y,z,r])}
 arc(R,w,l,a0,a1,z,m,n=6){for(let i=0;i<n;i++){const a=lerp(a0,a1,i/n),b=lerp(a0,a1,(i+1)/n),P=(t,r,q)=>[cos(t)*r,sin(t)*r,q];this.pr([P(a,R-w/2,z-l/2),P(b,R-w/2,z-l/2),P(b,R-w/2,z+l/2),P(a,R-w/2,z+l/2),P(a,R+w/2,z-l/2),P(b,R+w/2,z-l/2),P(b,R+w/2,z+l/2),P(a,R+w/2,z+l/2)],m)}}}
const SHIPS=[
()=>{const h=new Hull;/* intercepteur : ton vaisseau */h.loft([[-3.3,.02,.02,-.02,2],[-2.5,.13,.08,0,2.2],[-1.4,.27,.19,.03,2.6],[-.2,.44,.27,.05,2.8],[1,.5,.3,.05,3],[1.9,.4,.26,.05,3]],0);h.loft([[-1.75,.02,.02,.17,2],[-1.3,.13,.12,.2,2],[-.7,.17,.17,.25,2],[.05,.12,.13,.3,2],[.4,.02,.04,.3,2]],3);h.loft([[.1,.05,.03,.33,3],[.7,.16,.09,.35,3],[1.8,.13,.07,.33,3]],1);
 for(const s of[1,-1]){h.wing([s*.36,0,-.5,1.55,.17],[s*1.5,-.1,.75,1.75,.08],0);h.wing([s*1.5,-.1,.75,1.75,.08],[s*2.5,-.19,1.4,1.95,.03],2);h.wing([s*.5,.03,-.52,-.4,.12],[s*1.5,-.085,.68,.8,.075],4);h.wing([s*.2,.02,-1.75,-1.25,.06],[s*.72,-.02,-1.3,-1.1,.02],2);h.fin([s*.5,.2,.75,1.75,.07],[s*.86,.98,1.45,1.95,.025],0);h.fin([s*.86,.98,1.45,1.95,.03],[s*.92,1.12,1.6,1.98,.02],4);h.box(s*.6,.05,.55,.3,.3,.9,1);h.eng(s*.56,.06,2.45,.27,1.3);h.cyl(s*1.5,-.1,-.45,1.1,.028,.045,1,8);h.cyl(s*1.5,-.1,-.62,-.45,.04,.04,6,8);h.box(s*.3,-.24,.4,.18,.1,1.6,1)}h.box(0,.33,1.2,.05,.09,1.1,4);return h},
()=>{const h=new Hull;/* cargo */h.loft([[-3.2,.32,.2,.1,4],[-2.8,.55,.4,.1,5],[-1.9,.6,.45,.1,6],[-1.7,.35,.3,0,5]],0);h.loft([[-3.05,.28,.09,.3,4],[-2.75,.44,.12,.34,5],[-2.4,.44,.1,.4,5]],3);h.box(0,0,.3,.34,.36,4.2,1);for(let i=0;i<4;i++)for(const s of[1,-1])for(const y of[.32,-.32]){h.box(s*.56,y,-1.15+i*.86,.7,.56,.78,(i+(y>0)+(s>0))%3==0?2:0);h.box(s*.56,y,-1.15+i*.86,.74,.08,.8,1)}for(const s of[1,-1]){h.box(s*.5,0,2.5,1,.24,.5,1);h.eng(s*.95,.34,3.2,.32,1.2);h.eng(s*.95,-.34,3.2,.32,1.2);h.box(s*.2,.62,1.9,.04,.5,.04,1);h.box(s*.62,.12,-2.3,.03,.05,.7,4)}h.box(0,.72,.2,.06,.06,3.4,4);return h},
()=>{const h=new Hull;/* croiseur */h.loft([[-7,.25,.12,0,3],[-6.2,1.15,.3,0,4],[-5,1.2,.38,0,5],[-4,.55,.36,0,4],[-1,.8,.5,0,4],[2,1.15,.62,0,5],[4.6,1,.55,0,5]],0,0,32);h.box(0,.62,1,.9,.4,4.2,1);h.box(0,.95,2.3,.62,.5,1.5,0);h.box(0,1.36,2.5,1.1,.3,.6,0);h.box(0,1.37,2.18,1,.13,.05,7);h.cyl(0,0,-.1,.1,0,0,1);for(const s of[1,-1]){h.box(s*.84,0,-.9,.06,.16,5,7);h.box(s*1.13,.1,2.6,.08,.3,3,7);h.box(s*.4,.86,.6,.05,.14,2.6,7);h.wing([s*1,-.05,1.2,4.2,.3],[s*2.6,-.35,3,4.4,.12],0);h.wing([s*2.6,-.35,2.6,4.6,.2],[s*2.76,-.35,2.6,4.6,.2],2);h.eng(s*.55,0,5.5,.42,1.2);h.eng(s*1.9,-.22,5.1,.24,1);h.box(s*.9,.0,-5.6,.5,.07,.5,4);for(let i=0;i<4;i++){h.cyl(s*.62,.42,-3+i*.9,-2.6+i*.9,.09,.12,1,10);h.cyl(s*.62,.44,-3.5+i*.9,-3+i*.9,.025,.03,1,6)}}h.box(0,1.75,2.7,.03,.6,.03,1);h.box(0,-.6,0,.5,.3,5,1);return h},
()=>{const h=new Hull;/* vaisseau-anneau */h.loft([[-4,.03,.03,0,2],[-3.4,.2,.2,0,2],[-2.6,.32,.32,0,2],[-2.2,.2,.2,0,2],[1.4,.22,.22,0,2],[1.7,.42,.42,0,2],[2.7,.38,.38,0,2]],0);h.arc(2,.34,.6,0,2*PI,-.4,0,40);h.arc(2.19,.03,.3,0,2*PI,-.4,7,40);h.arc(1.81,.03,.24,0,2*PI,-.4,4,40);h.arc(2,.4,.12,0,2*PI,-.78,1,40);for(let i=0;i<6;i++){const a=i/6*2*PI;h.arc(1,1.7,.12,a-.03,a+.03,-.4,1,1)}for(let i=0;i<3;i++){const a=i/3*2*PI+.5;h.eng(cos(a)*.5,sin(a)*.5,3.5,.26,1.1)}h.cyl(0,0,-2.55,-2.5,.36,.36,4);return h},
()=>{const h=new Hull;/* raie */h.loft([[-2.4,.12,.05,0,2],[-1.8,.55,.17,.02,2],[-.9,1.1,.28,.04,2],[0,1.9,.27,.02,2],[.8,2.7,.16,-.04,2],[1.3,2.9,.06,-.08,2]],0,0,40);h.loft([[-1.7,.03,.03,.16,2],[-1.2,.24,.14,.2,2],[-.5,.26,.16,.26,2],[.2,.06,.05,.3,2]],3);for(const s of[1,-1]){h.eng(s*.5,.04,1.85,.24,.9);h.eng(s*1.05,.0,1.75,.17,.8);h.fin([s*2.6,-.05,.5,1.35,.06],[s*2.95,.7,1.2,1.7,.02],2);h.wing([s*.3,.27,-.6,.9,.03],[s*.5,.25,-.2,1.1,.03],4);h.wing([s*1,.2,.2,1.1,.05],[s*2.4,.02,.8,1.2,.03],2)}return h}];
function gateMesh(){const h=new Hull,T=2*PI;/* portail autour du trou de ver, rayon 1 */for(let i=0;i<12;i++){const a=i/12*T,b=a+T/12*.86;h.arc(1.3,.11,.16,a,b,0,1,6);h.arc(1.235,.02,.08,a+.03,b-.03,0,4,6);h.arc(1.38,.05,.1,a+.06,b-.06,0,1,4);h.arc(1.3,.05,.03,a+.05,b-.05,.09,7,5)}for(let i=0;i<4;i++){const a=i/4*T+PI/4;h.arc(1.42,.3,.24,a-.075,a+.075,0,1,2);h.arc(1.44,.2,.03,a-.05,a+.05,.13,2,2);h.arc(1.6,.12,.1,a-.03,a+.03,0,1,1);h.arc(1.67,.03,.05,a-.02,a+.02,0,4,1)}return h}
function rockMesh(){const h=new Hull,z=(x,y,q)=>sin(x*3.1+q*2)*cos(y*2.7-x)*.5+sin(q*4.3+y*3)*.3+sin(x*7+y*6+q*5)*.13;h.skin((u,v)=>{const a=u*2*PI,b=(v-.5)*PI,p=[cos(a)*cos(b),sin(b),sin(a)*cos(b)],r=1+z(...p)*.42;return[p[0]*r*1.25,p[1]*r*.85,p[2]*r]},26,16,8,()=>[0,0,0]);return h}

/* ============================================================
   4. MOTEUR 3D MAISON — WebGL2, zéro librairie
   ============================================================ */
let gl,R={},ready=false;
const S={at:0,from:0,to:0,mv:false,t0:0,dur:1,T:0,yaw:0,pit:0,ty:0,tp:0,z:1,zt:1,tr:0,sp:0,shake:0,fl:0,rev:0,hov:0,hv:0,land:0,combo:0,ct:-9,bv:0,q:1,shot:-9,ca:0};
const RAD=9.5,SUN=norm([-.74,.46,.42]);
function initGL(){
 gl=cv.getContext('webgl2',{antialias:false,alpha:false,powerPreference:'high-performance'});if(!gl)throw'webgl2';
 const sh=(t,s)=>{const o=gl.createShader(t);gl.shaderSource(o,s.replace(/smoothstep\(/g,'sst('));gl.compileShader(o);if(!gl.getShaderParameter(o,gl.COMPILE_STATUS)&&!gl.isContextLost())throw gl.getShaderInfoLog(o)+s.slice(0,300);return o};
 const prog=(v,f)=>{const p=gl.createProgram();gl.attachShader(p,sh(gl.VERTEX_SHADER,v));gl.attachShader(p,sh(gl.FRAGMENT_SHADER,f));gl.linkProgram(p);if(!gl.getProgramParameter(p,gl.LINK_STATUS))throw gl.getProgramInfoLog(p);const u={};for(let i=0,n=gl.getProgramParameter(p,gl.ACTIVE_UNIFORMS);i<n;i++){const a=gl.getActiveUniform(p,i),k=a.name.replace('[0]','');u[k]={l:gl.getUniformLocation(p,a.name),t:a.type}}return{p,u}};
 Object.assign(R,{neb:prog(QV,NEB),bake:prog(QV,BAKE),sky:prog(QV,SKY),pla:prog(PV,PF),atm:prog(BV,AF),rin:prog(RV,RF),ban:prog(TV,TF),shp:prog(SV,SF),lin:prog(LV,LF),dn:prog(QV,DN),up:prog(QV,UP),co:prog(QV,CO)});
 const buf=(d,t=gl.ARRAY_BUFFER)=>{const b=gl.createBuffer();gl.bindBuffer(t,b);gl.bufferData(t,d,gl.STATIC_DRAW);return b};
 const vao=(d,i,lay,st)=>{const v=gl.createVertexArray();gl.bindVertexArray(v);buf(new Float32Array(d));lay.forEach(([l,n,o])=>{gl.enableVertexAttribArray(l);gl.vertexAttribPointer(l,n,gl.FLOAT,false,st*4,o*4)});if(i)buf(new Uint32Array(i),gl.ELEMENT_ARRAY_BUFFER);gl.bindVertexArray(null);return{v,n:i&&i.length}};
 const quad=[-1,-1,1,-1,-1,1,1,1];R.quad=vao(quad,0,[[0,2,0]],2);
 const grid=(nu,nv,f)=>{const d=[],i=[];for(let y=0;y<=nv;y++)for(let x=0;x<=nu;x++){d.push(...f(x/nu,y/nv));if(x<nu&&y<nv){const a=y*(nu+1)+x,b=a+nu+1;i.push(a,a+1,b,a+1,b+1,b)}}return vao(d,i,[[0,3,0]],3)};
 R.sph=grid(128,64,(u,v)=>{const a=u*2*PI,b=(v-.5)*PI;return[cos(a)*cos(b),sin(b),sin(a)*cos(b)]});R.ring=grid(160,1,(u,v)=>[u*2*PI,1.35+v*.95,0]);R.band=grid(160,1,(u,v)=>[u*2*PI,1,v]);
 const mesh=h=>({...vao(h.d,h.i,[[0,3,0],[1,3,3],[2,1,6]],7),en:h.en});R.ships=SHIPS.map(f=>mesh(f()));R.gate=mesh(gateMesh());R.rock=mesh(rockMesh());
 R.lmax=1100;R.ld=new Float32Array(R.lmax*12);R.lv=gl.createVertexArray();gl.bindVertexArray(R.lv);buf(new Float32Array(quad));gl.enableVertexAttribArray(0);gl.vertexAttribPointer(0,2,gl.FLOAT,false,0,0);R.lb=gl.createBuffer();gl.bindBuffer(gl.ARRAY_BUFFER,R.lb);gl.bufferData(gl.ARRAY_BUFFER,R.ld,gl.DYNAMIC_DRAW);for(let k=0;k<3;k++){gl.enableVertexAttribArray(k+1);gl.vertexAttribPointer(k+1,4,gl.FLOAT,false,48,k*16);gl.vertexAttribDivisor(k+1,1)}gl.bindVertexArray(null);
 // bruit répétable
 const s=256,nd=new Uint8Array(s*s);const acc=new Float32Array(s*s);for(let o=0,p=8,a=.5;o<5;o++,p*=2,a*=.55){const g=Array.from({length:p*p},rnd);for(let y=0;y<s;y++)for(let x=0;x<s;x++){let X=x/s*p,Y=y/s*p;const i=X|0,j=Y|0;X-=i;Y-=j;X=X*X*(3-2*X);Y=Y*Y*(3-2*Y);const G=(a,b)=>g[(b%p)*p+a%p];acc[y*s+x]+=a*lerp(lerp(G(i,j),G(i+1,j),X),lerp(G(i,j+1),G(i+1,j+1),X),Y)}}for(let i=0;i<s*s;i++)nd[i]=clamp((acc[i]/1.05-.5)*1.7+.5)*255;
 R.noise=gl.createTexture();gl.bindTexture(gl.TEXTURE_2D,R.noise);gl.pixelStorei(gl.UNPACK_ALIGNMENT,1);gl.texImage2D(gl.TEXTURE_2D,0,gl.R8,s,s,0,gl.RED,gl.UNSIGNED_BYTE,nd);par(gl.TEXTURE_2D,gl.LINEAR,gl.LINEAR,gl.REPEAT);
 R.hdr=!!gl.getExtension('EXT_color_buffer_float')||!!gl.getExtension('EXT_color_buffer_half_float');R.fmt=R.hdr?gl.RGBA16F:gl.RGBA8;R.ms=min(4,(gl.getInternalformatParameter(gl.RENDERBUFFER,R.fmt,gl.SAMPLES)||[0])[0]||0);
 R.fb=gl.createFramebuffer();R.slots=[slot(),slot()];R.logo=logoTex;R.lt={};R.w=0}
function par(t,mi,ma,wr){gl.texParameteri(t,gl.TEXTURE_MIN_FILTER,mi);gl.texParameteri(t,gl.TEXTURE_MAG_FILTER,ma);gl.texParameteri(t,gl.TEXTURE_WRAP_S,wr);gl.texParameteri(t,gl.TEXTURE_WRAP_T,t==gl.TEXTURE_2D&&wr==gl.REPEAT?gl.REPEAT:gl.CLAMP_TO_EDGE)}
const CS=512;
function slot(){const c=gl.createTexture();gl.bindTexture(gl.TEXTURE_CUBE_MAP,c);gl.texStorage2D(gl.TEXTURE_CUBE_MAP,10,gl.RGBA8,CS,CS);par(gl.TEXTURE_CUBE_MAP,gl.LINEAR_MIPMAP_LINEAR,gl.LINEAR,gl.CLAMP_TO_EDGE);return{c,id:-1,done:false,...planetTex(max(innerWidth,innerHeight)*min(devicePixelRatio||1,2)>1700?2048:1024)}}
function planetTex(w){const t=[0,1].map(()=>{const t=gl.createTexture();gl.bindTexture(gl.TEXTURE_2D,t);gl.texStorage2D(gl.TEXTURE_2D,Math.log2(w)|0,gl.RGBA8,w,w/2);par(gl.TEXTURE_2D,gl.LINEAR_MIPMAP_LINEAR,gl.LINEAR,gl.REPEAT);gl.texParameteri(gl.TEXTURE_2D,gl.TEXTURE_WRAP_T,gl.CLAMP_TO_EDGE);return t});return{t,w}}
/* envoi des uniforms selon leur type */
let P;const use=p=>{P=p;gl.useProgram(p.p)};
function U(o){for(const k in o){const u=P.u[k];if(!u)continue;const v=o[k],l=u.l;switch(u.t){case gl.FLOAT:gl.uniform1f(l,v);break;case gl.FLOAT_VEC2:gl.uniform2fv(l,v);break;case gl.FLOAT_VEC3:gl.uniform3fv(l,v);break;case gl.FLOAT_VEC4:gl.uniform4fv(l,v);break;case gl.FLOAT_MAT3:gl.uniformMatrix3fv(l,false,v);break;case gl.FLOAT_MAT4:gl.uniformMatrix4fv(l,false,v);break;default:gl.uniform1i(l,v)}}}
const tex=(n,t,ty=gl.TEXTURE_2D)=>{gl.activeTexture(gl.TEXTURE0+n);gl.bindTexture(ty,t);return n};
const full=()=>{gl.bindVertexArray(R.quad.v);gl.drawArrays(gl.TRIANGLE_STRIP,0,4)},els=m=>{gl.bindVertexArray(m.v);gl.drawElements(gl.TRIANGLES,m.n,gl.UNSIGNED_INT,0)};
/* faces : colonnes de la base (s,t,avant) du cubemap */
const FACE=[[0,0,-1,0,-1,0,1,0,0],[0,0,1,0,-1,0,-1,0,0],[1,0,0,0,0,1,0,1,0],[1,0,0,0,0,-1,0,-1,0],[1,0,0,0,-1,0,0,0,1],[-1,0,0,0,-1,0,0,0,-1]];
function bakePlanet(pt,pl,k,n){gl.bindFramebuffer(gl.FRAMEBUFFER,R.fb);pt.t.forEach((t,i)=>gl.framebufferTexture2D(gl.FRAMEBUFFER,gl.COLOR_ATTACHMENT0+i,gl.TEXTURE_2D,t,0));gl.drawBuffers([gl.COLOR_ATTACHMENT0,gl.COLOR_ATTACHMENT1]);gl.viewport(0,0,pt.w,pt.w/2);gl.enable(gl.SCISSOR_TEST);gl.scissor(pt.w*k/n,0,pt.w/n,pt.w/2);use(R.bake);U({uT:pl.t,uP:pl.p.flatMap(hex)});full();gl.disable(gl.SCISSOR_TEST);gl.drawBuffers([gl.COLOR_ATTACHMENT0]);gl.framebufferTexture2D(gl.FRAMEBUFFER,gl.COLOR_ATTACHMENT1,gl.TEXTURE_2D,null,0);if(k==n-1)pt.t.forEach(t=>{gl.bindTexture(gl.TEXTURE_2D,t);gl.generateMipmap(gl.TEXTURE_2D)})}
function* baker(s,i){const w=at(i);for(let f=0;f<6;f++){gl.bindFramebuffer(gl.FRAMEBUFFER,R.fb);gl.framebufferTexture2D(gl.FRAMEBUFFER,gl.COLOR_ATTACHMENT0,gl.TEXTURE_CUBE_MAP_POSITIVE_X+f,s.c,0);gl.viewport(0,0,CS,CS);use(R.neb);U({uF:FACE[f],uA:hex(w.u[0]),uB:hex(w.u[1]),uC:hex(w.u[2]),uS:i*7.3+2});full();yield}gl.bindTexture(gl.TEXTURE_CUBE_MAP,s.c);gl.generateMipmap(gl.TEXTURE_CUBE_MAP);yield;if(i)for(let k=0;k<8;k++){bakePlanet(s,w,k,8);yield}s.done=true}
let job=null;function prep(i){const s=R.slots[1];if(s.id==i)return;s.id=i;s.done=false;S.bv=0;job=baker(s,i)}
const work=(n=1)=>{if(!job)return;gl.disable(gl.DEPTH_TEST);gl.disable(gl.BLEND);while(n--&&job)if(job.next().done)job=null};
function swap(){work(99);R.slots.reverse()}
/* emblème (logo net + halo) et bandeau de texte */
function canvasTex(c,wr){const t=gl.createTexture();gl.bindTexture(gl.TEXTURE_2D,t);gl.texImage2D(gl.TEXTURE_2D,0,gl.RGBA,gl.RGBA,gl.UNSIGNED_BYTE,c);gl.generateMipmap(gl.TEXTURE_2D);par(gl.TEXTURE_2D,gl.LINEAR_MIPMAP_LINEAR,gl.LINEAR,wr);if(wr==gl.REPEAT)gl.texParameteri(gl.TEXTURE_2D,gl.TEXTURE_WRAP_T,gl.CLAMP_TO_EDGE);return t}
function glyph(g,p,s,x,y){g.save();g.translate(x-s/2,y-s/2);g.scale(s/24,s/24);g.lineWidth=2;g.lineCap=g.lineJoin='round';if(p.n=='Instagram'){g.lineWidth=2.1;g.beginPath();g.roundRect?g.roundRect(3,3,18,18,5.2):g.rect(3,3,18,18);g.stroke();g.beginPath();g.arc(12,12,4.1,0,7);g.stroke();g.beginPath();g.arc(17.5,6.5,1.15,0,7);g.fill()}else if(LOGO[p.n])g.fill(new Path2D(LOGO[p.n]),p.n=='YouTube'?'evenodd':'nonzero');else if(p.t==6)g.stroke(new Path2D(GIFT));else g.fill(new Path2D('M14 1L4 14h6.500L9 23 20 9.500h-7z'));g.restore()}
function logoTex(i){if(R.lt[i])return R.lt[i];const p=PL[i-1],s=512,a=el('canvas'),b=el('canvas');a.width=a.height=b.width=b.height=s;const g=a.getContext('2d',{willReadFrequently:true}),h=b.getContext('2d',{willReadFrequently:true});g.fillStyle=g.strokeStyle='#fff';glyph(g,p,s*.62,s/2,s/2);
 h.imageSmoothingEnabled=true;const m=el('canvas');m.width=m.height=24;const mg=m.getContext('2d');mg.drawImage(a,0,0,24,24);h.imageSmoothingQuality='high';h.globalAlpha=.5;for(const[dx,dy]of[[0,0],[14,0],[-14,0],[0,14],[0,-14]])h.drawImage(m,dx,dy,s,s);
 const A=g.getImageData(0,0,s,s),B=h.getImageData(0,0,s,s);for(let q=0;q<A.data.length;q+=4){A.data[q]=A.data[q+3];A.data[q+1]=B.data[q+3];A.data[q+2]=0;A.data[q+3]=255}g.putImageData(A,0,0);
 const c=el('canvas');c.width=1024;c.height=128;const k=c.getContext('2d');k.fillStyle='#000';k.fillRect(0,0,1024,128);k.fillStyle=k.strokeStyle='#fff';const nm=p.n.toUpperCase();let z=74;do{k.font=`400 ${z}px Michroma,"Arial Black",system-ui,sans-serif`;z-=4}while(k.measureText(nm).width>720);k.textBaseline='middle';const w=k.measureText(nm).width,x=(1024-w-120)/2;glyph(k,p,76,x+38,64);k.fillText(nm,x+112,68);k.fillRect(0,60,max(0,x-24),8);k.fillRect(x+136+w,60,1024,8);
 return R.lt[i]={g:canvasTex(a,gl.CLAMP_TO_EDGE),b:canvasTex(c,gl.REPEAT)}}
function targets(w,h){if(R.w==w&&R.h==h)return;R.w=w;R.h=h;(R.del||[]).forEach(f=>f());R.del=[];const tx=(w,h,f)=>{const t=gl.createTexture();gl.bindTexture(gl.TEXTURE_2D,t);gl.texStorage2D(gl.TEXTURE_2D,1,f,w,h);par(gl.TEXTURE_2D,gl.LINEAR,gl.LINEAR,gl.CLAMP_TO_EDGE);const b=gl.createFramebuffer();gl.bindFramebuffer(gl.FRAMEBUFFER,b);gl.framebufferTexture2D(gl.FRAMEBUFFER,gl.COLOR_ATTACHMENT0,gl.TEXTURE_2D,t,0);R.del.push(()=>{gl.deleteTexture(t);gl.deleteFramebuffer(b)});return{t,b,w,h}};
 R.sc=tx(w,h,R.fmt);const rb=(f,at)=>{const r=gl.createRenderbuffer();gl.bindRenderbuffer(gl.RENDERBUFFER,r);R.ms>1?gl.renderbufferStorageMultisample(gl.RENDERBUFFER,R.ms,f,w,h):gl.renderbufferStorage(gl.RENDERBUFFER,f,w,h);gl.framebufferRenderbuffer(gl.FRAMEBUFFER,at,gl.RENDERBUFFER,r);R.del.push(()=>gl.deleteRenderbuffer(r))};
 R.mf=gl.createFramebuffer();gl.bindFramebuffer(gl.FRAMEBUFFER,R.mf);rb(R.fmt,gl.COLOR_ATTACHMENT0);rb(gl.DEPTH_COMPONENT24,gl.DEPTH_ATTACHMENT);const mf=R.mf;R.del.push(()=>gl.deleteFramebuffer(mf));
 R.bl=[];for(let i=0,a=w,b=h;i<6;i++){a=max(2,a>>1);b=max(2,b>>1);R.bl.push(tx(a,b,R.fmt))}}

/* ============================================================
   5. MISE EN SCÈNE
   ============================================================ */
let AS=1,W=1,Hh=1;
const wide=()=>sm(.75,1.35,AS);
function lens(i){const w=wide(),t=Math.tan(lerp(50,42,w)*PI/360),r=RAD;return{t,sx:lerp(0,.34,w),sy:i?lerp(.2,.02,w):lerp(.0,.02,w),d:r/min(t*AS*lerp(i?.8:.66,.42,w),t*(i?.62:.44))}}
/* place un objet en coordonnées écran (-1..1) à une distance donnée de la caméra de base */
const scr=(L,x,y,D)=>[(x-L.sx)*L.t*AS*D,(y-L.sy)*L.t*D,-D];
function camera(){const m=S.mv,u=m?clamp((S.T-S.t0)/S.dur):1,i=m&&u<.5?S.from:S.at;const A=lens(m?S.from:S.at),B=lens(S.to),k=m?sm(.35,.65,u):1;const L={t:lerp(A.t,B.t,k),sx:lerp(A.sx,B.sx,k),sy:lerp(A.sy,B.sy,k),d:lerp(A.d,B.d,k)};let p=[0,0,L.d],roll=0,warp=0,worm=0,sp=0,fov=1;const hub=S.from==0;
 if(m){if(u<.5){const q=clamp(u/(hub?.4:.34)),e=q*q*q;if(hub)p[2]=A.d*(1-e)+.01;else{const s=S.to>S.from?1:-1;p=[s*RAD*2.3*sm(0,.75,q),RAD*.35*sm(0,.8,q),A.d-(A.d+50)*e];roll=-s*.35*sin(q*PI)}warp=hub?sm(.8,1,q):sm(.62,1,q);sp=e;worm=hub?1:0}else{const q=clamp((u-.72)/.28);p[2]=B.d+1300*Math.pow(1-q,5);warp=1-sm(.0,.22,q);sp=Math.pow(1-q,2.2);worm=hub?1-sm(.52,.62,u):0;roll=.12*sin(q*PI)*(1-q)}fov=1+.55*sin(clamp(sp)*PI/2);if(calm){p=[0,0,L.d];sp=0;roll=0;fov=1;warp=1-abs(u*2-1);worm=1}}
 L.t*=fov;const base=[...p];if(S.land){const e=clamp((S.T-S.land)/.95);p[2]=lerp(p[2],RAD*1.16,e*e*e);L.sx*=1-e;L.sy*=1-e}
 // orbite + zoom
 let r=mul(p,1);if(!m&&!S.land)r=mul(r,1/S.z);const y=S.yaw+(m?0:sin(S.T*.23)*.035),x=S.pit+(m?0:sin(S.T*.31)*.02);const cy=cos(y),sy=sin(y),cx=cos(x),sx=sin(x);const X=[cy,0,-sy],Z=[sy*cx,sx,cy*cx],Y=cross(Z,X);r=m?r:[Z[0]*r[2],Z[1]*r[2],Z[2]*r[2]];
 const cr=cos(roll),sr=sin(roll),X2=add(mul(X,cr),mul(Y,sr)),Y2=add(mul(Y,cr),mul(X,-sr));const k2=calm?0:S.shake;r=add(r,[sin(S.T*83)*.16*k2,sin(S.T*71+1)*.18*k2,0]);
 return{p:r,X:X2,Y:Y2,Z,L,i,u,warp,worm,sp,base,hub}}
const rocks=Array.from({length:11},(_,i)=>({a:i*.57+rnd()*.4,r:13+rnd()*9,y:(rnd()-.5)*11,s:.28+rnd()*.5,w:.02+rnd()*.03,d:-9,p:[0,0,0]}));
const dust=Array.from({length:620},()=>{const a=rnd()*2*PI,r=2.2+Math.pow(rnd(),.6)*44;return[cos(a)*r,sin(a)*r,rnd()*260,rnd()]});
const sparks=[];let bolts=[];
let ln=0;const line=(a,b,w,c,al=1,tail=0)=>{if(ln>=R.lmax)return;R.ld.set([...a,w,...b,tail,...c,al],ln++*12)};
function burst(p,c,n=44){for(let i=0;i<n;i++){const a=rnd()*2*PI,z=rnd()*2-1,s=sqrt1(z),v=2+rnd()*11;sparks.push({p:[...p],v:[cos(a)*s*v,z*v,sin(a)*s*v],l:.4+rnd()*.7,c:rnd()<.5?c:[1,.8,.5]})}}
const sqrt1=z=>Math.sqrt(1-z*z);

function draw(){const C=camera(),L=C.L,w0=at(C.i),pl=C.i?w0:null,s0=R.slots[0],T=S.T;R.C=C;
 const V=new Float32Array([C.X[0],C.Y[0],C.Z[0],0,C.X[1],C.Y[1],C.Z[1],0,C.X[2],C.Y[2],C.Z[2],0,-dot(C.X,C.p),-dot(C.Y,C.p),-dot(C.Z,C.p),1]);const n=.25,f=2600;
 const Pj=new Float32Array([1/(L.t*AS),0,0,0,0,1/L.t,0,0,-L.sx,-L.sy,(f+n)/(n-f),-1,0,0,2*f*n/(n-f),0]);const VP=mm(Pj,V);R.VP=VP;ln=0;
 const col=hex(w0.c),A=hex(w0.u[0]),B=hex(w0.u[1]);const nx=at(C.i?C.i:max(1,R.slots[1].id)),c3=hex(nx.u[0]),c4=hex(nx.u[1]);
 gl.bindFramebuffer(gl.FRAMEBUFFER,R.mf);gl.viewport(0,0,R.w,R.h);gl.clearColor(0,0,0,1);gl.depthMask(true);gl.clear(gl.COLOR_BUFFER_BIT|gl.DEPTH_BUFFER_BIT);gl.disable(gl.CULL_FACE);gl.disable(gl.BLEND);gl.disable(gl.DEPTH_TEST);
 use(R.sky);tex(0,s0.c,gl.TEXTURE_CUBE_MAP);tex(1,C.i?s0.c:R.slots[1].c,gl.TEXTURE_CUBE_MAP);tex(2,R.noise);
 const wh=C.i==0?[...mul(C.p,-1),RAD*.74*(S.open||1)]:[0,0,0,0];const m1=C.worm>0?A:mix3(A,[.12,.35,1],.6),m2=mix3(B,[.08,.3,1],.5);
 U({uX:C.X,uY:C.Y,uZ:C.Z,uL:[L.t*AS,L.t,-L.sx*-1*-1,-L.sy],uA:0,uB:1,uN:2,uW:wh,uT:T,uBv:S.bv,uWarp:C.warp,uWorm:C.worm,uTr:S.tr,uC1:m1,uC2:m2,uC3:c3,uC4:c4});full();gl.enable(gl.DEPTH_TEST);gl.depthFunc(gl.LEQUAL);
 const show=C.warp<.99;const bounce=C.i?mul(hex(w0.at),.35):mul(mix3(A,[1,1,1],.2),.3);
 // planète
 if(pl&&show){const sp=T*.03+C.i,ti=.35,cs=cos(sp),ss=sin(sp),ct=cos(ti),st=sin(ti);const O=[cs,0,ss,ct*0-st*0,1,0,-ss,0,cs];/* rotation Y puis inclinaison */const o=[cs*ct,st,ss*ct,-cs*st,ct,-ss*st,-ss,0,cs];
  const Lg=logoTex(C.i),bz=[0,0,1];use(R.pla);tex(0,s0.t[0]);tex(1,s0.t[1]);tex(2,Lg.g);U({uVP:VP,uR:[0,0,0,RAD],uA:0,uB:1,uG:2,uO:o,uE:C.p,uS:SUN,uE1:hex(pl.e[0]),uE2:hex(pl.e[1]),uAt:hex(pl.at),uCR:C.X,uCU:C.Y,uCF:C.Z,uCol:col,uT:T,uRev:S.rev,uHov:S.hov,uTone:0,uTy:pl.t});els(R.sph)}
 // vaisseaux
 use(R.shp);tex(0,s0.c,gl.TEXTURE_CUBE_MAP);tex(1,R.noise);U({uVP:VP,uA:0,uN:1,uE:C.p,uS:SUN,uBo:bounce,uT:T,uPs:1,uFl:0});
 const ship=(k,p,y,x,z,s,c,th)=>{const M=model(p,y,x,z,s),h=R.ships[k];U({uM:M,uCol:c,uTh:th,uPs:k==2?.8:1.5});els(h);for(const e of h.en){const a=xf(M,e),l=(1.1+th*5)*(1+.12*sin(T*47+e[0]*9)),b=xf(M,[e[0],e[1],e[2]+l*e[3]*3]);line(a,b,e[3]*s*1.05,mul(mix3(c,[.6,.8,1],.45),1.5+th*2),.85,0);line(a,a,e[3]*s*2.6,c,.5+th*.5,1)}return M};
 if(show){if(C.i==0){U({uM:model([0,0,0],0,0,T*.05,RAD*.98),uCol:A.map((v,i)=>lerp(v,1,.15)),uTh:0,uPs:7});els(R.gate);
   const wd=wide(),q=C.sp;[[2,-.62,-.2,.62,-.34,.55],[3,.7,-.12,.8,.5,.75],[4,-.5,-.5,.42,-.25,.42],[1,.66,-.52,.42,.42,.42]].forEach(([k,x,y,D,yw,sc],j)=>{const d=L.d*D,z=scr(lens(0),lerp(x,x*.72+.3,wd),y+sin(T*.6+j)*.012,d);ship(k,[z[0],z[1],lens(0).d+z[2]],yw+sin(T*.3+j)*.03,.1,sin(T*.5+j*2)*.05,sc*d/26*min(1,.62+wd*.6),[hex('#ff5e7c'),hex('#6fe6ff'),hex('#b995ff'),hex('#ffc53d')][j],.25)})}
  else{const a=T*.045+.9;ship(w0.ship,[cos(a)*RAD*1.75,2.6+sin(a*2)*1.5,sin(a)*RAD*1.75],PI-a,0,-.12,.62,col,.35);const b=-T*.075+2;ship((w0.ship+2)%5,[cos(b)*RAD*1.5,-3.6+sin(b)*1.2,sin(b)*RAD*1.5],-b,0,.16,.34,hex(w0.e[0]),.5);const c=T*.1+4.4;ship(0,[cos(c)*RAD*1.42,5.6,sin(c)*RAD*1.42],PI-c,0,-.2,.24,hex(w0.at),.7)}
  U({uPs:1.1,uTh:0,uCol:col});if(C.sp<.4)rocks.forEach((r,i)=>{const a=r.a+T*r.w,g=clamp((T-r.d-2.2)/.8);r.p=[cos(a)*r.r,r.y+sin(T*.3+i)*.4,sin(a)*r.r];r.ok=g>=1;if(g>0){U({uM:model(r.p,T*.2+i,T*.13+i*2,i,r.s*g)});els(R.rock)}})}
 // ton vaisseau : toujours devant la caméra
 if(!S.land||T-S.land<.8){const l=lens(C.i),wd=wide(),hm=C.i==0?1:0,go=S.mv?sm(0,.12,C.u)*(1-sm(.8,1,C.u)):0,ex=S.land?clamp((T-S.land)/.8):0;const X=lerp(lerp(.3,.1,hm),lerp(.6,.36,hm),wd),Y=lerp(lerp(-.3,-.27,hm),-.5,wd),D=22;let q=scr(l,lerp(X,l.sx,go),lerp(Y+sin(T*.9)*.012,-.3+l.sy*0,go),D);q=[lerp(q[0],0,ex),lerp(q[1],0,ex*ex),q[2]-ex*ex*26];const sc=lerp(.72,1.15,wd)*min(1.15,.55+AS)*(1-ex*.5);const p=add(C.base,q),th=clamp(.25+C.sp*1.2+go*.6+ex*2,0,1.6);
  const M=ship(0,p,lerp(lerp(.62,.28,hm),0,max(go,ex))+sin(T*.4)*.04,lerp(.1,-.02,go),lerp(-.28,0,go)+sin(T*.7)*.05+(S.mv?sin(C.u*PI*4)*.22:0),sc,hex('#ff3b5c'),th);R.hero=M;R.hp=p}
 // tirs, étincelles, étoiles filées
 for(const b of bolts){const u=(T-b.t)/.24;if(u>1&&!b.h){b.h=1;if(!b.r.dead){b.r.d=T;burst(b.r.p,col);S.shake=1;SND.boom();if(navigator.vibrate)navigator.vibrate(18)}}if(u<1)for(const a of b.a){const e=mix3(a,b.r.p,min(1,u+.3)),s=mix3(a,b.r.p,max(0,u));line(e,s,.09,mul(hex('#ff3b5c'),7),1,.15)}}bolts=bolts.filter(b=>T-b.t<.3);
 for(const k of sparks)line(k.p,sub(k.p,mul(k.v,.07)),.07,mul(k.c,4*clamp(k.l*2)),1,0);
 const sp=calm?0:C.sp,le=.02+sp*46,al=S.mv?.25+sp*.9:.32;const o=S.mv?C.base:[0,0,L.d];for(const d of dust){if(sp<.02&&d[3]>.35)continue;const z=-((d[2]-S.tr*9)%260+260)%260;const a=[o[0]+d[0],o[1]+d[1],o[2]+z];line(a,[a[0],a[1],a[2]-le],.028+sp*.05,mix3([.75,.85,1],col,d[3]*.7),al*clamp(1+z/260)*(.6+sp*1.6),0)}
 if(pl&&show){gl.enable(gl.BLEND);gl.depthMask(false);const fd=1-C.sp;
  if(pl.ring){gl.blendFunc(gl.ONE,gl.ONE_MINUS_SRC_ALPHA);use(R.rin);tex(0,R.noise);U({uVP:VP,uM:model([0,0,0],0,.34,-.42,RAD),uN:0,uCol:hex(pl.ring),uS:SUN,uRad:RAD});els(R.ring)}
  gl.blendFunc(gl.ONE,gl.ONE);use(R.atm);const vz=norm(C.p),vx=norm(cross(C.Y,vz)),vy=cross(vz,vx),di=hypot(...C.p),sc=RAD/Math.sqrt(max(.05,1-RAD*RAD/(di*di)))/RAD;U({uVP:VP,uX:vx,uY:vy,uZ:vz,uR:[0,0,0,RAD*sc],uK:1.7,uS:SUN,uAt:hex(pl.at),uI:1.05});if(di>RAD*1.3)full();
  if(!pl.ring||1){use(R.ban);tex(0,logoTex(C.i).b);U({uVP:VP,uM:model([0,0,0],0,.52,pl.ring?.3:.2,RAD*1.2),uK:3,uHh:.13,uTx:0,uCol:mix3(col,[1,1,1],.12),uE:C.p,uT:-T*.022,uI:S.rev*fd*(1+S.hov*.5)});els(R.band)}gl.disable(gl.BLEND);gl.depthMask(true)}
 gl.enable(gl.BLEND);gl.blendFunc(gl.ONE,gl.ONE);gl.depthMask(false);use(R.lin);U({uV:V,uPj:Pj});gl.bindVertexArray(R.lv);gl.bindBuffer(gl.ARRAY_BUFFER,R.lb);gl.bufferSubData(gl.ARRAY_BUFFER,0,R.ld,0,ln*12);gl.drawArraysInstanced(gl.TRIANGLE_STRIP,0,4,ln);gl.depthMask(true);gl.disable(gl.BLEND);gl.disable(gl.DEPTH_TEST);
 // finition : halo, aberration, tons
 gl.bindFramebuffer(gl.READ_FRAMEBUFFER,R.mf);gl.bindFramebuffer(gl.DRAW_FRAMEBUFFER,R.sc.b);gl.blitFramebuffer(0,0,R.w,R.h,0,0,R.w,R.h,gl.COLOR_BUFFER_BIT,gl.NEAREST);
 use(R.dn);let s=R.sc;R.bl.forEach((t,i)=>{gl.bindFramebuffer(gl.FRAMEBUFFER,t.b);gl.viewport(0,0,t.w,t.h);U({uS:tex(0,s.t),uP:[1/s.w,1/s.h],uF:i?0:1});full();s=t});use(R.up);gl.enable(gl.BLEND);gl.blendFunc(gl.ONE,gl.ONE);for(let i=R.bl.length-1;i>0;i--){const a=R.bl[i],b=R.bl[i-1];gl.bindFramebuffer(gl.FRAMEBUFFER,b.b);gl.viewport(0,0,b.w,b.h);U({uS:tex(0,a.t),uP:[.5/a.w,.5/a.h]});full()}gl.disable(gl.BLEND);
 gl.bindFramebuffer(gl.FRAMEBUFFER,null);gl.viewport(0,0,cv.width,cv.height);use(R.co);const ld=S.land?sm(.55,.95,T-S.land):0;U({uS:tex(0,R.sc.t),uB:tex(1,R.bl[0].t),uCa:calm?0:max(C.sp,C.warp*.8)*.016+S.shake*.004,uT:T%7,uAs:AS,uFl:max(S.fl,ld),uFc:mix3(hex(w0.at),[1,1,1],.6).map(v=>v*1.6),uC:[L.sx,L.sy]});full()}

/* ---------- images de la carte ---------- */
let thumbs=0;function thumb(){if(thumbs>=N||!ready)return;const i=++thumbs,p=PL[i-1],s=224,lg=logoTex(i).g;if(!R.tp){R.tp=planetTex(512);R.tf=gl.createFramebuffer();const t=gl.createTexture();gl.bindTexture(gl.TEXTURE_2D,t);gl.texStorage2D(gl.TEXTURE_2D,1,gl.RGBA8,s,s);gl.bindFramebuffer(gl.FRAMEBUFFER,R.tf);gl.framebufferTexture2D(gl.FRAMEBUFFER,gl.COLOR_ATTACHMENT0,gl.TEXTURE_2D,t,0)}
 gl.disable(gl.DEPTH_TEST);gl.disable(gl.BLEND);bakePlanet(R.tp,p,0,1);gl.bindFramebuffer(gl.FRAMEBUFFER,R.tf);gl.viewport(0,0,s,s);gl.clearColor(0,0,0,0);gl.clear(gl.COLOR_BUFFER_BIT);gl.enable(gl.CULL_FACE);gl.cullFace(gl.FRONT);use(R.pla);const k=1/1.1,E=[0,0,30];U({uVP:[k,0,0,0,0,k,0,0,0,0,-.1,0,0,0,0,1],uR:[0,0,0,1],uA:tex(0,R.tp.t[0]),uB:tex(1,R.tp.t[1]),uG:tex(2,lg),uO:[1,0,0,0,1,0,0,0,1],uE:E,uS:SUN,uE1:hex(p.e[0]),uE2:hex(p.e[1]),uAt:hex(p.at),uCR:[1,0,0],uCU:[0,1,0],uCF:[0,0,1],uCol:hex(p.c),uT:0,uRev:1,uHov:0,uTone:1,uTy:p.t});els(R.sph);gl.disable(gl.CULL_FACE);
 const px=new Uint8Array(s*s*4);gl.readPixels(0,0,s,s,gl.RGBA,gl.UNSIGNED_BYTE,px);const c=$.grid.children[i-1].querySelector('canvas'),g=c.getContext('2d'),I=g.createImageData(s,s);for(let y=0;y<s;y++)I.data.set(px.subarray((s-1-y)*s*4,(s-y)*s*4),y*s*4);g.putImageData(I,0,0)}

/* ============================================================
   6. SON — synthétisé, aucun fichier
   ============================================================ */
const SND=(()=>{let c,m,nb,on=store.get('snd')!=='0';const init=()=>{if(c)return;const A=window.AudioContext||window.webkitAudioContext;if(!A)return;c=new A;m=c.createGain();m.gain.value=on?.5:0;m.connect(c.destination);nb=c.createBuffer(1,c.sampleRate*2,c.sampleRate);const d=nb.getChannelData(0);for(let i=0;i<d.length;i++)d[i]=rnd()*2-1;const g=c.createGain();g.gain.value=.05;const f=c.createBiquadFilter();f.type='lowpass';f.frequency.value=260;f.connect(g).connect(m);for(const h of[55,82.5,110.6]){const o=c.createOscillator();o.type='sawtooth';o.frequency.value=h;o.connect(f);o.start()}};
 const nz=(d,f0,f1,g,q=1,type='bandpass')=>{if(!c||!on)return;const s=c.createBufferSource(),b=c.createBiquadFilter(),a=c.createGain(),t=c.currentTime;s.buffer=nb;s.loop=true;b.type=type;b.Q.value=q;b.frequency.setValueAtTime(f0,t);b.frequency.exponentialRampToValueAtTime(f1,t+d*.6);a.gain.setValueAtTime(.0001,t);a.gain.exponentialRampToValueAtTime(g,t+d*.25);a.gain.exponentialRampToValueAtTime(.0001,t+d);s.connect(b).connect(a).connect(m);s.start();s.stop(t+d)};
 const tn=(f0,f1,d,g,ty='sine',w=0)=>{if(!c||!on)return;const o=c.createOscillator(),a=c.createGain(),t=c.currentTime+w;o.type=ty;o.frequency.setValueAtTime(f0,t);o.frequency.exponentialRampToValueAtTime(f1,t+d);a.gain.setValueAtTime(g,t);a.gain.exponentialRampToValueAtTime(.0001,t+d);o.connect(a).connect(m);o.start(t);o.stop(t+d)};
 return{init,get on(){return on},set(v){on=v;store.set('snd',v?'1':'0');init();if(m)m.gain.value=v?.5:0;if(c)v?c.resume():0},pause(v){if(c)v?c.suspend():on&&c.resume()},warp(d){nz(d,140,3200,.5,.7);tn(48,190,d*.5,.3,'sawtooth')},stop(){tn(90,34,.9,.6);tn(660,660,.7,.07);tn(990,990,.9,.06,'sine',.1)},shot(){tn(1500,160,.18,.13,'sawtooth')},boom(){nz(.5,900,70,.8,.5,'lowpass');tn(120,32,.4,.5)},tap(){tn(880,1200,.07,.07)}}})();

/* ============================================================
   7. INTERFACE
   ============================================================ */
const link=(p)=>({href:p.url});
function fitH(h,mx){h.style.fontSize='';const w=h.scrollWidth;if(w>mx)h.style.fontSize=parseFloat(getComputedStyle(h).fontSize)*mx/w*.98+'px'}
function fit(){fitH($.hero.querySelector('h1'),wide()>.5?innerWidth*.5:innerWidth-36);const h=$.card.querySelector('h2');if(h)fitH(h,wide()>.5?innerWidth*.46:innerWidth-36)}
function card(){const i=S.to,p=at(i),c=$.card;root.style.setProperty('--c',p.c);root.style.setProperty('--on',p.on);c.textContent='';$.hero.classList.toggle('off',i>0);$.where.textContent=p.un;$.bar.style.width=i/N*100+'%';[...$.nav.children].forEach((b,k)=>b.setAttribute('aria-current',k==i?'step':'false'));
 if(!i)c.append(el('div',{class:'row'},el('button',{class:'cta',type:'button',onclick:()=>go(1)},'Entrer dans le trou de ver'),el('button',{class:'cta alt',type:'button',onclick:()=>map(true)},'Carte')));
 else c.append(el('h2',{},p.n),el('p',{},p.sub||'Touche la planète pour commander'),el('div',{class:'row'},el('a',{class:'cta',...link(p),onclick:e=>land(i,e)},p.cta||'Rejoindre '+p.n),el('button',{class:'cta alt',type:'button',onclick:fire},'Tirer')));fit()}
function go(i){i=clamp(i,0,N);if(S.land)return;if(S.mv){S.next=i;return}if(i==S.at)return;map(false);if(!ready){location.href=at(i).url;return}
 S.from=S.at;S.to=i;S.mv=true;S.t0=S.T;S.dur=calm?.8:S.from==0?4.6:3.1;S.ty=S.tp=0;S.zt=1;S.sw=false;prep(i);if(S.from==0&&R.slots[1].done)S.bv=1;SND.warp(S.dur);$.card.classList.add('go');$.hero.classList.toggle('off',i>0);if(navigator.vibrate)navigator.vibrate(14);cv.classList.remove('hit');S.hv=0}
function arrive(){S.mv=false;S.at=S.to;S.fl=.0;S.shake=.5;SND.stop();$.card.classList.remove('go');prep(S.at==0?1:S.at%N+1);if(S.next!=null){const n=S.next;S.next=null;setTimeout(()=>go(n),60)}}
/* se poser = rejoindre le lien */
let navT;function land(i,e){if(e){if(e.metaKey||e.ctrlKey||e.shiftKey||e.button)return;e.preventDefault()}if(S.land||S.mv)return;const u=PL[i-1].url;SND.warp(1);if(calm||!ready){location.href=u;return}S.land=S.T||1e-3;root.classList.add('land');clearTimeout(navT);navT=setTimeout(()=>{location.href=u;navT=setTimeout(unland,2600)},900)}
function unland(){clearTimeout(navT);S.land=0;root.classList.remove('land')}
addEventListener('pageshow',e=>{if(e.persisted)unland()});
function fire(){if(!ready||S.mv||S.T-S.shot<.16)return;let b,bd=9;for(const r of rocks){if(!r.ok||bolts.some(q=>q.r==r))continue;const p=proj(r.p),z=dot(sub(r.p,R.C.p),R.C.Z);if(z>-4||abs(p[0])>.98||p[1]>.9||p[1]<-.75)continue;const d=dot(r.p,R.C.Z)<0?hypot(p[0],p[1])+3:hypot(p[0],p[1]);if(d<bd){bd=d;b=r}}S.shot=S.T;SND.shot();if(!b)return;bolts.push({t:S.T,r:b,a:[xf(R.hero,[1.5,-.1,-.6]),xf(R.hero,[-1.5,-.1,-.6])]});S.combo=S.T-S.ct<2.4?S.combo+1:1;S.ct=S.T;if(S.combo>1){$.combo.textContent='×'+S.combo;$.combo.append(el('small',{},'astéroïdes'));$.combo.classList.remove('run');void $.combo.offsetWidth;$.combo.classList.add('run')}}
let back;function map(v){if($.map.classList.contains('in')==v)return;$.map.classList.toggle('in',v);$.map.inert=!v;root.querySelector('.ui').inert=v;if(v){back=document.activeElement;$.mclose.focus({preventScroll:true});SND.tap()}else if(back)back.focus({preventScroll:true})}
const proj=p=>{const m=R.VP,w=m[3]*p[0]+m[7]*p[1]+m[11]*p[2]+m[15];return[(m[0]*p[0]+m[4]*p[1]+m[8]*p[2]+m[12])/w,(m[1]*p[0]+m[5]*p[1]+m[9]*p[2]+m[13])/w]};
const onBody=(x,y)=>{if(S.mv||S.land||!R.VP)return false;const c=proj([0,0,0]),d=hypot(...R.C.p),r=(S.at?RAD:RAD*.8)/Math.sqrt(d*d-RAD*RAD)/R.C.L.t;return hypot((x/innerWidth*2-1-c[0])*AS,1-y/Hh*2-c[1])<r};
const onShip=(x,y)=>{if(!R.hp)return false;const p=proj(R.hp);return hypot((x/innerWidth*2-1-p[0])*AS,1-y/Hh*2-p[1])<.14};
function ui(){for(const[k,i]of[['menu','map'],['close','close'],['mclose','close']])$[k].innerHTML=ico(i);const so=()=>{$.snd.innerHTML=ico(SND.on?'snd':'mute');$.snd.setAttribute('aria-pressed',SND.on)};so();$.snd.onclick=()=>{SND.set(!SND.on);so()};$.menu.onclick=()=>map(true);$.mclose.onclick=()=>map(false);$.map.inert=true;
 [HOME,...PL].forEach((p,i)=>$.nav.append(el('button',{type:'button','aria-label':i?p.n:'Trou de ver',style:'--p:'+p.c,onclick:()=>go(i)},el('span'))));
 PL.forEach((p,i)=>{const c=el('canvas',{width:224,height:224,'aria-hidden':'true'});$.grid.append(el('a',{...link(p),onclick:e=>{if(!ready||e.metaKey||e.ctrlKey||e.shiftKey)return;e.preventDefault();if(S.at==i+1)map(false);else go(i+1)}},c,el('b',{},p.n)))});
 UTIL.forEach(([n,u,i])=>$.util.append(el('a',{href:u,html:ico(i)+'<span>'+n+'</span>'})));card()}
function inputs(){const P={};let x0,y0,t0,a0,b0,mv,pd=0,z0;const ds=()=>{const k=Object.values(P);return hypot(k[0][0]-k[1][0],k[0][1]-k[1][1])};
 cv.addEventListener('pointerdown',e=>{SND.init();SND.pause(false);try{cv.setPointerCapture(e.pointerId)}catch(_){}P[e.pointerId]=[e.clientX,e.clientY];if(Object.keys(P).length==2){pd=ds();z0=S.zt;mv=2;return}x0=e.clientX;y0=e.clientY;t0=performance.now();a0=S.ty;b0=S.tp;mv=0;S.drag=true});
 cv.addEventListener('pointermove',e=>{if(!P[e.pointerId]){S.hv=S.at&&onBody(e.clientX,e.clientY)?1:0;cv.classList.toggle('hit',onBody(e.clientX,e.clientY)||onShip(e.clientX,e.clientY));return}P[e.pointerId]=[e.clientX,e.clientY];if(pd&&Object.keys(P).length==2){S.zt=clamp(z0*ds()/pd,.6,1.9);return}const dx=e.clientX-x0,dy=e.clientY-y0;if(!mv&&hypot(dx,dy)>8)mv=abs(dx)>abs(dy)*.8||e.pointerType=='mouse'?1:3;if(S.mv)return;if(mv==1){S.ty=a0-dx/innerWidth*(2+wide()*1.5);S.tp=clamp(b0+dy/Hh*1.4,-.9,.9)}else if(mv==3)S.tp=clamp(dy/Hh*.7,-.3,.3)});
 const up=e=>{if(!P[e.pointerId])return;delete P[e.pointerId];if(pd){if(!Object.keys(P).length)pd=0;S.drag=false;return}S.drag=false;const dy=e.clientY-y0;if(e.type=='pointercancel'){return}if(!mv&&performance.now()-t0<500){if(onShip(e.clientX,e.clientY))fire();else if(onBody(e.clientX,e.clientY))S.at?land(S.at):go(1);else fire()}else if(mv==3){S.tp=0;if(abs(dy)>50)go(S.at+(dy<0?1:-1))}};cv.addEventListener('pointerup',up);cv.addEventListener('pointercancel',up);
 let wa=0,wt=0;root.addEventListener('wheel',e=>{if($.map.classList.contains('in'))return;e.preventDefault();if(e.ctrlKey){S.zt=clamp(S.zt-e.deltaY*.01,.6,1.9);return}const n=performance.now();if(n-wt>250)wa=0;wt=n;wa+=e.deltaY;if(abs(wa)>60&&!S.mv){go(S.at+(wa>0?1:-1));wa=0}},{passive:false});
 addEventListener('keydown',e=>{if(!shown)return;const k=e.key;if($.map.classList.contains('in')){if(k=='Escape')map(false);return}if(e.target.closest&&e.target.closest('input,textarea,select'))return;if(k=='ArrowRight'||k=='ArrowDown'||k=='PageDown')go(S.at+1);else if(k=='ArrowLeft'||k=='ArrowUp'||k=='PageUp')go(S.at-1);else if(k=='Home')go(0);else if(k==' '&&(e.target==document.body||e.target==cv)){e.preventDefault();fire()}})}

/* ============================================================
   8. BOUCLE + AFFICHAGE SELON LA PAGE
   ============================================================ */
let shown=false,closed=false,raf=0,lt=0,slow=0;
function size(){Hh=innerHeight;root.style.setProperty('--vh',Hh+'px');AS=innerWidth/Hh;const d=min(devicePixelRatio||1,1.75)*S.q,w=max(2,Math.round(innerWidth*d)),h=max(2,Math.round(Hh*d));if(cv.width!=w||cv.height!=h){cv.width=w;cv.height=h}targets(w,h)}
function step(dt){S.T+=dt;work(1);S.open=lerp(S.open||.02,1,1-exp(-dt*1.6));if(S.mv){const u=(S.T-S.t0)/S.dur;if(u>=.5&&!S.sw){S.sw=true;swap();S.rev=0;card()}if(u>=1)arrive()}
 const nx=R.slots[1];S.bv=lerp(S.bv,nx.done?1:0,1-exp(-dt*4));const C=R.C;S.tr+=dt*(.12+(C?max(C.sp,C.warp)*7:0));if(S.at&&!S.mv)S.rev=min(1,S.rev+dt*.8);
 const k=1-exp(-dt*7);S.yaw=lerp(S.yaw,S.ty,k);S.pit=lerp(S.pit,S.tp,k);S.z=lerp(S.z,S.zt,k);S.hov=lerp(S.hov,S.hv,k);S.shake*=exp(-dt*6);for(const p of sparks){p.l-=dt;p.p=add(p.p,mul(p.v,dt));p.v=mul(p.v,exp(-dt*1.6))}for(let i=sparks.length;i--;)if(sparks[i].l<=0)sparks.splice(i,1);
 draw();if($.map.classList.contains('in'))thumb()}
function loop(t){raf=0;if(!shown||document.hidden)return;raf=requestAnimationFrame(loop);const raw=t-lt,dt=min(raw/1000||.016,.05);lt=t;if($.map.classList.contains('in')&&thumbs>=N&&(S.sk=!S.sk))return;if(!job&&!S.land){slow=raw>27&&raw<250?slow+1:max(0,slow-.6);if(slow>40&&S.q>.5){S.q=max(.5,S.q-.14);slow=0}}size();step(dt)}
const wake=()=>{if(!raf&&shown&&ready&&!document.hidden){lt=performance.now();raf=requestAnimationFrame(loop)}};
/* y a-t-il un site derrière ? sinon le bouton fermer ne sert à rien */
const alone=()=>![...document.body.children].some(e=>e!=root&&e!=opener&&!/^(SCRIPT|STYLE|NOSCRIPT|LINK|TEMPLATE)$/.test(e.tagName));
function update(){const lk=isLinkPage();shown=!lk&&!closed;root.hidden=!shown;opener.hidden=lk||!closed;$.close.hidden=alone();SND.pause(!shown||document.hidden);wake()}
document.addEventListener('visibilitychange',()=>{SND.pause(document.hidden||!shown);wake()});$.close.onclick=()=>{closed=true;update()};opener.onclick=()=>{closed=false;update()};
['pushState','replaceState'].forEach(m=>{const o=history[m];history[m]=function(){const r=o.apply(this,arguments);update();return r}});addEventListener('popstate',update);let last=location.href;setInterval(()=>{if(location.href!=last){last=location.href;update()}},400);addEventListener('load',update);addEventListener('resize',()=>{Hh=innerHeight;AS=innerWidth/Hh;fit()});
function flat(){ready=false;root.classList.add('flat');$.map.inert=false;$.map.classList.add('in')}
cv.addEventListener('webglcontextlost',e=>{e.preventDefault();flat()});
AS=innerWidth/innerHeight;Hh=innerHeight;ui();update();
const boot=()=>{try{initGL();size();job=baker(R.slots[0],0);R.slots[0].id=0;work(99);prep(1);inputs();ready=true;root.classList.add('live');fit();wake()}catch(e){console.warn('Boost3000 3D :',e);flat()}};
const fonts=document.fonts&&document.fonts.load?Promise.race([Promise.all([document.fonts.load('40px Michroma'),document.fonts.load('600 16px "Exo 2"')]),new Promise(r=>setTimeout(r,1800))]).catch(()=>{}):Promise.resolve();fonts.then(boot);
})();
</script>
</body>
</html>
