<?php
declare(strict_types=1);
require __DIR__ . '/_lib.php';

$cfg = oauth_config();
$origin = $cfg['site_url'];

$expected = $_COOKIE[OAUTH_STATE_COOKIE] ?? '';
setcookie(OAUTH_STATE_COOKIE, '', ['expires' => time() - 3600, 'path' => '/oauth/', 'secure' => true, 'httponly' => true, 'samesite' => 'Lax']);

if (isset($_GET['error'])) {
    oauth_send_result($origin, 'error', ['message' => (string) ($_GET['error_description'] ?? $_GET['error'])]);
}

$code = is_string($_GET['code'] ?? null) ? $_GET['code'] : '';
$state = is_string($_GET['state'] ?? null) ? $_GET['state'] : '';

if ($code === '' || $expected === '' || !hash_equals($expected, $state)) {
    oauth_send_result($origin, 'error', ['message' => 'Sesi login tidak valid atau kedaluwarsa. Silakan coba lagi.']);
}

$result = oauth_exchange_code($cfg, $code);
if (empty($result['access_token'])) {
    $msg = $result['error_description'] ?? $result['error'] ?? 'Gagal mendapatkan token dari GitHub.';
    oauth_send_result($origin, 'error', ['message' => (string) $msg]);
}

oauth_send_result($origin, 'success', ['token' => $result['access_token'], 'provider' => 'github']);
