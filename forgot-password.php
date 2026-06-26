<?php
require_once __DIR__ . '/includes/functions.php';
$pageTitle = 'Reset password'; $msg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $email = strtolower(clean($_POST['email'] ?? ''));
    $stmt = db()->prepare('SELECT id FROM users WHERE email=?');
    $stmt->execute([$email]); $u = $stmt->fetch();
    if ($u) {
        $token = bin2hex(random_bytes(32));
        $exp = date('Y-m-d H:i:s', time() + 3600);
        db()->prepare('UPDATE users SET reset_token=?, reset_expires=? WHERE id=?')->execute([$token, $exp, $u['id']]);
        // In production: email this. For dev, show the link.
        $msg = 'Reset link (dev mode): <a href="' . SITE_URL . '/reset-password.php?token=' . $token . '">Click here</a>';
    } else {
        $msg = 'If that email exists, a reset link has been generated.';
    }
}
include __DIR__ . '/includes/header.php'; ?>
<div class="form-card">
  <h1>Forgot password</h1>
  <p class="muted">Enter your email — we'll generate a reset link.</p>
  <?php if ($msg): ?><div class="flash info"><?= $msg ?></div><?php endif; ?>
  <form method="post">
    <?= csrf_field() ?>
    <div class="field"><label>Email</label><input type="email" name="email" required></div>
    <button class="btn btn-primary btn-block">Send reset link</button>
  </form>
</div>
<?php include __DIR__ . '/includes/footer.php'; ?>
