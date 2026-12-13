<?php
if (session_status() !== PHP_SESSION_ACTIVE) session_start();

$host = getenv('DB_HOST') ?: 'localhost';
$user = getenv('DB_USER') ?: 'root';
$pass = getenv('DB_PASS') ?: '';
$database = getenv('DB_NAME') ?: 'db_ecommerce';
$koneksi = new mysqli($host, $user, $pass, $database);
if ($koneksi->connect_error) {
    http_response_code(500);
    die('Koneksi database gagal. Periksa konfigurasi database pada koneksi.php.');
}
$koneksi->set_charset('utf8mb4');

function rupiah($angka) { return 'Rp' . number_format((float)$angka, 0, ',', '.'); }
function e($value) { return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8'); }
function csrf_token() { if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(32)); return $_SESSION['csrf']; }
function csrf_check() { if (!hash_equals($_SESSION['csrf'] ?? '', $_POST['csrf'] ?? '')) { http_response_code(419); exit('Sesi formulir tidak berlaku. Muat ulang halaman dan coba lagi.'); } }
function cart_count() { return array_sum(array_map('intval', $_SESSION['keranjang'] ?? [])); }
function redirect($url) { header('Location: ' . $url); exit; }
