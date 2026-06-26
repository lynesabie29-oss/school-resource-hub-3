<?php
$pageTitle = 'Categories';
require_once __DIR__ . '/../includes/admin_layout.php';
$pdo = db();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    if (isset($_POST['add'])) {
        $name = clean($_POST['name'] ?? '');
        if ($name !== '') {
            $slug = strtolower(preg_replace('/[^a-z0-9]+/i', '-', $name));
            try { $pdo->prepare('INSERT INTO categories (name,slug) VALUES (?,?)')->execute([$name,$slug]); flash('success','Added.'); }
            catch (Throwable $e) { flash('error','Already exists.'); }
        }
    } elseif (isset($_POST['delete'])) {
        $pdo->prepare('DELETE FROM categories WHERE id=?')->execute([(int)$_POST['id']]);
    }
    redirect('/admin/categories.php');
}
$rows = $pdo->query('SELECT * FROM categories ORDER BY name')->fetchAll();
?>
<form method="post" style="display:flex;gap:8px;margin-bottom:18px"><?= csrf_field() ?>
  <input name="name" placeholder="New category…" required style="flex:1;padding:9px 12px;border:1px solid var(--border);border-radius:10px;background:var(--surface);color:var(--text)">
  <button name="add" class="btn btn-primary">Add</button>
</form>
<table class="table"><thead><tr><th>Name</th><th>Slug</th><th></th></tr></thead><tbody>
<?php foreach ($rows as $c): ?>
  <tr><td><?= e($c['name']) ?></td><td><?= e($c['slug']) ?></td>
    <td><form method="post" onsubmit="event.preventDefault();confirmDialog('Delete?').then(ok=>ok&&this.submit());">
      <?= csrf_field() ?><input type="hidden" name="id" value="<?= $c['id'] ?>">
      <button name="delete" class="btn btn-sm btn-danger">Delete</button></form></td>
  </tr>
<?php endforeach; ?>
</tbody></table>
<?php include __DIR__ . '/../includes/admin_footer.php'; ?>
