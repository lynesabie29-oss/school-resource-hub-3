<?php
require_once __DIR__ . '/../includes/functions.php';
header('Content-Type: application/json');
if (!is_logged_in()) { http_response_code(401); echo json_encode(['ok'=>false,'error'=>'Login required']); exit; }
csrf_check();
$id = (int)($_POST['id'] ?? 0);
if (!$id) { echo json_encode(['ok'=>false,'error'=>'Bad id']); exit; }
$uid = current_user()['id'];
$pdo = db();
$exists = $pdo->prepare('SELECT 1 FROM likes WHERE user_id=? AND resource_id=?');
$exists->execute([$uid, $id]);
if ($exists->fetchColumn()) {
    $pdo->prepare('DELETE FROM likes WHERE user_id=? AND resource_id=?')->execute([$uid, $id]);
    $liked = false;
} else {
    $pdo->prepare('INSERT IGNORE INTO likes (user_id,resource_id) VALUES (?,?)')->execute([$uid, $id]);
    $liked = true;
}
$count = (int)$pdo->query("SELECT COUNT(*) FROM likes WHERE resource_id=$id")->fetchColumn();
echo json_encode(['ok'=>true, 'liked'=>$liked, 'count'=>$count]);
