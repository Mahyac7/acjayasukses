<?php
declare(strict_types=1);

/**
 * Proxy OAuth GitHub untuk panel admin Decap CMS.
 *
 * Rahasia TIDAK disimpan di repo. Buat file `decap-oauth.php` satu folder DI ATAS
 * public_html (mis. /home/<user-cpanel>/decap-oauth.php) dengan isi:
 *
 *   <?php
 *   return [
 *     'client_id'     => 'Iv1.xxxxxxxx',
 *     'client_secret' => 'xxxxxxxxxxxxxxxx',
 *     'site_url'      => 'https://domainanda.com',
 *   ];
 */

const OAUTH_STATE_COOKIE = 'decap_oauth_state';

function oauth_config(): array
{
    $path = getenv('DECAP_OAUTH_CONFIG') ?: dirname($_SERVER['DOCUMENT_ROOT']) . '/decap-oauth.php';
    if (!is_readable($path)) {
        oauth_fail('File konfigurasi OAuth tidak ditemukan. Lihat README bagian "Login admin".', 500);
    }
    $cfg = require $path;
    foreach (['client_id', 'client_secret', 'site_url'] as $key) {
        if (empty($cfg[$key]) || !is_string($cfg[$key])) {
            oauth_fail("Konfigurasi OAuth tidak lengkap: '$key' kosong.", 500);
        }
    }
    $cfg['site_url'] = rtrim($cfg['site_url'], '/');
    $cfg['scope'] = $cfg['scope'] ?? 'public_repo,read:user';
    return $cfg;
}

function oauth_redirect_uri(array $cfg): string
{
    return $cfg['site_url'] . '/oauth/callback.php';
}

function oauth_fail(string $message, int $status = 400)
{
    http_response_code($status);
    header('Content-Type: text/plain; charset=utf-8');
    header('Cache-Control: no-store');
    echo $message;
    exit;
}

/** Kirim hasil login ke jendela admin (window.opener) lewat postMessage. */
function oauth_send_result(string $origin, string $status, array $payload)
{
    $message = 'authorization:github:' . $status . ':' . json_encode($payload, JSON_UNESCAPED_SLASHES);
    $flags = JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_SLASHES;
    header('Content-Type: text/html; charset=utf-8');
    header('Cache-Control: no-store');
    header('Referrer-Policy: no-referrer');
    $jsOrigin = json_encode($origin, $flags);
    $jsMessage = json_encode($message, $flags);
    echo <<<HTML
<!doctype html>
<html lang="id"><head><meta charset="utf-8"><title>Login…</title></head>
<body><p>Memproses login, jendela ini akan tertutup otomatis…</p>
<script>
(function () {
  var origin = {$jsOrigin};
  var message = {$jsMessage};
  if (!window.opener) { document.body.textContent = 'Buka halaman ini dari /admin/.'; return; }
  window.addEventListener('message', function (e) {
    if (e.origin !== origin) return;
    window.opener.postMessage(message, origin);
  }, false);
  window.opener.postMessage('authorizing:github', origin);
})();
</script>
</body></html>
HTML;
    exit;
}

function oauth_exchange_code(array $cfg, string $code): array
{
    $body = http_build_query([
        'client_id' => $cfg['client_id'],
        'client_secret' => $cfg['client_secret'],
        'code' => $code,
        'redirect_uri' => oauth_redirect_uri($cfg),
    ]);
    $url = 'https://github.com/login/oauth/access_token';
    $headers = ['Accept: application/json', 'Content-Type: application/x-www-form-urlencoded', 'User-Agent: decap-oauth-php'];

    if (function_exists('curl_init')) {
        $ch = curl_init($url);
        curl_setopt_array($ch, [
            CURLOPT_POST => true,
            CURLOPT_POSTFIELDS => $body,
            CURLOPT_HTTPHEADER => $headers,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT => 15,
        ]);
        $raw = curl_exec($ch);
        $err = curl_error($ch);
        curl_close($ch);
    } else {
        $raw = @file_get_contents($url, false, stream_context_create(['http' => [
            'method' => 'POST',
            'header' => implode("\r\n", $headers),
            'content' => $body,
            'timeout' => 15,
        ]]));
        $err = $raw === false ? 'request gagal' : '';
    }

    if ($raw === false || $raw === '') {
        return ['error' => 'Tidak bisa menghubungi GitHub: ' . $err];
    }
    $data = json_decode((string) $raw, true);
    return is_array($data) ? $data : ['error' => 'Respons GitHub tidak valid'];
}
