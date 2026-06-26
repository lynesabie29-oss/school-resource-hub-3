<?php
$pageTitle = 'Approvals';
require_once __DIR__ . '/../includes/admin_layout.php';
$pdo = db();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $id = (int)($_POST['id'] ?? 0);
    $action = $_POST['action'] ?? '';
    if (in_array($action, ['approve','reject'], true)) {
        $st = $action === 'approve' ? 'approved' : 'rejected';
        $pdo->prepare('UPDATE resources SET status=? WHERE id=?')->execute([$st, $id]);
        flash('success', ucfirst($st) . '.');
    }
    redirect('/admin/approvals.php');
}
$rows = $pdo->query("SELECT r.*, u.name AS author FROM resources r JOIN users u ON u.id=r.user_id WHERE r.status='pending' ORDER BY r.created_at ASC")->fetchAll();
?>
<?php if (!$rows): ?><div class="empty"><div class="emoji">✅</div>Nothing waiting for review.</div>
<?php else: ?>
<table class="table"><thead><tr><th>Title</th><th>Author</th><th>Type</th><th>Submitted</th><th>Actions</th></tr></thead><tbody>
<?php foreach ($rows as $r): ?>
  <tr>
    <td><a href="<?= SITE_URL ?>/resource.php?id=<?= $r['id'] ?>"><?= e($r['title']) ?></a></td>
    <td><?= e($r['author']) ?></td>
    <td><?= e($r['type']) ?></td>
    <td><?= time_ago($r['created_at']) ?></td>
    <td>
      <form method="post" style="display:inline-flex;gap:6px">
        <?= csrf_field() ?><input type="hidden" name="id" value="<?= $r['id'] ?>">
        <button name="action" value="approve" class="btn btn-sm btn-primary">Approve</button>
        <button name="action" value="reject" class="btn btn-sm btn-danger">Reject</button>
      </form>
    </td>
  </tr>
<?php endforeach; ?>
</tbody></table>
<?php endif; ?>
<?php include __DIR__ . '/../includes/admin_footer.php'; ?>
