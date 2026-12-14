<?php
/**
 * Legacy mysqli connection for endpoints not yet migrated to PDO.
 * Uses the same hosting environment variables as api/web/dbpdo.php.
 */
$host = getenv('JUROBRIX_DB_HOST') ?: '';
$user = getenv('JUROBRIX_DB_USER') ?: '';
$password = getenv('JUROBRIX_DB_PASSWORD');
$database = getenv('JUROBRIX_DB_NAME') ?: '';

if ($host === '' || $user === '' || $database === '' || $password === false) {
    error_log('JUROBRIX legacy mysqli database configuration is incomplete.');
    http_response_code(503);
    exit('The database is not configured. Please contact the site administrator.');
}

try {
    $link = mysqli_connect($host, $user, $password, $database);
    if (!$link) {
        throw new RuntimeException(mysqli_connect_error());
    }
    mysqli_set_charset($link, 'utf8mb4');
    $conn = $link;
} catch (Throwable $e) {
    error_log('JUROBRIX legacy mysqli connection failed: ' . $e->getMessage());
    http_response_code(503);
    exit('The database is temporarily unavailable. Please try again later.');
}
?>