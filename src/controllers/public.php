<?php
// Data publik untuk halaman beranda (tanpa login). Hanya angka agregat dan konten terbit.

function public_show($in, $id) {
  $c = fn($sql) => (int)q($sql)->fetchColumn();
  out([
    'stats' => [
      'nasabah' => $c("SELECT COUNT(*) FROM users WHERE role='nasabah' AND status='aktif'"),
      'petugas' => $c("SELECT COUNT(*) FROM users WHERE role='petugas' AND status='aktif'"),
      'setoran' => $c("SELECT COUNT(*) FROM pickups WHERE status='selesai'"),
      'kg'      => (float)q("SELECT COALESCE(SUM(actual),0) FROM pickups WHERE status='selesai'")->fetchColumn(),
    ],
  ]);
}
