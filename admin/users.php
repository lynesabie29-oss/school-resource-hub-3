<?php
$pageTitle = 'Users';
require_once __DIR__ . '/../includes/admin_layout.php';
$pdo = db();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $id = (int)($_POST['id'] ?? 0);
    if ($id === current_user()['id']) { flash('error','Cannot modify your own account here.'); redirect('/admin/users.php'); }
    if (isset($_POST['delete'])) {
        $pdo->prepare('DELETE FROM users WHERE id=?')->execute([$id]);
        flash('success','User deleted.');
    } elseif (isset($_POST['role'])) {
        $r = in_array($_POST['role'], ['student','teacher','admin'], true) ? $_POST['role'] : 'student';
        $pdo->prepare('UPDATE users SET role=? WHERE id=?')->execute([$r, $id]);
    } elseif (isset($_POST['status'])) {
        $s = in_array($_POST['status'], ['active','suspended'], true) ? $_POST['status'] : 'active';
        $pdo->prepare('UPDATE users SET status=? WHERE id=?')->execute([$s, $id]);
    }
    redirect('/admin/users.php');
}
$rows = $pdo->query('SELECT * FROM users ORDER BY created_at DESC')->fetchAll();
?>
<table class="table"><thead><tr><th>Name</th><th>Email</th><th>Role</th><th>Status</th><th>Joined</th><th>Actions</th></tr></thead><tbody>
<?php foreach ($rows as $u): ?>
  <tr>
    <td><?= e($u['name']) ?></td>
    <td><?= e($u['email']) ?></td>
    <td>
      <form method="post" style="display:inline"><?= csrf_field() ?><input type="hidden" name="id" value="<?= $u['id'] ?>">
        <select name="role" onchange="this.form.submit()" <?= $u['id']==current_user()['id']?'disabled':'' ?>>
          <?php foreach (['student','teacher','admin'] as $r): ?>
            <option value="<?= $r ?>"<?= $u['role']===$r?' selected':'' ?>><?= $r ?></option>
          <?php endforeach; ?>
        </select>
      </form>
    </td>
    <td>
      <form method="post" style="display:inline"><?= csrf_field() ?><input type="hidden" name="id" value="<?= $u['id'] ?>">
        <select name="status" onchange="this.form.submit()" <?= $u['id']==current_user()['id']?'disabled':'' ?>>
          <option value="active"<?= $u['status']==='active'?' selected':'' ?>>active</option>
          <option value="suspended"<?= $u['status']==='suspended'?' selected':'' ?>>suspended</option>
        </select>
      </form>
    </td>
    <td><?= e(date('M j, Y', strtotime($u['created_at']))) ?></td>
    <td>
      <?php if ($u['id'] != current_user()['id']): ?>
      <form method="post" style="display:inline" onsubmit="event.preventDefault();confirmDialog('Delete user?').then(ok=>ok&&this.submit());">
        <?= csrf_field() ?><input type="hidden" name="id" value="<?= $u['id'] ?>">
        <button name="delete" class="btn btn-sm btn-danger">Delete</button>
      </form>
      <?php endif; ?>
    </td>
  </tr>
<?php endforeach; ?>
</tbody></table>
<?php include __DIR__ . '/../includes/admin_footer.php'; ?>
