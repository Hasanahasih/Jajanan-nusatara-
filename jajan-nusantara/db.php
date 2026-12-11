<?php
// Koneksi SQLite (file data/jajan.sqlite dibuat otomatis). Butuh ekstensi pdo_sqlite.
function db(): PDO {
  static $pdo;
  if ($pdo) return $pdo;
  if (!is_dir(__DIR__.'/data')) mkdir(__DIR__.'/data', 0775, true);
  $pdo = new PDO('sqlite:'.__DIR__.'/data/jajan.sqlite');
  $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
  $pdo->exec(file_get_contents(__DIR__.'/schema.sql'));
  if (!$pdo->query('SELECT COUNT(*) FROM products')->fetchColumn()) {
    $st = $pdo->prepare('INSERT INTO products(name,region,category,price,emoji,type,flash,min_qty,seller) VALUES(?,?,?,?,?,?,?,?,?)');
    foreach ([
      ['Keripik Pisang Lampung','Lampung','Keripik',25000,'🍌','b2c',30,0,null],
      ['Bakpia Pathok Kumbu','Yogyakarta','Kue kering',35000,'🥮','b2c',0,0,null],
      ['Dodol Garut Premium','Garut','Manisan',28000,'🍬','b2c',20,0,null],
      ['Lapis Surabaya','Surabaya','Kue basah',85000,'🍰','b2c',0,0,null],
      ['Keripik Tempe Sagu','Malang','Keripik',18000,'🍘','c2c',0,0,'Lapak Bu Sari'],
      ['Wingko Babat Kelapa','Lamongan','Kue kering',22000,'🥥','c2c',25,0,'Wingko Mbak Rini'],
      ['Kue Lumpur Mini','Medan','Kue basah',30000,'🧁','c2c',0,0,'Dapur Kak Dewi'],
      ['Manisan Pala Bogor','Bogor','Manisan',27000,'🍑','c2c',0,0,'Pala Pak Haji'],
      ['Keripik Singkong Balado (karton 20 pak)','Padang','Keripik',320000,'📦','b2b',0,5,'CV Minang Jaya'],
      ['Bakpia Mini (karton 12 box)','Yogyakarta','Kue kering',300000,'📦','b2b',0,5,'PT Kumbu Sejahtera'],
      ['Dodol Garut (karton 24 pak)','Garut','Manisan',380000,'📦','b2b',10,5,'UD Garut Manis'],
    ] as $r) $st->execute($r);
    $pdo->exec("INSERT INTO vouchers VALUES('JAJAN10','Diskon 10% min. belanja Rp50.000',10,0,0,50000),('ONGKIR','Potongan ongkir Rp15.000',0,0,15000,0),('HEMAT25','Potongan Rp25.000 min. Rp250.000',0,25000,0,250000),('GROSIR50','Potongan Rp50.000 min. belanja Rp1.000.000',0,50000,0,1000000)");
  }
  return $pdo;
}
