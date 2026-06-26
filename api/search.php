<?php
require_once __DIR__ . '/../includes/functions.php';
header('Content-Type: application/json');
$q = '%' . clean($_GET['q'] ?? '') . '%';
$stmt = db()->prepare("SELECT r.id, r.title, r.type, r.downloads, s.name AS subject
    FROM resources r LEFT JOIN subjects s ON s.id=r.subject_id
    WHERE r.status='approved' AND (r.title LIKE ? OR r.description LIKE ?)
    ORDER BY r.downloads DESC LIMIT 8");
$stmt->execute([$q, $q]);
echo json_encode($stmt->fetchAll());
