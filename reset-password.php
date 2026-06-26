<?php
require_once __DIR__ . '/includes/functions.php';
$pageTitle = 'Set new password';
$token = $_GET['token'] ?? $_POST['token'] ?? '';
$err = ''; $ok = false;
$stmt = db()->prepare('SELECT * FROM users WHERE reset_token=? AND reset_expires > NOW()');
$stmt->execute([$token]); $u = $stmt->fetch();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    if (!$u) $err = 'Invalid or expired token.';
    else {
        $p = (string)($_POST['password'] ?? '');
        if (strlen($p) < 8) $err = 'Password too short.';
        else {
            db()->prepare('UPDATE users SET password_hash=?, reset_token=NULL, reset_expires=NULL WHERE id=?')
                ->execute([password_hash($p, PASSWORD_DEFAULT), $u['id']]);
            $ok = true;
        }
    }
}
include __DIR__ . '/includes/header.php'; ?>
<div class="form-card">
  <h1>Set a new password</h1>
  <?php if (!$u && !$ok): ?><div class="flash error">Invalid or expired link.</div>
  <?php elseif ($ok): ?><div class="flash success">Password updated. <a href="<?= SITE_URL ?>/login.php">Log in</a></div>
  <?php else: ?>
    <?php if ($err): ?><div class="flash error"><?= e($err) ?></div><?php endif; ?>
    <form method="post">
      <?= csrf_field() ?>
      <input type="hidden" name="token" value="<?= e($token) ?>">
      <div class="field"><label>New password</label><input type="password" name="password" minlength="8" required></div>
      <button class="btn btn-primary btn-block">Update password</button>
    </form>
  <?php endif; ?>
</div>
<?php include __DIR__ . '/includes/footer.php'; ?>
