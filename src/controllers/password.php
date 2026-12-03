<?php
// Lupa kata sandi: (1) minta kode ke email, (2) verifikasi kode, (3) isi kata sandi baru.
require_once __DIR__ . '/../mail.php';

const PW_TTL_MIN = 15, PW_MAX_TRY = 5, PW_COOLDOWN_SEC = 60, PW_MAX_PER_HOUR = 5;

function pw_table() {
  q("CREATE TABLE IF NOT EXISTS password_resets (
      email VARCHAR(190) NOT NULL PRIMARY KEY, code_hash VARCHAR(255) NOT NULL, expires_at DATETIME NOT NULL,
      attempts INT NOT NULL DEFAULT 0, sent_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
      sent_count INT NOT NULL DEFAULT 1, window_start DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
}

function pw_email($in) {
  $e = strtolower(trim($in['email'] ?? ''));
  if (!filter_var($e, FILTER_VALIDATE_EMAIL)) fail('Masukkan email yang valid');
  return $e;
}

// Respons selalu sama, baik email terdaftar maupun tidak, agar email orang lain tidak bisa ditebak.
function pw_request($in, $id) {
  $e = pw_email($in);
  pw_table();
  $u = q('SELECT id FROM users WHERE email=?', [$e])->fetch();
  if (!$u) { usleep(400000); out(['ok' => true]); }
  $r = q('SELECT *, (sent_at > NOW() - INTERVAL ' . (int)PW_COOLDOWN_SEC . ' SECOND) AS cool, (window_start > NOW() - INTERVAL 1 HOUR) AS inwin FROM password_resets WHERE email=?', [$e])->fetch();
  if ($r && ($r['cool'] || ($r['inwin'] && (int)$r['sent_count'] >= PW_MAX_PER_HOUR))) out(['ok' => true]);

  $code = str_pad((string)random_int(0, 999999), 6, '0', STR_PAD_LEFT);
  // Urutan SET penting di MySQL: sent_count dihitung sebelum window_start diubah
  q('INSERT INTO password_resets(email,code_hash,expires_at) VALUES(?,?, NOW() + INTERVAL ' . (int)PW_TTL_MIN . ' MINUTE)
     ON DUPLICATE KEY UPDATE code_hash=VALUES(code_hash), expires_at=VALUES(expires_at), attempts=0,
       sent_count = IF(window_start < NOW() - INTERVAL 1 HOUR, 1, sent_count + 1),
       window_start = IF(window_start < NOW() - INTERVAL 1 HOUR, NOW(), window_start),
       sent_at = NOW()',
    [$e, password_hash($code, PASSWORD_DEFAULT)]);
  try {
    $sent = send_mail($e, 'Kode reset kata sandi EcoBank',
      "Kode verifikasi kamu: $code\n\nKode berlaku " . PW_TTL_MIN . " menit. Jangan bagikan kode ini ke siapa pun.\nJika kamu tidak meminta reset kata sandi, abaikan email ini.");
  } catch (Throwable $x) {
    error_log($x);
    q('DELETE FROM password_resets WHERE email=?', [$e]);
    fail('Email belum bisa dikirim. Hubungi admin.', 500);
  }
  $res = ['ok' => true];
  if (!$sent && mail_conf('MAIL_DEV_SHOW_CODE', false)) $res['devCode'] = $code;
  out($res);
}

// Cek kode tanpa menghapusnya. Salah lebih dari PW_MAX_TRY kali: kode hangus.
function pw_check($e, $code) {
  pw_table();
  $r = q('SELECT *, (expires_at > NOW()) AS valid FROM password_resets WHERE email=?', [$e])->fetch();
  if (!$r || !$r['valid'] || (int)$r['attempts'] >= PW_MAX_TRY) fail('Kode salah atau sudah kedaluwarsa. Minta kode baru.', 400);
  if (!preg_match('/^\d{6}$/', (string)$code) || !password_verify($code, $r['code_hash'])) {
    q('UPDATE password_resets SET attempts = attempts + 1 WHERE email=?', [$e]);
    usleep(300000);
    fail('Kode salah' . ((int)$r['attempts'] + 1 >= PW_MAX_TRY ? '. Batas percobaan habis, minta kode baru.' : '.'), 400);
  }
}

function pw_verify($in, $id) {
  pw_check(pw_email($in), trim((string)($in['code'] ?? '')));
  out(['ok' => true]);
}

function pw_reset($in, $id) {
  $e = pw_email($in);
  $p = (string)($in['pass'] ?? '');
  if (strlen($p) < 6 || strlen($p) > 72) fail('Kata sandi baru minimal 6 karakter');
  pw_check($e, trim((string)($in['code'] ?? '')));
  q('UPDATE users SET pass_hash=? WHERE email=?', [password_hash($p, PASSWORD_DEFAULT), $e]);
  q('DELETE FROM password_resets WHERE email=?', [$e]);
  out(['ok' => true]);
}
