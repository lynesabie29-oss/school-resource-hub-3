<?php
require_once __DIR__ . '/../includes/functions.php';
require_role('teacher');
$pageTitle = 'Teacher dashboard';
$pdo = db(); $uid = current_user()['id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $id = (int)($_POST['id'] ?? 0);
    if (isset($_POST['delete'])) {
        $pdo->prepare('DELETE FROM resources WHERE id=? AND user_id=?')->execute([$id, $uid]);
        flash('success','Deleted.');
    }
    redirect('/teacher/dashboard.php');
}

$mine = $pdo->prepare("SELECT r.*, s.name AS subject FROM resources r LEFT JOIN subjects s ON s.id=r.subject_id WHERE r.user_id=? ORDER BY r.created_at DESC");
$mine->execute([$uid]); $rows = $mine->fetchAll();
include __DIR__ . '/../includes/header.php'; ?>
<h1>Teacher dashboard</h1>
<div class="stat-grid">
  <div class="stat"><div class="label">My uploads</div><div class="value"><?= count($rows) ?></div></div>
  <div class="stat"><div class="label">Total downloads</div><div class="value"><?= array_sum(array_column($rows, 'downloads')) ?></div></div>
  <div class="stat"><div class="label">Total views</div><div class="value"><?= array_sum(array_column($rows, 'views')) ?></div></div>
</div>
<div style="display:flex;gap:10px;margin-bottom:18px">
  <a class="btn btn-primary" href="<?= SITE_URL ?>/upload.php">Upload new resource</a>
  <a class="btn btn-ghost" href="<?= SITE_URL ?>/profile.php">Edit profile</a>
</div>
<h2>My resources</h2>
<?php if (!$rows): ?><div class="empty"><div class="emoji">📚</div>Nothing uploaded yet.</div>
<?php else: ?>
<table class="table"><thead><tr><th>Title</th><th>Subject</th><th>Status</th><th>↓</th><th>👁</th><th></th></tr></thead><tbody>
<?php foreach ($rows as $r): ?>
  <tr>
    <td><a href="<?= SITE_URL ?>/resource.php?id=<?= $r['id'] ?>"><?= e($r['title']) ?></a></td>
    <td><?= e($r['subject'] ?? '—') ?></td>
    <td><span class="badge <?= e($r['status']) ?>"><?= e($r['status']) ?></span></td>
    <td><?= (int)$r['downloads'] ?></td>
    <td><?= (int)$r['views'] ?></td>
    <td>
      <form method="post" style="display:inline" onsubmit="event.preventDefault();confirmDialog('Delete this resource?').then(ok=>ok&&this.submit());">
        <?= csrf_field() ?><input type="hidden" name="id" value="<?= $r['id'] ?>">
        <button name="delete" class="btn btn-sm btn-danger">Delete</button>
      </form>
    </td>
  </tr>
<?php endforeach; ?>
</tbody></table>
<?php endif; ?>
<?php include __DIR__ . '/../includes/footer.php'; ?>
