<?php
require_once __DIR__ . '/includes/functions.php';
$id = (int)($_GET['id'] ?? 0);
$pdo = db();
$stmt = $pdo->prepare('SELECT * FROM resources WHERE id=? AND status="approved"');
$stmt->execute([$id]); $r = $stmt->fetch();
if (!$r) { http_response_code(404); die('Not found'); }

$path = UPLOAD_DIR . $r['file_name'];
if (!is_file($path)) { http_response_code(404); die('File missing'); }

$pdo->prepare('UPDATE resources SET downloads = downloads + 1 WHERE id=?')->execute([$id]);
$pdo->prepare('INSERT INTO downloads (user_id,resource_id,ip) VALUES (?,?,?)')
    ->execute([current_user()['id'] ?? null, $id, $_SERVER['REMOTE_ADDR'] ?? null]);

$safeName = preg_replace('/[^A-Za-z0-9_.-]+/', '_', $r['title']) . '.' . $r['file_ext'];
header('Content-Type: application/octet-stream');
header('Content-Length: ' . filesize($path));
header('Content-Disposition: attachment; filename="' . $safeName . '"');
header('X-Content-Type-Options: nosniff');
readfile($path);
exit;
