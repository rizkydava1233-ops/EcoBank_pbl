<?php
// Lupa kata sandi: (1) minta kode ke email, (2) verifikasi kode, (3) isi kata sandi baru.
require_once __DIR__ . '/../mail.php';

const PW_TTL_MIN = 15, PW_MAX_TRY = 5, PW_COOLDOWN_SEC = 60, PW_MAX_PER_HOUR = 5;

function pw_table() {
  q("CREATE TABLE IF NOT EXISTS password_resets (
      email TEXT PRIMARY KEY, code_hash TEXT NOT NULL, expires_at TIMESTAMPTZ NOT NULL,
      attempts INT NOT NULL DEFAULT 0, sent_at TIMESTAMPTZ NOT NULL DEFAULT now(),
      sent_count INT NOT NULL DEFAULT 1, window_start TIMESTAMPTZ NOT NULL DEFAULT now())");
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
  $r = q('SELECT *, (sent_at > now() - make_interval(secs => ?)) AS cool, (window_start > now() - interval \'1 hour\') AS inwin FROM password_resets WHERE email=?', [PW_COOLDOWN_SEC, $e])->fetch();
  if ($r && ($r['cool'] || ($r['inwin'] && (int)$r['sent_count'] >= PW_MAX_PER_HOUR))) out(['ok' => true]);

  $code = str_pad((string)random_int(0, 999999), 6, '0', STR_PAD_LEFT);
  q("INSERT INTO password_resets(email,code_hash,expires_at) VALUES(?,?, now() + make_interval(mins => ?))
     ON CONFLICT (email) DO UPDATE SET code_hash=EXCLUDED.code_hash, expires_at=EXCLUDED.expires_at, attempts=0, sent_at=now(),
       sent_count = CASE WHEN password_resets.window_start < now() - interval '1 hour' THEN 1 ELSE password_resets.sent_count + 1 END,
       window_start = CASE WHEN password_resets.window_start < now() - interval '1 hour' THEN now() ELSE password_resets.window_start END",
    [$e, password_hash($code, PASSWORD_DEFAULT), PW_TTL_MIN]);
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
  $r = q('SELECT *, (expires_at > now()) AS valid FROM password_resets WHERE email=?', [$e])->fetch();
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
