<?php
require_once __DIR__ . '/../../api/web/secrets.php';

function sign($script) {
    $signature = null;

    // The signing key lives outside the repo. Set SIGNING_KEY_PATH in
    // api/web/config.local.php (or as an environment variable).
    $keyPath = jb_secret('SIGNING_KEY_PATH', dirname($_SERVER['DOCUMENT_ROOT']) . '/private/PrivateKey.pem');
    $key = is_readable($keyPath) ? file_get_contents($keyPath) : false;
    if ($key === false) {
        error_log('sign(): signing key not found or unreadable at configured path');
        http_response_code(500);
        exit('Signing key not configured.');
    }

    openssl_sign($script, $signature, $key, OPENSSL_ALGO_SHA1);
    return "--rbxsig" . sprintf("%%%s%%%s", base64_encode($signature), $script);
}
?>
