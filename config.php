<?php
// Sesuaikan dengan PostgreSQL di Laragon kamu
define('DB_HOST', '127.0.0.1');
define('DB_PORT', '5432');
define('DB_NAME', 'ecobank_php');
define('DB_USER', 'postgres');
define('DB_PASS', 'dava1233');
date_default_timezone_set('Asia/Jakarta');
function db_dsn($name = DB_NAME) { return 'pgsql:host=' . DB_HOST . ';port=' . DB_PORT . ';dbname=' . $name; }

// --- Email untuk kode reset kata sandi ---
// Isi MAIL_HOST dengan server SMTP asli (mis. smtp.gmail.com + App Password) agar email benar-benar terkirim.
// MAIL_SECURE: 'tls' (port 587), 'ssl' (port 465), atau 'none'.
define('MAIL_HOST', '');
define('MAIL_PORT', 587);
define('MAIL_SECURE', 'tls');
define('MAIL_USER', '');
define('MAIL_PASS', '');
define('MAIL_FROM', 'no-reply@ecobank.local');
define('MAIL_FROM_NAME', 'EcoBank');
// HANYA UNTUK PENGEMBANGAN LOKAL: bila MAIL_HOST kosong, kode ditampilkan di layar dan dicatat di database/mail.log.
// WAJIB false saat dipakai sungguhan, karena kode di layar membuat verifikasi email tidak berarti.
define('MAIL_DEV_SHOW_CODE', true);
