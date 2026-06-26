<?php
$pageTitle = 'Comments';
require_once __DIR__ . '/../includes/admin_layout.php';
$pdo = db();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    if (isset($_POST['delete'])) $pdo->prepare('DELETE FROM comments WHERE id=?')->execute([(int)$_POST['id']]);
    redirect('/admin/comments.php');
}
$rows = $pdo->query("SELECT c.*, u.name AS author, r.title AS resource FROM comments c JOIN users u ON u.id=c.user_id JOIN resources r ON r.id=c.resource_id ORDER BY c.created_at DESC LIMIT 200")->fetchAll();
?>
<table class="table"><thead><tr><th>Author</th><th>Resource</th><th>Comment</th><th>When</th><th></th></tr></thead><tbody>
<?php foreach ($rows as $c): ?>
  <tr>
    <td><?= e($c['author']) ?></td>
    <td><a href="<?= SITE_URL ?>/resource.php?id=<?= $c['resource_id'] ?>"><?= e($c['resource']) ?></a></td>
    <td><?= e(mb_strimwidth($c['body'], 0, 120, '…')) ?></td>
    <td><?= time_ago($c['created_at']) ?></td>
    <td><form method="post"><?= csrf_field() ?><input type="hidden" name="id" value="<?= $c['id'] ?>">
      <button name="delete" class="btn btn-sm btn-danger">Delete</button></form></td>
  </tr>
<?php endforeach; ?>
</tbody></table>
<?php include __DIR__ . '/../includes/admin_footer.php'; ?>
