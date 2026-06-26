<?php
$pageTitle = 'Contact messages';
require_once __DIR__ . '/../includes/admin_layout.php';
$pdo = db();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    if (isset($_POST['delete'])) $pdo->prepare('DELETE FROM messages WHERE id=?')->execute([(int)$_POST['id']]);
    if (isset($_POST['read'])) $pdo->prepare('UPDATE messages SET is_read=1 WHERE id=?')->execute([(int)$_POST['id']]);
    redirect('/admin/messages.php');
}
$rows = $pdo->query('SELECT * FROM messages ORDER BY created_at DESC')->fetchAll();
?>
<?php if (!$rows): ?><div class="empty"><div class="emoji">📭</div>No messages yet.</div>
<?php else: foreach ($rows as $m): ?>
  <div class="card" style="margin-bottom:12px">
    <div style="display:flex;justify-content:space-between">
      <div><strong><?= e($m['subject']) ?></strong> — <?= e($m['name']) ?> <span style="color:var(--muted)">&lt;<?= e($m['email']) ?>&gt;</span></div>
      <div style="color:var(--muted);font-size:.85rem"><?= time_ago($m['created_at']) ?></div>
    </div>
    <p style="margin:8px 0 0"><?= nl2br(e($m['body'])) ?></p>
    <div style="margin-top:10px;display:flex;gap:6px">
      <?php if (!$m['is_read']): ?>
        <form method="post"><?= csrf_field() ?><input type="hidden" name="id" value="<?= $m['id'] ?>"><button name="read" class="btn btn-sm">Mark read</button></form>
      <?php endif; ?>
      <form method="post" onsubmit="event.preventDefault();confirmDialog('Delete?').then(ok=>ok&&this.submit());">
        <?= csrf_field() ?><input type="hidden" name="id" value="<?= $m['id'] ?>"><button name="delete" class="btn btn-sm btn-danger">Delete</button></form>
    </div>
  </div>
<?php endforeach; endif; ?>
<?php include __DIR__ . '/../includes/admin_footer.php'; ?>
