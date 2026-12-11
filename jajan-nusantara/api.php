<?php
require __DIR__.'/db.php';
header('Content-Type: application/json; charset=utf-8');
const SHIP = 15000, TIER = 10, TIERPCT = 0.10, COMM = 0.05;
$a = $_GET['a'] ?? '';
$in = json_decode(file_get_contents('php://input'), true) ?? [];
function out($d, int $c = 200) { http_response_code($c); echo json_encode($d, JSON_UNESCAPED_UNICODE); exit; }
function clean($s, int $max = 120): string { $s = trim(strip_tags((string)$s)); return function_exists('mb_substr') ? mb_substr($s, 0, $max) : substr($s, 0, $max); }
try {
  $db = db();
  switch ($a) {
    case 'products':
      $rows = $db->query('SELECT id,name n,region r,category c,price p,emoji e,type t,flash f,min_qty mn,seller s FROM products ORDER BY id')->fetchAll(PDO::FETCH_ASSOC);
      foreach ($rows as &$x) { $x['id']=(int)$x['id']; $x['p']=(int)$x['p']; $x['f']=(int)$x['f']; $x['min']=(int)$x['mn']; unset($x['mn']); }
      out($rows);
    case 'vouchers':
      $o = [];
      foreach ($db->query('SELECT * FROM vouchers') as $v)
        $o[$v['code']] = ['d'=>$v['descr'],'pct'=>(int)$v['pct'],'off'=>(int)$v['cut'],'ship'=>(int)$v['shipcut'],'min'=>(int)$v['min_amt']];
      out($o);
    case 'sell':
      $n = clean($in['n'] ?? ''); $s = clean($in['s'] ?? ''); $r = clean($in['r'] ?? ''); $c = clean($in['c'] ?? 'Keripik'); $p = (int)($in['pr'] ?? 0);
      if (!$n || !$s || !$r || $p < 1000) out(['error'=>'Lengkapi data produk, harga minimal Rp1.000'], 422);
      $db->prepare("INSERT INTO products(name,region,category,price,emoji,type,seller) VALUES(?,?,?,?,'🧺','c2c',?)")->execute([$n,$r,$c,$p,$s]);
      out(['ok'=>true]);
    case 'share':
      $db->prepare('INSERT INTO aff_clicks(code,product_id) VALUES(?,?)')->execute([clean($in['code'] ?? '', 20), (int)($in['pid'] ?? 0)]);
      out(['ok'=>true]);
    case 'order':
      $items = $in['items'] ?? [];
      if (!$items) out(['error'=>'Keranjang kosong'], 422);
      $name = clean($in['name'] ?? ''); $phone = clean($in['phone'] ?? '', 20); $addr = clean($in['address'] ?? '', 300);
      if (!$name || !$phone || !$addr) out(['error'=>'Data pengiriman belum lengkap'], 422);
      $get = $db->prepare('SELECT * FROM products WHERE id=?'); $sub = 0; $lines = [];
      foreach ($items as $it) {            // harga dihitung ulang di server
        $get->execute([(int)$it['id']]); $p = $get->fetch(PDO::FETCH_ASSOC); $q = (int)$it['q'];
        if (!$p || $q < 1) out(['error'=>'Produk tidak valid'], 422);
        if ($p['type']==='b2b' && $q < $p['min_qty']) out(['error'=>"{$p['name']}: minimal {$p['min_qty']} karton"], 422);
        $u = $p['price'] * (1 - $p['flash']/100); if ($p['type']==='b2b' && $q >= TIER) $u *= 1 - TIERPCT;
        $sub += $u * $q; $lines[] = [$p['id'], $q, $u];
      }
      $disc = 0; $ship = SHIP; $vc = clean($in['voucher'] ?? '', 20);
      if ($vc) { $v = $db->prepare('SELECT * FROM vouchers WHERE code=?'); $v->execute([$vc]); $v = $v->fetch(PDO::FETCH_ASSOC);
        if ($v && $sub >= $v['min_amt']) { $disc = $v['pct'] ? $sub*$v['pct']/100 : $v['cut']; $ship = max(0, $ship - $v['shipcut']); } else $vc = null; }
      $total = $sub - $disc + $ship; $id = 'JN-'.strtoupper(bin2hex(random_bytes(3)));
      $db->beginTransaction();
      $db->prepare('INSERT INTO orders(id,buyer,name,phone,address,pay,subtotal,discount,shipping,total,voucher,ref) VALUES(?,?,?,?,?,?,?,?,?,?,?,?)')
         ->execute([$id, clean($in['code'] ?? '',20), $name, $phone, $addr, clean($in['pay'] ?? '',30), $sub, $disc, $ship, $total, $vc, clean($in['ref'] ?? '',20) ?: null]);
      $ins = $db->prepare('INSERT INTO order_items(order_id,product_id,qty,unit_price) VALUES(?,?,?,?)');
      foreach ($lines as $l) $ins->execute([$id, ...$l]);
      $db->commit();
      out(['id'=>$id, 'total'=>$total]);
    case 'aff':
      $c = clean($_GET['code'] ?? '', 20);
      $q = fn($sql) => (function() use ($db,$sql,$c){ $s=$db->prepare($sql); $s->execute([$c]); return $s->fetchColumn(); })();
      $recent = $db->prepare('SELECT id,total,pay,ref FROM orders WHERE buyer=? OR ref=? ORDER BY created_at DESC, rowid DESC LIMIT 5');
      $recent->execute([$c,$c]); $recent = $recent->fetchAll(PDO::FETCH_ASSOC);
      foreach ($recent as &$r) $r['total'] = (float)$r['total'];
      out(['shares'=>(int)$q('SELECT COUNT(*) FROM aff_clicks WHERE code=?'), 'orders_via'=>(int)$q('SELECT COUNT(*) FROM orders WHERE ref=?'),
           'earn'=>(float)$q('SELECT COALESCE(SUM(total),0) FROM orders WHERE ref=?') * COMM, 'recent'=>$recent]);
    default: out(['error'=>'Endpoint tidak dikenal'], 404);
  }
} catch (Throwable $e) { error_log($e->getMessage()); out(['error'=>'Terjadi kesalahan server'], 500); }
