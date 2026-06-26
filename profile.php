<?php
require_once __DIR__ . '/includes/functions.php';
require_login();
$pageTitle = 'My profile';
$pdo = db();
$u = current_user();
$err = $ok = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    if (isset($_POST['update_profile'])) {
        $name = clean($_POST['name'] ?? '');
        $bio = clean($_POST['bio'] ?? '');
        if ($name === '') $err = 'Name is required.';
        else {
            $pdo->prepare('UPDATE users SET name=?, bio=? WHERE id=?')->execute([$name, $bio, $u['id']]);
            $_SESSION['user']['name'] = $name;
            $ok = 'Profile updated.';
        }
    } elseif (isset($_POST['change_password'])) {
        $cur = (string)($_POST['current'] ?? ''); $new = (string)($_POST['new'] ?? '');
        $row = $pdo->prepare('SELECT password_hash FROM users WHERE id=?');
        $row->execute([$u['id']]); $hash = $row->fetchColumn();
        if (!password_verify($cur, $hash)) $err = 'Current password incorrect.';
        elseif (strlen($new) < 8) $err = 'New password too short.';
        else {
            $pdo->prepare('UPDATE users SET password_hash=? WHERE id=?')
                ->execute([password_hash($new, PASSWORD_DEFAULT), $u['id']]);
            $ok = 'Password changed.';
        }
    }
}
$me = $pdo->prepare('SELECT * FROM users WHERE id=?'); $me->execute([$u['id']]); $me = $me->fetch();
include __DIR__ . '/includes/header.php'; ?>
<h1>My profile</h1>
<?php if ($err): ?><div class="flash error"><?= e($err) ?></div><?php endif; ?>
<?php if ($ok): ?><div class="flash success"><?= e($ok) ?></div><?php endif; ?>
<div class="detail">
  <div class="panel">
    <h2 style="margin-top:0">Account</h2>
    <form method="post">
      <?= csrf_field() ?>
      <input type="hidden" name="update_profile" value="1">
      <div class="field"><label>Name</label><input name="name" value="<?= e($me['name']) ?>" required></div>
      <div class="field"><label>Email</label><input value="<?= e($me['email']) ?>" disabled></div>
      <div class="field"><label>Bio</label><textarea name="bio" rows="4"><?= e($me['bio']) ?></textarea></div>
      <button class="btn btn-primary">Save</button>
    </form>
  </div>
  <div class="panel">
    <h2 style="margin-top:0">Change password</h2>
    <form method="post">
      <?= csrf_field() ?>
      <input type="hidden" name="change_password" value="1">
      <div class="field"><label>Current password</label><input type="password" name="current" required></div>
      <div class="field"><label>New password</label><input type="password" name="new" minlength="8" required></div>
      <button class="btn btn-primary">Update</button>
    </form>
  </div>
</div>
<?php include __DIR__ . '/includes/footer.php'; ?>
