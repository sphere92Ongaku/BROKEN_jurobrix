<?php
/**
 * JUROBRIX database connection.
 *
 * Configure these environment variables in your hosting panel:
 * JUROBRIX_DB_HOST, JUROBRIX_DB_NAME, JUROBRIX_DB_USER, JUROBRIX_DB_PASSWORD.
 */
$dbHost = getenv('JUROBRIX_DB_HOST') ?: '';
$dbName = getenv('JUROBRIX_DB_NAME') ?: '';
$dbUser = getenv('JUROBRIX_DB_USER') ?: '';
$dbPassword = getenv('JUROBRIX_DB_PASSWORD');

if ($dbHost === '' || $dbName === '' || $dbUser === '' || $dbPassword === false) {
    error_log('JUROBRIX database configuration is incomplete.');
    http_response_code(503);
    exit('The database is not configured. Please contact the site administrator.');
}

define('DB_SERVER', $dbHost);
define('DB_USERNAME', $dbUser);
define('DB_PASSWORD', $dbPassword);
define('DB_NAME', $dbName);

try {
    $dsn = 'mysql:host=' . $dbHost . ';dbname=' . $dbName . ';charset=utf8mb4';
    $con = new PDO($dsn, $dbUser, $dbPassword, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
        PDO::ATTR_PERSISTENT => false,
    ]);
} catch (PDOException $e) {
    error_log('JUROBRIX database connection failed: ' . $e->getMessage());
    http_response_code(503);
    exit('The database is temporarily unavailable. Please try again later.');
}
