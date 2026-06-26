<?php
$pageTitle = 'Resources';
require_once __DIR__ . '/../includes/admin_layout.php';
$pdo = db();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $id = (int)($_POST['id'] ?? 0);
    if (isset($_POST['delete'])) {
        $row = $pdo->prepare('SELECT file_name FROM resources WHERE id=?'); $row->execute([$id]);
        if ($f = $row->fetchColumn()) { @unlink(UPLOAD_DIR . $f); }
        $pdo->prepare('DELETE FROM resources WHERE id=?')->execute([$id]);
        flash('success','Deleted.');
    } elseif (isset($_POST['feature'])) {
        $pdo->prepare('UPDATE resources SET is_featured = 1 - is_featured WHERE id=?')->execute([$id]);
    } elseif (isset($_POST['status'])) {
        $st = in_array($_POST['status'], ['pending','approved','rejected'], true) ? $_POST['status'] : 'pending';
        $pdo->prepare('UPDATE resources SET status=? WHERE id=?')->execute([$st, $id]);
    }
    redirect('/admin/resources.php');
}
$rows = $pdo->query("SELECT r.*, u.name AS author FROM resources r JOIN users u ON u.id=r.user_id ORDER BY r.created_at DESC")->fetchAll();
?>
<table class="table"><thead><tr><th>Title</th><th>Author</th><th>Type</th><th>Status</th><th>Featured</th><th>↓</th><th>Actions</th></tr></thead><tbody>
<?php foreach ($rows as $r): ?>
  <tr>
    <td><a href="<?= SITE_URL ?>/resource.php?id=<?= $r['id'] ?>"><?= e($r['title']) ?></a></td>
    <td><?= e($r['author']) ?></td>
    <td><?= e($r['type']) ?></td>
    <td>
      <form method="post" style="display:inline">
        <?= csrf_field() ?><input type="hidden" name="id" value="<?= $r['id'] ?>">
        <select name="status" onchange="this.form.submit()">
          <?php foreach (['pending','approved','rejected'] as $s): ?>
            <option value="<?= $s ?>"<?= $r['status']===$s?' selected':'' ?>><?= $s ?></option>
          <?php endforeach; ?>
        </select>
      </form>
    </td>
    <td>
      <form method="post" style="display:inline"><?= csrf_field() ?><input type="hidden" name="id" value="<?= $r['id'] ?>">
        <button name="feature" class="btn btn-sm"><?= $r['is_featured'] ? '★' : '☆' ?></button></form>
    </td>
    <td><?= (int)$r['downloads'] ?></td>
    <td>
      <form method="post" style="display:inline" onsubmit="event.preventDefault();confirmDialog('Delete permanently?').then(ok=>ok&&this.submit());">
        <?= csrf_field() ?><input type="hidden" name="id" value="<?= $r['id'] ?>">
        <button name="delete" class="btn btn-sm btn-danger">Delete</button>
      </form>
    </td>
  </tr>
<?php endforeach; ?>
</tbody></table>
<?php include __DIR__ . '/../includes/admin_footer.php'; ?>
