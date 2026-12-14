<?php
// Loads deployment secrets from outside version control.
//
// Lookup order:
//   1. environment variable with the same name
//   2. api/web/config.local.php (gitignored, see config.local.example.php)
//
// Never commit real credentials, keys or API secrets to this repo.

if (!function_exists('jb_secret')) {
    function jb_secret($name, $default = null)
    {
        static $local = null;
        if ($local === null) {
            $path = __DIR__ . '/config.local.php';
            $local = is_file($path) ? require $path : [];
            if (!is_array($local)) {
                $local = [];
            }
        }

        $env = getenv($name);
        if ($env !== false && $env !== '') {
            return $env;
        }

        return array_key_exists($name, $local) ? $local[$name] : $default;
    }
}
