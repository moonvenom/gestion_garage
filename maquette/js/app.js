/* Mada Piece – logique commune (stockage local, pas de serveur) */
const IMG = 'img/pneus-bmw-x5.jpg';
const DESC = ["Offrez à votre BMW X5 des pneus de qualité conçus pour garantir une excellente adhérence, une conduite confortable et une sécurité optimale sur tous vos trajets.",
"Spécialement adaptés aux performances et au poids du BMW X5, ces pneus assurent une bonne stabilité sur route sèche comme sur route mouillée. Leur conception permet une meilleure tenue de route, un freinage efficace et une conduite agréable, aussi bien en ville que sur autoroute."];
const PRODUITS = [
  {id:1,nom:'Pneus BMW X5 – Adhérence, confort et sécurité',prix:50000,stock:false,cat:'Pneus'},
  {id:2,nom:'Pneus BMW X5 – Adhérence, confort et sécurité',prix:50000,stock:true,cat:'Pneus'},
  {id:3,nom:'Pneus BMW X5 – Adhérence, confort et sécurité',prix:50000,stock:true,cat:'Pneus'},
  {id:4,nom:'Pneus BMW X5 – Adhérence, confort et sécurité',prix:50000,stock:true,cat:'Pneus'},
  {id:5,nom:'Pneus BMW X5 – Adhérence, confort et sécurité',prix:50000,stock:false,cat:'Pneus'},
  {id:6,nom:'Pneus BMW X5 – Adhérence, confort et sécurité',prix:50000,stock:true,cat:'Pneus'},
].map(p=>({...p,desc:DESC,img:IMG}));

const $ = (s,r=document)=>r.querySelector(s);
const ar = n => n.toLocaleString('fr-FR').replace(/\u202f|\u00a0/g,' ')+'AR';
const lire = (k,d)=>{try{return JSON.parse(localStorage.getItem(k))??d}catch{return d}};
const ecrire = (k,v)=>localStorage.setItem(k,JSON.stringify(v));

/* --- Comptes --- */
const users = ()=>lire('mp_users',[]);
const session = ()=>lire('mp_session',null);
function exigerSession(){ if(!session()) location.replace('index.html'); }
function deconnexion(){ localStorage.removeItem('mp_session'); location.href='index.html'; }

/* --- Panier & commandes --- */
const panier = ()=>lire('mp_panier',[]);
const nbArticles = ()=>panier().reduce((s,l)=>s+l.qte,0);
function ajouter(id){
  const p=panier(), l=p.find(x=>x.id===id);
  l?l.qte++:p.push({id,qte:1}); ecrire('mp_panier',p); majBadge(); toast('Ajouté au panier');
}
function majBadge(){ const b=$('.badge'); if(b){const n=nbArticles(); b.textContent=n||''; b.dataset.n=n;} }
function toast(t){
  let e=$('.toast'); if(!e){e=document.createElement('div');e.className='toast';e.setAttribute('role','status');document.body.append(e);}
  e.textContent=t; e.classList.add('vu'); clearTimeout(e.t); e.t=setTimeout(()=>e.classList.remove('vu'),1800);
}

/* --- Entête commun --- */
const SVG = {
  panier:'<svg viewBox="0 0 48 48" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"><path d="M2 5h7l5 24h24l5-17H11"/><circle cx="18" cy="39" r="3"/><circle cx="35" cy="39" r="3"/></svg>',
  user:'<svg viewBox="0 0 48 48" fill="none" stroke="currentColor" stroke-width="2.6"><circle cx="24" cy="24" r="21"/><circle cx="24" cy="19" r="7"/><path d="M10 38c3-7 8-9 14-9s11 2 14 9"/></svg>',
  loupe:'<svg viewBox="0 0 48 48" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round"><circle cx="20" cy="20" r="14"/><path d="M31 31l13 13"/></svg>',
  filtre:'<svg viewBox="0 0 48 48" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round"><path d="M4 10h40M4 24h40M4 38h40"/><circle cx="30" cy="10" r="5" fill="#fff"/><circle cx="16" cy="24" r="5" fill="#fff"/><circle cx="32" cy="38" r="5" fill="#fff"/></svg>'
};
function entete(actif){
  const liens=[['accueil','Accueil'],['historique','Historique'],['contact','Contact']];
  $('#entete').innerHTML=`<header class="top"><nav aria-label="Navigation principale">${
    liens.map(([k,t])=>`<a href="${k}.html"${k===actif?' class="actif" aria-current="page"':''}>${t}</a>`).join('')
  }</nav><div class="icones"><a href="panier.html" aria-label="Panier">${SVG.panier}<span class="badge"></span></a><a href="profil.html" aria-label="Mon profil">${SVG.user}</a></div></header>`;
  majBadge();
}
const carteHTML = p=>`<article class="carte"><img src="${p.img}" alt="${p.nom}" loading="lazy"><div class="carte__corps">
<span class="prix">${ar(p.prix)}</span><h3>${p.nom}</h3>${p.desc.map(d=>`<p>${d}</p>`).join('')}
<div class="carte__pied"><span class="stock ${p.stock?'ok':'non'}">${p.stock?'En stock':'Epuisé'}</span>
<button class="btn-petit" data-id="${p.id}"${p.stock?'':' disabled'}>Ajouter au panier</button></div></div></article>`;
