<?php

$tokenFile = __DIR__ . '/backend/storage/app/pull.token';
$secret = is_file($tokenFile) ? trim((string) file_get_contents($tokenFile)) : '';
if ($secret === '') {
    http_response_code(404);
    exit;
}

$raw = file_get_contents('php://input');
$sig = $_SERVER['HTTP_X_HUB_SIGNATURE_256'] ?? '';
$expected = 'sha256=' . hash_hmac('sha256', $raw, $secret);
if ($sig === '' || !hash_equals($expected, $sig)) {
    http_response_code(403);
    exit;
}

$payload = json_decode($raw, true);
if (($payload['ref'] ?? '') !== 'refs/heads/host') {
    http_response_code(204);
    exit;
}

$cmd = 'cd ' . escapeshellarg(__DIR__)
    . ' && git fetch --depth 1 origin host && git checkout -f -B host origin/host && git rev-parse --short HEAD';
$out = [];
$code = 0;
exec($cmd . ' 2>&1', $out, $code);

http_response_code($code === 0 ? 200 : 500);
header('Content-Type: text/plain');
echo implode("\n", $out);
