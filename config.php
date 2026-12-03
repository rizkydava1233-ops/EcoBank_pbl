<?php
// ============================================================
//  KONFIGURASI UNTUK INFINITYFREE (MySQL)
//  Ambil nilai di bawah dari: Client Area > Hosting Account >
//  MySQL Databases (buat database dulu, lalu salin datanya).
// ============================================================
define('DB_HOST', 'sql205.infinityfree.com');   // MySQL Hostname dari panel
define('DB_PORT', '3306');
define('DB_NAME', 'if0_43602276_ecobank');      // nama lengkap database (lengkap dengan awalan if0_...)
define('DB_USER', 'if0_43602276');               // "MySQL Username"
define('DB_PASS', 'Davarizky1233');  // password vPanel/akun hosting kamu

// Ubah ke true SEMENTARA bila perlu melihat detail error saat mencari masalah.
define('DEBUG', false);

date_default_timezone_set('Asia/Jakarta');
function db_dsn($name = DB_NAME) { return 'mysql:host=' . DB_HOST . ';port=' . DB_PORT . ';dbname=' . $name . ';charset=utf8mb4'; }

// --- Email untuk kode reset kata sandi ---
// Hosting gratis umumnya memblokir koneksi SMTP keluar, jadi MAIL_HOST dibiarkan kosong.
// MAIL_SECURE: 'tls' (port 587), 'ssl' (port 465), atau 'none'.
define('MAIL_HOST', '');
define('MAIL_PORT', 587);
define('MAIL_SECURE', 'tls');
define('MAIL_USER', '');
define('MAIL_PASS', '');
define('MAIL_FROM', 'no-reply@ecobank.local');
define('MAIL_FROM_NAME', 'EcoBank');
// Bila MAIL_HOST kosong, kode reset ditampilkan di layar agar fitur lupa sandi tetap bisa dicoba.
// PERINGATAN: dengan true, siapa pun yang tahu email akun bisa mereset sandinya. Set false untuk pemakaian sungguhan.
define('MAIL_DEV_SHOW_CODE', true);
