<?php
require_once __DIR__ . '/../includes/functions.php';
header('Content-Type: application/json');
if (!is_logged_in()) { http_response_code(401); echo json_encode(['ok'=>false,'error'=>'Login required']); exit; }
csrf_check();
$id = (int)($_POST['id'] ?? 0);
$uid = current_user()['id'];
$pdo = db();
$exists = $pdo->prepare('SELECT 1 FROM bookmarks WHERE user_id=? AND resource_id=?');
$exists->execute([$uid, $id]);
if ($exists->fetchColumn()) {
    $pdo->prepare('DELETE FROM bookmarks WHERE user_id=? AND resource_id=?')->execute([$uid, $id]);
    $b = false;
} else {
    $pdo->prepare('INSERT IGNORE INTO bookmarks (user_id,resource_id) VALUES (?,?)')->execute([$uid, $id]);
    $b = true;
}
echo json_encode(['ok'=>true, 'bookmarked'=>$b]);
