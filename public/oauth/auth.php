<?php
declare(strict_types=1);
require __DIR__ . '/_lib.php';

$cfg = oauth_config();
$state = bin2hex(random_bytes(16));

setcookie(OAUTH_STATE_COOKIE, $state, [
    'expires' => time() + 600,
    'path' => '/oauth/',
    'secure' => true,
    'httponly' => true,
    'samesite' => 'Lax',
]);

$query = http_build_query([
    'client_id' => $cfg['client_id'],
    'redirect_uri' => oauth_redirect_uri($cfg),
    'scope' => $cfg['scope'],
    'state' => $state,
]);

header('Cache-Control: no-store');
header('Location: https://github.com/login/oauth/authorize?' . $query, true, 302);
