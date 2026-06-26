<?php
$pageTitle = 'Dashboard';
require_once __DIR__ . '/../includes/admin_layout.php';
$pdo = db();
$counts = [
    'users'     => (int)$pdo->query('SELECT COUNT(*) FROM users')->fetchColumn(),
    'students'  => (int)$pdo->query("SELECT COUNT(*) FROM users WHERE role='student'")->fetchColumn(),
    'teachers'  => (int)$pdo->query("SELECT COUNT(*) FROM users WHERE role='teacher'")->fetchColumn(),
    'resources' => (int)$pdo->query('SELECT COUNT(*) FROM resources')->fetchColumn(),
    'pending'   => (int)$pdo->query("SELECT COUNT(*) FROM resources WHERE status='pending'")->fetchColumn(),
    'downloads' => (int)$pdo->query('SELECT COUNT(*) FROM downloads')->fetchColumn(),
];
$recent = $pdo->query("SELECT r.*, u.name AS author FROM resources r JOIN users u ON u.id=r.user_id ORDER BY r.created_at DESC LIMIT 8")->fetchAll();
?>
<div class="stat-grid">
  <div class="stat"><div class="label">Users</div><div class="value"><?= $counts['users'] ?></div></div>
  <div class="stat"><div class="label">Students</div><div class="value"><?= $counts['students'] ?></div></div>
  <div class="stat"><div class="label">Teachers</div><div class="value"><?= $counts['teachers'] ?></div></div>
  <div class="stat"><div class="label">Resources</div><div class="value"><?= $counts['resources'] ?></div></div>
  <div class="stat"><div class="label">Pending approval</div><div class="value"><?= $counts['pending'] ?></div></div>
  <div class="stat"><div class="label">Downloads</div><div class="value"><?= $counts['downloads'] ?></div></div>
</div>
<h2>Recent uploads</h2>
<table class="table"><thead><tr><th>Title</th><th>Author</th><th>Type</th><th>Status</th><th>Date</th></tr></thead><tbody>
<?php foreach ($recent as $r): ?>
  <tr>
    <td><?= e($r['title']) ?></td>
    <td><?= e($r['author']) ?></td>
    <td><?= e($r['type']) ?></td>
    <td><span class="badge <?= e($r['status']) ?>"><?= e($r['status']) ?></span></td>
    <td><?= e(date('M j, Y H:i', strtotime($r['created_at']))) ?></td>
  </tr>
<?php endforeach; ?>
</tbody></table>
<?php include __DIR__ . '/../includes/admin_footer.php'; ?>
