<?php
// Copy this file to config.local.php (same folder) and fill it in.
// config.local.php is gitignored, so your real values never get committed.
// Any of these can also be set as environment variables instead.

return [
    // Database
    'DB_SERVER'   => 'localhost',
    'DB_USERNAME' => 'CHANGE_ME',
    'DB_PASSWORD' => 'CHANGE_ME',
    'DB_NAME'     => 'CHANGE_ME',

    // Optional: api/v1/playercount.php used its own DB login. Set these only if it
    // must keep using a separate account; otherwise it uses the main DB account above.
    // 'PLAYERCOUNT_DB_DSN'      => 'mysql:host=localhost;dbname=CHANGE_ME',
    // 'PLAYERCOUNT_DB_USER'     => 'CHANGE_ME',
    // 'PLAYERCOUNT_DB_PASSWORD' => 'CHANGE_ME',

    // Google reCAPTCHA secret key (the site key is public and stays in the page)
    'RECAPTCHA_SECRET' => 'CHANGE_ME',

    // Absolute path to the join-script signing key (PEM).
    // Keep it OUTSIDE the web root, e.g. /home/youruser/private/PrivateKey.pem
    'SIGNING_KEY_PATH' => '/path/outside/webroot/PrivateKey.pem',
];
