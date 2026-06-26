<?php
require_once __DIR__ . '/includes/functions.php';
if (is_logged_in()) redirect('/index.php');
$pageTitle = 'Log in'; $err = '';
$next = $_GET['next'] ?? '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $email = strtolower(clean($_POST['email'] ?? ''));
    $pass = (string)($_POST['password'] ?? '');
    $remember = !empty($_POST['remember']);
    $stmt = db()->prepare('SELECT * FROM users WHERE email=? AND status="active" LIMIT 1');
    $stmt->execute([$email]);
    $u = $stmt->fetch();
    if (!$u || !password_verify($pass, $u['password_hash'])) {
        $err = 'Invalid email or password.';
    } else {
        login_user($u);
        if ($remember) {
            $p = session_get_cookie_params();
            setcookie(session_name(), session_id(), time() + 60*60*24*30, $p['path'], $p['domain'], $p['secure'], $p['httponly']);
        }
        flash('success', 'Welcome back, ' . $u['name']);
        if ($next && str_starts_with($next, '/')) redirect($next);
        if ($u['role'] === 'admin') redirect('/admin/index.php');
        if ($u['role'] === 'teacher') redirect('/teacher/dashboard.php');
        redirect('/student/dashboard.php');
    }
}
include __DIR__ . '/includes/header.php';
?>
<div class="form-card">
  <h1>Welcome back</h1>
  <p class="muted">Log in to access your dashboard.</p>
  <?php if ($err): ?><div class="flash error"><?= e($err) ?></div><?php endif; ?>
  <form method="post">
    <?= csrf_field() ?>
    <div class="field"><label>Email</label><input type="email" name="email" required value="<?= e($_POST['email'] ?? '') ?>"></div>
    <div class="field"><label>Password</label><input type="password" name="password" required></div>
    <label style="display:flex;align-items:center;gap:8px;margin-bottom:16px;font-size:.9rem">
      <input type="checkbox" name="remember"> Remember me
    </label>
    <button class="btn btn-primary btn-block">Log in</button>
  </form>
  <p class="muted" style="text-align:center;margin-top:16px">
    <a href="<?= SITE_URL ?>/forgot-password.php">Forgot password?</a> · No account? <a href="<?= SITE_URL ?>/register.php">Register</a>
  </p>
</div>
<?php include __DIR__ . '/includes/footer.php'; ?>
