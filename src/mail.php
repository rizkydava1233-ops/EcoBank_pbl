<?php
// Kirim email lewat SMTP (tanpa library). Bila MAIL_HOST kosong, pesan hanya dicatat ke database/mail.log.

function mail_conf($k, $d = '') { return defined($k) ? constant($k) : $d; }
function mail_ready() { return mail_conf('MAIL_HOST') !== ''; }

// Mengembalikan true bila terkirim lewat SMTP, false bila hanya dicatat. Melempar Exception bila SMTP gagal.
function send_mail($to, $subject, $body) {
  if (!filter_var($to, FILTER_VALIDATE_EMAIL)) throw new Exception('Alamat email tidak valid');
  if (!mail_ready()) {
    @file_put_contents(__DIR__ . '/../database/mail.log', date('c') . " to=$to subject=$subject\n$body\n---\n", FILE_APPEND | LOCK_EX);
    return false;
  }
  $host = mail_conf('MAIL_HOST'); $port = (int)mail_conf('MAIL_PORT', 587); $sec = mail_conf('MAIL_SECURE', 'tls');
  $from = mail_conf('MAIL_FROM', 'no-reply@localhost');
  $fp = @stream_socket_client(($sec === 'ssl' ? 'ssl://' : 'tcp://') . "$host:$port", $en, $es, 12);
  if (!$fp) throw new Exception("SMTP tidak bisa terhubung: $es");
  stream_set_timeout($fp, 12);
  $rd = function ($ok) use ($fp) {
    $r = '';
    while (($l = fgets($fp, 515)) !== false) { $r .= $l; if (strlen($l) < 4 || $l[3] === ' ') break; }
    if ($r === '' || !in_array(substr($r, 0, 3), (array)$ok, true)) throw new Exception('SMTP: ' . trim($r));
  };
  $wr = function ($c, $ok) use ($fp, $rd) { fwrite($fp, $c . "\r\n"); $rd($ok); };
  try {
    $rd('220');
    $wr('EHLO localhost', '250');
    if ($sec === 'tls') {
      $wr('STARTTLS', '220');
      if (!stream_socket_enable_crypto($fp, true, STREAM_CRYPTO_METHOD_TLS_CLIENT)) throw new Exception('SMTP: TLS gagal');
      $wr('EHLO localhost', '250');
    }
    if (mail_conf('MAIL_USER') !== '') {
      $wr('AUTH LOGIN', '334');
      $wr(base64_encode(MAIL_USER), '334');
      $wr(base64_encode(mail_conf('MAIL_PASS')), '235');
    }
    $wr("MAIL FROM:<$from>", '250');
    $wr("RCPT TO:<$to>", ['250', '251']);
    $wr('DATA', '354');
    $name = '=?UTF-8?B?' . base64_encode(mail_conf('MAIL_FROM_NAME', 'EcoBank')) . '?=';
    $msg = "From: $name <$from>\r\nTo: <$to>\r\nSubject: =?UTF-8?B?" . base64_encode($subject) . "?=\r\nDate: " . date('r')
      . "\r\nMIME-Version: 1.0\r\nContent-Type: text/plain; charset=UTF-8\r\nContent-Transfer-Encoding: base64\r\n\r\n"
      . chunk_split(base64_encode($body));
    $wr($msg . "\r\n.", '250');
    @fwrite($fp, "QUIT\r\n");
  } finally { fclose($fp); }
  return true;
}
