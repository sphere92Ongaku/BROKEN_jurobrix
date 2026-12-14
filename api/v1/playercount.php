<?php
require_once __DIR__ . '/../web/secrets.php';
header("Content-type: text/plain");
include "../../api/web/config.php";
$allowedUserAgent = 'Goldblox';

$userAgent = $_SERVER['HTTP_USER_AGENT'];

if ($userAgent === $allowedUserAgent) {
$pid = (int)$_GET['placeId'];
$action = htmlspecialchars((string)$_GET['action']);
$pcount = (int)$_GET['PlayerCount'];
if (empty($action)) {
  die("actionactionactionactionactionactionaction");
}
try {
    // Credentials come from api/web/config.local.php. PLAYERCOUNT_* are optional overrides;
    // without them this uses the main DB account.
    $dsn = jb_secret('PLAYERCOUNT_DB_DSN', 'mysql:host=' . jb_secret('DB_SERVER') . ';dbname=' . jb_secret('DB_NAME'));
    $con = new PDO($dsn, jb_secret('PLAYERCOUNT_DB_USER', jb_secret('DB_USERNAME')), jb_secret('PLAYERCOUNT_DB_PASSWORD', jb_secret('DB_PASSWORD')));
    $con->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
  switch ($action) {
    case 'PlayerAdded':
      $upd = $con->prepare("UPDATE `catalog` SET players = :newplr WHERE id = $pid AND type='place'");
      $upd->execute([":newplr" => $pcount]);
      break;
      
    case 'PlayerRemoving':
      $upd = $con->prepare("UPDATE `catalog` SET players = :newplr WHERE id = $pid AND type='place'");
      $upd->execute([":newplr" => $pcount]);
      break;
    
    default:
      die('actionactionactionactionactionactionaction');
      break;
  }
   
} catch (PDOException $e) {
  die("Error: " . $e->getMessage());
}
 } else {
echo ('nah');
exit;
}
?>
