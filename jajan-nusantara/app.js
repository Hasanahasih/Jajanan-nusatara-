const $=s=>document.querySelector(s),$$=s=>[...document.querySelectorAll(s)];
const rp=n=>'Rp'+Math.round(n).toLocaleString('id-ID');
const store={get:(k,d)=>{try{return JSON.parse(localStorage.getItem('jn_'+k))??d}catch{return d}},set:(k,v)=>localStorage.setItem('jn_'+k,JSON.stringify(v))};
let BASE=[],VOUCH={};
const api=(a,b)=>fetch('api.php?a='+a,b?{method:'POST',headers:{'Content-Type':'application/json'},body:JSON.stringify(b)}:{}).then(r=>r.json()).catch(()=>({error:'Server tidak merespons'}));
const SHIP=15000,COMM=.05,TIER=10,TIERPCT=.1;
let cart=store.get('cart',{}),voucher=null,manual=false,tab='all',cat='Semua';
let code=store.get('code',null);if(!code){code='JN'+Math.floor(1000+Math.random()*9000);store.set('code',code)}
const all=()=>BASE;
const prod=id=>all().find(p=>p.id==id);
const unit=(p,q)=>{let x=p.p*(1-(p.f||0)/100);if(p.t==='b2b'&&q>=TIER)x*=1-TIERPCT;return x};
const toast=m=>{const t=$('#toast');t.textContent=m;t.classList.add('on');clearTimeout(toast.h);toast.h=setTimeout(()=>t.classList.remove('on'),2200)};
const TL={b2c:'Toko resmi',c2c:'Lapak UMKM',b2b:'Grosir'};
function card(p){const pr=p.p*(1-(p.f||0)/100);
return `<article class="card"><div class="pic" style="--h:${(p.id*47)%360}"><span class="tag ${p.t}">${TL[p.t]}</span>${p.f?`<span class="disc">-${p.f}%</span>`:''}<span class="e">${p.e}</span></div>
<div class="cb"><h3>${p.n}</h3><span class="meta">${p.r}${p.s?' – '+p.s:''}</span>
${p.t==='b2b'?`<span class="tier">Min. ${p.min} karton, diskon ${TIERPCT*100}% mulai ${TIER} karton</span>`:''}
<div class="price">${p.f?`<s>${rp(p.p)}</s>`:''}${rp(pr)}</div>
<div class="acts"><button class="btn" data-add="${p.id}">+ Keranjang</button><button class="sh" data-share="${p.id}" title="Bagikan dan dapat komisi ${COMM*100}%" aria-label="Bagikan link affiliate">🔗</button></div></div></article>`}
function render(){const q=$('#q').value.toLowerCase();
const cats=['Semua',...new Set(all().map(p=>p.c))];
$('#chips').innerHTML=cats.map(c=>`<button class="${c===cat?'on':''}" data-cat="${c}">${c}</button>`).join('');
$('#tnote').textContent={all:'',b2c:'Dijual langsung oleh Jajan Nusantara.',c2c:'Dijual oleh UMKM dan perorangan yang membuka lapak.',b2b:'Harga karton untuk reseller, warung, dan katering. Minimal pembelian berlaku.'}[tab];
const l=all().filter(p=>(tab==='all'||p.t===tab)&&(cat==='Semua'||p.c===cat)&&(p.n+p.r).toLowerCase().includes(q));const so=$('#sort').value;if(so==='lo')l.sort((a,b)=>a.p-b.p);if(so==='hi')l.sort((a,b)=>b.p-a.p);
$('#grid').innerHTML=l.map(card).join('')||'<p class="empty">Produk tidak ditemukan. Coba kata kunci atau kategori lain.</p>';
$('#flash').innerHTML=all().filter(p=>p.f).map(card).join('');
$('#vouchers').innerHTML=Object.entries(VOUCH).map(([k,v])=>`<button class="v" data-v="${k}"><b>${k}</b><span>${v.d}</span></button>`).join('')}
function totals(){let sub=0,minOk=true;const lines=Object.entries(cart).map(([id,q])=>{const p=prod(id);if(!p)return null;const u=unit(p,q);sub+=u*q;if(p.t==='b2b'&&q<p.min)minOk=false;return{p,q,u}}).filter(Boolean);
let disc=0,ship=lines.length?SHIP:0;const v=voucher&&VOUCH[voucher];
if(v){if(sub<v.min){}else{if(v.pct)disc=sub*v.pct/100;if(v.off)disc=v.off;if(v.ship)ship=Math.max(0,ship-v.ship)}}
return{lines,sub,disc,ship,total:sub-disc+ship,minOk}}
const sav=(v,sub)=>sub>=v.min?(v.pct?sub*v.pct/100:v.off)+Math.min(SHIP,v.ship):0;
const best=sub=>Object.entries(VOUCH).filter(([k,v])=>sav(v,sub)>0).sort((a,b)=>sav(b[1],sub)-sav(a[1],sub))[0]?.[0]||null;
function coDraw(){const t=totals();$('#coV').innerHTML='<option value="">Tanpa voucher</option>'+Object.entries(VOUCH).map(([k,v])=>`<option value="${k}" ${t.sub>=v.min?'':'disabled'} ${voucher===k?'selected':''}>${k} – ${v.d}</option>`).join('');$('#coSum').innerHTML=$('#sum').innerHTML}
function drawCart(){if(!manual)voucher=best(totals().sub);const t=totals();
const bk=best(t.sub);$('#vlist').innerHTML=t.lines.length?Object.entries(VOUCH).map(([k,v])=>{const ok=t.sub>=v.min,on=voucher===k&&ok;return `<button class="vc ${on?'on':''}" data-vp="${k}" ${ok?'':'disabled'}><b>${k}${k===bk?'<em>Paling hemat</em>':''}</b><span>${ok?v.d:'Belanja '+rp(v.min-t.sub)+' lagi'}</span><i>${on?'Terpakai':ok?'Pakai':'Belum cukup'}</i></button>`}).join(''):'';$('#cartN').textContent=t.lines.reduce((a,l)=>a+l.q,0);
$('#items').innerHTML=t.lines.map(({p,q,u})=>`<div class="it"><span class="th">${p.e}</span><div><b>${p.n}</b><div class="meta">${rp(u)} per item${p.t==='b2b'&&q<p.min?` – minimal ${p.min} karton`:''}</div>
<div class="qty"><button data-m="${p.id}" aria-label="Kurangi">−</button>${q}<button data-p="${p.id}" aria-label="Tambah">+</button></div></div><b>${rp(u*q)}</b></div>`).join('')||'<p class="empty">Keranjang masih kosong. Pilih jajanan dari katalog.</p>';
const G=250000;$('#prog').innerHTML=!t.lines.length?'':t.sub>=G?'Voucher <b>HEMAT25</b> sudah bisa dipakai.':`Belanja <b>${rp(G-t.sub)}</b> lagi untuk voucher HEMAT25<div class="bar"><i style="width:${t.sub/G*100}%"></i></div>`;
const bad=voucher&&t.sub<VOUCH[voucher].min;
$('#sum').innerHTML=`<div><span>Subtotal</span><span>${rp(t.sub)}</span></div>${t.disc?`<div><span>Voucher ${voucher}</span><span>-${rp(t.disc)}</span></div>`:''}<div><span>Ongkir</span><span>${rp(t.ship)}</span></div>${bad?`<div class="meta">Voucher belum berlaku, belanja kurang dari minimum.</div>`:''}<div class="tot"><span>Total</span><span>${rp(t.total)}</span></div>`;
store.set('cart',cart)}
const add=(id,n=1)=>{const p=prod(id);cart[id]=(cart[id]||0)+n;if(cart[id]<=0)delete cart[id];else if(n>0&&p.t==='b2b'&&cart[id]<p.min)cart[id]=p.min;drawCart()};
const openCart=o=>{$('#drawer').classList.toggle('open',o);$('#scrim').classList.toggle('on',o)};
async function affiliate(){const A=await api('aff&code='+code);const mine={length:A.orders_via},earn=A.earn,orders=A.recent;
$('#affBody').innerHTML=`<h2>Affiliate</h2><p>Bagikan link produk lewat tombol 🔗. Setiap pembelian lewat link kamu memberi komisi ${COMM*100}%.</p>
<p style="margin-top:12px">Kode kamu <span class="code">${code}</span></p>
<div class="stat"><div><b>${A.shares}</b>Link dibagikan</div><div><b>${mine.length}</b>Pesanan</div><div><b>${rp(earn)}</b>Komisi</div></div>
<h3>Riwayat pesanan</h3>${orders.length?orders.map(o=>`<p class="meta">${o.id} – ${rp(o.total)} – ${o.pay}${o.ref?' – via '+o.ref:''}</p>`).join(''):'<p class="meta">Belum ada pesanan.</p>'}`;$('#d-aff').showModal()}
document.addEventListener('click',e=>{const t=e.target.closest('button,a');if(!t)return;const d=t.dataset;
if(d.add){add(d.add);toast('Masuk keranjang');openCart(true)}
if(d.share){const u=location.href.split(/[?#]/)[0]+`?ref=${code}&p=${d.share}`;(navigator.clipboard?.writeText(u)||Promise.reject()).then(()=>toast('Link affiliate tersalin')).catch(()=>prompt('Salin link:',u));api('share',{code,pid:d.share})}
if(d.m)add(d.m,-1);if(d.p)add(d.p,1);
if(d.cat){cat=d.cat;render()}
if(d.t){tab=d.t;$$('#tabs button').forEach(b=>b.classList.toggle('on',b.dataset.t===d.t));render();if(t.classList.contains('way'))$('#katalog').scrollIntoView()}
if(d.vp){voucher=voucher===d.vp?null:d.vp;manual=true;drawCart()}
if(d.v){$('#vin').value=d.v;voucher=d.v;manual=true;drawCart();openCart(true);toast('Voucher '+d.v+' dipakai')}
if(d.open==='aff')affiliate();if(d.open==='sell')$('#d-sell').showModal();
if(t.hasAttribute('data-close'))t.closest('dialog').close()});
$('#q').oninput=render;$('#sort').onchange=render;$('#cartOpen').onclick=()=>openCart(true);$('#cartClose').onclick=$('#scrim').onclick=()=>openCart(false);
$('#vapply').onclick=()=>{const k=$('#vin').value.trim().toUpperCase();manual=true;if(VOUCH[k]){voucher=k;toast('Voucher dipakai')}else{voucher=null;toast('Kode voucher tidak dikenal')}drawCart()};
$('#checkout').onclick=()=>{const t=totals();if(!t.lines.length)return toast('Keranjang masih kosong');if(!t.minOk)return toast('Ada produk grosir di bawah jumlah minimum');coDraw();$('#d-co').showModal()};
$('#coV').onchange=e=>{voucher=e.target.value||null;manual=true;drawCart();coDraw()};
$('#coForm').onsubmit=async e=>{const f=new FormData(e.target);const r=await api('order',{code,name:f.get('n'),phone:f.get('p'),address:f.get('a'),pay:f.get('pay'),ref:store.get('ref',null),voucher,items:Object.entries(cart).map(([id,q])=>({id:+id,q}))});if(r.error)return toast(r.error);cart={};voucher=null;manual=false;drawCart();openCart(false);$('#okBody').innerHTML=`<div class="ok"><i>🎉</i><h2>Pesanan berhasil dibuat</h2><span class="oid">${r.id}</span><p>Total pembayaran <b>${rp(r.total)}</b>. Kami akan menghubungi lewat WhatsApp untuk konfirmasi.</p></div>`;$('#d-ok').showModal()};
$('#sellForm').onsubmit=async e=>{const f=new FormData(e.target),s=f.get('s');const r=await api('sell',{s,n:f.get('n'),r:f.get('r'),pr:+f.get('pr'),c:f.get('c')});if(r.error)return toast(r.error);e.target.reset();BASE=await api('products');tab='c2c';$$('#tabs button').forEach(b=>b.classList.toggle('on',b.dataset.t==='c2c'));render();toast('Produk dipasang di '+s)};
const ref=new URLSearchParams(location.search).get('ref');if(ref){store.set('ref',ref);setTimeout(()=>toast('Kamu datang lewat link affiliate '+ref),600)}
let end=store.get('flashEnd',0);if(end<Date.now()){end=Date.now()+6*36e5;store.set('flashEnd',end)}
setInterval(()=>{let s=Math.max(0,Math.floor((end-Date.now())/1e3));$('#timer').textContent=[s/3600,s/60%60,s%60].map(x=>String(Math.floor(x)).padStart(2,'0')).join(':')},1e3);
Promise.all([api('products'),api('vouchers')]).then(([p,v])=>{if(p.error)return toast(p.error);BASE=p;VOUCH=v;render();drawCart()});
