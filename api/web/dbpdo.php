<?php
require_once __DIR__ . '/secrets.php';
define('DB_SERVER', jb_secret('DB_SERVER'));
define('DB_USERNAME', jb_secret('DB_USERNAME'));
define('DB_PASSWORD', jb_secret('DB_PASSWORD'));
define('DB_NAME', jb_secret('DB_NAME'));
try {
    $con = new PDO("mysql:host=" . DB_SERVER . ";dbname=" . DB_NAME, DB_USERNAME, DB_PASSWORD, [ PDO::ATTR_PERSISTENT => true ]);
    $con->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    echo '<html>
    <head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8">
    <title>trashcan</title>
    </head>
    <body>
    <div style="margin: auto; text-align:left; padding: 20px;">
    <div style="font-size:16px;">
    WAKE UP TRASHCAN!!!<br>
    fail: ' . $e->getMessage() . ' this is pdo failure.
    </div>
    </div>
    </body>
    </html>';
    exit;
}
?>