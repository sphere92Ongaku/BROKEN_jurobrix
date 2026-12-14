<?php
require_once($_SERVER['DOCUMENT_ROOT'] . '/api/web/config.php');

if (!$auth) {
    header('Location: /Login/Default.aspx');
    exit;
}

$csrfToken = $_GET['csrf_token'] ?? '';
if (!is_string($csrfToken) || !CSRF::check($csrfToken, 'logout')) {
    http_response_code(403);
    exit('Invalid logout request. Please return to the site and try again.');
}

if (isset($_GET['all'])) {
    $stmt = $con->prepare('DELETE FROM sessions WHERE userId = :id');
    $stmt->bindValue(':id', (int)$_USER['id'], PDO::PARAM_INT);
} else {
    $session = $_COOKIE['GOLDBLOSECURITY'] ?? '';
    if (!is_string($session) || $session === '') {
        header('Location: /');
        exit;
    }
    $stmt = $con->prepare('DELETE FROM sessions WHERE sessKey = :sessKey');
    $stmt->bindValue(':sessKey', $session, PDO::PARAM_STR);
}

if ($stmt->execute()) {
    $secure = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off');
    setcookie('GOLDBLOSECURITY', '', [
        'expires' => time() - 3600,
        'path' => '/',
        'secure' => $secure,
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    unset($_COOKIE['GOLDBLOSECURITY']);
    if (session_status() === PHP_SESSION_ACTIVE) {
        $_SESSION = [];
        session_destroy();
    }
    header('Location: /');
    exit;
}

http_response_code(500);
echo 'Failed to log out. Please try again later.';
