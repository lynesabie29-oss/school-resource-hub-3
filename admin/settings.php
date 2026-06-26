<?php
$pageTitle = 'Settings';
require_once __DIR__ . '/../includes/admin_layout.php';
$pdo = db();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $pairs = [
        'site_name'    => clean($_POST['site_name'] ?? ''),
        'site_tagline' => clean($_POST['site_tagline'] ?? ''),
        'maintenance'  => isset($_POST['maintenance']) ? '1' : '0',
    ];
    $stmt = $pdo->prepare('INSERT INTO settings (k,v) VALUES (?,?) ON DUPLICATE KEY UPDATE v=VALUES(v)');
    foreach ($pairs as $k => $v) $stmt->execute([$k, $v]);
    flash('success','Settings saved.'); redirect('/admin/settings.php');
}
$s = [];
foreach ($pdo->query('SELECT k,v FROM settings') as $r) $s[$r['k']] = $r['v'];
?>
<div class="form-card" style="margin:0">
  <form method="post">
    <?= csrf_field() ?>
    <div class="field"><label>Site name</label><input name="site_name" value="<?= e($s['site_name'] ?? '') ?>"></div>
    <div class="field"><label>Tagline</label><input name="site_tagline" value="<?= e($s['site_tagline'] ?? '') ?>"></div>
    <label style="display:flex;align-items:center;gap:8px;margin:16px 0">
      <input type="checkbox" name="maintenance" <?= ($s['maintenance'] ?? '0')==='1'?'checked':'' ?>>
      Enable maintenance mode (only admins can access the site)
    </label>
    <button class="btn btn-primary">Save</button>
  </form>
</div>
<?php include __DIR__ . '/../includes/admin_footer.php'; ?>
