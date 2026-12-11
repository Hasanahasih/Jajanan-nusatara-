<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Jajan Nusantara – Jajanan dan oleh-oleh khas daerah</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;700&family=Sora:wght@700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="style.css?v=3">
</head>
<body>
<header class="top">
  <a class="logo" href="#"><span class="mark">JN</span><span>Jajan Nusantara</span></a>
  <label class="search"><span class="sr">Cari produk</span><input id="q" type="search" placeholder="Cari keripik, bakpia, dodol atau daerah"></label>
  <nav>
    <button class="ghost" data-open="aff">Affiliate</button>
    <button class="ghost" data-open="sell">Buka lapak</button>
    <button class="cartbtn" id="cartOpen" aria-label="Buka keranjang"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M3 4h2l2.4 11.2a2 2 0 0 0 2 1.6h7.7a2 2 0 0 0 2-1.5L21 8H6"/><circle cx="10" cy="20.5" r="1"/><circle cx="17" cy="20.5" r="1"/></svg><b id="cartN">0</b></button>
  </nav>
</header>

<section class="hero">
  <div class="hcopy">
    <p class="pill">Marketplace jajanan Indonesia</p>
    <h1>Jajanan dari Sabang sampai Merauke, sekali klik.</h1>
    <p class="lead">Beli dari toko resmi, dukung lapak UMKM di kotanya sendiri, atau ambil grosir untuk warung dan usahamu.</p>
    <div class="cta"><a class="btn" href="#katalog">Mulai belanja</a><button class="btn light" data-open="sell">Jual dagangan kamu</button></div>
  </div>
  <div class="collage" aria-hidden="true">
    <div class="tile t1"><span>🥮</span><small>Bakpia, Yogyakarta</small></div>
    <div class="tile t2"><span>🍌</span><small>Keripik pisang, Lampung</small></div>
    <div class="tile t3"><span>🍬</span><small>Dodol, Garut</small></div>
    <div class="tile t4"><span>🍰</span><small>Lapis, Surabaya</small></div>
  </div>
</section>

<section class="trust">
  <div><b>Asli dari daerahnya</b><span>Produsen dan lapak terverifikasi</span></div>
  <div><b>Harga jelas</b><span>Dihitung ulang server saat checkout</span></div>
  <div><b>Bayar sesuka kamu</b><span>Transfer, QRIS, e-wallet, atau COD</span></div>
</section>

<section class="wrap">
  <h2>Pilih cara belanjamu</h2>
  <div class="ways">
    <button class="way w1" data-t="b2c"><i>🏪</i><b>Toko resmi</b><span>Dikurasi dan dikirim langsung oleh Jajan Nusantara.</span><em>Lihat produk</em></button>
    <button class="way w2" data-t="c2c"><i>🧺</i><b>Lapak UMKM</b><span>Beli dari tangan pertama pembuat jajanan.</span><em>Lihat lapak</em></button>
    <button class="way w3" data-t="b2b"><i>📦</i><b>Grosir</b><span>Harga karton untuk warung, reseller, dan katering.</span><em>Lihat grosir</em></button>
  </div>
</section>

<section class="flashband" id="promo">
  <div class="wrap">
    <div class="flashhead"><h2>Flash sale</h2><span class="timer" id="timer">00:00:00</span><span class="fhint">Berakhir dalam</span></div>
    <div class="hscroll grid" id="flash"></div>
    <h3 class="sub">Voucher untukmu</h3>
    <div class="vouchers" id="vouchers"></div>
  </div>
</section>

<section class="wrap" id="katalog">
  <div class="khead"><h2>Katalog</h2>
    <label class="sortl">Urutkan <select id="sort"><option value="new">Terbaru</option><option value="lo">Harga terendah</option><option value="hi">Harga tertinggi</option></select></label></div>
  <div class="tabs" id="tabs">
    <button class="on" data-t="all">Semua</button>
    <button data-t="b2c">Toko resmi <small>B2C</small></button>
    <button data-t="c2c">Lapak UMKM <small>C2C</small></button>
    <button data-t="b2b">Grosir <small>B2B</small></button>
  </div>
  <div class="chips" id="chips"></div>
  <p class="note" id="tnote"></p>
  <div class="grid" id="grid"></div>
</section>

<section class="wrap">
  <div class="affband">
    <div><h2>Bagikan jajanan, dapat komisi 5%</h2><p>Tekan tombol bagikan di produk mana pun, kirim linknya, dan komisi masuk setiap ada yang beli.</p></div>
    <button class="btn" data-open="aff">Lihat dashboard affiliate</button>
  </div>
</section>

<footer>
  <div><b class="flogo">Jajan Nusantara</b><p>Jajanan dan oleh-oleh khas daerah dari toko resmi, lapak UMKM, dan grosir.</p></div>
  <p class="small">Tugas Pertemuan 11 – Asih Hasanah (221011450200), 08TPLE001. Dibangun dengan PHP dan SQLite.</p>
</footer>

<aside class="drawer" id="drawer" aria-label="Keranjang">
  <div class="dh"><h2>Keranjang</h2><button class="x" id="cartClose" aria-label="Tutup keranjang">✕</button></div>
  <div id="prog"></div>
  <div id="items"></div>
  <div class="dfoot">
    <div class="vhead">Voucher untuk pesananmu</div><div class="vlist" id="vlist"></div>
    <div class="vrow"><input id="vin" placeholder="Kode voucher"><button class="btn sm" id="vapply">Pakai</button></div>
    <div id="sum"></div>
    <button class="btn full" id="checkout">Lanjut bayar</button>
  </div>
</aside>
<div class="scrim" id="scrim"></div>

<dialog id="d-co"><form method="dialog" id="coForm"><h2>Data pengiriman</h2>
  <label>Nama<input name="n" required></label><label>No. WhatsApp<input name="p" required inputmode="tel"></label>
  <label>Alamat lengkap<textarea name="a" required rows="2"></textarea></label>
  <label>Pembayaran<select name="pay"><option>Transfer bank</option><option>QRIS</option><option>COD</option><option>E-wallet</option></select></label>
  <label>Voucher<select id="coV"></select></label><div class="cosum" id="coSum"></div>
  <div class="row"><button type="button" class="btn alt" data-close>Batal</button><button class="btn">Buat pesanan</button></div></form></dialog>

<dialog id="d-sell"><form method="dialog" id="sellForm"><h2>Buka lapak di Jajan Nusantara</h2>
  <label>Nama lapak<input name="s" required></label><label>Nama produk<input name="n" required></label>
  <label>Asal daerah<input name="r" required></label><label>Harga (Rp)<input name="pr" type="number" min="1000" required></label>
  <label>Kategori<select name="c"><option>Keripik</option><option>Kue basah</option><option>Manisan</option><option>Kue kering</option></select></label>
  <div class="row"><button type="button" class="btn alt" data-close>Batal</button><button class="btn">Pasang produk</button></div></form></dialog>

<dialog id="d-aff"><div id="affBody"></div><div class="row"><button class="btn alt" data-close>Tutup</button></div></dialog>
<dialog id="d-ok"><div id="okBody"></div><div class="row"><button class="btn" data-close>Lanjut belanja</button></div></dialog>
<div class="toast" id="toast" role="status"></div>
<script src="app.js?v=3"></script>
</body>
</html>
