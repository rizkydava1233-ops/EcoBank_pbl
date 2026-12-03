<?php
// Reward dan tarif poin (admin).

function reward_save($in, $id) {
  need('admin');
  $name = trim($in['name'] ?? '');
  $cost = (int)($in['cost'] ?? 0);
  $stock = (int)($in['stock'] ?? -1);
  $ic = $in['ic'] ?? 'gift';
  if ($name === '' || $cost <= 0 || $stock < 0 || !in_array($ic, ['gift', 'bag', 'sprout', 'plant', 'soap', 'cup', 'ticket'])) fail('Data reward tidak valid');
  q('INSERT INTO rewards(ic,name,cost,stock0) VALUES(?,?,?,?)', [$ic, mb_substr($name, 0, 80), $cost, $stock]);
  out(['ok' => true]);
}

function reward_stock($in, $id) {
  need('admin');
  $d = (int)($in['d'] ?? 0);
  $n = q('UPDATE rewards SET stock0 = stock0 + ? WHERE id=? AND stock0 + ? >= (SELECT COUNT(*) FROM redeems WHERE rid=rewards.id)', [$d, $id, $d])->rowCount();
  $n ? out(['ok' => true]) : fail('Stok tidak boleh kurang dari 0');
}

function reward_delete($in, $id) {
  need('admin');
  q('DELETE FROM rewards WHERE id=?', [$id]);
  out(['ok' => true]);
}

function rates_save($in, $id) {
  need('admin');
  foreach ((array)($in['rates'] ?? []) as $k => $v) {
    if ((int)$v > 0) q('UPDATE rates SET points=? WHERE type=?', [(int)$v, $k]);
  }
  out(['ok' => true]);
}

// Jenis sampah (tarif) yang bisa ditambah/dihapus admin.
function rate_add($in, $id) {
  need('admin');
  $name = trim(preg_replace('/\s+/', ' ', (string)($in['name'] ?? '')));
  $pts = (int)($in['points'] ?? 0);
  if (mb_strlen($name) < 2 || mb_strlen($name) > 30 || !preg_match('/^[\p{L}\p{N} \-\/&()]+$/u', $name) || ctype_digit($name)) fail('Nama jenis 2-30 karakter (huruf/angka), tidak boleh hanya angka');
  if ($pts < 1 || $pts > 100000) fail('Poin per kg harus 1 sampai 100.000');
  if (q('SELECT 1 FROM rates WHERE lower(type)=lower(?)', [$name])->fetch()) fail('Jenis sampah ini sudah ada');
  q('INSERT INTO rates(type,points) VALUES(?,?)', [$name, $pts]);
  out(['ok' => true]);
}

function rate_delete($in, $id) {
  need('admin');
  $t = (string)($in['type'] ?? '');
  if ((int)q('SELECT COUNT(*) FROM rates')->fetchColumn() <= 1) fail('Minimal harus ada satu jenis sampah');
  $used = false;
  foreach (q("SELECT items FROM pickups WHERE status IN ('menunggu','diterima','berangkat')") as $row) {
    foreach ((array)json_decode($row['items'], true) as $it) if (($it['type'] ?? null) === $t) { $used = true; break 2; }
  }
  if ($used) fail('Masih ada penjemputan aktif dengan jenis ini. Selesaikan atau batalkan dulu.');
  q('DELETE FROM rates WHERE type=?', [$t]);
  out(['ok' => true]);
}
