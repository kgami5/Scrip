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
#b3u canvas{position:absolute;inset:0;width:100%;height:100%;touch-action:none;cursor:grab}#b3u canvas.hit{cursor:pointer}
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
#b3u .tip{position:absolute;left:0;top:0;padding:4px 10px;background:rgba(0,0,0,.75);border-radius:3px;font-weight:600;white-space:nowrap;opacity:0}#b3u .tip.run{animation:b3tip 1.5s forwards}@keyframes b3tip{0%{opacity:0}12%,75%{opacity:1}100%{opacity:0}}
#b3u .plus{display:none;position:absolute;right:8px;top:calc(var(--bt) + 6px + env(safe-area-inset-top));background:#121110;border-radius:4px;padding:2px 16px;z-index:4}#b3u .plus.in{display:block}#b3u .plus a{display:flex;gap:12px;align-items:center;min-height:50px;font-weight:600}#b3u .plus a+a{border-top:1px solid #35302a}
#b3uOpen{position:fixed;right:18px;bottom:calc(22px + env(safe-area-inset-bottom,0px));width:60px;height:60px;border:0;border-radius:50%;z-index:2147483000;cursor:pointer;background:#111;color:#fff;display:grid;place-items:center;box-shadow:0 0 0 2px #f2c27a,0 8px 22px rgba(0,0,0,.5)}#b3uOpen svg{width:26px;height:26px;fill:#f2c27a}
/* secours sans WebGL : les choix restent utilisables */
#b3u.flat{overflow:auto}#b3u.flat>canvas,#b3u.flat .tb:not([data-r=close]),#b3u.flat .fade{display:none}#b3u.flat .ui{opacity:1;pointer-events:auto}#b3u.flat .foot{top:110px;bottom:auto}
@media(min-width:800px) and (min-aspect-ratio:1/1){#b3u{--bt:64px}#b3u .foot{padding:16px 4vw 18px}#b3u .ch{grid-template-columns:repeat(4,minmax(0,1fr));gap:8px;max-width:1150px;margin:auto}#b3u .act{max-width:560px;margin:auto}#b3u .top{padding-left:4vw;padding-right:3vw}#b3u .sub{font-size:23px}}
@media(max-height:520px){#b3u{--bt:46px}#b3u .foot{padding:8px 12px}#b3u .ch{grid-template-columns:repeat(4,minmax(0,1fr));gap:5px}#b3u .ch a{min-height:44px}#b3u .ch small{display:none}#b3u .act a,#b3u .act button{min-height:44px}}
@media(prefers-reduced-motion:reduce){#b3u *,#b3u{animation-duration:.01s!important;transition-duration:.01s!important}}
</style>
</head>
<body>
<div id="b3u" role="region" aria-label="Boost3000, le film interactif">
 <canvas aria-hidden="true"></canvas>
 <div class="ui">
  <div class="top"><b>BOOST3000</b><button class="tb" data-r="sun" aria-label="Changer l'ambiance"></button><button class="tb" data-r="snd" aria-label="Son"></button><button class="tb" data-r="menu" aria-label="Compte" aria-expanded="false"></button><button class="tb" data-r="close" aria-label="Fermer le film"></button></div>
  <div class="plus" data-r="plus"></div>
  <div class="tip" data-r="tip" aria-hidden="true"></div>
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
   ch : texte du choix, w : sous-titre pendant le trajet, a : sous-titre de la scène
   ============================================================ */
const O='https://boost3000.fr/order/';
const PL=[
 {n:'TikTok',url:O+'tiktok',c:'#f4f1ea',on:'#111',p:'#000',ch:'Scroller au lit',w:'Encore cinq minutes au lit.',a:'Une vidéo. Puis une autre.'},
 {n:'Instagram',url:O+'instagram',c:'#d62f86',on:'#fff',ch:'Prendre un selfie',w:'La lumière est parfaite, là.',a:'Celle-là, elle est bonne.'},
 {n:'Twitch',url:O+'own-twitch-followers',c:'#7d3df0',on:'#fff',ch:'Lancer un live',w:'Le chat attend déjà.',a:'On est en direct.'},
 {n:'X',url:O+'x',c:'#f4f1ea',on:'#111',p:'#000',ch:'Lire les actus',w:"D'abord, un café.",a:'Café chaud, actus fraîches.'},
 {n:'Telegram',url:O+'telegram',c:'#1b86c4',on:'#fff',ch:'Envoyer un message',w:'Un mot, et il part.',a:'Message envoyé.'},
 {n:'YouTube',url:O+'youtube',c:'#d30f20',on:'#fff',ch:'Regarder la télé',w:'Ils ont commencé sans lui.',a:'Tout le monde sur le canapé.'},
 {n:'Gratuit',url:O+'free-services',c:'#ffb92e',on:'#2a1600',ch:'Ouvrir le cadeau',w:'Il y a une boîte dans le couloir.',a:"C'est cadeau.",cta:'Voir les offres'},
 {n:'Zeus Treasures',url:'https://t.me/GiftsLuxuryBot',c:'#3a63e8',on:'#fff',ch:'Jouer à la borne',w:'La borne du grenier est allumée.',a:'Une dernière partie.',cta:'Jouer sur Telegram'}
];
const INTRO='Une maison, huit histoires. Choisis la suite.';
const UTIL=[['Wallet','https://boost3000.fr/pay','wallet'],['Mes commandes','https://boost3000.fr/orders/all','bag'],['Utiliser un code','https://boost3000.fr/pay','ticket'],['Réglages du compte','https://boost3000.fr/menu','sliders']];
/* Pages du site où le film ne doit jamais s'afficher */
const isLinkPage=()=>{const p=location.pathname;return/^\/order\/.+/.test(p)||/^\/(orders|pay|menu|reg|login)/.test(p)||p.includes('/pages/2-privacy')||p.includes('/pages/1-terms-of-service')};
const LOGO={"TikTok": "M12.525.02c1.31-.02 2.61-.01 3.91-.02.08 1.53.63 3.09 1.75 4.17 1.12 1.11 2.7 1.62 4.24 1.79v4.03c-1.44-.05-2.89-.35-4.2-.97-.57-.26-1.1-.59-1.62-.93-.01 2.92.01 5.84-.02 8.75-.08 1.4-.54 2.79-1.35 3.94-1.31 1.92-3.58 3.17-5.91 3.21-1.43.08-2.86-.31-4.08-1.03-2.02-1.19-3.44-3.37-3.65-5.71-.02-.5-.03-1-.01-1.49.18-1.9 1.12-3.72 2.58-4.96 1.66-1.44 3.98-2.13 6.15-1.72.02 1.48-.04 2.96-.04 4.44-.99-.32-2.15-.23-3.02.37-.63.41-1.11 1.04-1.36 1.75-.21.51-.15 1.07-.14 1.61.24 1.64 1.82 3.02 3.5 2.87 1.12-.01 2.19-.66 2.77-1.61.19-.33.4-.67.41-1.06.1-1.79.06-3.57.07-5.36.01-4.03-.01-8.05.02-12.07z", "Twitch": "M11.571 4.714h1.715v5.143H11.57zm4.715 0H18v5.143h-1.714zM6 0L1.714 4.286v15.428h5.143V24l4.286-4.286h3.428L22.286 12V0zm14.571 11.143l-3.428 3.428h-3.429l-3 3v-3H6.857V1.714h13.714z", "X": "M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z", "Telegram": "M11.944 0A12 12 0 000 12a12 12 0 0012 12 12 12 0 0012-12A12 12 0 0012 0a12 12 0 00-.056 0zm4.962 7.224c.1-.002.321.023.465.14a.506.506 0 01.171.325c.016.093.036.306.02.472-.18 1.898-.962 6.502-1.36 8.627-.168.9-.499 1.201-.82 1.23-.696.065-1.225-.46-1.9-.902-1.056-.693-1.653-1.124-2.678-1.8-1.185-.78-.417-1.21.258-1.91.177-.184 3.247-2.977 3.307-3.23.007-.032.014-.15-.056-.212s-.174-.041-.249-.024c-.106.024-1.793 1.14-5.061 3.345-.48.33-.913.49-1.302.48-.428-.008-1.252-.241-1.865-.44-.752-.245-1.349-.374-1.297-.789.027-.216.325-.437.893-.663 3.498-1.524 5.83-2.529 6.998-3.014 3.332-1.386 4.025-1.627 4.476-1.635z", "YouTube": "M23.5 6.2a3 3 0 00-2.1-2.1C19.5 3.6 12 3.6 12 3.6s-7.5 0-9.4.5A3 3 0 00.5 6.2C0 8.1 0 12 0 12s0 3.9.5 5.8a3 3 0 002.1 2.1c1.9.5 9.4.5 9.4.5s7.5 0 9.4-.5a3 3 0 002.1-2.1c.5-1.9.5-5.8.5-5.8s0-3.9-.5-5.8zM9.6 15.6V8.4l6.2 3.6z"},GIFT="M20 12v9H4v-9M2 7h20v5H2zM12 22V7M12 7H7.5a2.5 2.5 0 110-5C11 2 12 7 12 7zM12 7h4.5a2.5 2.5 0 100-5C13 2 12 7 12 7z";

/* ---------- outils ---------- */
const root=document.getElementById('b3u'),cv=root.querySelector('canvas'),opener=document.getElementById('b3uOpen'),$={};root.querySelectorAll('[data-r]').forEach(e=>$[e.dataset.r]=e);
const N=PL.length,PI=Math.PI,{sin,cos,abs,min,max,hypot,exp,floor,random:rnd}=Math;
const clamp=(x,a=0,b=1)=>x<a?a:x>b?b:x,lerp=(a,b,t)=>a+(b-a)*t,sm=(a,b,x)=>{x=clamp((x-a)/(b-a));return x*x*(3-2*x)};
const add=(a,b)=>[a[0]+b[0],a[1]+b[1],a[2]+b[2]],sub=(a,b)=>[a[0]-b[0],a[1]-b[1],a[2]-b[2]],mul=(a,s)=>[a[0]*s,a[1]*s,a[2]*s],dot=(a,b)=>a[0]*b[0]+a[1]*b[1]+a[2]*b[2],cross=(a,b)=>[a[1]*b[2]-a[2]*b[1],a[2]*b[0]-a[0]*b[2],a[0]*b[1]-a[1]*b[0]],norm=a=>mul(a,1/(hypot(...a)||1)),mix=(a,b,t)=>a.map((v,i)=>lerp(v,b[i],t));
const mm=(a,b)=>{const o=new Float32Array(16);for(let c=0;c<4;c++)for(let r=0;r<4;r++)o[c*4+r]=a[r]*b[c*4]+a[4+r]*b[c*4+1]+a[8+r]*b[c*4+2]+a[12+r]*b[c*4+3];return o},chain=(...m)=>m.reduce(mm);
const mT=(x,y,z)=>new Float32Array([1,0,0,0,0,1,0,0,0,0,1,0,x,y,z,1]),mX=a=>{const c=cos(a),s=sin(a);return new Float32Array([1,0,0,0,0,c,s,0,0,-s,c,0,0,0,0,1])},mY=a=>{const c=cos(a),s=sin(a);return new Float32Array([c,0,-s,0,0,1,0,0,s,0,c,0,0,0,0,1])},mZ=a=>{const c=cos(a),s=sin(a);return new Float32Array([c,s,0,0,-s,c,0,0,0,0,1,0,0,0,0,1])},mS=(x,y=x,z=x)=>new Float32Array([x,0,0,0,0,y,0,0,0,0,z,0,0,0,0,1]);
const ID=mT(0,0,0),xf=(m,p)=>[m[0]*p[0]+m[4]*p[1]+m[8]*p[2]+m[12],m[1]*p[0]+m[5]*p[1]+m[9]*p[2]+m[13],m[2]*p[0]+m[6]*p[1]+m[10]*p[2]+m[14]],xd=(m,p)=>[m[0]*p[0]+m[4]*p[1]+m[8]*p[2],m[1]*p[0]+m[5]*p[1]+m[9]*p[2],m[2]*p[0]+m[6]*p[1]+m[10]*p[2]];
const calm=matchMedia('(prefers-reduced-motion:reduce)').matches;
const store={get:k=>{try{return localStorage.getItem('b3h_'+k)}catch(e){}},set:(k,v)=>{try{localStorage.setItem('b3h_'+k,v)}catch(e){}}};
const el=(t,a={},...k)=>{const e=document.createElement(t);for(const n in a)n.startsWith('on')?e.addEventListener(n.slice(2),a[n]):n=='html'?e.innerHTML=a[n]:e.setAttribute(n,a[n]);e.append(...k);return e};
const IC={close:'M6 6l12 12M18 6L6 18',user:'M12 12a4 4 0 100-8 4 4 0 000 8zM4 21c0-4 3.5-7 8-7s8 3 8 7',snd:'M4 9v6h4l5 4V5L8 9zM16 9a4 4 0 010 6M18.5 6.5a8 8 0 010 11',mute:'M4 9v6h4l5 4V5L8 9zM17 9.5l5 5M22 9.5l-5 5',home:'M3 11l9-8 9 8M5 10v10h5v-6h4v6h5V10',
 s0:'M12 8a4 4 0 100 8 4 4 0 000-8zM12 2v2M12 20v2M2 12h2M20 12h2M5 5l1.4 1.4M17.6 17.6L19 19M5 19l1.4-1.4M17.6 6.4L19 5',s1:'M7 16a5 5 0 0110 0M2 20h20M12 5v3M4 9l2 2M20 9l-2 2M2 16h2M20 16h2',s2:'M20 14.5A8.5 8.5 0 119.5 4 7 7 0 0020 14.5z',
 wallet:'M3 7a2 2 0 012-2h13v4M3 7v11a2 2 0 002 2h15a1 1 0 001-1v-9a1 1 0 00-1-1H5a2 2 0 01-2-2zM17 14.5h.01',bag:'M6 2L3 6v14a2 2 0 002 2h14a2 2 0 002-2V6l-3-4zM3 6h18M16 10a4 4 0 01-8 0',sliders:'M4 7h9M17 7h3M4 17h3M11 17h9M15 5v4M9 15v4',ticket:'M3 7.5A2.5 2.5 0 015.5 5h13A2.5 2.5 0 0121 7.5V10a2 2 0 000 4v2.5a2.5 2.5 0 01-2.5 2.5h-13A2.5 2.5 0 013 16.5V14a2 2 0 000-4zM14 5v2.5M14 10.8v2.4M14 16.5V19'};
const ico=n=>`<svg class="i" viewBox="0 0 24 24" aria-hidden="true"><path d="${IC[n]}"/></svg>`;
const BOLT='M14 1L4 14h6.5L9 23 20 9.5h-7z';
const logo=n=>n=='Instagram'?'<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1"><rect x="3" y="3" width="18" height="18" rx="5.2"/><circle cx="12" cy="12" r="4.1"/><circle cx="17.5" cy="6.5" r="1.15" fill="currentColor" stroke="none"/></svg>':n=='Gratuit'?`<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="${GIFT}"/></svg>`:`<svg viewBox="0 0 24 24" fill="currentColor"><path fill-rule="${n=='YouTube'?'evenodd':'nonzero'}" d="${LOGO[n]||BOLT}"/></svg>`;

/* ============================================================
   2. ATELIER — formes de base (arêtes adoucies, un seul maillage)
   matières : 0 peinture 1 bois 2 parquet 3 carrelage 4 tissu 5 métal 6 brillant 7 lumière
   8 pelouse 9 feuillage 10 tuiles 11 bardage 12 peau 13 cheveux 14 dalle 15 rideau 16 papier peint
   17 tapis 18 piscine 19 marbre 22 image 23 écran 24 brin d'herbe
   ============================================================ */
const H2=h=>[1,3,5].map(i=>parseInt((h.length<7?'#'+h[1]+h[1]+h[2]+h[2]+h[3]+h[3]:h).substr(i,2),16));const HC={};
class B{constructor(){this.p=[];this.n=[];this.c=[];this.b=[];this.i=[];this.k=0;this.T=null;this.C=[200,200,200];this.m=0;this.w=[0,0,0]}
 s(c,m=0){this.C=HC[c]||(HC[c]=H2(c));this.m=m;return this}
 bone(a,b=a,w=0){this.w=[a,b,w*255|0];return this}
 v(p,n,c=this.C,m=this.m){if(this.T){p=xf(this.T,p);n=norm(xd(this.T,n))}this.p.push(p[0],p[1],p[2]);this.n.push(n[0]*127|0,n[1]*127|0,n[2]*127|0,0);this.c.push(c[0],c[1],c[2],m);this.b.push(this.w[0],this.w[1],this.w[2],0);return this.k++}
 at(M,f){const o=this.T;this.T=o?mm(o,M):M;f(this);this.T=o;return this}
 go(x,y,z,yaw,f){return this.at(mm(mT(x,y,z),mY(yaw||0)),f)}
 q(a,b,c,d){this.i.push(a,b,c,a,c,d)}
 /* boîte posée sur y, centrée en x et z, arêtes arrondies */
 box(x,y,z,w,h,d,r=.012){const X=w/2,Y=h/2,Z=d/2;r=min(r,X*.9,Y*.9,Z*.9);y+=Y;const id={},S=[-1,1];for(const a of S)for(const b of S)for(const c of S){const k=''+a+b+c;id[k+'x']=this.v([x+a*X,y+b*(Y-r),z+c*(Z-r)],[a,0,0]);id[k+'y']=this.v([x+a*(X-r),y+b*Y,z+c*(Z-r)],[0,b,0]);id[k+'z']=this.v([x+a*(X-r),y+b*(Y-r),z+c*Z],[0,0,c])}
  const g=(a,b,c,f)=>id[''+a+b+c+f];for(const s of S){this.q(g(s,-1,-1,'x'),g(s,1,-1,'x'),g(s,1,1,'x'),g(s,-1,1,'x'));this.q(g(-1,s,-1,'y'),g(1,s,-1,'y'),g(1,s,1,'y'),g(-1,s,1,'y'));this.q(g(-1,-1,s,'z'),g(1,-1,s,'z'),g(1,1,s,'z'),g(-1,1,s,'z'));for(const t of S){this.q(g(s,t,-1,'x'),g(s,t,1,'x'),g(s,t,1,'y'),g(s,t,-1,'y'));this.q(g(s,-1,t,'x'),g(s,1,t,'x'),g(s,1,t,'z'),g(s,-1,t,'z'));this.q(g(-1,s,t,'y'),g(1,s,t,'y'),g(1,s,t,'z'),g(-1,s,t,'z'));for(const u of S)this.i.push(g(s,t,u,'x'),g(s,t,u,'y'),g(s,t,u,'z'))}}return this}
 /* 8 points : dessous puis dessus */
 pr(c){const o=mul(c.reduce(add),1/8);for(const f of[[0,1,2,3],[4,5,6,7],[0,1,5,4],[1,2,6,5],[2,3,7,6],[3,0,4,7]]){const q=f.map(i=>c[i]);let n=norm(cross(sub(q[2],q[0]),sub(q[3],q[1])));if(dot(n,sub(mul(q.reduce(add),.25),o))<0)n=mul(n,-1);this.q(...q.map(p=>this.v(p,n)))}return this}
 /* solide tourné : profil [[r,y],...] */
 lathe(x,y,z,P,n=16){const b=this.k;P.forEach((q,j)=>{const a=P[max(0,j-1)],c=P[min(P.length-1,j+1)];let nr=c[1]-a[1],ny=a[0]-c[0];const l=hypot(nr,ny)||1;nr/=l;ny/=l;for(let i=0;i<=n;i++){const t=i/n*2*PI;this.v([x+cos(t)*q[0],y+q[1],z+sin(t)*q[0]],[cos(t)*nr,ny,sin(t)*nr])}});for(let j=0;j<P.length-1;j++)for(let i=0;i<n;i++){const a=b+j*(n+1)+i;this.q(a,a+1,a+n+2,a+n+1)}return this}
 cyl(x,y,z,r0,r1,h,n=14,e=.01){e=min(e,h*.4,max(r0,r1)*.4);const a=max(0,r0-e),b=max(0,r1-e);return this.lathe(x,y,z,[[0,0],[a,0],[a,0],[r0,e],[r0,e],[r1,h-e],[r1,h-e],[b,h],[b,h],[0,h]],n)}
 sph(x,y,z,a,b=a,c=a,n=16,f){const o=this.k,m=n*.7|0;for(let j=0;j<=m;j++)for(let i=0;i<=n;i++){const t=i/n*2*PI,u=(j/m-.5)*PI,d=[sin(t)*cos(u),sin(u),cos(t)*cos(u)],r=f?f(d):1;this.v([x+d[0]*a*r,y+d[1]*b*r,z+d[2]*c*r],norm([d[0]/a,d[1]/b,d[2]/c]))}for(let j=0;j<m;j++)for(let i=0;i<n;i++){const k=o+j*(n+1)+i;this.q(k,k+1,k+n+2,k+n+1)}return this}
 /* tube suivant des points */
 tube(P,r,n=8){const o=this.k,R=typeof r=='number'?()=>r:r;P.forEach((p,j)=>{const d=norm(sub(P[min(P.length-1,j+1)],P[max(0,j-1)])),u=norm(cross(abs(d[1])<.9?[0,1,0]:[1,0,0],d)),w=cross(d,u);for(let i=0;i<=n;i++){const a=i/n*2*PI,q=add(mul(u,cos(a)),mul(w,sin(a)));this.v(add(p,mul(q,R(j/(P.length-1)))),q)}});for(let j=0;j<P.length-1;j++)for(let i=0;i<n;i++){const a=o+j*(n+1)+i;this.q(a,a+1,a+n+2,a+n+1)}return this}
 grid(nu,nv,f){const o=this.k,g=(i,j)=>f(clamp(i,0,nu)/nu,clamp(j,0,nv)/nv);for(let j=0;j<=nv;j++)for(let i=0;i<=nu;i++)this.v(g(i,j),norm(cross(sub(g(i,j+1),g(i,j-1)),sub(g(i+1,j),g(i-1,j)))));for(let j=0;j<nv;j++)for(let i=0;i<nu;i++){const a=o+j*(nu+1)+i;this.q(a,a+1,a+nu+2,a+nu+1)}return this}
 /* image de la planche k, tournée vers +z */
 img(x,y,z,w,h,k,m=22){w/=2;h/=2;const n=[0,0,1];this.q(this.v([x-w,y-h,z],n,[0,255,k],m),this.v([x+w,y-h,z],n,[255,255,k],m),this.v([x+w,y+h,z],n,[255,0,k],m),this.v([x-w,y+h,z],n,[0,0,k],m));return this}
 /* feuillage : nuage de petites feuilles */
 leaf(x,y,z,a,b,c,n,sz,cs){const R=seed;for(let i=0;i<n;i++){const d=norm([R()-.5,R()-.45,R()-.5]),r=.62+.38*Math.sqrt(R()),p=[x+d[0]*a*r,y+d[1]*b*r,z+d[2]*c*r],u=norm(cross(d,[R()-.5,R()-.5,R()-.5])),w=norm(add(cross(d,u),mul(d,(R()-.5)*1.3))),s=sz*(.6+R()*.8),nn=norm(add(d,mul([R()-.5,R()-.3,R()-.5],.7))),k=.62+.38*(d[1]*.5+.5)*r+.08*R(),cc=H2(cs[R()*cs.length|0]).map(v=>v*k|0),g=(e,f)=>this.v(add(p,add(mul(u,e*s),mul(w,f*s))),nn,cc,9);this.q(g(-1,0),g(0,-.5),g(1,0),g(0,.5))}return this}
 /* anneaux empilés : sections [x,y,z,r1,r2,couleur,matière,[os]] */
 loft(S,n=16,ax='y'){const o=this.k,P=(s,a)=>ax=='y'?[s[0]+cos(a)*s[3],s[1],s[2]+sin(a)*s[4]]:[s[0]+cos(a)*s[3],s[1]+sin(a)*s[4],s[2]];S.forEach((s,j)=>{const p=S[max(0,j-1)],q=S[min(S.length-1,j+1)];if(s[5])this.s(s[5],s[6]);if(s[7])this.bone(...s[7]);for(let i=0;i<=n;i++){const a=i/n*2*PI,A=P(s,a);let nn=cross(sub(P(s,a+.05),P(s,a-.05)),sub(P(q,a),P(p,a)));nn=hypot(...nn)<1e-9?[0,ax=='y'?(j?1:-1):0,1]:norm(nn);if(dot(nn,sub(A,s))<0)nn=mul(nn,-1);this.v(A,nn)}});for(let j=0;j<S.length-1;j++)for(let i=0;i<n;i++){const a=o+j*(n+1)+i;this.q(a,a+1,a+n+2,a+n+1)}return this}}

/* ============================================================
   3. LA MAISON — architecture, meubles, jardin
   ============================================================ */
const Y0=.15,Y1=3,Y2=5.9,ZB=-5;
const WOOD='#a8703f',OAK='#c99a62',DARK='#5a3a26',WHITE='#cfc6b6',BRASS='#d8a84a',STEEL='#b9bfc6',BLACK='#1d1f26';
const LEAF=['#4f8f3a','#6aa844','#3f7a34','#86bb52'],LEAF2=['#2f6b3a','#44824a','#5c9a52'],BLOOM=['#ff6b8b','#ffd24a','#ffffff','#ff9f45','#b678ff'];
const seed=(s=>()=>{s=(s*16807)%2147483647;return(s-1)/2147483646})(77);const pick=a=>a[seed()*a.length|0];
const ring=(n,f)=>Array.from({length:n+1},(_,i)=>f(i/n*2*PI,i/n));
function books(b,x,y,z,w,d=.17){let q=x;while(q<x+w-.03){const t=.018+seed()*.028,h=.17+seed()*.09;b.s(pick(['#c2473d','#2f5d8a','#e0b04b','#3e7d5a','#e9dfc9','#7a4a8c','#20283d','#d97b3f']),0).box(q+t/2,y,z,t*.92,h,d*(.8+seed()*.2),.003);q+=t}}
function plant(b,x,y,z,s=1,pot='#d9764a'){b.s(pot,0).lathe(x,y,z,[[0,0],[.1*s,0],[.14*s,.2*s],[.155*s,.2*s],[.155*s,.24*s],[.13*s,.24*s],[.12*s,.2*s],[0,.2*s]],14);for(let i=0;i<13;i++){const a=i*2.4,l=(.35+seed()*.4)*s,t=.35+seed()*.75,P=k=>[x+cos(a)*sin(t*k)*l*k*1.3,y+.2*s+l*k*cos(t*k*.9)*1.15,z+sin(a)*sin(t*k)*l*k*1.3];b.s(pick(LEAF2),9).grid(2,5,(u,v)=>{const p=P(v),w=sin(v*PI*.92+.12)*.055*s*(u-.5)*2;return[p[0]-sin(a)*w,p[1]-abs(u-.5)*.02,p[2]+cos(a)*w]})}}
function frame(b,x,y,z,w,h,k,c=DARK){b.s(c,1).box(x,y-h/2-.03,z+.015,w+.07,h+.06,.03,.008);b.img(x,y,z+.032,w,h,k)}
function lampT(b,x,y,z,s=1,c='#ffe2b0'){b.s(BRASS,5).cyl(x,y,z,.07*s,.06*s,.02*s).cyl(x,y,z,.012*s,.012*s,.24*s,8);b.s(c,7).lathe(x,y+.2*s,z,[[.12*s,0],[.08*s,.17*s]],16)}
function pend(b,x,y,z,l,c='#5b3a2c',r=.17){b.s(BLACK,0).cyl(x,y-l,z,.006,.006,l,6);b.s(c,6).lathe(x,y-l-.16,z,[[r,0],[r*.9,.07],[r*.45,.14],[.03,.17],[0,.17]],18);b.s('#ffe9c0',7).sph(x,y-l-.13,z,.055,.055,.055,10)}
function curtain(b,x,y,z,w,h,c,sgn){b.s(c,15).grid(16,6,(u,v)=>[x+(u-.5)*w*(1-.22*sin(v*PI*.5))*sgn,y+h*(1-v),z+.035*sin(u*26+v*.8)*(.5+.5*v)])}
function win(b,x,y,w,h,cur){const z=ZB,F=.05;b.s(WHITE,6);for(const s of[-1,1])b.box(x+s*w/2,y,z,F,h,.2);b.box(x,y-.03,z+.05,w+.18,.045,.32);b.box(x,y+h-.02,z,w+.1,.05,.2);b.box(x,y,z,.03,h,.05,.006);b.box(x,y+h*.62,z,w,.03,.05,.006);if(cur){b.s(BRASS,5).tube([[x-w/2-.28,y+h+.14,z+.2],[x+w/2+.28,y+h+.14,z+.2]],.013);for(const s of[-1,1])curtain(b,x+s*(w/2+.06),y-.32,z+.2,.42,h+.44,cur,s)}}
/* mur du fond percé d'ouvertures [x0,x1,y0,y1] */
function wallZ(b,x0,x1,y0,y1,z,t,ho){let q=x0;for(const[a,c,d,e]of ho){if(a>q)b.box((q+a)/2,y0,z,a-q,y1-y0,t,.001);b.box((a+c)/2,y0,z,c-a,d-y0,t,.001);b.box((a+c)/2,e,z,c-a,y1-e,t,.001);q=c}if(x1>q)b.box((q+x1)/2,y0,z,x1-q,y1-y0,t,.001)}
function wallX(b,x,y0,y1,t,door){if(!door)return b.box(x,y0,-2.5,t,y1-y0,5,.001);b.box(x,y0,-3.625,t,y1-y0,2.75,.001);b.box(x,y0,-.575,t,y1-y0,1.15,.001);b.box(x,y0+2.12,-1.7,t,y1-y0-2.12,1.1,.001)}
function rug(b,x,y,z,w,d,c){b.s(c,17).box(x,y,z,w,.02,d,.008)}
function chair(b,c){b.s(c,1);for(const x of[-.18,.18])for(const z of[-.18,.18])b.cyl(x,0,z,.014,.02,.45,8);b.box(0,.45,0,.42,.035,.42);for(const x of[-.18,.18])b.box(x,.45,-.19,.03,.45,.03,.008);for(let i=0;i<3;i++)b.box(0,.61+i*.12,-.19,.36,.05,.018,.006)}
function pillow(b,x,y,z,w,h,d,c,r=0){b.s(c,4).at(chain(mT(x,y,z),mX(r)),b=>b.sph(0,0,0,w/2,h/2,d/2,16,e=>1+.5*min(1,abs(e[0]*e[w>h*1.6&&d>h?2:1])*2)))}
function shell(b){
 b.s('#cfc8bb',14).box(0,-.3,-2.5,13.7,.44,5.5,.02);
 /* dalles avec trémies d'escalier */
 b.s(WHITE,0);for(const[y,h,f]of[[Y1-.16,.15,[-1.75,1.05,-4.95,-3.95]],[Y2-.16,.15,[-1.35,1.25,-3.85,-2.85]]]){b.box((-6.75+f[0])/2,y,-2.5,f[0]+6.75,h,5,.004);b.box((f[1]+6.75)/2,y,-2.5,6.75-f[1],h,5,.004);b.box((f[0]+f[1])/2,y,f[3]/2,f[1]-f[0],h,-f[3],.004);b.box((f[0]+f[1])/2,y,(ZB+f[2])/2,f[1]-f[0],h,f[2]-ZB,.004)}
 b.s('#e9e2d2',3).box(-4.3,Y0-.01,-2.5,4.6,.02,5,.001);b.s('#b98552',2).box(0,Y0-.01,-2.5,4,.02,5,.001).box(4.3,Y0-.01,-2.5,4.6,.02,5,.001);
 b.s('#dfeaea',3).box(-4.3,Y1-.01,-2.5,4.6,.02,5,.001);b.s('#c8965e',2).box(4.3,Y1-.01,-2.5,4.6,.02,5,.001).box(0,Y1-.01,-1.95,4,.02,3.9,.001).box(1.53,Y1-.01,-4.4,.94,.02,1.1,.001);
 b.s('#8a5a3a',2).box(-3,Y2-.01,-2.5,3.3,.02,5,.001).box(3,Y2-.01,-2.5,3.5,.02,5,.001).box(0,Y2-.01,-1.42,2.8,.02,2.84,.001).box(0,Y2-.01,-4.42,2.8,.02,1.12,.001);
 const H=2.69,W=(c,m,x0,x1,y,ho)=>{b.s(c,m);wallZ(b,x0,x1,y,y+H,ZB+.02,.08,ho)};
 W('#7d8a7c',0,-6.6,-2,Y0,[[-4.9,-3.7,Y0+1.15,Y0+2.15]]);W('#b7a88e',16,-2,2,Y0,[[-1.6,-.7,Y0+1.1,Y0+2.35]]);W('#94795a',0,2,6.6,Y0,[[2.75,4.15,Y0+.95,Y0+2.15]]);
 W('#8fa9a8',3,-6.6,-2,Y1,[[-6.2,-5.5,Y1+1.3,Y1+2.2],[-4.85,-3.55,Y1+1.02,Y1+2.2]]);W('#b7a88e',16,-2,2,Y1,[[-.7,.5,Y1+.95,Y1+2.15]]);W('#66778c',16,2,6.6,Y1,[[3.05,4.35,Y1+.95,Y1+2.15]]);
 const side=(x,s,c,m,y,d)=>{b.s(c,m);wallX(b,x+s*.045,y,y+H,.07,d)};
 for(const[y,l,r,m]of[[Y0,'#7d8a7c','#94795a',0],[Y1,'#8fa9a8','#66778c',1]]){side(-6.6,1,l,m?3:0,y);side(-2,-1,l,m?3:0,y,1);side(-2,1,'#b7a88e',16,y,1);side(2,-1,'#b7a88e',16,y,1);side(2,1,r,m?16:0,y,1);side(6.6,-1,r,m?16:0,y)}
 b.s('#b9ad98',11);for(const s of[-1,1])b.box(s*6.68,0,-2.5,.14,5.9,5.16,.01);
 b.s(WHITE,0);for(const s of[-1,1]){b.box(s*6.68,0,.02,.24,5.9,.12);for(const y of[Y0,Y1]){for(const z of[-2.25,-1.15])b.box(s*2,y,z,.2,2.14,.05);b.box(s*2,y+2.1,-1.7,.2,.06,1.16)}b.box(s*2,Y0,0,.17,5.55,.04,.01)}
 b.box(0,Y1-.18,.03,13.5,.19,.08).box(0,Y2-.18,.03,13.6,.19,.08);
 for(const[x,w,y]of[[-4.3,4.4,Y0],[0,3.8,Y0],[4.3,4.4,Y0],[-4.3,4.4,Y1],[4.3,4.4,Y1]])b.box(x,y,ZB+.08,w,.1,.03,.006);
 /* toit */
 const rx=7.5,ry=5.55,tp=10.05,sl=(s,k0,k1,c,o,z0,z1,m,h)=>{b.s(c,m);const P=(k,z,e)=>[s*rx*k,lerp(tp,ry,k)+e,z];b.pr([P(k0,z0,o),P(k1,z0,o),P(k1,z1,o),P(k0,z1,o),P(k0,z0,o+h),P(k1,z0,o+h),P(k1,z1,o+h),P(k0,z1,o+h)])};
 for(const s of[-1,1]){sl(s,0,1,'#c8563a',.1,-5.5,.45,10,.14);sl(s,0,1,WHITE,-.02,-5.45,.3,0,.11);sl(s,0,1,WHITE,-.12,.28,.4,0,.32);sl(s,0,.52,'#5a4a3e',-.1,-4.98,0,0,.07);b.s('#5a4a3e',0).box(s*3.85,Y2,-2.5,.1,1.78,5,.004)}
 b.s('#b34a30',10).tube([[0,tp+.24,-5.55],[0,tp+.24,.5]],.11,10);
 b.s('#66564a',0);const k=x=>lerp(tp,ry,abs(x)/rx)-.05,seg=(a,c,y0,y1,A,C)=>b.pr([[a,y0,-5],[c,y0,-5],[c,y0,-4.92],[a,y0,-4.92],[a,A||y1,-5],[c,C||y1,-5],[c,C||y1,-4.92],[a,A||y1,-4.92]]);for(let i=0;i<16;i++){const a=-3.85+i*.48125,c=a+.48125;if(a>-1&&c<.7){seg(a,c,Y2,Y2+1.05);seg(a,c,Y2+2.1,0,k(a),k(c))}else seg(a,c,Y2,0,k(a),k(c))}
 win(b,-.24,Y2+1.05,1.44,1.05);
 b.s('#b9674c',14).box(4.4,7.2,-3.6,.8,2.8,.8,.02);b.s(WHITE,0).box(4.4,10,-3.6,.95,.14,.95,.02);b.s('#9b4a35',0).cyl(4.4,10.1,-3.6,.17,.14,.3);
 /* escaliers */
 const st=(x0,x1,y,Y,z,w)=>{const n=15,dx=(x1-x0)/n,h=(Y-y)/n;for(let i=0;i<n;i++){const x=x0+dx*(i+.5);b.s(OAK,1).box(x,y+h*(i+1)-.035,z,abs(dx)+.05,.04,w,.01);b.s(WHITE,0).box(x,y+h*i,z,abs(dx)*.96,h-.03,w-.06,.003);b.s(WHITE,6).cyl(x,y+h*(i+1),z+w/2-.05,.012,.012,.84,6)}b.s(DARK,1).tube([[x0,y+.95,z+w/2-.05],[x1,Y+.9,z+w/2-.05]],.026,8);b.box(x0+dx*.2,y,z+w/2-.05,.07,1.05,.07);b.box(x1,Y,z+w/2-.05,.07,1,.07)};
 st(-1.75,1.05,Y0,Y1,-4.45,.9);st(1.25,-1.35,Y1,Y2,-3.35,.9);
 b.s(WHITE,6);for(let i=0;i<9;i++)b.cyl(-1.2+i*.29,Y2,-2.8,.012,.012,.85,6);b.s(DARK,1).tube([[-1.25,Y2+.87,-2.8],[1.2,Y2+.87,-2.8]],.025);
 win(b,-1.15,Y0+1.1,.9,1.25);win(b,-.1,Y1+.95,1.2,1.2,'#d8d0c0');
 /* murs côté caméra (contrechamps) */
 for(const[x,w,y,q,m]of[[-4.3,4.6,Y0,'#7d8a7c',0],[0,4,Y0,'#b7a88e',16],[4.3,4.6,Y0,'#94795a',0],[-4.3,4.6,Y1,'#8fa9a8',3],[0,4,Y1,'#b7a88e',16],[4.3,4.6,Y1,'#66778c',16]])b.s(q,m).box(x,y,.03,w,2.69,.06,.001);b.s('#66564a',0);for(let i=0;i<16;i++){const a=-3.85+i*.48125,t=a+.48125;b.pr([[a,Y2,0],[t,Y2,0],[t,Y2,.06],[a,Y2,.06],[a,k(a),0],[t,k(t),0],[t,k(t),.06],[a,k(a),.06]])}
 win(b,-4.3,Y0+1.15,1.2,1);win(b,3.45,Y0+.95,1.4,1.2,'#f3ead6');win(b,-5.85,Y1+1.3,.7,.9);win(b,3.7,Y1+.95,1.3,1.2,'#f0f2f7')}
function kitchen(b){const y=Y0,ct=y+.9;
 b.s('#f3efe6',3).box(-4.2,ct,-4.9,4.3,.27,.03,.002);
 b.s('#37453f',0).box(-3.95,y+.08,-4.66,3.7,.78,.6);b.s(BLACK,0).box(-3.95,y,-4.68,3.7,.08,.5);b.s('#ece8e0',19).box(-3.95,ct-.04,-4.64,3.76,.045,.68);
 for(let i=0;i<6;i++){const x=-5.5+i*.62;if(i==4)continue;b.s('#42524a',0).box(x,y+.12,-4.35,.57,.56,.025,.008).box(x,y+.71,-4.35,.57,.12,.025,.008);b.s(BRASS,5).box(x,y+.62,-4.325,.16,.014,.02,.004).box(x,y+.765,-4.325,.16,.014,.02,.004)}
 b.s(BLACK,6).box(-3.02,y+.12,-4.35,.57,.7,.03,.01);b.s('#3a2a22',6).box(-3.02,y+.2,-4.332,.42,.34,.01,.004);b.s(STEEL,5).box(-3.02,y+.62,-4.31,.42,.018,.03,.006);b.s(BLACK,6).box(-3.02,ct+.005,-4.62,.56,.012,.48,.004);b.s('#3a3d46',5);for(const a of[-.13,.13])for(const c of[-.11,.11])b.cyl(-3.02+a,ct+.017,-4.62+c,.08,.08,.008,16);
 b.s('#d8543f',6).lathe(-3.15,ct+.025,-4.5,[[0,0],[.1,0],[.11,.12],[.1,.12],[.09,.02],[0,.02]],18);b.s(BLACK,0).tube([[-3.05,ct+.12,-4.5],[-2.83,ct+.13,-4.45]],.012);b.s(STEEL,5).cyl(-2.89,ct+.025,-4.73,.09,.09,.15,16).sph(-2.89,ct+.2,-4.73,.016);
 b.box(-3.02,y+1.75,-4.75,.6,.1,.45).box(-3.02,y+1.85,-4.8,.26,.85,.26).box(-4.3,ct-.01,-4.6,.52,.02,.4,.01);b.s('#7f868e',5).box(-4.3,ct+.005,-4.6,.44,.006,.32,.002);b.s(BRASS,5).tube([[-4.3,ct,-4.83],[-4.3,ct+.3,-4.83],[-4.3,ct+.38,-4.76],[-4.3,ct+.34,-4.64]],.013);
 for(const x of[-5.4,-2.4]){b.s('#42524a',0).box(x,y+1.62,-4.79,.62,.72,.34);b.s(BRASS,5).cyl(x+.22,y+1.68,-4.61,.01,.01,.1,6)}
 b.s(OAK,1).box(-5.4,y+1.4,-4.82,.6,.03,.26);for(let i=0;i<5;i++)b.s(pick(['#d8543f','#e0b04b','#6d9a5e','#8a5a3a']),6).cyl(-5.62+i*.11,y+1.43,-4.82,.036,.036,.1,10).s(OAK,1).cyl(-5.62+i*.11,y+1.53,-4.82,.036,.036,.02,10);
 b.s('#f3c9a3',6).box(-5.45,ct,-4.65,.3,.19,.18,.05);b.s('#c98a4a',0).box(-5.45,ct+.14,-4.65,.15,.1,.025,.01);
 b.s('#e9e5da',6).lathe(-5,ct,-4.68,[[0,0],[.08,0],[.09,.1],[.06,.18],[.02,.2],[.02,.22],[0,.225]],14).tube([[-4.92,ct+.05,-4.68],[-4.86,ct+.1,-4.68],[-4.93,ct+.17,-4.68]],.01);
 b.s('#caa06a',1).box(-3.6,ct,-4.78,.3,.42,.025);b.s(STEEL,5).cyl(-2.5,ct,-4.75,.05,.055,.15);for(let i=0;i<5;i++)b.s(pick([OAK,DARK,STEEL]),1).at(chain(mT(-2.5,ct+.08,-4.75),mZ((i-2)*.13),mX(seed()*.2-.1)),b=>b.cyl(0,0,0,.008,.008,.24,6).sph(0,.26,0,.025,.035,.01,8));
 b.s(BLACK,6).box(-2.32,ct,-4.6,.24,.3,.3,.03);b.s('#ff4433',7).box(-2.39,ct+.24,-4.44,.02,.02,.01,.003);
 plant(b,-3.95,y+1.17,-4.88,.5,'#f3efe6');plant(b,-4.72,y+1.17,-4.88,.42,'#e0b04b');
 /* îlot, tabourets */
 b.s('#dcd3c0',0).box(-4.2,y,-2,1.95,.86,.7);b.s(OAK,1).box(-4.2,y+.86,-2.08,2.2,.05,1,.02);for(let i=0;i<4;i++)b.s('#cfc4ad',0).box(-4.93+i*.487,y+.09,-1.645,.44,.68,.02,.008);
 for(const x of[-4.85,-4.2,-3.55]){b.s(BLACK,5);for(let i=0;i<4;i++){const a=PI/4+i*PI/2;b.tube([[x+cos(a)*.2,y,-2.95+sin(a)*.2],[x+cos(a)*.11,y+.62,-2.95+sin(a)*.11]],.012,6)}b.tube(ring(16,a=>[x+cos(a)*.17,y+.24,-2.95+sin(a)*.17]),.009,6);b.s('#d98a4b',4).cyl(x,y+.62,-2.95,.19,.17,.07,18,.025)}
 const it=y+.91;b.s('#f7f3ea',6).lathe(-4.95,it,-1.95,[[0,0],[.08,0],[.17,.09],[.16,.09],[.07,.015],[0,.015]],18);for(const[c,a]of[['#e0452f',0],['#f0a02c',1.6],['#8cbf3f',3.1],['#e0452f',4.6]])b.s(c,6).sph(-4.95+cos(a)*.07,it+.09,-1.95+sin(a)*.07,.052,.048,.052,12);b.s('#f0d24a',0).tube([[-5.05,it+.14,-1.9],[-4.97,it+.17,-1.87],[-4.87,it+.14,-1.89]],t=>.018*sin(t*2.6+.3)+.004);
 b.s('#caa06a',1).box(-3.45,it,-1.95,.42,.025,.27,.01);b.s('#d9a05a',0).sph(-3.5,it+.075,-1.95,.13,.055,.065,14);b.s('#c98a4a',0);for(let i=0;i<3;i++)b.sph(-3.31+i*.03,it+.06,-1.95,.012,.045,.055,10);
 b.at(chain(mT(-4.2,it,-1.72),mX(-.5)),b=>{b.s('#2b2f3a',6).box(0,0,0,.36,.25,.012,.006);b.img(0,.125,.008,.33,.22,3,23)});b.s('#c4c9d2',5).box(-4.2,it,-1.78,.12,.02,.1);
 b.s('#5aa7c4',6).lathe(-5.2,it,-2.25,[[0,0],[.045,0],[.055,.08],[.03,.15],[.035,.18]],12);b.leaf(-5.2,it+.3,-2.25,.11,.12,.11,50,.022,['#ff8fa8','#ffffff','#ffd24a','#5c9a52']);
 for(const x of[-4.75,-3.65])pend(b,x,Y1-.17,-2.05,.8,'#7a4a34',.19);
 b.s('#dfe3e7',5).box(-6.22,y,-4.55,.7,1.95,.72,.04);b.s('#ffffff',6).box(-6.22,y+.72,-4.2,.6,1.16,.02,.005);b.s('#d7e7f0',6);for(let i=0;i<3;i++)b.box(-6.22,y+.95+i*.3,-4.185,.58,.012,.02,.002);for(let i=0;i<11;i++)b.s(pick(['#e0452f','#f0d24a','#8cbf3f','#f3f3f3','#4a90d0','#f39a3a']),6).cyl(-6.44+(i%5)*.11,y+.96+(i/5|0)*.3,-4.178,.03,.028,.1+seed()*.1,8);
 frame(b,-2.75,y+2.35,ZB+.07,.36,.36,11,BLACK);
 rug(b,-4.2,y+.01,-.95,2.2,.75,'#8a5a42');b.s('#e9e5da',6).lathe(-6.2,y,-2.9,[[0,0],[.12,0],[.14,.38],[.13,.4],[.02,.44],[0,.44]],16);b.s('#caa06a',4).box(-6.2,y,-1.1,.42,.3,.34,.04);b.leaf(-6.2,y+.34,-1.1,.16,.12,.13,60,.045,['#6aa844','#e58b2e','#d8543f']);
 b.s('#c0392b',6).lathe(-2.6,y,-.4,[[.1,0],[.13,.06],[.11,.06],[.09,.02],[0,.02]],14);b.s('#7a4a2c',0).sph(-2.6,y+.035,-.4,.09,.03,.09,10)}
function hall(b){let y=Y0;rug(b,0,y+.01,-1.7,1.5,2,'#6e3a34');b.s(DARK,1).box(1.6,y+.72,-3.1,.5,.035,.95);for(const z of[-3.5,-2.7])for(const x of[1.42,1.78])b.box(x,y,z,.035,.72,.035);lampT(b,1.65,y+.755,-3.35,1.1);b.s('#5aa7c4',6).lathe(1.6,y+.755,-2.85,[[0,0],[.05,0],[.08,.1],[.03,.2],[.04,.23]],14);b.leaf(1.6,y+1.12,-2.85,.17,.16,.17,90,.028,['#ff8fa8','#ffffff','#ffd24a','#5c9a52','#44824a']);
 b.s(DARK,1).cyl(-1.65,y,-.7,.02,.02,1.75,8).cyl(-1.65,y,-.7,.2,.16,.03);for(let i=0;i<4;i++){const a=i*1.6;b.tube([[-1.65,y+1.62,-.7],[-1.65+cos(a)*.13,y+1.66,-.7+sin(a)*.13],[-1.65+cos(a)*.15,y+1.74,-.7+sin(a)*.15]],.011,6)}for(const[a,c]of[[0,'#d8543f'],[1.7,'#e0b04b'],[3.2,'#3d5a80']])b.s(c,4).lathe(-1.65+cos(a)*.13,y+.85,-.7+sin(a)*.12,[[0,0],[.13,0],[.12,.35],[.07,.72],[.02,.8],[0,.8]],12);
 for(const[x,c]of[[-1.2,'#e8e8e8'],[-1,'#d8543f'],[-.75,'#3d5a80']])for(const d of[-.045,.045])b.s(c,4).sph(x+d,y+.05,-3.65,.035,.045,.1,10);
 frame(b,.95,y+1.35,ZB+.07,.5,.62,6);pend(b,0,Y1-.17,-1.6,.35,'#f3ead6',.2);
 /* palier */
 y=Y1;rug(b,0,y+.01,-1.5,2,1.1,'#4c5a5a');b.s(OAK,1).box(-1.55,y,-3.3,.55,.8,.38);for(let i=0;i<3;i++)b.s('#d8ab74',1).box(-1.55,y+.08+i*.24,-3.1,.5,.2,.02,.006).s(BRASS,5).sph(-1.55,y+.18+i*.24,-3.08,.015);plant(b,-1.65,y+.8,-3.3,.7,'#f3efe6');books(b,-1.5,y+.8,-3.3,.2);frame(b,1.3,y+1.7,ZB+.07,.5,.62,9);pend(b,0,Y2-.17,-1.6,.32,'#e0b04b',.18)}
function living(b){const y=Y0;rug(b,4.3,y+.01,-2.35,3.4,2.5,'#4a3a34');
 b.go(3.35,y,-3.75,.42,b=>{const S='#6e4a3a',D='#5d3d30';b.s(D,4).box(0,.1,.02,2.3,.26,.9,.05).box(0,.2,-.36,2.3,.66,.24,.09);for(const s of[-1,1])b.box(s*1.14,.1,.02,.24,.55,.94,.08);for(let i=-1;i<2;i++){b.s(S,4).box(i*.67,.34,.08,.655,.16,.72,.06);b.at(chain(mT(i*.67,.47,-.24),mX(-.16)),b=>b.box(0,0,0,.64,.44,.17,.07))}b.s(DARK,1);for(const s of[-1,1])for(const z of[-.35,.4])b.cyl(s*1.05,0,z,.02,.03,.1,8);pillow(b,-.96,.66,0,.32,.34,.14,'#f0c44c',-.3);pillow(b,.97,.66,0,.3,.32,.14,'#f3ead6',-.3)});
 b.go(4.35,y,-2.2,.42,b=>{b.s(OAK,1).box(0,.33,0,1.15,.045,.62,.02).box(0,.13,0,1.02,.025,.5);for(const x of[-.5,.5])for(const z of[-.24,.24])b.cyl(x,0,z,.016,.024,.33,8);b.s('#e9dfc9',0).box(-.25,.375,.05,.26,.02,.2,.004).s('#c2473d',0).box(-.23,.395,.05,.24,.025,.18,.004);b.s('#f7f3ea',6).lathe(.12,.375,-.08,[[0,0],[.07,0],[.13,.07],[.12,.07],[.06,.012],[0,.012]],16);b.s('#e8c47a',0);for(let i=0;i<16;i++)b.sph(.12+(seed()-.5)*.17,.43+seed()*.05,-.08+(seed()-.5)*.17,.02,.018,.02,6);b.s(BLACK,6).box(.38,.375,.12,.05,.018,.17,.008);for(const x of[-.02,.46])b.s(x<0?'#3f9bd0':'#7a4a34',6).cyl(x,.375,.18,.034,.038,.1,12)});
 b.go(5.72,y,-4,-.62,b=>{b.s('#6b4630',1).box(0,.08,0,1.75,.42,.4,.02);b.s('#80553a',1);for(const x of[-.57,0,.57])b.box(x,.12,.205,.54,.34,.02,.008);b.s(BLACK,5);for(const x of[-.75,.75])b.cyl(x,0,0,.02,.02,.08);b.s(BLACK,6).box(0,.6,-.02,1.62,.93,.045,.015).box(0,.5,-.02,.5,.02,.24).box(0,.5,-.04,.08,.14,.05);b.img(0,1.065,.006,1.56,.87,0,23);b.s('#2b2f3a',6).box(-.5,.5,.09,.3,.05,.18).s('#4fd0ff',7).box(-.6,.52,.182,.03,.008,.004,.001);b.s(BLACK,4).box(.74,.5,.05,.13,.3,.16).box(-.76,.5,.05,.13,.3,.16)});
 b.s('#6b4630',1).box(2.32,y,-.62,.34,.03,.9).box(2.32,y+2,-.62,.34,.03,.9).box(2.32,y,-1.06,.34,2.03,.03).box(2.32,y,-.18,.34,2.03,.03);for(let i=1;i<5;i++)b.box(2.32,y+i*.4,-.62,.32,.025,.88);b.go(2.33,0,-.62,PI/2,b=>{for(let i=0;i<5;i++)books(b,-.4,y+.025+i*.4,0,i%2?.5:.74,.2);b.s('#5aa7c4',6).sph(.28,y+.52,0,.08);b.s(BRASS,5).lathe(.28,y+1.225,0,[[0,0],[.05,0],[.015,.06],[.05,.13],[.04,.2],[0,.2]],12)});
 b.s(BRASS,5).cyl(2.4,y,-4.55,.14,.14,.02).cyl(2.4,y,-4.55,.012,.012,1.55,8);b.s('#ffe2b0',7).lathe(2.4,y+1.45,-4.55,[[.2,0],[.13,.27]],18);
 plant(b,4.72,y,-4.62,1.5,'#f3efe6');b.go(6.05,y,-1.15,-1.9,b=>{b.s('#3f7a70',4).box(0,.2,0,.72,.2,.7,.06).box(0,.3,-.3,.72,.62,.18,.08);for(const s of[-1,1])b.box(s*.36,.2,0,.14,.42,.7,.06);b.s(DARK,1);for(const x of[-.28,.28])for(const z of[-.25,.25])b.cyl(x,0,z,.016,.024,.2,8);pillow(b,0,.6,-.12,.36,.34,.12,'#e0b04b',-.25)});
 frame(b,2.35,y+2.2,ZB+.07,.3,.4,10);frame(b,4.7,y+2.1,ZB+.07,.55,.42,5);pend(b,4.3,Y1-.17,-2.2,.3,'#f3ead6',.26);
 for(const[x,z,c]of[[5.2,-.75,'#e0452f'],[5.32,-.68,'#3f9bd0'],[5.26,-.86,'#f0d24a']])b.s(c,6).box(x,y+.02,z,.1,.09,.1,.015);b.s('#8cbf3f',6).box(5.26,y+.11,-.76,.1,.09,.1,.015);
 b.s('#caa06a',4).lathe(5.95,y,-2.55,[[0,0],[.18,0],[.22,.16],[.2,.17],[.16,.05],[0,.05]],18)}
function bath(b){const y=Y1;
 b.go(-3.05,y,-3.7,0,b=>{const R=(k,h)=>Array.from({length:25},(_,i)=>{const a=i/24*2*PI;return[Math.sign(cos(a))*abs(cos(a))**.6*.42*k,h,Math.sign(sin(a))*abs(sin(a))**.6*.86*k]}),rr=[[.78,.1],[.92,.3],[1,.58],[1.05,.6],[1.05,.63],[.96,.63],[.92,.55],[.84,.3]].map(([k,h])=>R(k,h));b.s('#ffffff',6).grid(24,7,(u,v)=>rr[Math.round(v*7)][Math.round(u*24)]);b.s('#bfe8f2',6).grid(24,1,(u,v)=>{const p=rr[6][Math.round(u*24)];return[p[0]*(1-v),.5,p[2]*(1-v)]});b.s('#ffffff',0);for(let i=0;i<70;i++){const a=seed()*6.28,r=Math.sqrt(seed());b.sph(cos(a)*r*.33,.52+(1-r)*.09*seed(),sin(a)*r*.7,.05+seed()*.06,.045,.05+seed()*.05,7)}b.s(BRASS,5);for(const x of[-.3,.3])for(const z of[-.6,.6])b.sph(x,.05,z,.05,.06,.05,8);b.tube([[0,.6,-.95],[0,.85,-.95],[0,.88,-.8],[0,.8,-.74]],.018)});
 b.s('#a06a40',1).box(-4.35,y+.3,-4.66,1.35,.45,.55,.02);b.s('#ece8e0',19).box(-4.35,y+.75,-4.65,1.42,.04,.6);for(const x of[-4.68,-4.02])b.s('#b57c4e',1).box(x,y+.34,-4.375,.62,.37,.02,.008).s(BRASS,5).box(x,y+.6,-4.355,.2,.014,.02,.004);b.s('#ffffff',6).lathe(-4.6,y+.79,-4.62,[[0,0],[.12,0],[.21,.12],[.2,.13],[.12,.03],[0,.03]],22);b.s(BRASS,5).tube([[-4.6,y+.79,-4.88],[-4.6,y+1,-4.88],[-4.6,y+1.03,-4.8],[-4.6,y+.98,-4.72]],.012);
 b.s('#ffffff',6).cyl(-3.92,y+.79,-4.75,.035,.035,.1,12);for(const[s,c]of[[1,'#3f9bd0'],[-1,'#e0452f']])b.s(c,0).at(chain(mT(-3.92-s*.01,y+.8,-4.75),mZ(s*.2)),b=>b.cyl(0,0,0,.006,.006,.17,6));for(const[x,c,h]of[[-4.14,'#ff9ab8',.15],[-4.05,'#8ed0c0',.12],[-3.8,'#f0d9a8',.17]])b.s(c,6).cyl(x,y+.79,-4.8,.03,.03,h,12).s('#ffffff',6).cyl(x,y+.79+h,-4.8,.013,.013,.035,8);
 b.s(BRASS,5);for(const s of[-1,1])b.box(-4.2+s*.65,y+1,-4.9,.03,1.22,.04);b.box(-4.2,y+1,-4.9,1.33,.03,.04).box(-4.2,y+2.2,-4.9,1.33,.03,.04);b.s('#ffeccb',7);for(let i=0;i<4;i++)b.sph(-4.65+i*.3,y+2.32,-4.86,.05,.05,.05,10);
 /* pièce « dans » le miroir */
 b.s('#a9cfce',3).box(-4.2,y+.6,-7.6,2.6,2.1,.05,.001);for(const s of[-1,1])b.box(-4.2+s*1.3,y+.6,-6.3,.05,2.1,2.6,.001);b.box(-4.2,y+2.7,-6.3,2.6,.05,2.6,.001).box(-4.2,y+.55,-6.3,2.6,.05,2.6,.001);
 b.s('#ffffff',6).lathe(-5.85,y,-4.35,[[0,0],[.13,0],[.11,.16],[.17,.34],[.21,.4],[.2,.42],[0,.42]],20).box(-5.85,y+.36,-4.7,.42,.44,.2,.03);b.s('#f3efe6',6).cyl(-5.85,y+.42,-4.36,.2,.2,.03,20);b.s(STEEL,5).cyl(-5.85,y+.8,-4.7,.03,.03,.012);b.s('#ffffff',0).at(chain(mT(-6.45,y+.75,-4),mX(PI/2)),b=>b.cyl(0,-.06,0,.055,.055,.12,14));
 b.s(OAK,1);for(const s of[-1,1])b.box(-6.35,y,-2.6+s*.3,.03,1.7,.03);for(let i=0;i<5;i++)b.box(-6.35,y+.3+i*.32,-2.6,.025,.025,.6,.006);for(const[i,c]of[[4,'#e58b6b'],[3,'#f3efe6'],[1,'#5a9e9a']])b.s(c,4).grid(6,8,(u,v)=>[-6.32+.02*sin(u*9)+(v<.5?.025:-.025),y+.33+i*.32-abs(v-.5)*.7,-2.82+u*.42]);
 b.s('#e58b6b',4).box(-4.3,y,-3.35,.9,.03,.6);plant(b,-6.2,y,-1.2,1.25,'#e9e5da');b.s('#d2ab74',4).lathe(-5.1,y,-1,[[0,0],[.18,0],[.22,.5],[.2,.52],[.17,.05]],18);b.s('#ffffff',4).sph(-5.1,y+.5,-1,.18,.1,.18,12);b.s('#66778c',4).sph(-5.02,y+.56,-.95,.12,.07,.12,10);
 b.s('#ffffff',6).box(-2.28,y+1.35,-3.3,.3,.025,.7);for(let i=0;i<4;i++)b.s(pick(['#ff9ab8','#8ed0c0','#f0d9a8','#b9a5e8']),6).cyl(-2.28,y+1.375,-3.52+i*.14,.035,.035,.12+seed()*.08,12);pend(b,-4.3,Y2-.17,-2.2,.2,'#ffffff',.2)}
function bed(b){const y=Y1;rug(b,4.5,y+.01,-1.75,2.5,1.5,'#7d6a48');
 b.go(5.25,y,-3.75,0,b=>{b.s(OAK,1).box(0,.12,0,2.25,.18,1.62,.03).box(1.14,.1,0,.08,1.05,1.7,.04);for(const x of[-1,1])for(const z of[-.7,.7])b.box(x,0,z,.07,.13,.07);b.s('#f5f2ea',4).box(-.02,.3,0,2.12,.22,1.52,.07);b.s('#4a5a72',4).grid(22,18,(u,v)=>{const x=-1.1+u*1.45,z=(v-.5)*1.72,e=max(0,abs(z)-.74)*3.4;return[x,.56+.018*sin(x*9+z*4)+.014*sin(z*13-x*3)-e*e*.5-max(0,-.98-x)*1.6,z*(1-.02*e)]});b.s('#e9eef7',4).grid(4,18,(u,v)=>{const z=(v-.5)*1.7,e=max(0,abs(z)-.74)*3.4;return[.3+u*.2,.585+.02*sin(u*PI)+.01*sin(z*12)-e*e*.5,z]});for(const z of[-.38,.38])pillow(b,.83,.62,z,.44,.2,.64,'#ffffff');pillow(b,.62,.68,-.5,.3,.18,.36,'#ff6b5a')});
 b.s(OAK,1).box(6.25,y,-2.62,.5,.5,.44,.02);b.s('#d8ab74',1).box(6,y+.27,-2.62,.015,.18,.38,.005).box(6,y+.05,-2.62,.015,.18,.38,.005);lampT(b,6.3,y+.5,-2.65,1.25);b.s('#e0452f',0).box(6.14,y+.5,-2.5,.14,.025,.18,.004);
 b.s('#eef0f3',0).box(2.4,y,-4.62,.62,2.1,.68,.02);b.s('#dfe4ea',0).box(2.4,y+.06,-4.27,.56,1.96,.02,.006);b.s(BRASS,5).cyl(2.6,y+.95,-4.25,.01,.01,.2,6);
 b.go(2.42,y,-.72,PI/2,b=>{b.s(OAK,1).box(0,.72,0,1.05,.035,.5);for(const x of[-.48,.48])for(const z of[-.2,.2])b.box(x,0,z,.035,.72,.035);b.s('#c8ccd4',5).box(0,.755,.02,.32,.014,.22,.006);b.at(chain(mT(0,.77,-.09),mX(-.25)),b=>{b.s('#c8ccd4',5).box(0,0,0,.32,.21,.01,.005);b.img(0,.105,.007,.3,.19,13,23)});books(b,-.46,.755,-.08,.2);lampT(b,.4,.755,-.1,.9);b.s('#e0b04b',6).cyl(.33,.755,.12,.033,.036,.09,12)});b.go(2.95,y,-.72,-PI/2,b=>chair(b,'#d8543f'));
 b.go(4.75,y+1.62,ZB+.1,0,b=>{b.s(OAK,1).box(0,0,.08,.7,.03,.2);books(b,-.33,.03,.08,.34,.14);b.s('#ffd24a',5).lathe(.22,.03,.08,[[0,0],[.045,0],[.015,.05],[.06,.13],[.05,.18],[0,.18]],12)});frame(b,5.6,y+1.75,ZB+.07,.62,.62,4,'#ffffff');frame(b,6.2,y+1.95,ZB+.07,.36,.5,7,'#ffffff');
 b.go(5.98,y,-.62,-.7,b=>b.at(chain(mT(0,.1,0),mX(-.18)),b=>{b.s('#c9722e',6).sph(0,.2,0,.2,.2,.055,16).sph(0,.47,0,.15,.15,.05,16);b.s('#2a1a12',0).sph(0,.33,.045,.055,.055,.015,12);b.s(DARK,1).box(0,.55,.02,.055,.55,.03,.01).box(0,1.08,.02,.085,.16,.03,.01);b.s('#eeeeee',5);for(let i=0;i<4;i++)b.box(-.018+i*.012,.2,.062,.002,.95,.002,.0005)}));
 b.at(chain(mT(3.55,y+.09,-.55),mY(.5)),b=>{b.s('#e0452f',0).box(0,0,0,.72,.02,.2,.01);b.s('#ffffff',6);for(const x of[-.22,.22])for(const z of[-.08,.08])b.sph(x,-.045,z,.032,.032,.02,10)});
 /* ourson */
 b.s('#8a5a3a',4).sph(5,y+.16,-1.35,.1,.12,.09,12).sph(5,y+.33,-1.34,.085,.08,.08,12);for(const s of[-1,1])b.sph(5+s*.06,y+.4,-1.34,.03).sph(5+s*.1,y+.18,-1.31,.035,.07,.035,8).sph(5+s*.05,y+.06,-1.25,.045,.04,.08,8);b.s('#e9c79a',4).sph(5,y+.31,-1.27,.035,.03,.03,8);b.s(BLACK,6).sph(4.97,y+.35,-1.265,.01).sph(5.03,y+.35,-1.265,.01).sph(5,y+.325,-1.24,.012);
 for(let i=0;i<16;i++){const t=i/15;b.s(['#ffd98a','#ff9ab8','#9fd8ff'][i%3],7).sph(lerp(2.2,6.4,t),y+2.52-.16*sin(t*PI*3)**2,ZB+.12,.026,.034,.026,8)}pend(b,4.3,Y2-.17,-2.2,.25,'#a0563c',.22)}
function attic(b){const y=Y2;rug(b,2,y+.01,-2.2,2.4,1.3,'#3a3440');
 b.go(2.35,y,-4.4,0,b=>{b.s('#22242c',0).box(0,.72,0,1.9,.04,.72);b.s('#b56bff',7).box(0,.712,.362,1.86,.014,.008,.002);b.s('#2f323c',5);for(const x of[-.85,.85])b.box(x,0,0,.05,.72,.6);for(const[x,r,k]of[[-.42,.16,1],[.42,-.16,2]])b.go(x,.76,-.18,r,b=>{b.s(BLACK,6).box(0,.14,0,.8,.48,.03,.01).box(0,0,-.03,.28,.012,.2).box(0,0,-.03,.05,.2,.03);b.img(0,.38,.017,.77,.44,k,23)});b.s(BLACK,6).box(-.12,.76,.13,.44,.02,.15,.006);for(let i=0;i<11;i++)for(let j=0;j<3;j++)b.s(['#ff4fd8','#8a5cff','#38c6ff','#4dffb0'][(i+j)>>2&3],7).box(-.31+i*.038,.782,.085+j*.042,.03,.01,.032,.002);b.s('#f3f3f3',6).sph(.24,.775,.15,.03,.02,.05,10);b.s(BLACK,5).cyl(.72,.76,.1,.05,.05,.015).tube([[.72,.77,.1],[.72,1,.08],[.6,1.1,.08]],.009).sph(.58,1.1,.08,.055,.032,.032,10);b.s('#1a1c23',6).box(1.18,0,.05,.24,.52,.5,.015);for(let i=0;i<3;i++)b.s(['#ff4fd8','#8a5cff','#38c6ff'][i],7).tube(ring(16,a=>[1.18+cos(a)*.07,.12+i*.15+sin(a)*.07,.305]),.007,6)});
 b.go(-2.9,y,-4.3,.35,b=>{b.s('#e0452f',0).box(0,0,0,.68,.95,.7,.02);b.pr([[-.34,.95,-.35],[.34,.95,-.35],[.34,.95,.42],[-.34,.95,.42],[-.34,1.08,-.35],[.34,1.08,-.35],[.34,.99,.42],[-.34,.99,.42]]);b.box(0,1.05,-.2,.68,.72,.3,.02);b.s('#20222b',0).box(0,1.08,-.045,.58,.48,.02);b.img(0,1.32,-.03,.5,.42,14,23);b.s('#ffd24a',7).box(0,1.6,-.02,.62,.14,.06,.01);b.s(BLACK,5).cyl(-.18,1.03,.2,.01,.01,.1);b.s('#ffd24a',6).sph(-.18,1.15,.2,.03);for(let i=0;i<4;i++)b.s(BLOOM[i],6).cyl(.02+i*.075,1.03,.2+(i%2)*.04,.022,.022,.02,10)});
 b.s('#4a5a5c',4).sph(-3,y+.24,-1.3,.5,.32,.48,18,d=>1+.12*max(0,d[1])*(d[2]<0?1.6:-.6));b.s('#6b4630',1).box(3.55,y+.1,-1.6,.3,.03,1.1).box(3.55,y+.55,-1.6,.3,.03,1.1).box(3.55,y+1,-1.6,.3,.03,1.1);for(const z of[-2.13,-1.07])b.box(3.55,y,z,.3,1.02,.03);b.go(3.55,0,-1.6,-PI/2,b=>{books(b,-.48,y+.13,0,.5);books(b,-.1,y+.58,0,.5);for(let i=0;i<5;i++){const x=-.42+i*.2,c=BLOOM[i];b.s(c,6).box(x,y+1.03,0,.08,.1,.06,.02).s('#ffd9b0',6).sph(x,y+1.175,0,.04).s(c,6).sph(x,y+1.2,-.005,.043,.03,.043)}});
 b.s('#c44dff',7);for(const s of[-1,1])b.tube([[s*3.7,y+1.7,-4.86],[s*.12,y+3.86,-4.86]],.016,6);b.s('#38c6ff',7);for(const s of[-1,1])b.tube([[s*3.72,y+1.68,-4.8],[s*3.72,y+1.68,-.1]],.013,6);
 const Zp=(x0,x1,y0,x2,x3,y1)=>b.pr([[x0,y0,-4.9],[x1,y0,-4.9],[x1,y0,-4.87],[x0,y0,-4.87],[x2,y1,-4.9],[x3,y1,-4.9],[x3,y1,-4.87],[x2,y1,-4.87]]);b.s('#a8741f',7);Zp(1.5,1.82,y+2,1.72,2,y+2.5);Zp(1.62,1.65,y+1.55,1.72,1.98,y+2.05);
 b.img(-1.75,y+1.6,ZB+.1,.55,.75,12);b.s(BLACK,0).cyl(0,y+3.4,-1.8,.007,.007,.65,6);b.s('#ffeccb',7).sph(0,y+3.32,-1.8,.1);b.s('#c9a06a',4).box(-3.3,y,-.7,.5,.36,.42,.01).box(-2.75,y,-.6,.42,.3,.38,.01).box(-3.25,y+.36,-.7,.38,.26,.34,.01)}
function tree(b,x,z,s,n=900,cs=LEAF){b.s('#7a5236',1).tube([[x,0,z],[x+.05*s,.9*s,z],[x-.03*s,1.8*s,z+.04*s],[x+.04*s,2.7*s,z]],t=>(.2-.13*t)*s,10);for(const a of[.4,2.5,4.4])b.tube([[x,1.5*s,z],[x+cos(a)*.5*s,2.2*s,z+sin(a)*.5*s],[x+cos(a)*.8*s,2.7*s,z+sin(a)*.8*s]],t=>(.09-.05*t)*s,7);for(const[a,c,e,r]of[[0,3.3,0,1.15],[.8,2.9,.3,.85],[-.8,2.85,.25,.85],[.1,2.8,-.8,.85],[-.2,2.75,.8,.8],[0,4,0,.75]])b.leaf(x+a*s,c*s,z+e*s,r*s,r*.85*s,r*s,n*r*r/5.2|0,.13*s,cs)}
function outside(b){b.s('#6fa544',8).grid(24,24,(u,v)=>[lerp(-90,90,u),-.02,lerp(60,-90,v)]);
 for(const s of[-1,1])b.leaf(s*6.5,.7,-10.5,5.5,.8,.6,1300,.1,LEAF2);
 for(const[x,z,s]of[[-21,-14,2],[-13,-17,2.2],[-4.5,-15,1.7],[3.5,-16,2],[10,-14,1.9],[18,-15,2.3]])tree(b,x,z,s,900,LEAF2)}
/* objets vécus : sac, caisses, lanternes, jerrican, carte au mur */
function crate(b,x,y,z,w,yaw=0){b.go(x,y,z,yaw,b=>{b.s('#7a5a3c',1);for(let i=0;i<4;i++)for(const s of[-1,1]){b.box(0,.02+i*w*.2,s*w/2,w,w*.17,.018,.004);b.box(s*w/2,.02+i*w*.2,0,.018,w*.17,w,.004)}b.box(0,0,0,w*.96,.02,w*.96);for(const a of[-1,1])for(const c of[-1,1])b.box(a*w*.47,0,c*w*.47,.035,w*.82,.035,.004)})}
function lantern(b,x,y,z){b.s('#4a4038',5).cyl(x,y,z,.07,.06,.04).cyl(x,y+.17,z,.06,.03,.05).tube(ring(12,(a,t)=>[x+cos(t*PI)*.07,y+.13+sin(t*PI)*.17,z]),.004,5);b.s('#ffcf8a',7).sph(x,y+.1,z,.028,.045,.028,10);b.s('#4a4038',5);for(let i=0;i<4;i++){const a=i*PI/2;b.cyl(x+cos(a)*.055,y+.03,z+sin(a)*.055,.003,.003,.15,5)}}
function survival(b){crate(b,-1.6,Y0,-2.2,.42,.2);crate(b,-1.55,Y0+.36,-2.25,.34,-.3);lantern(b,-1.55,Y0+.66,-2.25);b.s('#5a5f45',4).sph(1.5,Y0+.24,-2.25,.19,.25,.14,16,d=>1+.06*sin(d[1]*9)).sph(1.36,Y0+.2,-2.2,.08,.11,.09,10).sph(1.5,Y0+.46,-2.25,.17,.07,.13,12);b.s('#3b3a2c',4);for(const s of[-1,1])b.tube([[1.5+s*.08,Y0+.44,-2.1],[1.5+s*.1,Y0+.26,-2.08],[1.5+s*.08,Y0+.08,-2.13]],.014,6);
 b.s('#6e2f24',5).box(1.72,Y0,-1.75,.16,.36,.3,.03);lantern(b,6.1,Y0+.02,-.45);crate(b,-3.35,Y2,-3.0,.4,.5);lantern(b,-3.35,Y2+.34,-3.0);lantern(b,-5.75,Y0+.92,-4.55);crate(b,2.35,Y1,-1.65,.36,.1);frame(b,-1.4,Y2+1.35,ZB+.07,.5,.36,8);
 b.s('#c9bda4',0);for(let i=0;i<7;i++)b.at(chain(mT(4.98+(seed()-.5)*.55,Y1+1.2+seed()*.12,ZB+.075),mZ((seed()-.5)*.3)),b=>b.box(0,0,0,.1+seed()*.05,.13,.003,.001))}
function buildHouse(){const b=new B;for(const f of[shell,kitchen,hall,living,bath,bed,attic,outside,survival])f(b);return b}
/* objets mobiles */
const mk=f=>{const b=new B;f(b);return b};
const PROPS={
 phone:b=>{b.s('#15161c',6).box(0,-.075,0,.074,.15,.01,.006);b.img(0,0,.0062,.066,.138,13,23)},
 mug:b=>b.s('#ffffff',6).lathe(0,-.045,0,[[0,0],[.036,0],[.04,.09],[.035,.09],[.032,.01],[0,.01]],14).tube([[.038,.025,0],[.066,.015,0],[.064,-.02,0],[.037,-.028,0]],.007).s('#4a2a18',6).cyl(0,.02,0,.034,.034,.008,12),
 door:b=>{b.s('#1f7a78',0).box(.52,0,0,1.02,2.12,.055,.01);b.s('#2a8f8c',0).box(.52,.18,.03,.74,.7,.02,.01).box(.52,1.02,.03,.74,.38,.02,.01);b.s('#ffe9c0',6).box(.52,1.55,.03,.74,.42,.02,.006);b.s(BRASS,5).sph(.93,1,.07,.035).box(.52,1.44,.04,.22,.03,.02)},
 fridge:b=>{b.s('#dfe3e7',5).box(.34,0,0,.69,1.2,.06,.02);b.s(STEEL,5).box(.6,.3,.045,.025,.6,.03,.008);b.img(.24,.86,.032,.2,.2,3);b.s('#e0452f',6).sph(.24,.98,.036,.016,.016,.008)},
 lid:b=>{b.s('#8a6a3c',0).box(0,0,0,.66,.1,.66,.02);b.s('#8c2f26',4).box(0,.098,0,.12,.012,.67,.004).box(0,.098,0,.67,.012,.12,.004);for(const s of[-1,1])b.tube(ring(12,a=>[s*(.1-.1*cos(a)),.11+.11*sin(a/2)*(1+.3*sin(a)),.05*sin(a)]),.024,8)},
 glow:b=>b.s('#ffd98a',7).sph(0,0,0,.26,.02,.26,14),
 gift:b=>{b.s('#8a6a3c',0).box(0,0,0,.6,.46,.6,.02);b.s('#8c2f26',4).box(0,0,0,.12,.462,.606,.004).box(0,0,0,.606,.462,.12,.004)},
 plane:b=>{b.s('#ffffff',0);const q=(P,n)=>b.i.push(...P.map(p=>b.v(p,n)));for(const s of[-1,1]){q([[0,0,.2],[s*.13,.035,-.16],[s*.015,0,-.16]],[0,1,0]);q([[0,0,.2],[s*.015,0,-.16],[0,-.06,-.16]],[s,0,0])}},
 swing:b=>{b.s('#b7a88e',1);for(const s of[-1,1])b.cyl(s*.24,-1.75,0,.009,.009,1.75,6);b.s('#3f9bd0',6).box(0,-1.79,0,.56,.04,.24)},
 ball:b=>{for(let i=0;i<6;i++)b.s(['#ff5a4d','#ffffff','#ffd24a','#ffffff','#3f9bd0','#ffffff'][i],6).grid(4,8,(u,v)=>{const a=(i+1-u)/6*2*PI,e=(v-.5)*PI;return[cos(a)*cos(e)*.17,sin(e)*.17,sin(a)*cos(e)*.17]})},
 duck:b=>b.s('#ffd12e',6).sph(0,.03,0,.075,.055,.1,14).sph(0,.115,.045,.05,.05,.05,12).sph(0,.06,-.09,.03,.035,.04,8).s('#ff7a1a',6).sph(0,.108,.1,.025,.01,.025,8).s('#111111',6).sph(.026,.13,.083,.008).sph(-.026,.13,.083,.008),
 ring:b=>{for(let i=0;i<8;i++)b.s(i%2?'#ff5a8a':'#ffffff',6).tube(Array.from({length:7},(_,k)=>{const a=(i+k/6)/8*2*PI;return[cos(a)*.42,0,sin(a)*.42]}),.13,12)},
 wing:b=>b.s('#ff9f45',9).grid(3,3,(u,v)=>[u*.07,0,(.5-v)*.09*(1-.5*u)+.01]),
 bird:b=>b.s('#3f8fd8',6).sph(0,.07,0,.04,.045,.065,12).sph(0,.13,.035,.032,.032,.032,12).s('#f7e0c0',0).sph(0,.06,.02,.034,.035,.05,10).s('#ffae2e',6).sph(0,.127,.07,.008,.007,.018,6).s('#111111',6).sph(.02,.138,.055,.006).sph(-.02,.138,.055,.006).s('#2b6cb0',0).box(0,.05,-.09,.03,.01,.09,.004).s('#c97a2e',0).cyl(.012,0,0,.003,.003,.04,5).cyl(-.012,0,0,.003,.003,.04,5),
 cat:b=>{b.s('#e8a04e',13).sph(0,.075,0,.17,.085,.11,16).sph(.14,.12,.06,.062,.055,.058,12).s('#c97f34',13).tube([[-.14,.05,.03],[-.12,.05,.12],[0,.05,.15],[.1,.05,.14]],.024);for(const x of[.105,.172])b.lathe(x,.15,.06,[[.02,0],[0,.05]],8)},
 chair:b=>{b.s('#1d1f26',5);for(let i=0;i<5;i++){const a=i*1.257;b.tube([[0,.09,0],[cos(a)*.3,.06,sin(a)*.3]],.02).sph(cos(a)*.3,.035,sin(a)*.3,.035)}b.cyl(0,.08,0,.03,.03,.32);b.s('#22242c',4).box(0,.4,.02,.52,.1,.52,.045);b.s('#7d3df0',4);for(const s of[-1,1])b.box(s*.23,.42,.02,.1,.12,.5,.04);b.at(chain(mT(0,.5,-.23),mX(-.12)),b=>{b.s('#22242c',4).box(0,0,0,.42,.62,.1,.045);b.s('#7d3df0',4).box(-.19,.08,.01,.08,.5,.12,.04).box(.19,.08,.01,.08,.5,.12,.04)});b.s('#1d1f26',0);for(const s of[-1,1])b.box(s*.31,.45,0,.03,.2,.04).box(s*.31,.64,.03,.07,.03,.26)}};

/* ============================================================
   4. LES PERSONNAGES — maillage + squelette
   os : 0 bassin 1 buste 2 tête 3/4 bras g. 5/6 bras d. 7/8/9 jambe g. 10/11/12 jambe d. 13 paupières
   ============================================================ */
const J={hip:.9,ch:1.05,hd:1.46,sx:.178,sy:1.355,el:1.09,hx:.092,kn:.49,an:.09};
function human(o){const b=new B,sk=o.skin,K=12,F=4,hs=o.head||1.09,Pc=o.pants,T=o.top,fm=o.fem?1:0,sw=o.swim;
 const R=(y,rx,rz,c,m)=>[0,y,0,rx,rz,c,m,[0,1,clamp((y-.93)/.24)]],tc=sw?sk:T,tm=sw?K:F;
 b.loft([R(.8,.02,.02,Pc,F),R(.8,.1,.085,Pc,F),R(.85,.155,.118,Pc,F),R(.92,.163+fm*.008,.12,Pc,F),R(.985,.15,.112,Pc,F),R(.985,.158,.118,tc,tm),R(sw?.99:.955,.158+(sw?0:.01),.126-(sw?.008:0),tc,tm),R(1,.168-(sw?.012:0),.126-(sw?.008:0),tc,tm),R(1.06,.15-fm*.014,.114,tc,tm),R(1.16,.158-fm*.01,.12,tc,tm),R(1.27,.178-fm*.006,.128,tc,tm),R(1.335,.172-fm*.012,.106,tc,tm),R(1.385,.142,.092,tc,tm),R(1.415,.085,.07,tc,tm),R(1.42,.064,.062,tc,tm)],22);
 if(!sw){if(o.hood){b.bone(1).s(T,F).tube(ring(16,a=>[cos(a)*.092,1.42+.012*sin(a)+(sin(a)<0?.03:0),sin(a)*.085-.01]),.03,10);b.sph(0,1.37,-.115,.1,.09,.06,12);b.s('#b9aa94',4);for(const s of[-1,1])b.tube([[s*.036,1.385,.09],[s*.042,1.32,.124],[s*.04,1.24,.139]],.0032,6);b.s(o.top2||T,F).box(0,1.02,.105,.2,.12,.03,.012)}else b.bone(1).s(o.top2||T,F).tube(ring(14,a=>[cos(a)*.07,1.418,sin(a)*.066]),.011,8)}
 b.loft([[0,1.36,0,.055,.055,sk,K,[1,2,0]],[0,1.42,0,.06,.06,sk,K,[1,2,.3]],[0,1.5,.006,.06,.06,sk,K,[1,2,1]]],14);
 if(o.dress)b.loft([[0,.99,0,.16,.12,T,F,[0,1,.3]],[0,.9,0,.185,.15,T,F,[0]],[0,.72,0,.24,.21,T,F,[0]],[0,.6,0,.275,.25,T,F,[0]],[0,.6,0,.26,.235,T,F,[0]]],26);
 for(const s of[1,-1]){const a=s>0?3:5,x=s*J.sx,e=y=>clamp((J.el+.05-y)/.1),A=(y,r,c,m)=>[x+s*(1.355-y)*.03,y,0,r,r,c,m,[a,a+1,e(y)]],ln=o.long&&!sw;
  
  const At=(y,r,q,X)=>[X,y,-.004,r,r*1.08,tc,tm,[1,a,q]],L=[At(1.398,.02,0,x-s*.05),At(1.392,.04,.1,x-s*.034),At(1.375,.054,.35,x-s*.016),At(1.34,.06,.7,x-s*.004),A(1.29,.058,tc,tm),A(1.24,sw?.05:.057,tc,tm)];if(ln)L.push(A(1.15,.053,tc,tm),A(1.09,.05,tc,tm),A(1.03,.048,tc,tm),A(.92,.043,tc,tm),A(.885,.045,tc,tm),A(.88,.036,tc,tm),A(.89,.03,sk,K));else{if(!sw)L.push(A(1.19,.059,tc,tm),A(1.185,.047,tc,tm));L.push(A(1.2,.043,sk,K),A(1.14,.042,sk,K),A(1.09,.038,sk,K),A(1.04,.039,sk,K),A(.95,.034,sk,K))}L.push(A(.87,.027,sk,K),A(.84,.026,sk,K));b.loft(L,14);
  b.bone(a+1).s(sk,K);const hx=x+s*.016;b.sph(hx,.805,.004,.023,.045,.036,12);for(let i=0;i<4;i++){const z=-.026+i*.0185,l=[.052,.062,.066,.056][i];b.tube([[hx,.775,z],[hx-s*.006,.775-l*.55,z+.002],[hx-s*.02,.775-l,z+.003]],t=>.0102-.003*t,7);b.sph(hx-s*.02,.775-l,z+.003,.0076,.0076,.0076,6)}b.tube([[hx,.815,.03],[hx-s*.012,.79,.054],[hx-s*.018,.765,.058]],t=>.0118-.003*t,7);b.sph(hx-s*.018,.765,.058,.009,.009,.009,6)}
 for(const s of[1,-1]){const a=s>0?7:10,x=s*J.hx,e=y=>clamp((J.kn+.07-y)/.14),A=(y,r,c,m,z=0)=>[x,y,z,r,r*1.04,c,m,y>.86?[0,a,.5]:y>.8?[0,a,.8]:[a,a+1,e(y)]],sh=o.short||sw,p=o.dress?sk:Pc,pm=o.dress?K:F,L=[A(.92,.075,p,pm),A(.86,.09,p,pm),A(.78,.089,p,pm),A(.68,.081,p,pm)];if(sh)L.push(A(.55,.079,p,pm),A(.545,.06,p,pm),A(.56,.058,sk,K),A(.49,.054,sk,K),A(.42,.053,sk,K),A(.34,.054,sk,K,-.006),A(.2,.04,sk,K),A(.1,.034,sk,K),A(.06,.036,sk,K));else L.push(A(.56,.069,p,pm),A(.49,.063,p,pm),A(.42,.06,p,pm),A(.3,.057,p,pm),A(.15,.055,p,pm),A(.1,.057,p,pm),A(.095,.03,p,pm));b.loft(L,16);
  b.bone(a+2);if(sw)b.s(sk,K).sph(x,.045,.05,.043,.04,.115,14);else{b.s(o.shoe,F).sph(x,.055,.045,.05,.052,.118,16).sph(x,.09,-.02,.046,.045,.05,12);b.s('#ffffff',0).loft([[x,0,.045,.05,.125],[x,.026,.045,.055,.13],[x,.03,.045,.05,.124]],18);for(let i=0;i<3;i++)b.box(x,.1-i*.009,.045+i*.027,.045,.007,.009,.003)}}
 /* tête sculptée : relief du visage, paupières, mèches */
 b.bone(2).at(chain(mT(0,1.44,0),mS(hs),mT(0,-1.47,0)),b=>{const cy=1.6,rx=.0765-fm*.003,ry=.117,rz=.094,G=(X,Y,a,c,s,t)=>exp(-(((abs(X)-a)/s)**2+((Y-c)/t)**2));
  const rel=(X,Y)=>.0045*(1-fm*.6)*G(X,Y,.012,.036,.03,.009)-.0115*G(X,Y,.0315,.015,.0165,.0105)+.0055*G(X,Y,.045,-.012,.018,.016)+.0078*exp(-((X/.0068)**2))*sm(.036,.002,Y)*sm(-.034,-.024,Y)+.0092*(1-fm*.15)*G(X,Y,0,-.0205,.0088,.0095)+.0058*G(X,Y,.0112,-.0255,.0056,.0058)+.0105*G(X,Y,0,-.052,.03,.019)+(.0034+fm*.0012)*G(X,Y,0,-.0445,.0185,.0042)+(.0042+fm*.0012)*G(X,Y,0,-.0565,.0155,.0048)-.0036*G(X,Y,0,-.0503,.0225,.002)+.0165*G(X,Y,0,-.09,.022,.017)-.0045*G(X,Y,0,-.0705,.02,.006);
  const pos=(t,e)=>{const x=sin(t)*cos(e),y=sin(e),z=cos(t)*cos(e),jw=sm(-.05,-.95,y);let X=x*rx*(1-jw*(.3+fm*.06)+.05*sm(.1,.7,y)),Y=y*ry,Z=z*rz*(z<0?1.1-.32*jw:1-.06*jw);if(z>0)Z+=rel(X,Y)*sm(.05,.45,z);return[X,cy+Y,Z]};
  const zs=(X,Y)=>rz*Math.sqrt(max(.05,1-(X/rx)**2-(Y/ry)**2))+rel(X,Y);
  const NU=84,NV=110,o0=b.k,tt=u=>{const t=(.5-u)*2*PI;return t-.55*sin(t)},ee=v=>(v-.5)*PI*.995,sc=H2(sk),lip=fm?[176,72,74]:[168,98,86];
  for(let j=0;j<=NV;j++)for(let i=0;i<=NU;i++){const u=i/NU,v=j/NV,t=tt(u),e=ee(v),p=pos(t,e),n=norm(cross(sub(pos(t,min(1.56,e+.012)),pos(t,max(-1.56,e-.012))),sub(pos(t-.012,e),pos(t+.012,e)))),X=p[0],Y=p[1]-cy,f=p[2]>.02?1:0;let c=sc.slice();const L=f*clamp(G(X,Y,0,-.0445,.0205,.0044)+G(X,Y,0,-.0565,.018,.0052)),rd=f*(.3*G(X,Y,.04,-.02,.02,.018)+.28*G(X,Y,0,-.02,.012,.012)),dk=f*(.34*G(X,Y,.0315,.013,.017,.011)+.6*G(X,Y,0,-.0503,.021,.0016)+.6*G(X,Y,.0075,-.031,.004,.0026));c=c.map((q,k)=>lerp(q,lip[k],L*.75));c=[c[0]*(1+rd*.05),c[1]*(1-rd*.4),c[2]*(1-rd*.4)].map(q=>q*(1-dk));if(o.beard||o.stub){const s=(o.beard?.5:.17)*sm(-.028,-.05,Y)*sm(-.03,.02,p[2])*(1-L);c=c.map((q,k)=>lerp(q,[62,50,44][k],s))}b.v(p,n,c.map(q=>clamp(q,0,255)|0),K)}
  for(let j=0;j<NV;j++)for(let i=0;i<NU;i++){const a=o0+j*(NU+1)+i;b.q(a,a+1,a+NU+2,a+NU+1)}
  for(const s of[1,-1]){b.s(sk,K).sph(s*(rx+.001),cy-.006,-.008,.0075,.029,.0175,14,d=>1-.12*sm(.2,-1,d[1]));b.s('#b98468',K).sph(s*(rx+.006),cy-.004,-.005,.003,.014,.008,8);
   const ex=s*.0315,ey=cy+.0145,ez=zs(.0315,.0145)-.0085,r=.0124,o1=b.k,ir=H2(o.eye);const rg=[[0,[6,6,9]],[.19,[6,6,9]],[.21,ir],[.36,ir.map(v=>min(255,v*1.25)|0)],[.46,ir.map(v=>v*.4|0)],[.5,[214,205,198]],[1,[222,212,204]],[1.8,[190,150,140]]];rg.forEach(([t,c])=>{for(let i=0;i<=18;i++){const a=i/18*2*PI,n=[sin(t)*cos(a),sin(t)*sin(a),cos(t)];b.v([ex+n[0]*r,ey+n[1]*r,ez+n[2]*r],n,c,6)}});for(let j=0;j<rg.length-1;j++)for(let i=0;i<18;i++){const a=o1+j*19+i;b.q(a,a+1,a+20,a+19)}
   const lid=(e0,e1,R)=>(u,v)=>{const a=(.5-u)*2.9,k=max(0,cos(a*1.08)),e=lerp(e0*k+.03*s*sin(a),e1,v);return[ex+sin(a)*cos(e)*R,ey+sin(e)*R,ez+cos(a)*cos(e)*R]};b.s(o.lid||sk,K);b.grid(16,6,lid(.24,1.5,.0137));b.grid(16,6,(u,v)=>lid(-.29,-1.5,.0135)(1-u,v));b.bone(13);b.grid(16,6,lid(.25,1.35,.0141));b.s('#1a120e',13).tube(Array.from({length:13},(_,i)=>lid(.23,1,.0147)(i/12,0)),fm?.00085:.0005,5);b.bone(2);
   for(let i=0;i<26;i++){const q=i/25,X=lerp(.013,.05,q),Y=.0345+.0045*sin(q*2.6)+(seed()-.5)*.0035,z=zs(X,Y);b.s(o.hair,13).tube([[s*X,cy+Y-.0015,z-.0005],[s*(X+.004),cy+Y+.0015,z+.0012],[s*(X+.0085),cy+Y+.001,z-.0008]],t=>(.0011-fm*.0003)*(1-t*.8),4)}}
  /* cheveux : calotte puis mèches */
  const hl=o.hl==null?.36:o.hl,on=d=>{const f=d[2]*.95-d[1]*.8+.05*sin(d[0]*9);return sm(hl,hl-.12,f)*sm(-.62,-.4,d[1]+(d[2]<-.15?.42:.18*(abs(d[0])>.85?1:0)))};
  b.s(o.hair,13).sph(0,cy+.004,-.006,rx*1.07,ry*1.055,rz*1.13,40,d=>lerp(.84,1.0,on(d)));
  const H_=H2(o.hair),lng=o.style=='long',nT=lng?900:1500;for(let i=0;i<nT;i++){const y=1-2*(i+.5)/nT,a=i*2.39996,q=Math.sqrt(1-y*y),d=[cos(a)*q,y,sin(a)*q];if(on(d)<.5)continue;const p=[d[0]*rx*1.06,cy+.004+d[1]*ry*1.045,-.006+d[2]*rz*1.12],R3=[seed()-.5,seed()-.5,seed()-.5];let w=lng?[d[0]*.9,-.55,d[2]>.2?-.3:-.25]:d[2]>.25&&d[1]>.35?[.55*(o.part||1),.1,.55]:[d[0]*.1,-1,d[2]>-.2?-.35:.1];w=add(w,mul(R3,.42));w=norm(sub(w,mul(d,dot(w,d))));const l=(lng?.065:d[1]>.45?.05:.03)*(.75+seed()*.6),lf=(lng?.006:d[1]>.45?.011:.003)*(.6+seed()*.8);const P=[p,add(add(p,mul(w,l*.45)),mul(d,lf)),add(add(p,mul(w,l*.95)),mul(d,lf*.6-l*l*4))];const k=.72+seed()*.5;b.s(o.hair,13);b.C=H_.map(v=>min(255,v*k)|0);b.tube(P,t=>(.0036-.0031*t)*(lng?1.3:1),4)}
  if(lng)for(let i=0;i<420;i++){const a=lerp(-2.25,2.25,seed())+PI,r=.98+seed()*.12,x=sin(a)*rx*1.12*r,z=cos(a)*rz*1.13*r-.006,y=cy+lerp(.03,-.03,seed()),L=.2+seed()*.07,k=.7+seed()*.5;b.C=H_.map(v=>min(255,v*k)|0);b.m=13;b.tube([[x,y,z],[x*1.12,y-L*.35,z*1.05-.004],[x*1.08+(seed()-.5)*.02,y-L*.72,z*1.0-.01],[x*.95+(seed()-.5)*.03,y-L,z*.95-.008]],t=>.0052*(1-t*.75),4)}
  if(o.beard)for(let i=0;i<520;i++){const X=(seed()-.5)*.13,Y=lerp(-.03,-.112,seed());if(G(X,Y,0,-.05,.021,.009)>.35||(Y>-.05&&abs(X)<.034&&Y>-.037))continue;const z=zs(X,Y);if(z<.026)continue;b.C=H_.map(v=>v*(.8+seed()*.5)|0);b.m=13;b.tube([[X,cy+Y,z-.002],[X*1.04,cy+Y-.006,z+.0035],[X*1.02,cy+Y-.013,z+.002]],t=>.0021*(1-t*.8),4)}
  if(o.phones){b.s('#15161a',6).tube(Array.from({length:19},(_,i)=>{const a=i/18*PI;return[cos(a)*.092,cy+.012+sin(a)*.128,-.012]}),.008,8);for(const s of[1,-1])b.s('#15161a',4).sph(s*.09,cy-.004,-.008,.016,.038,.032,14).s('#7d3df0',7).tube(ring(20,a=>[s*.105,cy-.004+sin(a)*.022,-.008+cos(a)*.018]),.0015,5)}});
 return b}
const PO={y:0,x:0,lean:0,roll:0,sx:0,sy:0,sz:0,hx:0,hy:0,hz:0,ax:0,ay:0,az:.09,ae:-.18,bx:0,by:0,bz:.09,be:-.18,tx:0,tz:.02,tk:.04,tf:0,ux:0,uz:.02,uk:.04,uf:0},PK=Object.keys(PO);
/* matrices des os pour une pose donnée */
function bones(M,p,out,bl=0,hs=1.09){const s=(i,m)=>{out.set(m,i*16);return m},inv=(x,y)=>mT(-x,-y,0),rt=chain(M,mT(p.x,J.hip+p.y,0),mX(p.lean),mZ(p.roll));s(0,mm(rt,inv(0,J.hip)));const ch=chain(rt,mT(0,J.ch-J.hip,0),mY(p.sy),mX(p.sx),mZ(p.sz));s(1,mm(ch,inv(0,J.ch)));const hd=chain(ch,mT(0,J.hd-J.ch,0),mY(p.hy),mX(p.hx),mZ(p.hz));s(2,mm(hd,inv(0,J.hd)));
 const eh=1.44+.1445*hs,ezz=.0655*hs;s(13,chain(hd,mT(0,eh-J.hd,ezz),mX(bl*.72),mT(0,-eh,-ezz)));
 for(const[i,g,rx,ry,rz,e]of[[3,1,p.ax,p.ay,p.az,p.ae],[5,-1,p.bx,p.by,p.bz,p.be]]){const u=chain(ch,mT(g*J.sx,J.sy-J.ch,0),mZ(g*rz),mX(rx),mY(g*ry));s(i,mm(u,inv(g*J.sx,J.sy)));s(i+1,chain(u,mT(g*.008,J.el-J.sy,0),mX(e),inv(g*(J.sx+.008),J.el)))}
 for(const[i,g,x,z,k,f]of[[7,1,p.tx,p.tz,p.tk,p.tf],[10,-1,p.ux,p.uz,p.uk,p.uf]]){const u=chain(rt,mT(g*J.hx,0,0),mZ(g*z),mX(x));s(i,mm(u,inv(g*J.hx,J.hip)));const l=chain(u,mT(0,J.kn-J.hip,0),mX(k));s(i+1,mm(l,inv(g*J.hx,J.kn)));s(i+2,chain(l,mT(0,J.an-J.kn,0),mX(f),inv(g*J.hx,J.an)))}return out}
const hand=(o,L)=>mm(o.subarray(L?64:96,L?80:112),mT((L?1:-1)*(J.sx+.012),.765,.02));
const walkP=(ph,k)=>{const s=sin(ph),a=lerp(.42,.8,k),c=cos(ph);return{y:-.02-.03*k+abs(c)*.035*(1+k),sx:.04+.16*k,sy:s*.12,hx:-.1*k,ax:s*a*.9,ae:-.25-1.1*k,bx:-s*a*.9,be:-.25-1.1*k,az:.12,bz:.12,tx:-s*a-.08*k,tk:.08+max(0,-c)*(.75+.6*k),tf:.1*s,ux:s*a-.08*k,uk:.08+max(0,c)*(.75+.6*k),uf:-.1*s}};
const SIT={tx:-1.5,ux:-1.5,tk:1.45,uk:1.45,tz:.08,uz:.08,ax:-.5,bx:-.5,ae:-.7,be:-.7,az:.1,bz:.1,sx:-.06};
/* chien : 0 corps 1 tête 2 queue 3-6 cuisses 7-10 pattes */
const DL=[[.075,.2],[-.075,.2],[.075,-.22],[-.075,-.22]];
function dog(){const b=new B,C='#d99a52',L='#f0cf9c',F=13;b.bone(0).loft([[0,.43,-.34,.01,.01,C,F],[0,.43,-.32,.07,.075],[0,.43,-.22,.105,.11],[0,.44,-.05,.105,.115],[0,.43,.1,.115,.135],[0,.45,.22,.1,.125],[0,.5,.3,.07,.09],[0,.55,.34,.06,.07]],18,'z');b.s(L,F).sph(0,.4,.19,.085,.1,.1,14);
 b.bone(1).s(C,F).sph(0,.66,.38,.088,.085,.095,18);b.s(L,F).sph(0,.625,.47,.045,.042,.07,14).sph(0,.6,.455,.036,.026,.06,10);b.s('#20181a',6).sph(0,.65,.538,.019,.015,.014,10);for(const s of[1,-1]){b.s('#20181a',6).sph(s*.042,.685,.457,.0155,.017,.012,10).s('#ffffff',7).sph(s*.042+.005,.691,.468,.0035);b.s('#b9763a',F).at(chain(mT(s*.083,.715,.37),mZ(s*.18)),b=>b.sph(0,-.06,0,.02,.075,.05,12))}b.s('#e0607a',6).box(0,.583,.49,.03,.008,.055,.004);b.s('#e0452f',4).tube(ring(16,a=>[cos(a)*.074,.56+sin(a)*.045,.335-sin(a)*.055]),.012,7);b.s(BRASS,5).sph(0,.505,.4,.016);
 b.bone(2).s(C,F).tube([[0,.48,-.32],[0,.55,-.42],[0,.66,-.47],[0,.74,-.45]],t=>.032*sin(t*2.5+.5)+.006,10);DL.forEach(([x,z],i)=>{b.bone(3+i).s(C,F).loft([[x,.45,z,.05,.075],[x,.36,z,.046,.062],[x,.26,z,.034,.038]],12).sph(x,.44,z,.05,.05,.07,10);b.bone(7+i).sph(x,.25,z,.033,.035,.036,8).loft([[x,.25,z,.031,.033],[x,.14,z-.004,.024,.026],[x,.05,z,.026,.028]],12).s(L,F).sph(x,.028,z+.018,.034,.028,.046,10)});return b}
function dogBones(M,p,out){const s=(i,m)=>{out.set(m,i*16);return m},r=chain(M,mT(0,.43+p.y,-.2),mX(p.pit),mT(0,0,.2));s(0,mm(r,mT(0,-.43,0)));s(1,chain(r,mT(0,.12,.32),mY(p.hy),mX(p.hx-p.pit*.9),mZ(p.hz),mT(0,-.55,-.32)));s(2,chain(r,mT(0,.05,-.32),mZ(p.tail),mT(0,-.48,.32)));DL.forEach(([x,z],i)=>{const u=chain(r,mT(x,0,z),mX(p.l[i]));s(3+i,mm(u,mT(-x,-.43,-z)));s(7+i,chain(u,mT(0,-.18,0),mX(p.k[i]),mT(-x,-.25,-z)))});return out}
const HERO={skin:'#e2b79c',hair:'#3a2619',style:'tuft',top:'#6d2f2a',top2:'#5c2622',hood:1,long:1,pants:'#2f3642',shoe:'#8d8a84',eye:'#5b6b4a',stub:1,part:-1};
const CAST={hero:HERO,game:{...HERO,phones:1},
 dad:{skin:'#d6a586',hair:'#241a16',style:'short',beard:1,top:'#46524c',long:1,pants:'#5d5345',shoe:'#5a3a26',eye:'#5a3a20'},mum:{skin:'#e6bda5',hair:'#5a3524',style:'long',fem:1,top:'#9a8558',pants:'#39424f',shoe:'#e58b6b',eye:'#3f7a90',hl:.36},girl:{skin:'#e6bda5',hair:'#5a3524',style:'long',fem:1,dress:1,top:'#8c5a62',pants:'#8c5a62',shoe:'#ffffff',eye:'#3f7a90',head:1.36,hl:.36},boy:{skin:'#dcae92',hair:'#241a16',style:'short',short:1,top:'#4c6272',top2:'#ffffff',pants:'#6e6148',shoe:'#e0452f',eye:'#5a3a20',head:1.36}};

/* ============================================================
   5. SHADERS
   ============================================================ */
const H='#version 300 es\nprecision highp float;precision highp int;precision highp sampler2DShadow;\nfloat ss(float a,float b,float x){x=clamp((x-a)/(b-a),0.,1.);return x*x*(3.-2.*x);}\n';
const VS=sk=>H+`layout(location=0)in vec3 p;layout(location=1)in vec4 n;layout(location=2)in vec4 c;layout(location=3)in vec4 b;uniform mat4 uVP,uM;uniform float uT;${sk?'uniform mat4 uB[14];':''}out vec3 P,N,L;out vec3 C;flat out float m;
void main(){m=floor(c.a*255.+.5);C=c.rgb;L=p;vec4 w;vec3 nn;${sk?'mat4 A=uB[int(b.x*255.+.5)]*(1.-b.z)+uB[int(b.y*255.+.5)]*b.z;w=uM*A*vec4(p,1);nn=mat3(uM)*mat3(A)*n.xyz;':'w=uM*vec4(p,1);nn=mat3(uM)*n.xyz;'}
if(m==9.||m==24.){float k=m==24.?.028:.018*min(1.,p.y*.4);w.xz+=k*vec2(sin(uT*1.7+w.x*.9+w.z*.6)+.4*sin(uT*4.1+w.x*3.),sin(uT*1.3+w.z*.8));}
if(m==15.)w.z+=.03*sin(uT*1.3+w.x*5.+w.y*2.)*(1.-fract((w.y-.1)/2.9));P=w.xyz;N=nn;gl_Position=uVP*w;}`;
const SHF=H+`void main(){}`;
const NZ=`float h1(vec2 p){vec3 q=fract(p.xyx*.1031);q+=dot(q,q.yzx+33.33);return fract((q.x+q.y)*q.z);}
uniform sampler2D uN;float nz(vec2 p){return textureLod(uN,p,0.).r;}
uniform vec3 uSD,uSC,uZe,uHo,uGr;uniform float uT,uNi;
vec3 sky(vec3 d){float y=max(d.y,0.);vec3 c=mix(uHo,uZe,1.-exp(-y*3.2));float s=max(dot(d,uSD),0.);c+=uSC*(pow(s,900.)*6.+pow(s,24.)*.10+pow(s,5.)*.06);return c;}`;
const FS=H.replace('precision highp sampler2DShadow;','precision highp sampler2DShadow;precision highp sampler3D;')+`in vec3 P,N,L;in vec3 C;flat in float m;`+NZ+`uniform vec3 uE,uRC[7];uniform vec4 uRL[7];uniform mat4 uS;uniform sampler2DShadow uSa,uSb;uniform sampler2D uAt;uniform float uGl,uTv,uAm,uGi;uniform sampler3D uG0,uG1,uG2;uniform vec3 uMn,uSz;uniform vec4 uWn[7];uniform vec3 uTint;out vec4 o;
float sh(sampler2DShadow s,vec3 q,float r){float a=0.;float t0=h1(gl_FragCoord.xy)*6.28;for(int i=0;i<6;i++){float t=float(i)*2.4+t0,k=sqrt((float(i)+.5)/6.)*r;a+=texture(s,q+vec3(cos(t)*k,sin(t)*k,0.));}return a/6.;}
int room(vec3 p){if(p.z>.12||p.z<-7.7||abs(p.x)>6.62)return -1;if(p.z<-5.05)return(p.y>3.&&p.y<5.9&&p.x<-2.8&&p.x>-5.6)?3:-1;if(p.y<2.92)return p.y<.1?-1:p.x<-2.?0:p.x<2.?1:2;if(p.y<5.82)return p.x<-2.?3:p.x<2.?4:5;return abs(p.x)<4.&&p.y<10.-abs(p.x)*.6?6:-1;}
vec3 bump(vec3 n,float h){vec3 a=dFdx(P),b=dFdy(P),r1=cross(b,n),r2=cross(n,a);float t=dot(a,r1);return normalize(abs(t)*n-sign(t)*(dFdx(h)*r1+dFdy(h)*r2));}
void main(){vec3 n=normalize(N),V=normalize(uE-P);int M=int(m+.5);if((M==9||M==15)&&dot(n,V)<0.)n=-n;vec3 a=C*C;float ro=.75,sp=.04,em=0.,tr=0.;vec3 q=abs(n);vec2 u=q.y>.6?P.xz:q.x>.6?P.zy:P.xy;float fw=length(fwidth(u));
if(M==0){a*=.95+.1*nz(u*.35);ro=.7;}
else if(M==1){float g=nz(vec2(L.x*.9+L.z*.9,L.y*.12+L.x*.05)*1.3+.1),k=nz(vec2((L.x+L.z)*.18,L.y*2.2));a*=.72+.34*k+.2*g;ro=.45;}
else if(M==2){float w=.13;float r=floor(P.z/w);float x=P.x+h1(vec2(r,3.))*3.;float s=floor(x/1.3);float t=h1(vec2(r,s));a*=.68+.42*t;a*=.8+.36*nz(vec2(x*.22+t,P.z*2.3));vec2 e=vec2(fract(x/1.3)*1.3,fract(P.z/w)*w);float l=min(min(e.x,1.3-e.x),min(e.y,w-e.y));a*=mix(1.,.45+.55*ss(0.,.005,l),ss(.05,.01,fw));ro=.33;}
else if(M==3){vec2 g=u/(q.y>.6?.34:.16);vec2 f=abs(fract(g)-.5);float l=ss(.47,.49,max(f.x,f.y));if(q.y>.6&&a.r>a.b*1.05)a*=mix(1.,.52,mod(floor(g.x)+floor(g.y),2.));a*=.94+.1*h1(floor(g));a=mix(a,vec3(.82,.8,.76),l*ss(.06,.01,fw));ro=mix(.14,.7,l);sp=.05;}
else if(M==4){float g=.5+.5*sin(L.x*520.)*sin(L.y*520.+L.z*520.);a*=mix(1.,.86+.2*g,ss(.006,.0015,fw));a*=.92+.14*nz(L.xy*.8+L.z*.6);ro=.95;sp=.02;}
else if(M==5){ro=.24;sp=.75;}
else if(M==6){ro=.13;sp=.05;}
else if(M==7){em=1.;}
else if(M==8||M==24||M==25){float g=nz(P.xz*.021),h=nz(P.xz*.13+.4),k=nz(P.xz*.9);if(M==8)a=mix(vec3(.105,.225,.045),vec3(.23,.38,.085),g*.55+h*.35+k*.2);else a*=.72+.6*g;ro=.9;tr=.35;}
else if(M==9){tr=.55;ro=.6;}
else if(M==10){vec2 g=vec2(P.z*4.2,abs(P.x)*3.6);g.x+=.5*mod(floor(g.y),2.);vec2 f=fract(g);a*=.72+.42*h1(floor(g));a*=mix(1.,.5+.5*ss(0.,.25,f.y)*ss(0.,.09,min(f.x,1.-f.x)),ss(.3,.05,fwidth(P.z*4.2)));ro=.6;}
else if(M==11){float f=fract(P.y*5.);a*=.8+.2*ss(0.,.16,f);ro=.8;}
else if(M==12){ro=.48;sp=.035;}
else if(M==13){a*=.72+.5*nz(vec2(L.x*2.4+L.z*1.2,L.y*.35+L.z*.2));ro=.42;}
else if(M==14){a*=.78+.36*nz(u*.6);a*=.9+.16*nz(u*2.7);ro=.85;}
else if(M==15){tr=.75;ro=.9;}
else if(M==16){float s=ss(.4,.5,abs(fract(u.x*4.)-.5)*2.);a*=.93+.09*s;}
else if(M==17){vec2 g=L.xz*5.;float s=step(.5,fract(g.x+abs(fract(g.y)-.5)*1.2));a=mix(a,vec3(.85,.76,.6),s*.34);a*=.75+.4*nz(L.xz*3.7);ro=1.;sp=.01;}
else if(M==18){vec2 g=u/.2;vec2 f=abs(fract(g)-.5);a=mix(a*(.86+.2*h1(floor(g))),vec3(.9),ss(.45,.49,max(f.x,f.y))*.6);vec2 w=P.xz*.13;float c1=nz(w+vec2(uT*.012,uT*.009)),c2=nz(w*1.3-vec2(uT*.011,-uT*.008)+.4);float ca=pow(max(0.,1.-abs(c1-c2)*2.2),9.);a*=vec3(.42,.86,.95);a+=vec3(.55,.8,.75)*ca*.55*(1.-uNi*.6);ro=.6;}
else if(M==19){float v=nz(u*.32+nz(u*.2)*.4);a*=mix(1.,.74,ss(.46,.5,v)*ss(.56,.51,v));ro=.12;}
else if(M==22||M==23){int k=int(C.b*255.+.5);vec2 t=(vec2(float(k%4),float(k/4))+clamp(C.rg,.004,.996))/4.;a=texture(uAt,t).rgb;a*=a;if(M==23){em=.95;if(k==0)a*=.8+.35*uTv;}ro=.35;}
float hg=0.;vec2 lq=vec2(L.x+L.z*.71,L.y+L.z*.23);
if(M==0||M==16){hg=.0016*nz(u*.55)+.0005*nz(u*3.1);float st=nz(u*.11+.2)*.6+nz(u*.43)*.4;a*=mix(.62,1.06,ss(.2,.62,st));}
else if(M==1){hg=.0011*nz(vec2((L.x+L.z)*.4,L.y*3.));a*=mix(.7,1.05,ss(.25,.6,nz(lq*.31)));}
else if(M==2){hg=.0009*nz(vec2(P.x*.35,P.z*2.6));float w=nz(P.xz*.23);a*=mix(.62,1.,ss(.25,.6,w));ro=mix(.24,.55,ss(.35,.7,nz(P.xz*.61)));}
else if(M==3){hg=.0004*nz(u*.7);a*=mix(.72,1.,ss(.25,.6,nz(u*.29)));}
else if(M==4){hg=.013*nz(lq*vec2(.42,.27))+.0045*nz(lq*vec2(1.3,.8)+.3)+.0004*sin(lq.x*900.)*sin(lq.y*900.)*ss(.0022,.0006,fw);a*=.82+.3*nz(lq*.9);}
else if(M==5){hg=.0003*nz(lq*2.);a*=mix(.55,1.,ss(.3,.6,nz(lq*.9)));ro=mix(.2,.5,nz(lq*1.7));}
else if(M==12){hg=.00012*nz(lq*9.)+.00008*nz(lq*21.);a*=.93+.12*nz(lq*2.6);}
else if(M==13){hg=.0006*nz(vec2(lq.x*7.,lq.y*.9));ro=.62;}
else if(M==14||M==17)hg=.004*nz(u*2.3);
if(hg!=0.)n=bump(n,hg);q=abs(n);
a*=uTint;float nv=max(dot(n,V),0.);int r=room(P+n*.07);float nl=dot(n,uSD);
vec4 Q=uS*vec4(P+n*(.03+.03*(1.-max(nl,0.))),1);vec3 s3=Q.xyz*.5+.5;float S=1.;if(all(greaterThan(s3,vec3(0.)))&&all(lessThan(s3,vec3(1.)))){s3.z-=.0006;float rr=M==9||M==24?.0016:.0007;S=sh(uSa,s3,rr)*sh(uSb,s3,rr*1.2);}
float wr=M==12?.28:M==4?.12:0.;float D=max((nl+wr)/(1.+wr),0.);vec3 sun=uSC*S;vec3 li=sun*D;if(M==12)li+=sun*vec3(.25,.05,.02)*ss(-.3,.2,nl)*ss(.5,.1,nl);li+=sun*tr*(.35+.65*max(-dot(V,uSD),0.))*max(-nl*.5+.5,0.);
vec3 am,rf,sL=vec3(0),gr=vec3(0);vec3 R=reflect(-V,n);
if(r<0){am=mix(uGr,uZe*.75+uHo*.45,n.y*.5+.5);rf=R.y>0.?sky(R):uGr*.7;if(P.y<0.&&P.z>3.)am*=1.15;}
else{float dp=ss(-5.5,.3,P.z);vec4 wn=uWn[r];vec3 wd=vec3(wn.xy,-4.95)-P;float wl=length(wd);vec3 wc=(uHo*.6+uZe*.6)*(1.+.12*uSC);li+=wc*uAm*5.5*max(dot(n,wd/wl)*.75+.25,0.)*ss(-.1,.5,-wd.z/wl)/(1.+wl*wl*.55);am=(uZe*.4+uHo*.5)*uAm*.42*(.75+.25*n.y);if(uGi>0.){li-=wc*uAm*5.5*max(dot(n,wd/wl)*.75+.25,0.)*ss(-.1,.5,-wd.z/wl)/(1.+wl*wl*.55);vec3 gu=(P+n*.17-uMn)/uSz;gu.z=max(gu.z,.1);vec4 A=texture(uG0,gu),B=texture(uG1,gu),G=texture(uG2,gu);am=max(vec3(A.x+dot(A.yzw,n)*.9,B.x+dot(B.yzw,n)*.9,G.x+dot(G.yzw,n)*.9),0.)+uAm*.012;gr=max(vec3(A.x+dot(A.yzw,R),B.x+dot(B.yzw,R),G.x+dot(G.yzw,R)),0.);}vec4 l=uRL[r];vec3 d=l.xyz-P;float ds=length(d);float at=1./(1.+ds*ds*.32);li+=uRC[r]*l.w*at*(max(dot(n,d/ds),0.)*1.15+.07);if(uGi<=0.)am+=uRC[r]*l.w*.03;{vec3 hv=normalize(V+d/ds);float hh=max(dot(n,hv),0.),a2=ro*ro;a2*=a2;float dq=hh*hh*(a2-1.)+1.;sL=uRC[r]*l.w*at*min(a2/(3.14*dq*dq),14.)*max(dot(n,d/ds),0.);}rf=(uGi>0.?gr:am*1.4)+uRC[r]*l.w*pow(max(dot(R,d/ds),0.),30.)*1.2;if(R.z<-.02&&P.z>-4.95){vec2 hp=(P+R*((-4.98-P.z)/R.z)).xy;vec2 dd=abs(hp-wn.xy)-wn.zw;float bl=.05+ro*(-4.98-P.z)/R.z*.7;rf+=wc*2.4*ss(bl,-bl,dd.x)*ss(bl,-bl,dd.y);}if(r==2)li+=vec3(.45,.55,1.)*uTv*1.1/(1.+dot(P-vec3(5.6,1.2,-3.8),P-vec3(5.6,1.2,-3.8))*.5);}
vec3 F=vec3(sp+(1.-sp)*pow(1.-nv,5.)*(1.-ro));if(M==5)F=a*(.7+.3*pow(1.-nv,4.));vec3 h=normalize(V+uSD);float nh=max(dot(n,h),0.),al=ro*ro,dn=nh*nh*(al*al-1.)+1.;vec3 spc=F*min(al*al/(3.14*dn*dn),18.)*.6*sun*max(nl,0.)+F*sL*.5;
vec3 c=a*(li+am)*(M==5?.35:1.)+spc+rf*F*(1.-ro*.6);if(M==4||M==13||M==12)c+=a*(am+sun*.12)*pow(1.-nv,3.)*.7;
if(em>0.)c=M==23?a*(1.5+.4*uNi):a*(1.2+uGl*2.4);if(r<0&&M!=7){float fg=1.-exp(-max(length(uE-P)-9.,0.)*.02);c=mix(c,uHo,fg);}float rl=(M==2||M==3||M==19||M==6)&&n.y>.9&&r>=0?(1.-ro)*(.05+.95*pow(1.-nv,4.)):0.;o=vec4(c,rl);}`;
const QV=H+`layout(location=0)in vec2 q;out vec2 v;void main(){v=q;gl_Position=vec4(q,.99999,1);}`;
const SKF=H+`in vec2 v;`+NZ+`uniform vec3 uX,uY,uZ;uniform vec4 uL;out vec4 o;void main(){vec2 r=(v+uL.zw)*uL.xy;vec3 d=normalize(uX*r.x+uY*r.y-uZ);vec3 c=sky(d);float y=d.y;if(y>0.){vec2 p=d.xz/(y+.16)*.055+uT*.0006;float n=nz(p)*.55+nz(p*2.1+.3)*.3+nz(p*5.3)*.15;float a=ss(.5,.72,n)*ss(.0,.16,y);float l=ss(.5,.9,nz(p+uSD.xz*.012)*.55+nz(p*2.1+.3)*.3+.12);c=mix(c,mix(uHo*1.15+uSC*.1,uHo*.8+uZe*.3,l),a*.88);if(uNi>.5){vec2 g=d.xz/(1.+y)*60.;vec2 id=floor(g);float h=h1(id);vec2 f=fract(g)-.2-.6*vec2(h1(id+3.),h1(id+7.));c+=step(.8,h)*ss(.09,.0,length(f))*(1.-a)*(.6+.4*sin(uT*2.+h*40.));}}
float az=atan(d.x,-d.z)*.16;for(int i=0;i<2;i++){float f=float(i);float hh=(.045-.022*f)+.05*nz(vec2(az*(1.+f)+f*.37,.3+f*.2));c=mix(c,mix(uGr*vec3(.7,1.,.75)*1.5,uHo,.72-.3*f),ss(hh+.0015,hh-.0015,y));}o=vec4(c,0);}`;
const PV=H+`layout(location=0)in vec4 p;layout(location=1)in vec4 c;uniform mat4 uVP;uniform float uK;out vec4 k;void main(){gl_Position=uVP*vec4(p.xyz,1);gl_PointSize=max(1.,abs(p.w)*uK/gl_Position.w);k=vec4(c.rgb,p.w<0.?-c.a:c.a);}`;
const PF=H+`in vec4 k;out vec4 o;void main(){vec2 p=gl_PointCoord*2.-1.;float a=k.a<0.?step(abs(p.y),.55):ss(1.,.35,length(p));o=vec4(k.rgb,a*abs(k.a));}`;
const AO=H+`in vec2 v;uniform sampler2D uD;uniform vec4 uL;uniform vec2 uNF,uPx;out vec4 o;float Z(vec2 t){float d=texture(uD,t).r*2.-1.;return 2.*uNF.x*uNF.y/(uNF.y+uNF.x-d*(uNF.y-uNF.x));}vec3 V(vec2 t){float z=Z(t);return vec3((t*2.-1.+uL.zw)*uL.xy*z,-z);}
void main(){vec2 t=v*.5+.5;vec3 p=V(t);if(-p.z>70.){o=vec4(1);return;}vec3 a=V(t+vec2(uPx.x,0))-p,b=p-V(t-vec2(uPx.x,0)),c=V(t+vec2(0,uPx.y))-p,d=p-V(t-vec2(0,uPx.y));vec3 n=normalize(cross(abs(a.z)<abs(b.z)?a:b,abs(c.z)<abs(d.z)?c:d));float R=.55,s=0.;float r0=fract(52.98*fract(dot(gl_FragCoord.xy,vec2(.0671,.00584))))*6.283;vec2 k=R/(uL.xy*-p.z)*.5;for(int i=0;i<12;i++){float f=(float(i)+.6)/12.,g=r0+float(i)*2.4;vec3 q=V(t+vec2(cos(g),sin(g))*k*f)-p;float l=dot(q,q);s+=max(dot(q,n)/sqrt(l+1e-5)-.12-.006*-p.z/sqrt(l+1e-4),0.)*ss(R*R*1.6,0.,l);}o=vec4(vec3(clamp(1.-s/12.*2.1,0.,1.)),1);}`;
const DN=H+`in vec2 v;uniform sampler2D uSr;uniform vec2 uP;uniform float uF;out vec4 o;void main(){vec2 u=v*.5+.5;vec3 c=vec3(0);for(int i=0;i<4;i++)c+=min(texture(uSr,u+vec2(i<2?-1.:1.,i%2==0?-1.:1.)*uP).rgb,vec3(8.));c/=4.;if(uF>0.){float l=max(c.r,max(c.g,c.b));c*=ss(1.5,3.4,l);}o=vec4(c,1);}`;
/* rayons de lumière dans la poussière : marche dans la carte d'ombre */
const VL=H+`in vec2 v;uniform sampler2D uD,uN;uniform sampler2DShadow uSa;uniform mat4 uS;uniform vec3 uE,uX,uY,uZ,uSD,uSC;uniform vec4 uL;uniform vec2 uNF;uniform float uT,uV;out vec4 o;void main(){vec2 t=v*.5+.5;float d=texture(uD,t).r*2.-1.;float z=min(2.*uNF.x*uNF.y/(uNF.y+uNF.x-d*(uNF.y-uNF.x)),9.);vec2 r=(v+uL.zw)*uL.xy;vec3 w=uX*r.x+uY*r.y-uZ;float j=fract(52.98*fract(dot(gl_FragCoord.xy,vec2(.0671,.00584))));float a=0.;for(int i=0;i<18;i++){vec3 p=uE+w*z*(float(i)+j)/18.;if(p.z<-4.85)break;vec4 q=uS*vec4(p,1);vec3 s=q.xyz*.5+.5;s.z-=.001;a+=texture(uSa,s)*(.45+1.1*textureLod(uN,p.xy*.11+p.zx*.07+vec2(uT*.006,-uT*.004),0.).r);}float c=dot(normalize(w),uSD);float ph=.10/pow(1.25-1.*c,1.3)+.04;o=vec4(uSC*a/18.*z*ph*uV*.3,1);}`;
const CP=H+`in vec2 v;uniform sampler2D uSr,uAo,uD,uVl;uniform vec2 uP,uNF;uniform vec4 uL;uniform vec3 uUp;float Z(vec2 t){float d=texture(uD,t).r*2.-1.;return 2.*uNF.x*uNF.y/(uNF.y+uNF.x-d*(uNF.y-uNF.x));}vec3 V(vec2 t){float z=Z(t);return vec3((t*2.-1.+uL.zw)*uL.xy*z,-z);}out vec4 o;void main(){vec2 u=v*.5+.5;vec3 c=texture(uSr,u).rgb;float z0=texture(uD,u).r,a=0.,w=0.;vec3 l=vec3(0);for(int y=-1;y<=2;y++)for(int x=-1;x<=2;x++){vec2 t=u+(vec2(x,y)-.5)*uP;float k=exp(-abs(texture(uD,t).r-z0)*900.)+.001;a+=texture(uAo,t).r*k;l+=texture(uVl,t).rgb*k;w+=k;}a/=w;c*=mix(vec3(.05,.045,.05),vec3(1),a);float rl=texture(uSr,u).a;if(rl>.012){vec3 p=V(u),d=reflect(normalize(p),uUp);float j=fract(52.98*fract(dot(gl_FragCoord.xy,vec2(.0671,.00584)))),t=0.,sp=.05,pt=0.;for(int i=0;i<34;i++){pt=t;t+=sp*(.6+.8*j);sp*=1.09;vec3 q=p+d*t;if(q.z>-.08)break;vec2 s=(q.xy/(-q.z)/uL.xy-uL.zw)*.5+.5;if(s.x<0.||s.x>1.||s.y<0.||s.y>1.)break;float df=-q.z-Z(s);if(df>.01&&df<.16+sp*1.2){for(int k=0;k<5;k++){float m=(pt+t)*.5;q=p+d*m;s=(q.xy/(-q.z)/uL.xy-uL.zw)*.5+.5;if(-q.z>Z(s))t=m;else pt=m;}vec2 ed=ss(0.,.08,min(s.x,1.-s.x))*vec2(ss(0.,.08,min(s.y,1.-s.y)),1);c+=min(texture(uSr,s).rgb,vec3(5.))*rl*ed.x*exp(-t*.45)*1.6;break;}}}
o=vec4(c+l/w,1);}`;
const CO=H+`in vec2 v;uniform sampler2D uSr,uBl,uD;uniform vec2 uNF,uPx;uniform float uW,uT,uFd,uAp,uAs,uCo;out vec4 o;float Z(vec2 t){float d=texture(uD,t).r*2.-1.;return 2.*uNF.x*uNF.y/(uNF.y+uNF.x-d*(uNF.y-uNF.x));}float K(float z){return min(abs(1.-uFd/z)*uAp,1.);}
void main(){vec2 u=v*.5+.5;float z=Z(u),k0=K(z);vec3 c=texture(uSr,u).rgb;float w=1.;float mx=11.;float r0=fract(52.98*fract(dot(gl_FragCoord.xy,vec2(.0671,.00584))))*6.28;for(int i=0;i<30;i++){float t=float(i)*2.39996+r0,r=sqrt((float(i)+.5)/30.)*mx;vec2 q=u+vec2(cos(t),sin(t))*r*uPx;float zz=Z(q),k=K(zz);if(zz>z)k=min(k,k0*1.6);float m=ss(r-1.5,r+1.5,k*mx);vec3 s=min(texture(uSr,q).rgb,vec3(3.5));m*=1.+.35*min(max(s.r,s.g),4.);c+=s*m;w+=m;}c/=w;
c+=texture(uBl,u).rgb*.13;vec2 e=v*vec2(min(uAs,1.),min(1./uAs,1.));c*=1.-dot(e,e)*.42;c*=uCo;c=c*(2.51*c+.03)/(c*(2.43*c+.59)+.14);c=pow(clamp(c,0.,1.),vec3(.4545));float g=dot(c,vec3(.3,.59,.11));c=mix(vec3(g),c,.9);c+=mix(vec3(-.012,.004,.02),vec3(.022,.008,-.018),ss(.1,.75,g));c=mix(c,vec3(0),uW);float n=fract(sin(dot(gl_FragCoord.xy,vec2(12.9,78.2))+uT)*43758.5)-.5;o=vec4(c+n*.045*(1.-g*.6),1);}`;

/* ============================================================
   LANCER DE RAYONS — la maison est découpée en voxels, puis des milliers de sondes
   lancent des rayons à chaque image : lumière directe, rebonds successifs, ciel
   ============================================================ */
const VN=[136,100,58],GN=[42,30,18],MN=[-6.9,-.05,-5.4],SZ=[13.8,10.15,5.75];
const GIH=H.replace('precision highp sampler2DShadow;','precision highp sampler2DShadow;precision highp sampler3D;');
const GIF=GIH+`uniform sampler3D uVx,uG0,uG1,uG2;uniform sampler2DShadow uSa;uniform mat4 uS;uniform vec3 uRC[7];uniform vec4 uRL[7];uniform vec3 uMn,uSz,uGn,uVn;uniform float uLy,uK,uSd;`+NZ+`layout(location=0)out vec4 o0;layout(location=1)out vec4 o1;layout(location=2)out vec4 o2;
int room(vec3 p){if(p.y<2.92)return p.x<-2.?0:p.x<2.?1:2;if(p.y<5.82)return p.x<-2.?3:p.x<2.?4:5;return 6;}
vec3 trace(vec3 p,vec3 d){vec3 cs=uSz/uVn,q=(p-uMn)/cs,id=floor(q),st=sign(d),iv=1./max(abs(d),1e-5),tm=(st*(id+.5-q)+.5)*iv,n=vec3(0);bool fr=false;float t=0.;for(int i=0;i<150;i++){if(any(lessThan(id,vec3(0)))||any(greaterThanEqual(id,uVn)))return d.y>0.?sky(d):uGr*.6;vec4 v=texelFetch(uVx,ivec3(id),0);if(v.a<.25)fr=true;else if(fr||i>5){vec3 h=p+d*t*cs+n*.07;vec3 a=v.rgb*v.rgb;if(v.a>.75)return a*2.;vec4 s=uS*vec4(h,1);vec3 c=s.xyz*.5+.5;c.z-=.002;vec3 l=uSC*max(dot(n,uSD),0.)*texture(uSa,c);vec4 r=uRL[room(h)];vec3 g=r.xyz-h;float ds=length(g);l+=uRC[room(h)]*r.w*(max(dot(n,g/ds),0.)*1.15+.05)/(1.+ds*ds*.32);vec3 u=(h+n*.12-uMn)/uSz;vec4 A=texture(uG0,u),B=texture(uG1,u),C=texture(uG2,u);l+=max(vec3(A.x+dot(A.yzw,n),B.x+dot(B.yzw,n),C.x+dot(C.yzw,n)),0.);return min(a*l,vec3(8.));}
if(tm.x<tm.y&&tm.x<tm.z){t=tm.x;tm.x+=iv.x;id.x+=st.x;n=vec3(-st.x,0,0);}else if(tm.y<tm.z){t=tm.y;tm.y+=iv.y;id.y+=st.y;n=vec3(0,-st.y,0);}else{t=tm.z;tm.z+=iv.z;id.z+=st.z;n=vec3(0,0,-st.z);}}return vec3(0);}
void main(){vec3 g=vec3(gl_FragCoord.xy,uLy+.5),p=uMn+g/uGn*uSz;vec4 A=vec4(0),B=A,C=A;float a0=h1(g.xy+g.z*17.+uSd)*6.283,z0=h1(g.yx*1.3+g.z*7.+uSd*1.7);for(int i=0;i<14;i++){float z=1.-2.*fract((float(i)+z0)/14.),a=a0+float(i)*2.39996,r=sqrt(max(0.,1.-z*z));vec3 d=normalize(vec3(cos(a)*r,z,sin(a)*r)+1e-4);vec3 c=trace(p,d*1.);vec4 b=vec4(1.,2.*d);A+=c.r*b;B+=c.g*b;C+=c.b*b;}ivec3 q=ivec3(gl_FragCoord.xy,int(uLy));o0=mix(texelFetch(uG0,q,0),A/14.,uK);o1=mix(texelFetch(uG1,q,0),B/14.,uK);o2=mix(texelFetch(uG2,q,0),C/14.,uK);}`;
function voxels(b){const v=new Uint8Array(VN[0]*VN[1]*VN[2]*4),I=b.i,p=b.p,c=b.c;for(let i=0;i<I.length;i+=3){const A=I[i],B=I[i+1],C=I[i+2],m=c[C*4+3];if(m==9||m==15||m==8||m>=24)continue;const ax=p[A*3],ay=p[A*3+1],az=p[A*3+2];if(az<-6.5)continue;const ux=p[B*3]-ax,uy=p[B*3+1]-ay,uz=p[B*3+2]-az,wx=p[C*3]-ax,wy=p[C*3+1]-ay,wz=p[C*3+2]-az,n=min(120,Math.ceil(max(hypot(ux,uy,uz),hypot(wx,wy,wz),hypot(ux-wx,uy-wy,uz-wz))/.075));for(let s=0;s<=n;s++)for(let t=0;t<=n-s;t++){const x=(ax+(ux*s+wx*t)/n-MN[0])/SZ[0]*VN[0]|0,y=(ay+(uy*s+wy*t)/n-MN[1])/SZ[1]*VN[1]|0,z=(az+(uz*s+wz*t)/n-MN[2])/SZ[2]*VN[2]|0;if(x<0||y<0||z<0||x>=VN[0]||y>=VN[1]||z>=VN[2])continue;const o=(z*VN[1]*VN[0]+y*VN[0]+x)*4;if(m==22||m==23){v[o]=v[o+1]=v[o+2]=110}else{v[o]=c[C*4]*.86;v[o+1]=c[C*4+1]*.86;v[o+2]=c[C*4+2]*.86}if(v[o+3]<200)v[o+3]=m==7?255:128}}return v}
function initGI(b){if(!R.hdr)return;const t3=(f,d,sz,li)=>{const t=gl.createTexture();gl.bindTexture(gl.TEXTURE_3D,t);gl.texStorage3D(gl.TEXTURE_3D,1,f,...sz);if(d)gl.texSubImage3D(gl.TEXTURE_3D,0,0,0,0,...sz,gl.RGBA,gl.UNSIGNED_BYTE,d);for(const k of[gl.TEXTURE_MIN_FILTER,gl.TEXTURE_MAG_FILTER])gl.texParameteri(gl.TEXTURE_3D,k,li?gl.LINEAR:gl.NEAREST);for(const k of[gl.TEXTURE_WRAP_S,gl.TEXTURE_WRAP_T,gl.TEXTURE_WRAP_R])gl.texParameteri(gl.TEXTURE_3D,k,gl.CLAMP_TO_EDGE);return t};
 R.vx=t3(gl.RGBA8,voxels(b),VN,0);R.gs=[0,1].map(()=>[0,1,2].map(()=>t3(gl.RGBA16F,null,GN,1)));R.gf=gl.createFramebuffer();R.gk=0;R.gl_=0;R.gi=1;
 gl.bindFramebuffer(gl.FRAMEBUFFER,R.gf);for(const s of R.gs)for(let z=0;z<GN[2];z++){s.forEach((t,i)=>gl.framebufferTextureLayer(gl.FRAMEBUFFER,gl.COLOR_ATTACHMENT0+i,t,0,z));gl.drawBuffers([0,1,2].map(i=>gl.COLOR_ATTACHMENT0+i));if(gl.checkFramebufferStatus(gl.FRAMEBUFFER)!=gl.FRAMEBUFFER_COMPLETE){R.gi=0;return}gl.clearColor(0,0,0,0);gl.clear(gl.COLOR_BUFFER_BIT)}}
const t3b=(n,t)=>{gl.activeTexture(gl.TEXTURE0+n);gl.bindTexture(gl.TEXTURE_3D,t);return n};
function trace(com,layers){if(!R.gi)return;gl.disable(gl.DEPTH_TEST);gl.disable(gl.BLEND);gl.bindFramebuffer(gl.FRAMEBUFFER,R.gf);gl.viewport(0,0,GN[0],GN[1]);use(R.gip);while(layers--){const s=R.gs[0],d=R.gs[1];d.forEach((t,i)=>gl.framebufferTextureLayer(gl.FRAMEBUFFER,gl.COLOR_ATTACHMENT0+i,t,0,R.gl_));U({...com,uN:tex(0,R.noise),uSa:tex(1,R.sa.t),uVx:t3b(7,R.vx),uG0:t3b(4,s[0]),uG1:t3b(5,s[1]),uG2:t3b(6,s[2]),uMn:MN,uSz:SZ,uGn:GN,uVn:VN,uLy:R.gl_,uSd:rnd()*97,uK:max(.045,1/(R.gk+1))});full();if(++R.gl_>=GN[2]){R.gl_=0;R.gk++;R.gs.reverse()}}}

/* ============================================================
   6. MOTEUR 3D MAISON — WebGL2, zéro librairie
   ============================================================ */
let gl,R={},ready=false;
const S={at:0,to:0,mode:'act',T:0,t0:0,q:1,yaw:0,pit:0,ty:0,tp:0,z:1,zt:1,land:0,w:1,time:0,ch:true,lamp:[1,1,1,1,1,1,1],lv:[1,1,1,1,1,1,1],fr:0,frT:0};
let P;const use=p=>{P=p;gl.useProgram(p.p)};
function U(o){for(const k in o){const u=P.u[k];if(!u)continue;const v=o[k],l=u.l;switch(u.t){case gl.FLOAT:gl.uniform1f(l,v);break;case gl.FLOAT_VEC2:gl.uniform2fv(l,v);break;case gl.FLOAT_VEC3:gl.uniform3fv(l,v);break;case gl.FLOAT_VEC4:gl.uniform4fv(l,v);break;case gl.FLOAT_MAT4:gl.uniformMatrix4fv(l,false,v);break;default:gl.uniform1i(l,v)}}}
const tex=(n,t)=>{gl.activeTexture(gl.TEXTURE0+n);gl.bindTexture(gl.TEXTURE_2D,t);return n},full=()=>{gl.bindVertexArray(R.quad);gl.drawArrays(gl.TRIANGLE_STRIP,0,4)},els=m=>{gl.bindVertexArray(m.v);gl.drawElements(gl.TRIANGLES,m.n,gl.UNSIGNED_INT,0)};
const par=(f,w)=>{for(const k of[gl.TEXTURE_MIN_FILTER,gl.TEXTURE_MAG_FILTER])gl.texParameteri(gl.TEXTURE_2D,k,f);for(const k of[gl.TEXTURE_WRAP_S,gl.TEXTURE_WRAP_T])gl.texParameteri(gl.TEXTURE_2D,k,w)};
function mesh(b){const v=gl.createVertexArray();gl.bindVertexArray(v);const f=(d,l,n,t,nm)=>{gl.bindBuffer(gl.ARRAY_BUFFER,gl.createBuffer());gl.bufferData(gl.ARRAY_BUFFER,d,gl.STATIC_DRAW);gl.enableVertexAttribArray(l);gl.vertexAttribPointer(l,n,t,nm,0,0)};f(new Float32Array(b.p),0,3,gl.FLOAT,false);f(new Int8Array(b.n),1,4,gl.BYTE,true);f(new Uint8Array(b.c),2,4,gl.UNSIGNED_BYTE,true);f(new Uint8Array(b.b),3,4,gl.UNSIGNED_BYTE,true);gl.bindBuffer(gl.ELEMENT_ARRAY_BUFFER,gl.createBuffer());gl.bufferData(gl.ELEMENT_ARRAY_BUFFER,new Uint32Array(b.i),gl.STATIC_DRAW);gl.bindVertexArray(null);return{v,n:b.i.length}}
/* planche d'images : écrans, tableaux, posters */
function atlas(){const s=256,c=el('canvas');c.width=c.height=1024;const g=c.getContext('2d'),cell=(k,f)=>{g.save();g.translate(k%4*s,(k/4|0)*s);g.beginPath();g.rect(0,0,s,s);g.clip();f();g.restore()},bg=(...cs)=>{const a=g.createLinearGradient(0,0,s,s);cs.forEach((q,i)=>a.addColorStop(i/(cs.length-1||1),q));g.fillStyle=a;g.fillRect(0,0,s,s)},R_=(c,x,y,w,h)=>{g.fillStyle=c;g.fillRect(x,y,w,h)},Ci=(c,x,y,r)=>{g.fillStyle=c;g.beginPath();g.arc(x,y,r,0,7);g.fill()};
 const lg=(n,z,x,y,col='#fff',sy=1)=>{g.save();g.translate(x-z/2,y-z*sy/2);g.scale(z/24,z/24*sy);g.fillStyle=col;g.fill(new Path2D(LOGO[n]),n=='YouTube'?'evenodd':'nonzero');g.restore()};
 cell(0,()=>{bg('#2b1055','#7a1f4f','#d8432f');for(let i=0;i<5;i++)Ci('rgba(255,255,255,.08)',40+i*50,200-i*30,60);lg('YouTube',120,128,112,'#fff',1.75);R_('rgba(255,255,255,.35)',18,232,220,7);R_('#ff2d3c',18,232,96,7);Ci('#ff2d3c',114,235,9)});
 cell(1,()=>{bg('#1a0b33','#5b22c0');R_('#120726',178,0,78,256);for(let i=0;i<13;i++){R_(['#ff8fc0','#8fd0ff','#ffd24a','#9dffb0'][i%4],186,12+i*19,20,6);R_('#b9a8dd',210,12+i*19,18+(i*7)%26,6)}lg('Twitch',86,89,116,'#fff',1.75);R_('#ff2d3c',12,14,38,18)});
 cell(2,()=>{bg('#0b2d3a','#12566b');for(let i=0;i<9;i++)R_(i%2?'#1f8a70':'#2bb08c',i*30,170-((i*47)%60),28,140);Ci('#ffd24a',190,60,22);R_('#ff5a4d',90,150,22,34);Ci('#ffd9b0',101,140,14);R_('#fff',12,14,90,8);R_('#4dff88',12,14,64,8)});
 cell(3,()=>{bg('#0b0c10','#1b1d26');lg('X',120,128,92);R_('#3a3d4a',30,180,196,9);R_('#3a3d4a',30,200,150,9);R_('#3a3d4a',30,220,176,9)});
 cell(4,()=>{bg('#0c0c12','#191924');lg('TikTok',150,122,124,'#25f4ee');lg('TikTok',150,134,132,'#fe2c55');lg('TikTok',150,128,128)});
 cell(5,()=>{bg('#ffb36b','#ff7a6b','#6b4a9e');Ci('#ffe9b0',128,120,40);g.fillStyle='#3a2a66';g.beginPath();for(const[x,y]of[[0,256],[0,170],[70,110],[130,175],[190,95],[256,170],[256,256]])g.lineTo(x,y);g.fill()});
 cell(6,()=>{bg('#f3ead6','#f3ead6');Ci('#e0683e',100,90,52);Ci('#2f5d73',160,150,60);R_('#e0b04b',50,150,70,70);g.strokeStyle='#20283d';g.lineWidth=5;g.beginPath();g.moveTo(30,220);g.bezierCurveTo(90,60,160,260,226,40);g.stroke()});
 cell(7,()=>{bg('#f7f3ea','#f7f3ea');g.strokeStyle='#3e7d5a';g.lineWidth=6;g.beginPath();g.moveTo(128,236);g.lineTo(128,50);g.stroke();g.fillStyle='#5c9a6a';for(let i=0;i<5;i++)for(const s of[-1,1]){g.beginPath();g.ellipse(128+s*36,200-i*34,36,13,-s*.6,0,7);g.fill()}});
 cell(8,()=>{bg('#9fd8ff','#e9f6ff');R_('#2f7fb0',0,150,256,106);Ci('#fff4c0',200,56,24);g.fillStyle='#fff';g.beginPath();g.moveTo(100,150);g.lineTo(100,60);g.lineTo(160,150);g.fill();R_('#c2473d',80,152,90,18)});
 cell(9,()=>{bg('#fbe9ef','#ffd0dc');for(const[x,h,c]of[[70,150,'#3f7a70'],[118,135,'#f0c44c'],[166,85,'#ff7fa5'],[208,95,'#3f9bd0']]){R_(c,x-17,236-h*.7,34,h);Ci('#f2c4a0',x,222-h*.7,20);g.fillStyle='#4a2a18';g.beginPath();g.arc(x,218-h*.7,21,PI,0);g.fill()}});
 cell(10,()=>{bg('#20283d','#20283d');Ci('#f0c44c',128,128,70);Ci('#20283d',156,110,62)});
 cell(11,()=>{bg('#fff','#fff');g.strokeStyle='#1d1f26';g.lineWidth=10;g.beginPath();g.arc(128,128,112,0,7);g.stroke();for(let i=0;i<12;i++){const a=i*PI/6;Ci('#1d1f26',128+cos(a)*88,128+sin(a)*88,i%3?5:9)}g.lineWidth=9;g.lineCap='round';g.beginPath();g.moveTo(90,96);g.lineTo(128,128);g.lineTo(176,70);g.stroke()});
 cell(12,()=>{bg('#2a0f5c','#c43fd0');lg('Twitch',130,128,120);R_('#fff',50,222,156,8)});
 cell(13,()=>{bg('#111118','#2a1230','#3a0d22');Ci('#ff8fc0',128,120,46);Ci('#25f4ee',150,150,28);R_('#fff',20,214,120,9);R_('#aaa',20,232,80,7);for(let i=0;i<4;i++)Ci('#fff',232,110+i*34,9)});
 cell(14,()=>{const gd=g.createRadialGradient(128,120,10,128,120,170);gd.addColorStop(0,'#5b86ff');gd.addColorStop(.6,'#142a78');gd.addColorStop(1,'#050a24');g.fillStyle=gd;g.fillRect(0,0,256,256);for(let i=0;i<14;i++)Ci('#ffd24a',20+i*17,236-(i*37%22),8);g.save();g.translate(70,40);g.scale(5,6);g.fillStyle='#ffe28a';g.fill(new Path2D(BOLT));g.restore();return;R_('#05060c',0,0,s,s);for(let i=0;i<4;i++)for(let j=0;j<7;j++)R_(['#ff4fd8','#ffd24a','#38c6ff','#4dffb0'][i],22+j*32,30+i*26,20,14);R_('#fff',112,214,34,10);R_('#fff',126,160,4,22)});
 cell(15,()=>{bg('#8c3b3b','#8c3b3b');g.fillStyle='#fbe9c8';g.textAlign='center';g.font='800 40px "Barlow Condensed",system-ui,sans-serif';g.scale(1,1.9);g.fillText('BOOST',128,62);g.fillText('3000',128,104)});
 const t=gl.createTexture();gl.bindTexture(gl.TEXTURE_2D,t);gl.texImage2D(gl.TEXTURE_2D,0,gl.RGBA,gl.RGBA,gl.UNSIGNED_BYTE,c);par(gl.LINEAR,gl.CLAMP_TO_EDGE);return t}
function initGL(){gl=cv.getContext('webgl2',{antialias:false,alpha:false,powerPreference:'high-performance'});if(!gl)throw'webgl2';
 const sh=(t,s)=>{const o=gl.createShader(t);gl.shaderSource(o,s);gl.compileShader(o);if(!gl.getShaderParameter(o,gl.COMPILE_STATUS)&&!gl.isContextLost())throw gl.getShaderInfoLog(o)+s.slice(200,500);return o};
 const prog=(v,f)=>{const p=gl.createProgram();gl.attachShader(p,sh(gl.VERTEX_SHADER,v));gl.attachShader(p,sh(gl.FRAGMENT_SHADER,f));gl.linkProgram(p);if(!gl.getProgramParameter(p,gl.LINK_STATUS))throw gl.getProgramInfoLog(p);const u={};for(let i=0,n=gl.getProgramParameter(p,gl.ACTIVE_UNIFORMS);i<n;i++){const a=gl.getActiveUniform(p,i);u[a.name.replace('[0]','')]={l:gl.getUniformLocation(p,a.name),t:a.type}}return{p,u}};
 Object.assign(R,{st:prog(VS(0),FS),sk:prog(VS(1),FS),st_:prog(VS(0),SHF),sk_:prog(VS(1),SHF),sky:prog(QV,SKF),pt:prog(PV,PF),ao:prog(QV,AO),vl:prog(QV,VL),cp:prog(QV,CP),gip:prog(QV,GIF),dn:prog(QV,DN),co:prog(QV,CO)});
 R.quad=gl.createVertexArray();gl.bindVertexArray(R.quad);gl.bindBuffer(gl.ARRAY_BUFFER,gl.createBuffer());gl.bufferData(gl.ARRAY_BUFFER,new Float32Array([-1,-1,1,-1,-1,1,1,1]),gl.STATIC_DRAW);gl.enableVertexAttribArray(0);gl.vertexAttribPointer(0,2,gl.FLOAT,false,0,0);
 const hb=buildHouse();R.house=mesh(hb);R.pr={};for(const k in PROPS)R.pr[k]=mesh(mk(PROPS[k]));R.ch={};for(const k in CAST)R.ch[k]=mesh(human(CAST[k]));R.dog=mesh(dog());
 R.np=700;R.pd=new Float32Array(R.np*8);R.pv=gl.createVertexArray();gl.bindVertexArray(R.pv);R.pb=gl.createBuffer();gl.bindBuffer(gl.ARRAY_BUFFER,R.pb);gl.bufferData(gl.ARRAY_BUFFER,R.pd,gl.DYNAMIC_DRAW);for(const k of[0,1]){gl.enableVertexAttribArray(k);gl.vertexAttribPointer(k,4,gl.FLOAT,false,32,k*16)}gl.bindVertexArray(null);
 const s=256,nd=new Uint8Array(s*s),ac=new Float32Array(s*s);for(let o=0,p=8,a=.5;o<5;o++,p*=2,a*=.55){const g=Array.from({length:p*p},seed);for(let y=0;y<s;y++)for(let x=0;x<s;x++){let X=x/s*p,Y=y/s*p;const i=X|0,j=Y|0;X-=i;Y-=j;X=X*X*(3-2*X);Y=Y*Y*(3-2*Y);const G=(a,b)=>g[(b%p)*p+a%p];ac[y*s+x]+=a*lerp(lerp(G(i,j),G(i+1,j),X),lerp(G(i,j+1),G(i+1,j+1),X),Y)}}for(let i=0;i<s*s;i++)nd[i]=clamp((ac[i]/1.05-.5)*1.7+.5)*255;
 R.noise=gl.createTexture();gl.bindTexture(gl.TEXTURE_2D,R.noise);gl.pixelStorei(gl.UNPACK_ALIGNMENT,1);gl.texImage2D(gl.TEXTURE_2D,0,gl.R8,s,s,0,gl.RED,gl.UNSIGNED_BYTE,nd);par(gl.LINEAR,gl.REPEAT);gl.pixelStorei(gl.UNPACK_ALIGNMENT,4);R.at=atlas();
 const sma=z=>{const t=gl.createTexture();gl.bindTexture(gl.TEXTURE_2D,t);gl.texStorage2D(gl.TEXTURE_2D,1,gl.DEPTH_COMPONENT24,z,z);par(gl.LINEAR,gl.CLAMP_TO_EDGE);gl.texParameteri(gl.TEXTURE_2D,gl.TEXTURE_COMPARE_MODE,gl.COMPARE_REF_TO_TEXTURE);gl.texParameteri(gl.TEXTURE_2D,gl.TEXTURE_COMPARE_FUNC,gl.LEQUAL);const f=gl.createFramebuffer();gl.bindFramebuffer(gl.FRAMEBUFFER,f);gl.framebufferTexture2D(gl.FRAMEBUFFER,gl.DEPTH_ATTACHMENT,gl.TEXTURE_2D,t,0);gl.drawBuffers([gl.NONE]);gl.readBuffer(gl.NONE);return{t,f,z}};R.sa=sma(min(4096,gl.getParameter(gl.MAX_TEXTURE_SIZE)));R.sb=sma(2048);
 R.hdr=!!gl.getExtension('EXT_color_buffer_float')||!!gl.getExtension('EXT_color_buffer_half_float');R.fmt=R.hdr?gl.RGBA16F:gl.RGBA8;R.ms=min(4,(gl.getInternalformatParameter(gl.RENDERBUFFER,R.fmt,gl.SAMPLES)||[0])[0]||0);R.w=0;initGI(hb);setTime(R.time0)}
function targets(w,h){if(R.w==w&&R.h==h)return;R.w=w;R.h=h;(R.del||[]).forEach(f=>f());R.del=[];const tx=(w,h,f,dp)=>{const t=gl.createTexture();gl.bindTexture(gl.TEXTURE_2D,t);gl.texStorage2D(gl.TEXTURE_2D,1,f,w,h);par(gl.LINEAR,gl.CLAMP_TO_EDGE);const b=gl.createFramebuffer();gl.bindFramebuffer(gl.FRAMEBUFFER,b);gl.framebufferTexture2D(gl.FRAMEBUFFER,gl.COLOR_ATTACHMENT0,gl.TEXTURE_2D,t,0);let z;if(dp){z=gl.createTexture();gl.bindTexture(gl.TEXTURE_2D,z);gl.texStorage2D(gl.TEXTURE_2D,1,gl.DEPTH_COMPONENT24,w,h);par(gl.NEAREST,gl.CLAMP_TO_EDGE);gl.framebufferTexture2D(gl.FRAMEBUFFER,gl.DEPTH_ATTACHMENT,gl.TEXTURE_2D,z,0)}R.del.push(()=>{gl.deleteTexture(t);z&&gl.deleteTexture(z);gl.deleteFramebuffer(b)});return{t,b,w,h,z}};
 R.sc=tx(w,h,R.fmt,1);const rb=(f,at)=>{const r=gl.createRenderbuffer();gl.bindRenderbuffer(gl.RENDERBUFFER,r);R.ms>1?gl.renderbufferStorageMultisample(gl.RENDERBUFFER,R.ms,f,w,h):gl.renderbufferStorage(gl.RENDERBUFFER,f,w,h);gl.framebufferRenderbuffer(gl.FRAMEBUFFER,at,gl.RENDERBUFFER,r);R.del.push(()=>gl.deleteRenderbuffer(r))};R.mf=gl.createFramebuffer();gl.bindFramebuffer(gl.FRAMEBUFFER,R.mf);rb(R.fmt,gl.COLOR_ATTACHMENT0);rb(gl.DEPTH_COMPONENT24,gl.DEPTH_ATTACHMENT);const mf=R.mf;R.del.push(()=>gl.deleteFramebuffer(mf));
 R.ao_=tx(max(2,w>>1),max(2,h>>1),gl.RGBA8);R.vl_=tx(max(2,w>>1),max(2,h>>1),R.fmt);R.c2=tx(w,h,R.fmt);R.bl=[];for(let i=0,a=w,b=h;i<5;i++){a=max(2,a>>1);b=max(2,b>>1);R.bl.push(tx(a,b,R.fmt))}}
/* moments de la journée : jour, coucher de soleil, nuit */
const TIMES=[{d:[-.3,.47,-.83],s:[9.5,6.6,3.9],z:[.2,.34,.6],h:[1.15,.95,.7],g:[.16,.15,.1],l:.55,n:0,am:.20,v:1,gr:0},{d:[-.36,.3,-.88],s:[8.5,3.2,1.3],z:[.10,.12,.26],h:[.95,.42,.24],g:[.08,.06,.05],l:.9,n:.3,am:.12,v:1.2,gr:.3},{d:[-.3,.55,-.78],s:[.75,1.05,1.75],z:[.012,.02,.045],h:[.035,.06,.11],g:[.01,.014,.018],l:1.25,n:1,am:.35,v:1.3,gr:1}];
function setTime(k){S.time=k;const t=TIMES[k];R.tm=t;R.gk=min(R.gk||0,2);t.d=norm(t.d);$.sun.innerHTML=ico('s'+k);
 const z=t.d,x=norm(cross([0,1,0],z)),y=cross(z,x),c=[0,4.7,-2.5],E=9.2,D=11.5;R.S=new Float32Array([x[0]/E,y[0]/E,-z[0]/D,0,x[1]/E,y[1]/E,-z[1]/D,0,x[2]/E,y[2]/E,-z[2]/D,0,-dot(x,c)/E,-dot(y,c)/E,dot(z,c)/D,1]);
 gl.bindFramebuffer(gl.FRAMEBUFFER,R.sa.f);gl.viewport(0,0,R.sa.z,R.sa.z);gl.enable(gl.DEPTH_TEST);gl.depthMask(true);gl.disable(gl.BLEND);gl.clear(gl.DEPTH_BUFFER_BIT);gl.enable(gl.POLYGON_OFFSET_FILL);gl.polygonOffset(1.5,2);use(R.st_);U({uVP:R.S,uM:ID,uT:0});els(R.house);gl.disable(gl.POLYGON_OFFSET_FILL)}

/* ============================================================
   7. LA VIE DE LA MAISON — chemins, actions, caméra
   ============================================================ */
const ND={hall:[0,Y0,-1.7],k1:[-2.65,Y0,-1.7,'hall'],k2:[-2.75,Y0,-3.25,'k1'],k3:[-4.2,Y0,-3.3,'k2'],l1:[2.7,Y0,-1.6,'hall'],l2:[3.6,Y0,-2.75,'l1'],s0:[-1.72,Y0,-3.2,'hall'],s1:[-1.75,Y0,-4.45,'s0'],s2:[1.1,Y1,-4.45,'s1'],s3:[1.6,Y1,-4.35,'s2'],s4:[1.6,Y1,-3.35,'s3'],f1:[1.6,Y1,-1.7,'s4'],b1:[3,Y1,-1.7,'f1'],b2:[4.9,Y1,-2.55,'b1'],w1:[-2.6,Y1,-1.7,'f1'],w2:[-4.35,Y1,-3.75,'w1'],u0:[-1.4,Y2,-3.35,'s4'],u1:[-1.75,Y2,-2.2,'u0'],u2:[1.75,Y2,-2.2,'u1'],u3:[2.35,Y2,-3.05,'u2'],h0:[.15,Y0,-2.05,'hall'],gz:[-.05,Y0,-2.75,'hall'],g0:[.7,Y0,-3.25,'gz'],g1:[-1,Y1,-1.55,'f1'],a0:[-2.2,Y2,-2.6,'u1'],a1:[-2.62,Y2,-3.52,'a0']};
const END=['h0','b2','w2','u3','k3','g1','l2','g0','a1'];
const chainOf=k=>{const a=[];while(k){a.push(k);k=ND[k][3]}return a};
function route(a,b){const A=chainOf(a),C=chainOf(b),i=A.findIndex(k=>C.includes(k)),j=C.indexOf(A[i]);return[...A.slice(0,i+1),...C.slice(0,j).reverse()].map(k=>ND[k].slice(0,3))}
const hero={p:[.15,Y0,-2.05],y:0,ps:{...PO},m:'hero',b:new Float32Array(224),node:'h0',ph:0};
const mkc=()=>({b:new Float32Array(224),ps:{...PO}}),fam={dad:mkc(),mum:mkc(),girl:mkc(),boy:mkc()};
const dg={p:[-.75,Y0,-1.75],y:.4,b:new Float32Array(224),ph:0,l:[0,0,0,0],k:[0,0,0,0],pit:0,spd:0,happy:-9,trail:[]};
const sofa=(x,z)=>{const c=cos(.42),s=sin(.42);return[3.35+x*c+z*s,0,-3.75-x*s+z*c]};
/* chaque action renvoie position p, orientation y, pose q, tenue m, objet it */
const ACT=[
 t=>({p:[.15,Y0,-2.05],y:-.25,q:{hz:.03*sin(t*.5),hy:-.25+.35*sin(t*.33),hx:.06+.05*sin(t*.41),sx:.012*sin(t*1.6),x:.012*sin(t*.6),ax:-.1,bx:.05,ae:-.35,be:-.25,tz:.07,uz:.07,uk:.12,ux:-.06}}),
 t=>{const a=sm(.1,.9,t),l=sm(.9,2,t),f=max(0,sin(t*2.6))**8;return{p:[lerp(4.9,5.05,l),Y1+lerp(lerp(0,-.38,a),-.21,l),lerp(-2.55,lerp(-3.05,-3.42,l),a)],y:lerp(0,-PI/2,l),q:l<.05?SIT:{lean:-1.42*l,sx:.25,hx:.42,ax:-1.35,ay:-.45,az:-.05,ae:-1.05,bx:-1.3,by:-.55,bz:-.02,be:-1.15+f*.25,tx:-.55,tk:1,tf:.2,ux:-.12,uk:.18,uz:.08},it:'phone',L:1,k:l}},
 t=>{const c=t%5;return{p:[-4.35,Y1,-3.75],y:PI,q:{bx:-1.85,bz:.35,be:-.35,by:.2,hz:.14*sin(t*.9),hy:-.12,hx:-.06,ax:c>3?-2.4:-.2,az:c>3?.55:.35,ae:c>3?-1.9:-1.5,ay:c>3?.4:-.9,sz:.05*sin(t*.9),uz:.1,tz:.06},it:'phone',L:0,k:1,fl:c>1.6&&c<1.7}},
 t=>{const a=sm(0,.7,t);return{p:[2.35,Y2-.43*a,lerp(-3.05,-3.6,a)],y:PI,q:{...SIT,sx:.08,ax:-.95,bx:-.95,ae:-.72+.05*sin(t*17),be:-.7+.05*sin(t*21+1),az:-.02,bz:.02,hy:.22*sin(t*.7),hx:.05+.05*sin(t*3.1),sz:.02*sin(t*2)},m:'game'}},
 t=>{const a=sm(0,.7,t),s=max(0,sin(t*.9))**3;return{p:[-4.2,Y0-.17*a,lerp(-3.3,-2.95,a)],y:0,q:{...SIT,tx:-1.35,ux:-1.35,tk:1.2,uk:1.2,bx:-.9-.45*s,be:-1.1-.75*s,by:-.35,bz:.06,ax:-.75,ae:-.95,ay:-.3,hx:lerp(.22,-.08,s),hy:.12*sin(t*.6)},it:'mug',L:0,k:1,sip:s}},
 t=>{const c=t%4.2,w=sm(.3,.9,c)*(1-sm(1,1.18,c)),th=sm(1,1.16,c)*(1-sm(1.6,2.4,c));return{p:[-1,Y1,-1.55],y:PI/2-.12,q:{bx:lerp(lerp(-.9,-2.9,w),-1.25,th),be:lerp(lerp(-1.1,-1.5,w),-.15,th),bz:.1+.15*w,ax:-.5*w-.1,ae:-.4,sy:.35*w-.3*th,sx:-.06*w+.12*th,ux:.2*w,uk:.12,tx:-.2*w-.15*th,tk:.1,hx:-.1*th-.03,hy:-.12*th},pl:c}},
 t=>{const a=sm(0,.8,t),q=sofa(0,.12),e=t%6;return{p:[lerp(3.6,q[0],a),Y0-.33*a,lerp(-2.75,q[2],a)],y:.42,q:{...SIT,hy:.32,sx:-.14,hx:.04+(e>4?.05*sin(t*11):0),bx:-.62,be:-1,by:-.4,ax:e>4?-1.1:-.42,ae:e>4?-1.6:-.6,ay:-.2}}},
 t=>{const a=sm(.1,.9,t),o=sm(1.3,1.8,t);return{p:[.7,Y0,-3.25],y:-.1,q:{y:-.42*a,tx:-1.35*a,tk:1.95*a,tf:-.5*a,ux:-.15*a,uk:1.75*a,uf:.5*a,sx:.38*a-.14*o,ax:lerp(-.85*a,-1.15,o),bx:lerp(-.85*a,-1.15,o),ae:lerp(-.4,-.75,o),be:lerp(-.4,-.75,o),az:.1+.16*o,bz:.1+.16*o,hx:.22*a-.1*o+.04*sin(t*.9),hy:.08*sin(t*.7)}}},
 t=>({p:[-2.62,Y2,-3.52],y:PI+.35,q:{sx:.14,hx:.22+.03*sin(t*2.3),hz:.03*sin(t*1.1),ax:-.78+.05*sin(t*5),bx:-.72+.05*max(0,sin(t*9)),ae:-.85,be:-.95,ay:-.15,by:-.1,uz:.08,tz:.08,uk:.12,ux:-.05,x:.015*sin(t*1.3),sy:.03*sin(t*2)}})];
let path=null;
function travel(i){const pts=[[...hero.p],...route(hero.node,END[i])];let L=0;const d=[0];for(let k=1;k<pts.length;k++){L+=hypot(...sub(pts[k],pts[k-1]));d.push(L)}path={pts,d,L,s:0,v:1.45,i,cut:0};hero.node=END[i];S.mode='walk'}
const onPath=s=>{const{pts,d}=path;let k=1;while(k<d.length-1&&d[k]<s)k++;const u=clamp((s-d[k-1])/((d[k]-d[k-1])||1));return{p:mix(pts[k-1],pts[k],u),d:sub(pts[k],pts[k-1])}};
const turn=(a,b,k)=>{let d=(b-a)%(2*PI);if(d>PI)d-=2*PI;if(d<-PI)d+=2*PI;return a+d*k};
const ease=(c,q,k)=>{for(const n of PK)c.ps[n]=lerp(c.ps[n],q[n]==null?PO[n]:q[n],k)};
/* particules : gouttes, confettis, fumée, bulles, vapeur */
const pts=[],puff=(p,v,l,s,c,a=1,g=0,sq=0)=>{if(pts.length<700)pts.push({p:[...p],v,l,L:l,s,c,a,g,sq})};
const rip=(x,z,a=1)=>{S.rp[S.ri++%3]=[x,z,S.T,a]};
function splash(x,z,n,k){rip(x,z,k);for(let i=0;i<n;i++){const a=rnd()*6.28,v=rnd()*1.7*k;puff([x+cos(a)*.15,-.08,z+sin(a)*.15],[cos(a)*v,(1.5+rnd()*3.4)*k,sin(a)*v],.9+rnd()*.5,.035+rnd()*.05,[.86,.96,1],.8,9)}SND.splash()}
const confetti=p=>{for(let i=0;i<150;i++){const a=rnd()*6.28,v=rnd()*1.9;puff(p,[cos(a)*v,2.8+rnd()*3.4,sin(a)*v],2+rnd()*1.4,.05,[[1,.12,.1],[1,.62,.05],[.12,.45,1],[.1,.75,.35],[1,.3,.6],[1,1,1]][rnd()*6|0],1,3.4,1)}};
/* ellipse : le montage saute une partie du trajet */
function jump(s){path.s=s;const o=onPath(s);hero.p=o.p;hero.y=Math.atan2(o.d[0],o.d[2]);dg.trail=[];dg.p=onPath(max(0,s-1.2)).p}
let ev={};const once=(k,c,f)=>{if(c&&!ev[k]){ev[k]=1;f()}};
function live(dt){S.T+=dt;const T=S.T;let q,m,act=null;
 if(S.mode=='walk'){if(path.L>8){const c=path.cut;if(c==0&&path.s>2.9){path.cut=1;jump(path.L*.5-1.4)}else if(c==1&&path.s>path.L*.5+1.4){path.cut=2;jump(path.L-2.9)}}path.s+=path.v*dt*(path.L-path.s<.7?.75:1);const o=onPath(path.s),st=hero.ph,run=clamp((path.v-2)/2.2);hero.p=mix(hero.p,o.p,1-exp(-dt*18));hero.ph+=dt*path.v*lerp(4.75,3.1,run);if((st/PI|0)!=(hero.ph/PI|0))SND.step(1);q=walkP(hero.ph,run);if(abs(o.d[1])>.4){q.tx-=.25;q.ux-=.25;q.tk+=.25;q.uk+=.25}const yaw=hypot(o.d[0],o.d[2])>.01?Math.atan2(o.d[0],o.d[2]):hero.y;m='hero';hero.y=turn(hero.y,yaw,1-exp(-dt*11));ease(hero,q,1-exp(-dt*16));if(path.s>=path.L){S.mode='act';S.t0=T;ev={};S.at=path.i;card()}}
 else{const t=T-S.t0;act=ACT[S.at](t);hero.p=t>1.2?act.p:mix(hero.p,act.p,1-exp(-dt*12));const k=1-exp(-dt*7);hero.y=turn(hero.y,act.y,k);ease(hero,act.q,k);m=act.m||'hero';
  if(S.at==7){once('cf',t>1.45,()=>SND.tada());if(t>1.45&&rnd()<dt*26){const a=rnd()*6.28,q=rnd()*.22;puff([.72+cos(a)*q,Y0+.45,-2.5+sin(a)*q],[(rnd()-.5)*.25,.35+rnd()*.5,(rnd()-.5)*.25],1.6+rnd()*1.4,.012+rnd()*.014,[3.2,1.9,.7],.9)}}
  if(S.at==8&&rnd()<dt*.7)SND.blip();
  if(S.at==2)once('fl'+(t/5|0),act.fl,()=>{S.fla=1;SND.click()});if(S.at==5)once('th'+(t/4.2|0),act.pl>1.05,()=>SND.whoosh())}
 hero.m=m;bones(chain(mT(...hero.p),mY(hero.y)),hero.ps,hero.b,S.at==1&&act?.28:T%3.7<.13||T%9.1<.1?1:0);R.act=act;
 /* famille */
 const br=sin(T*1.7)*.012,tv=S.at==6&&act,sit=(n,x,q,sc,h,bl)=>{const c=fam[n],s=sofa(x,.12);ease(c,{...SIT,...q},.12);bones(chain(mT(s[0],Y0+h,s[2]),mY(.42),mS(sc)),c.ps,c.b,bl)},po=max(0,sin(T*.8))**4;
 sit('dad',-.67,{sx:-.16+br,hy:.32+(T%11<2.5?.9:0),hx:.03,ax:-.35,az:.5,ae:-.35,bx:-.55,be:-.9,by:-.4,uz:.2,ux:-1.45},1,-.33,T%4.6<.12?1:0);
 sit('mum',.67,{sx:-.14+br,hy:.28-(T%9>7?.7:0),hx:.05+(tv?.05*sin(T*10):0),ax:-.55,ae:-.95,ay:-.4,bx:-.6-.7*po,be:-1.1-.75*po,by:-.35,ux:-1.42,tk:1.4,uk:1.55},.96,-.3,T%5.3<.12?1:0);
 const kid=(n,x,z,yw,k)=>{const c=fam[n];ease(c,{y:-.72,tx:-1.5,ux:-1.45,tz:.55,uz:.5,tk:1.9,uk:1.85,sx:.2+.03*sin(T*.9+k),hx:.1+.08*sin(T*.7+k),hy:.35*sin(T*.4+k*2),ax:-.75+.12*sin(T*1.7+k),bx:-.7+.12*sin(T*1.3+k),ae:-.7,be:-.75,az:.12,bz:.12},.2);bones(chain(mT(x,Y0+.03,z),mY(yw),mS(.64)),c.ps,c.b,(T+k)%4.1<.12?1:0,1.36)};kid('girl',4.75,-1.25,2.5,0);kid('boy',5.35,-1.55,-2.6,1.7);
 /* chien : suit la trace */
 const tr=dg.trail,lp=tr[tr.length-1]||dg.p;if(S.mode=='walk'&&path.s>.35&&hypot(...sub(hero.p,lp))>.06){const d=sub(hero.p,lp),n=max(1,Math.ceil(hypot(...d)/.08));for(let i=1;i<=n;i++)tr.push(add(lp,mul(d,i/n)))}const left=tr.length*.07,v=left>1.15?clamp((left-1.15)*3.2,0,path?path.v*1.2:3):0;dg.spd=lerp(dg.spd,v,1-exp(-dt*9));
 if(tr.length&&dg.spd>.06){let mv=dg.spd*dt;while(tr.length&&mv>0){const d=sub(tr[0],dg.p),l=hypot(...d);if(l<=mv){dg.p=tr.shift();mv-=l}else{dg.p=add(dg.p,mul(d,mv/l));if(hypot(d[0],d[2])>.02)dg.y=turn(dg.y,Math.atan2(d[0],d[2]),1-exp(-dt*12));mv=0}}}else{const d=sub(hero.p,dg.p);if(hypot(d[0],d[2])>.3)dg.y=turn(dg.y,Math.atan2(d[0],d[2]),1-exp(-dt*3))}
 dg.ph+=dt*dg.spd*5.2;const mg=clamp(dg.spd/1.2),hp=exp(-(T-dg.happy)*1.1),sp=(1-mg)*(act&&T-S.t0>1.6&&hp<.4?1:0),ka=1-exp(-dt*14);dg.pit=lerp(dg.pit,-.62*sp,1-exp(-dt*6));for(let i=0;i<4;i++){const a=dg.ph+(i==0||i==3?0:PI),w=sin(a)*.62*mg,bk=i>1;dg.l[i]=lerp(dg.l[i],w+(bk?-1:.62)*sp,ka);dg.k[i]=lerp(dg.k[i],max(0,cos(a))*.9*mg+(bk?1.75*sp:0),ka)}
 dogBones(chain(mT(...dg.p),mY(dg.y)),{y:abs(sin(dg.ph))*.03*mg-.11*sp+(hp>.3?abs(sin(T*11))*.13*hp:0),pit:dg.pit,hy:.25*sin(T*.7)*(1-mg),hx:-.12-.1*sp,hz:hp>.2?.25*sin(T*3):.1*sin(T*.4),tail:.5*sin(T*(hp>.2?20:9))*(.7+.4*hp),l:dg.l,k:dg.k},dg.b);
 /* objets */
 S.fr=lerp(S.fr,S.frT,1-exp(-dt*5));S.fla=(S.fla||0)*exp(-dt*9);S.li=(S.li||0)*exp(-dt*2.2);if(R.tm.n>.9&&rnd()<dt*.06&&S.li<.02){S.li=1;SND.thunder()}
 const ch=(r,...a)=>{if(rnd()<dt*r)puff(...a)};ch(4,[-3.05+rnd()*.3,Y1+.68,-3.9+rnd()*.7],[0,.16,0],2.6,.2,[.5,.5,.5],.1);if(act&&S.at==4)ch(8,xf(hand(hero.b,0),[0,.09,.03]),[0,.11,0],1.3,.04,[.7,.7,.7],.16);
 /* poussière dans la lumière, pluie dehors */
 if(S.dust==null){S.dust=1;for(let i=0;i<90;i++)puff([0,0,0],[0,0,0],0,0,[0,0,0])}const E=cam.e;ch(45,[E[0]+(rnd()-.5)*3.4,E[1]+(rnd()-.5)*2,clamp(E[2]-rnd()*3.5,-4.8,-.2)],[(rnd()-.5)*.05,.01-rnd()*.03,(rnd()-.5)*.05],5+rnd()*3,.0035+rnd()*.004,R.tm.n>.9?[.25,.3,.42]:[1.1,.85,.55],.55);if(R.tm.n>.9)for(let i=0;i<5;i++)ch(60,[(rnd()-.5)*13,8.5,-5.6-rnd()*2.5],[-.6,-9.5,0],.95,.012,[.3,.36,.45],.5);
 for(const p of pts){p.l-=dt;p.v[1]-=p.g*dt;if(p.sq)p.v=[p.v[0]*(1-dt*1.4),max(p.v[1],-1.1),p.v[2]*(1-dt*1.4)];p.p=add(p.p,mul(p.v,dt))}for(let i=pts.length;i--;)if(pts[i].l<=0)pts.splice(i,1);
 S.w=lerp(S.w,0,1-exp(-dt*3))}


/* ============================================================
   LE RÉALISATEUR — plans fixes, travellings et coupes
   e0→e1 : trajet de la caméra, t : ce qu'elle regarde, d : durée, f : focale (plus grand = plus large)
   ============================================================ */
const HD=()=>xf(hero.b.subarray(32,48),[0,1.58,.05]),HC_=()=>xf(hero.b.subarray(16,32),[0,1.25,0]),PT=(x,y,z)=>()=>[x,y,z];
const SHOTS=[
 [{e0:[-1.35,1.05,-.45],e1:[-1.0,1.2,-.75],t:()=>add(HC_(),[-.1,.12,0]),d:9,f:1},{e0:[1.5,1.75,-.5],e1:[1.25,1.65,-.8],t:HC_,d:7,f:1.05},{e0:[.75,1.55,-1.0],e1:[.6,1.55,-1.15],t:HD,d:6,f:.62}],
 [{e0:[3.0,4.55,-.9],e1:[3.35,4.4,-1.35],t:()=>add(HC_(),[-.1,-.05,0]),d:7,f:1},{e0:[4.75,4.45,-2.35],e1:[4.9,4.4,-2.45],t:HD,d:6,f:.7},{e0:[4.1,3.42,-.75],e1:[4.35,3.45,-.95],t:PT(5,3.8,-3.2),d:6,f:1}],
 [{e0:[-3.55,4.75,-1.0],e1:[-3.7,4.7,-1.5],t:PT(-4.3,4.4,-4.3),d:6,f:1},{e0:[-3.75,4.72,-2.75],e1:[-3.85,4.7,-2.9],t:PT(-4.42,4.55,-5.6),d:7,f:.8}],
 [{e0:[.5,7.55,-1.3],e1:[.9,7.4,-1.8],t:PT(2.35,6.95,-3.9),d:7,f:1},{e0:[1.55,7.25,-4.25],e1:[1.6,7.2,-4.15],t:HD,d:5,f:.75},{e0:[2.95,7.35,-2.7],e1:[2.85,7.35,-2.85],t:PT(2.25,6.95,-4.5),d:6,f:.85}],
 [{e0:[-5.7,1.75,-.75],e1:[-5.35,1.6,-1.05],t:PT(-4.2,1.2,-2.9),d:7,f:1},{e0:[-3.65,1.5,-1.55],e1:[-3.75,1.45,-1.7],t:HD,d:7,f:.68}],
 [{e0:[1.35,4.35,-.45],e1:[1.1,4.3,-.65],t:()=>add(HC_(),[.1,.08,0]),d:4.2,f:1},{e0:[-1.6,4.7,-.4],e1:[-1.55,4.65,-.5],t:PT(.3,4.35,-1.9),d:4.2,f:1.1}],
 [{e0:[5.95,1.75,-1.25],e1:[5.7,1.6,-1.55],t:PT(3.55,.95,-3.4),d:7,f:1},{e0:[4.55,1.35,-2.45],e1:[4.45,1.3,-2.55],t:HD,d:6,f:.7},{e0:[2.55,1.6,-1.7],e1:[2.75,1.55,-1.85],t:PT(5.4,1.05,-3.8),d:6,f:.9}],
 [{e0:[-.95,1.45,-.55],e1:[-.7,1.3,-.8],t:PT(.6,.8,-2.9),d:6,f:1},{e0:[1.35,.75,-1.15],e1:[1.25,.85,-1.35],t:()=>add(HC_(),[0,-.05,0]),d:7,f:1}],
 [{e0:[-1.15,7.6,-1.7],e1:[-1.35,7.45,-2.1],t:PT(-2.7,7.0,-3.95),d:7,f:1},{e0:[-1.75,7.35,-4.1],e1:[-1.85,7.35,-4.0],t:HD,d:6,f:.75},{e0:[-2.05,7.6,-2.75],e1:[-2.15,7.55,-2.85],t:PT(-2.85,7.15,-4.25),d:6,f:.85}]];
/* caméras de trajet : on garde celle de la zone où il passe */
const WAY=[[p=>p[1]<.4&&p[0]<-2,[-5.6,1.85,-.6]],[p=>p[1]<.4&&p[0]>2,[5.9,1.8,-.6]],[p=>p[1]<.4&&p[2]>-3,[1.45,1.6,-.4]],[p=>p[1]<2.6&&p[0]<1.3,[.4,.75,-1.2]],[p=>p[1]>5.6,[.2,7.7,-.5]],[p=>p[1]>3.15&&p[2]<-2.9,[-1.5,3.9,-.7]],[p=>p[1]>2.6&&p[0]>2.1,[3.1,4.7,-.45]],[p=>p[1]>2.6&&p[0]<-2.1,[-2.6,4.75,-.5]],[()=>1,[-1.5,4.75,-.45]]];
const BOX=[[-6.4,-2.15,Y0,Y1-.3],[-1.85,1.85,Y0,Y1-.3],[2.15,6.4,Y0,Y1-.3],[-6.4,-2.15,Y1,Y2-.3],[-1.85,1.85,Y1,Y2-.3],[2.15,6.4,Y1,Y2-.3],[-3.5,3.5,Y2,Y2+3]];
let AS=1,Hh=1;const wide=()=>sm(.8,1.5,AS),cam={e:[0,1.5,-.5],t:[0,1.2,-2],f:1,k:null,t0:0,fd:3};
function shot(){if(S.mode=='walk'){const i=WAY.findIndex(w=>w[0](hero.p));return{k:'w'+i+(path.cut||0),e:WAY[i][1],t:HC_(),f:1.05}}const L=SHOTS[S.at],tot=L.reduce((a,s)=>a+s.d,0);let t=(S.T-S.t0)%tot,i=0;while(t>L[i].d){t-=L[i].d;i++}const s=L[i],u=t/s.d;return{k:S.at+'-'+i,e:mix(s.e0,s.e1,u),t:s.t(),f:s.f}}
function camera(dt){const s=shot(),cut=s.k!=cam.k;if(cut){cam.k=s.k;cam.e=s.e;cam.t=s.t;cam.f=s.f;S.yaw=S.pit=S.ty=S.tp=0}else{cam.e=s.e;cam.t=mix(cam.t,s.t,1-exp(-dt*5));cam.f=s.f}
 const q=1-exp(-dt*8);S.yaw=lerp(S.yaw,S.ty,q);S.pit=lerp(S.pit,S.tp,q);S.z=lerp(S.z,S.zt,q);const w=wide(),T=S.T;
 let v=sub(cam.e,cam.t);const c=cos(S.yaw),n=sin(S.yaw);v=[v[0]*c+v[2]*n,v[1]+S.pit*1.6,-v[0]*n+v[2]*c];let E=add(cam.t,v);
 const b=BOX.find(b=>cam.e[0]>b[0]-.1&&cam.e[0]<b[1]+.1&&cam.e[1]>b[2]&&cam.e[1]<b[3]+.2)||BOX[1];E=[clamp(E[0],b[0],b[1]),clamp(E[1],b[2]+.2,b[3]),clamp(E[2],-4.75,-.15)];
 const am=.006;E=add(E,[am*sin(T*.9)+am*.5*sin(T*2.3),am*sin(T*1.1+1)+am*.4*sin(T*2.9),0]);const Z=norm(sub(E,cam.t)),X0=norm(cross([0,1,0],Z)),Y0_=cross(Z,X0),ro=.004*sin(T*.7),X=add(mul(X0,cos(ro)),mul(Y0_,sin(ro))),Y=cross(Z,X);
 let tv=Math.tan(lerp(66,40,w)*PI/360)*cam.f/S.z;if(S.land){const u=clamp((T-S.land)/.8);tv*=1-.35*u*u;S.w=max(S.w,sm(.35,1,u))}const sy=lerp(S.ch?.3:.12,S.ch?.12:.04,w);cam.sy=cut?sy:lerp(cam.sy||0,sy,1-exp(-dt*4));
 const fd=hypot(...sub(E,cam.t));cam.fd=cut?fd:lerp(cam.fd,fd,1-exp(-dt*4));const N_=.06,F_=170,L=[tv*AS,tv,0,-cam.sy];
 const V=new Float32Array([X[0],Y[0],Z[0],0,X[1],Y[1],Z[1],0,X[2],Y[2],Z[2],0,-dot(X,E),-dot(Y,E),-dot(Z,E),1]),Pj=new Float32Array([1/L[0],0,0,0,0,1/tv,0,0,0,-cam.sy,(F_+N_)/(N_-F_),-1,0,0,2*F_*N_/(N_-F_),0]);return{X,Y,Z,E,L,VP:mm(Pj,V),n:N_,f:F_}}
/* tout ce qui bouge, dessiné deux fois : ombre puis image */
function movers(pass){const st=pass?R.st:R.st_,sk=pass?R.sk:R.sk_,T=S.T,p=R.pr,D=(m,M)=>{U({uM:M});els(m)},act=R.act;use(st);
 D(p.fridge,chain(mT(-6.57,Y0+.72,-4.13),mY(-1.9*S.fr)));D(p.gift,chain(mT(.72,Y0,-2.5),mS(.86)));const lt=S.at==7&&act?clamp((T-S.t0-1.35)/.8):0;D(p.lid,chain(mT(.72-lt*.55,Y0+.395+1.1*lt*(1-lt)-lt*.36,-2.5+.12*lt),mZ(lt*1.9),mS(.86)));if(lt>.3){U({uTint:[1,1,1]});D(p.glow,chain(mT(.72,Y0+.38,-2.5),mS(.8*lt)))}
 D(p.duck,chain(mT(-3.05,Y1+.56+.008*sin(T*2),-3.15),mY(.6)));D(p.bird,chain(mT(-4.35,Y0+1.17+(T%4<.25?.04*sin(T%4*12.5):0),-4.82),mY(.3+.7*sin(floor(T*.9)*2.4)),mS(1.25)));D(p.cat,chain(mT(5.95,Y0+.05,-2.55),mY(-.5),mS(1,1+.03*sin(T*1.6),1)));
 D(p.chair,chain(mT(2.35,Y2,-3.62),mY(S.at==3&&act?PI:PI+.9)));
 if(act&&act.it){const h=hand(hero.b,act.L);if(act.it=='phone')D(p.phone,chain(h,mT(act.L?-.03:.03,-.05,.03),mX(act.L?-1.25:2.9),mY(act.L?PI:0),mS(max(.01,act.k))));else D(p.mug,chain(h,mT(.03,.02,.05),mX(1.75-.4*act.sip)))}
 if(act&&S.at==5){const c=act.pl;if(c<1.1)D(p.plane,chain(hand(hero.b,0),mT(0,-.05,.02),mX(1.5)));else{const u=(c-1.1)/3.1,a=.95+u*5.6,r=.85,k=a-.35,f=u<.9?1:1-(u-.9)*10;D(p.plane,chain(mT(-.35+1.25*sm(0,.25,u)-(cos(k)-cos(.6))*r*.6,Y1+1.6+.35*sin(u*PI)-.5*u+.05*sin(u*17),-1.65-(sin(k)-sin(.6))*r*.75),mY(Math.atan2(sin(k),-cos(k))),mZ(-.5),mX(-.15*cos(u*PI)),mS(max(.01,f)*1.3)))}}
 use(sk);const Sk=(m,b,M=ID)=>{gl.uniformMatrix4fv(P.u.uB.l,false,b);D(m,M)};Sk(R.ch[hero.m],hero.b);if(cam.e[1]<2.95&&cam.e[0]>-2)for(const k in fam)Sk(R.ch[k],fam[k].b);Sk(R.dog,dg.b);
 if(pass&&hero.p[1]>2.9&&hero.p[1]<3.4&&hero.p[0]<-2.8){const M=mm(mT(0,0,-9.84),mS(1,1,-1));Sk(R.ch[hero.m],hero.b,M);if(act&&act.it=='phone'){use(st);D(p.phone,chain(M,hand(hero.b,0),mT(.03,-.05,.03),mX(2.9)))}}}
const RL=[[-4.2,1.98,-2.05],[-.2,2.35,-1.7],[4.2,2.2,-2.2],[-4.2,5.25,-4.5],[.1,5.3,-1.6],[6.1,3.95,-2.7],[1.2,8.3,-2.3]],RC=[[1,.62,.32],[1,.64,.35],[1,.6,.3],[1,.8,.6],[1,.66,.38],[1,.6,.3],[1,.62,.36]],WN=[[-4.3,Y0+1.65,.6,.5],[-1.15,Y0+1.72,.45,.62],[3.45,Y0+1.55,.7,.6],[-4.2,Y1+1.7,.6,.5],[-.1,Y1+1.55,.6,.6],[3.7,Y1+1.55,.65,.6],[-.24,Y2+1.57,.72,.52]];
function draw(dt){const C=camera(dt),t=R.tm,T=S.T;R.C=C;
 gl.bindFramebuffer(gl.FRAMEBUFFER,R.sb.f);gl.viewport(0,0,R.sb.z,R.sb.z);gl.enable(gl.DEPTH_TEST);gl.depthMask(true);gl.disable(gl.BLEND);gl.clear(gl.DEPTH_BUFFER_BIT);for(const p of[R.sk_,R.st_]){use(p);U({uVP:R.S,uT:T})}movers(0);

 S.lamp.forEach((v,i)=>S.lv[i]=lerp(S.lv[i],v,1-exp(-dt*9)));
 const com={uVP:C.VP,uT:T,uE:C.E,uSD:t.d,uSC:t.s,uZe:t.z,uHo:t.h,uGr:t.g,uNi:t.n,uS:R.S,uN:0,uSa:1,uSb:2,uAt:3,uTv:.5+.3*sin(T*3.1)+.2*sin(T*7.7),uGl:t.l,uTint:[1,1,1],uAm:t.am*(1+(S.li||0)*9),uWn:WN.flat(),uRL:RL.flatMap((p,i)=>[...p,S.lv[i]*t.l*(i==6?4.2:2.5)]),uRC:RC.flat()};if(S.fla>.01)com.uRL[15]+=S.fla*14;tex(0,R.noise);tex(1,R.sa.t);tex(2,R.sb.t);tex(3,R.at);
 trace(com,R.gk<6?9:3);com.uGi=R.gi?1:0;com.uMn=MN;com.uSz=SZ;com.uG0=4;com.uG1=5;com.uG2=6;if(R.gi)R.gs[0].forEach((t,i)=>t3b(4+i,t));
 gl.bindFramebuffer(gl.FRAMEBUFFER,R.mf);gl.viewport(0,0,R.w,R.h);gl.clearColor(0,0,0,0);gl.enable(gl.DEPTH_TEST);gl.depthMask(true);gl.clear(gl.COLOR_BUFFER_BIT|gl.DEPTH_BUFFER_BIT);tex(0,R.noise);tex(1,R.sa.t);tex(2,R.sb.t);tex(3,R.at);
 for(const p of[R.sk,R.st]){use(p);U(com)}U({uM:ID});els(R.house);movers(1);
 use(R.sky);gl.depthFunc(gl.LEQUAL);U({...com,uX:C.X,uY:C.Y,uZ:C.Z,uL:C.L});full();
 gl.enable(gl.BLEND);gl.blendFuncSeparate(gl.SRC_ALPHA,gl.ONE_MINUS_SRC_ALPHA,gl.ZERO,gl.ONE);
 const n=min(pts.length,R.np);if(n){gl.depthMask(false);for(let i=0;i<n;i++){const p=pts[i],f=p.l/p.L,o=i*8;R.pd.set(p.p,o);R.pd[o+3]=(p.sq?-1:1)*p.s*(p.g?1:1+(1-f)*1.8);R.pd.set(p.c,o+4);R.pd[o+7]=p.a*min(1,f*3)*min(1,(1-f)*8+.1)}use(R.pt);U({uVP:C.VP,uK:R.h/C.L[1]/2});gl.bindVertexArray(R.pv);gl.bindBuffer(gl.ARRAY_BUFFER,R.pb);gl.bufferSubData(gl.ARRAY_BUFFER,0,R.pd,0,n*8);gl.drawArrays(gl.POINTS,0,n);gl.depthMask(true)}gl.disable(gl.BLEND);
 gl.bindFramebuffer(gl.READ_FRAMEBUFFER,R.mf);gl.bindFramebuffer(gl.DRAW_FRAMEBUFFER,R.sc.b);gl.blitFramebuffer(0,0,R.w,R.h,0,0,R.w,R.h,gl.COLOR_BUFFER_BIT|gl.DEPTH_BUFFER_BIT,gl.NEAREST);gl.disable(gl.DEPTH_TEST);
 gl.bindFramebuffer(gl.FRAMEBUFFER,R.ao_.b);gl.viewport(0,0,R.ao_.w,R.ao_.h);use(R.ao);U({uD:tex(0,R.sc.z),uL:C.L,uNF:[C.n,C.f],uPx:[1/R.w,1/R.h]});full();
 gl.bindFramebuffer(gl.FRAMEBUFFER,R.vl_.b);use(R.vl);U({uD:tex(0,R.sc.z),uN:tex(2,R.noise),uSa:tex(1,R.sa.t),uS:R.S,uE:C.E,uX:C.X,uY:C.Y,uZ:C.Z,uSD:t.d,uSC:t.s,uL:C.L,uNF:[C.n,C.f],uT:T,uV:t.v});full();
 gl.bindFramebuffer(gl.FRAMEBUFFER,R.c2.b);gl.viewport(0,0,R.w,R.h);use(R.cp);U({uSr:tex(0,R.sc.t),uAo:tex(1,R.ao_.t),uD:tex(2,R.sc.z),uVl:tex(3,R.vl_.t),uL:C.L,uNF:[C.n,C.f],uUp:[C.X[1],C.Y[1],C.Z[1]],uP:[1/R.ao_.w,1/R.ao_.h]});full();
 use(R.dn);let s=R.c2;R.bl.forEach((b,i)=>{gl.bindFramebuffer(gl.FRAMEBUFFER,b.b);gl.viewport(0,0,b.w,b.h);U({uSr:tex(0,s.t),uP:[1/s.w,1/s.h],uF:i?0:1});full();s=b});gl.enable(gl.BLEND);gl.blendFunc(gl.ONE,gl.ONE);for(let i=R.bl.length-1;i>0;i--){const a=R.bl[i],b=R.bl[i-1];gl.bindFramebuffer(gl.FRAMEBUFFER,b.b);gl.viewport(0,0,b.w,b.h);U({uSr:tex(0,a.t),uP:[.7/a.w,.7/a.h],uF:0});full()}gl.disable(gl.BLEND);
 gl.bindFramebuffer(gl.FRAMEBUFFER,null);gl.viewport(0,0,cv.width,cv.height);use(R.co);U({uSr:tex(0,R.c2.t),uBl:tex(1,R.bl[0].t),uD:tex(3,R.sc.z),uNF:[C.n,C.f],uPx:[R.h/900/R.w,R.h/900/R.h],uFd:cam.fd,uAp:1.15,uAs:AS,uCo:R.tm.n>.9?.85:.62,uW:S.w,uT:T%9});full()}

/* ============================================================
   8. SON — synthétisé, aucun fichier
   ============================================================ */
const SND=(()=>{let c,m,nb,rg,on=store.get('snd')!=='0';const init=()=>{if(c)return;const A=window.AudioContext||window.webkitAudioContext;if(!A)return;c=new A;m=c.createGain();m.gain.value=on?.5:0;m.connect(c.destination);nb=c.createBuffer(1,c.sampleRate,c.sampleRate);const d=nb.getChannelData(0);for(let i=0;i<d.length;i++)d[i]=rnd()*2-1};
 const nz=(d,f0,f1,g,ty='bandpass')=>{if(!c||!on)return;const s=c.createBufferSource(),b=c.createBiquadFilter(),a=c.createGain(),t=c.currentTime;s.buffer=nb;s.loop=true;b.type=ty;b.Q.value=.8;b.frequency.setValueAtTime(f0,t);b.frequency.exponentialRampToValueAtTime(f1,t+d);a.gain.setValueAtTime(g,t);a.gain.exponentialRampToValueAtTime(.0001,t+d);s.connect(b).connect(a).connect(m);s.start();s.stop(t+d)};
 const tn=(f0,f1,d,g,ty='sine',w=0)=>{if(!c||!on)return;const o=c.createOscillator(),a=c.createGain(),t=c.currentTime+w;o.type=ty;o.frequency.setValueAtTime(f0,t);o.frequency.exponentialRampToValueAtTime(f1,t+d);a.gain.setValueAtTime(.0001,t);a.gain.exponentialRampToValueAtTime(g,t+.012);a.gain.exponentialRampToValueAtTime(.0001,t+d);o.connect(a).connect(m);o.start(t);o.stop(t+d)};
 return{init,get on(){return on},set(v){on=v;store.set('snd',v?'1':'0');init();if(m)m.gain.value=v?.5:0},pause(v){if(c)v?c.suspend():c.resume()},step(w){nz(.07,w?420:900,w?160:500,w?.22:.08)},splash(){nz(.9,2400,300,.6,'lowpass')},click(){nz(.04,4000,2000,.4);tn(1800,1500,.05,.1)},whoosh(){nz(.5,400,1800,.2)},tada(){[523,659,784,1047].forEach((f,i)=>tn(f,f,.35,.16,'triangle',i*.09))},bark(){for(const w of[0,.22])tn(420,190,.13,.35,'sawtooth',w)},bird(){const f=2300+rnd()*1400;for(let i=0;i<3+rnd()*3;i++)tn(f*(1+.2*rnd()),f*(.8+.4*rnd()),.09,.035,'sine',i*.12)},ding(){tn(880,880,.25,.12);tn(1320,1320,.3,.08,'sine',.07)},quack(){tn(700,380,.16,.2,'square')},boing(){tn(160,520,.3,.25)},meow(){tn(620,900,.18,.12,'triangle');tn(900,480,.35,.12,'triangle',.18)},blip(){tn(500+rnd()*700,900,.09,.05,'square')},thunder(){nz(2.6,180,50,.55,'lowpass')},rain(v){if(!c)return;if(!rg){const s=c.createBufferSource(),b=c.createBiquadFilter();rg=c.createGain();rg.gain.value=0;s.buffer=nb;s.loop=true;b.type='lowpass';b.frequency.value=1100;s.connect(b).connect(rg).connect(m);s.start()}rg.gain.linearRampToValueAtTime(v,c.currentTime+1)},tune(){[392,440,494,587,494,587,659,587].forEach((f,i)=>tn(f,f,.22,.09,'triangle',i*.17))}}})();

/* ============================================================
   9. INTERFACE
   ============================================================ */
const proj=p=>{const m=R.C.VP,w=m[3]*p[0]+m[7]*p[1]+m[11]*p[2]+m[15];return[((m[0]*p[0]+m[4]*p[1]+m[8]*p[2]+m[12])/w*.5+.5)*innerWidth,(.5-(m[1]*p[0]+m[5]*p[1]+m[9]*p[2]+m[13])/w*.5)*Hh,w]};
/* objets à toucher */
const LP=[[-4.2,1.98,-2.05],[0,2.3,-1.6],[4.3,2.3,-2.2],[-4.2,5.3,-4.85],[0,5.35,-1.6],[6.28,3.85,-2.65],[0,9.2,-1.8]];
const HOT=[{p:()=>add(dg.p,[0,.4,0]),r:.45,n:'Ouaf !',f(){dg.happy=S.T;SND.bark()}},{p:()=>[-6.25,1.5,-4.1],r:.5,n:'Frigo',f(){S.frT=S.frT?0:1;SND.click()}},{p:()=>[-3.05,3.65,-3.15],r:.25,n:'Coin coin',f(){SND.quack()}},{p:()=>[5.95,.3,-2.55],r:.3,n:'Miaou',f(){SND.meow()}},{p:()=>[6.02,3.6,-.62],r:.4,n:'Petit solo',f(){SND.tune()}},{p:()=>[-4.35,1.45,-4.8],r:.25,n:'Cui cui',f(){SND.bird()}},...LP.map((q,i)=>({p:()=>q,r:.35,n:'Lumière',f(){S.lamp[i]=S.lamp[i]?0:1;SND.click()}}))];
const near=(x,y)=>{let b=null,bd=1;for(const h of HOT){const a=proj(h.p());if(a[2]<.5)continue;const r=max(24,h.r*Hh/(2*TV*a[2])),d=hypot(a[0]-x,a[1]-y)/r;if(d<bd){bd=d;b=h}}return b};
function tip(p,n){const a=proj(p),e=$.tip;e.textContent=n;e.style.left=clamp(a[0]-40,10,innerWidth-130)+'px';e.style.top=max(70,a[1]-54)+'px';e.classList.remove('run');void e.offsetWidth;e.classList.add('run')}
/* bas de l'écran : soit les choix, soit la scène et son lien */
function sub_(t){$.sub.classList.add('off');setTimeout(()=>{$.sub.textContent=t;$.sub.classList.remove('off')},calm?0:260)}
function choices(v){S.ch=v;$.ch.hidden=!v;$.act.hidden=v||!S.to}
function card(){const i=S.to;if(!i)return sub_(INTRO);const p=PL[i-1];if(S.mode=='act')return sub_(p.a);sub_(p.w);root.style.setProperty('--c',p.c);root.style.setProperty('--on',p.on);$.act.textContent='';$.act.append(el('a',{href:p.url,html:logo(p.n)+'<span>'+(p.cta||'Rejoindre '+p.n)+'</span>',onclick:e=>land(i,e)}),el('button',{type:'button',onclick:()=>choices(true)},'Autre choix'));choices(false)}
function go(i){i=clamp(i,0,N);if(S.land)return;if(!ready){if(i)location.href=PL[i-1].url;return}if(i==S.to){if(i)choices(false);return}plus(false);S.to=i;S.ty=S.tp=0;S.zt=1;SND.ding();if(navigator.vibrate)navigator.vibrate(10);
 if(S.mode=='walk'){let bd=9;for(const k in ND){const d=hypot(...sub(ND[k].slice(0,3),hero.p));if(d<bd){bd=d;hero.node=k}}}travel(i);S.at=i;card();if(!i)choices(true);if(calm){path.L=.01;path.s=1;hero.p=ND[END[i]].slice(0,3);dg.trail=[]}}
let navT;function land(i,e){if(e){if(e.metaKey||e.ctrlKey||e.shiftKey||e.button)return;e.preventDefault()}if(S.land)return;const u=PL[i-1].url;SND.ding();if(calm||!ready){location.href=u;return}S.land=S.T||1e-3;root.classList.add('land');clearTimeout(navT);navT=setTimeout(()=>{location.href=u;navT=setTimeout(unland,2600)},750)}
function unland(){clearTimeout(navT);S.land=0;root.classList.remove('land')}addEventListener('pageshow',e=>{if(e.persisted)unland()});
function plus(v){$.plus.classList.toggle('in',v);$.menu.setAttribute('aria-expanded',v)}
function ui(){$.close.innerHTML=ico('close');$.menu.innerHTML=ico('user');$.menu.onclick=()=>plus(!$.plus.classList.contains('in'));const so=()=>{$.snd.innerHTML=ico(SND.on?'snd':'mute');$.snd.setAttribute('aria-pressed',SND.on)};so();$.snd.onclick=()=>{SND.set(!SND.on);so()};
 const am=store.get('amb');R.time0=am==null?0:+am%3;$.sun.innerHTML=ico('s'+R.time0);$.sun.onclick=()=>{if(ready){setTime((S.time+1)%3);S.w=.9;SND.rain(S.time==2?.16:0);store.set('amb',S.time)}};
 PL.forEach((p,i)=>$.ch.append(el('a',{href:p.url,style:`--p:${p.p||p.c};--o:${p.p?'#fff':p.on}`,html:`<span class="ic">${logo(p.n)}</span><span><b>${p.ch}</b><small>${p.n}</small></span>`,onclick:e=>{if(!ready||e.metaKey||e.ctrlKey||e.shiftKey)return;e.preventDefault();SND.init();go(i+1)}})));
 UTIL.forEach(([n,u,i])=>$.plus.append(el('a',{href:u,html:ico(i)+'<span>'+n+'</span>'})));card()}
function inputs(){const Q={};let x0,y0,t0,a0,b0,mv,pd=0,z0;const ds=()=>{const k=Object.values(Q);return hypot(k[0][0]-k[1][0],k[0][1]-k[1][1])};root.addEventListener('pointerdown',()=>{SND.init();SND.pause(false)});
 cv.addEventListener('pointerdown',e=>{plus(false);try{cv.setPointerCapture(e.pointerId)}catch(_){}Q[e.pointerId]=[e.clientX,e.clientY];if(Object.keys(Q).length==2){pd=ds();z0=S.zt;mv=2;return}x0=e.clientX;y0=e.clientY;t0=performance.now();a0=S.ty;b0=S.tp;mv=0});
 cv.addEventListener('pointermove',e=>{if(!R.C)return;if(!Q[e.pointerId]){cv.classList.toggle('hit',!!near(e.clientX,e.clientY));return}Q[e.pointerId]=[e.clientX,e.clientY];if(pd&&Object.keys(Q).length==2){S.zt=clamp(z0*ds()/pd,.8,1.8);return}const dx=e.clientX-x0,dy=e.clientY-y0;if(!mv&&hypot(dx,dy)>8)mv=1;if(mv==1){S.ty=clamp(a0-dx/innerWidth*1.2,-.6,.6);S.tp=clamp(b0+dy/Hh*.7,-.3,.3)}});
 const up=e=>{if(!Q[e.pointerId])return;delete Q[e.pointerId];if(pd){if(!Object.keys(Q).length)pd=0;return}if(e.type=='pointercancel'||mv||performance.now()-t0>500||!R.C)return;const h=near(e.clientX,e.clientY);if(h){h.f();tip(h.p(),h.n);return}if(S.to&&S.mode=='act'){const a=proj(add(hero.p,[0,1,0]));if(hypot(a[0]-e.clientX,a[1]-e.clientY)<90)land(S.at)}};cv.addEventListener('pointerup',up);cv.addEventListener('pointercancel',up);
 root.addEventListener('wheel',e=>{e.preventDefault();S.zt=clamp(S.zt*exp(-e.deltaY*.0012),.8,1.8)},{passive:false});
 addEventListener('keydown',e=>{if(!shown||(e.target.closest&&e.target.closest('input,textarea,select')))return;const k=e.key;if(k=='ArrowRight'||k=='ArrowDown')go(S.to+1);else if(k=='ArrowLeft'||k=='ArrowUp')go(S.to-1);else if(k=='Escape')$.plus.classList.contains('in')?plus(false):go(0)})}

/* ============================================================
   10. BOUCLE + AFFICHAGE SELON LA PAGE
   ============================================================ */
let shown=false,closed=false,raf=0,lt=0,slow=0,bd=2;
function size(){Hh=innerHeight;root.style.setProperty('--vh',Hh+'px');AS=innerWidth/Hh;const d=min(devicePixelRatio||1,1.6)*S.q,w=max(2,Math.round(innerWidth*d)),h=max(2,Math.round(Hh*d));if(cv.width!=w||cv.height!=h){cv.width=w;cv.height=h}targets(w,h)}
function step(dt){live(dt);if((bd-=dt)<0){bd=3+rnd()*5;if(S.time<1)SND.bird()}draw(dt)}
function loop(t){raf=0;if(!shown||document.hidden)return;raf=requestAnimationFrame(loop);const raw=t-lt,dt=min(raw/1000||.016,.05);lt=t;slow=raw>27&&raw<250?slow+1:max(0,slow-.6);if(slow>40&&S.q>.5){S.q=max(.5,S.q-.14);slow=0}size();step(dt)}
const wake=()=>{if(!raf&&shown&&ready&&!document.hidden){lt=performance.now();raf=requestAnimationFrame(loop)}};
const alone=()=>![...document.body.children].some(e=>e!=root&&e!=opener&&!/^(SCRIPT|STYLE|NOSCRIPT|LINK|TEMPLATE)$/.test(e.tagName));
function update(){const lk=isLinkPage();shown=!lk&&!closed;root.hidden=!shown;opener.hidden=lk||!closed;$.close.hidden=alone();SND.pause(!shown||document.hidden);wake()}
document.addEventListener('visibilitychange',()=>{SND.pause(document.hidden||!shown);wake()});$.close.onclick=()=>{closed=true;update()};opener.onclick=()=>{closed=false;update()};
['pushState','replaceState'].forEach(m=>{const o=history[m];history[m]=function(){const r=o.apply(this,arguments);update();return r}});addEventListener('popstate',update);let last=location.href;setInterval(()=>{if(location.href!=last){last=location.href;update()}},400);addEventListener('load',update);
function flat(){ready=false;root.classList.add('flat');$.ch.hidden=false}cv.addEventListener('webglcontextlost',e=>{e.preventDefault();flat()});
AS=innerWidth/innerHeight;Hh=innerHeight;ui();update();
const boot=()=>{try{initGL();size();inputs();ready=true;root.classList.add('live');wake()}catch(e){console.warn('Boost3000 3D :',e);flat()}};
const fonts=document.fonts&&document.fonts.load?Promise.race([document.fonts.load('800 40px "Barlow Condensed"'),new Promise(r=>setTimeout(r,1500))]).catch(()=>{}):Promise.resolve();fonts.then(()=>setTimeout(boot,30));
})();
</script>
</body>
</html>
