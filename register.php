<?php
require_once __DIR__ . '/includes/functions.php';
if (is_logged_in()) redirect('/index.php');
$pageTitle = 'Create account';
$err = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $name = clean($_POST['name'] ?? '');
    $email = strtolower(clean($_POST['email'] ?? ''));
    $pass = (string)($_POST['password'] ?? '');
    $confirm_pass = (string)($_POST['confirm_password'] ?? ''); // 1. Capture the confirm password
    $role = in_array($_POST['role'] ?? '', ['student','teacher'], true) ? $_POST['role'] : 'student';

    // 2. Added empty check for confirm password and match validation
    if ($name === '' || !valid_email($email) || strlen($pass) < 8) {
        $err = 'Please provide a name, valid email, and password (min 8 chars).';
    } elseif ($pass !== $confirm_pass) {
        $err = 'Passwords do not match.'; // 3. Throw error if they don't match
    } else {
        $stmt = db()->prepare('SELECT id FROM users WHERE email=?');
        $stmt->execute([$email]);
        if ($stmt->fetch()) { 
            $err = 'Email already registered.'; 
        } else {
            $hash = password_hash($pass, PASSWORD_DEFAULT);
            db()->prepare('INSERT INTO users (name,email,password_hash,role) VALUES (?,?,?,?)')
                ->execute([$name, $email, $hash, $role]);
                
            $u = db()->prepare('SELECT * FROM users WHERE email=?');
            $u->execute([$email]); 
            login_user($u->fetch());
            
            flash('success', 'Welcome aboard, ' . $name . '!');
            redirect($role === 'teacher' ? '/teacher/dashboard.php' : '/student/dashboard.php');
        }
    }
}
include __DIR__ . '/includes/header.php';
?>
<div class="form-card">
  <h1>Create your account</h1>
  <p class="muted">Join as a student or teacher.</p>
  <?php if ($err): ?><div class="flash error"><?= e($err) ?></div><?php endif; ?>
  <form method="post">
    <?= csrf_field() ?>
    <div class="field"><label>Full name</label><input name="name" required value="<?= e($_POST['name'] ?? '') ?>"></div>
    <div class="field"><label>Email</label><input type="email" name="email" required value="<?= e($_POST['email'] ?? '') ?>"></div>
    
    <!-- Password Field with Toggle -->
    <div class="field">
      <label>Password</label>
      <div style="position: relative;">
        <input type="password" id="password" name="password" required minlength="8" style="padding-right: 40px; width: 100%;">
        <button type="button" onclick="togglePassword('password', this)" style="position: absolute; right: 8px; top: 50%; transform: translateY(-50%); background: none; border: none; cursor: pointer;">👁️</button>
      </div>
    </div>

    <!-- Confirm Password Field with Toggle -->
    <div class="field">
      <label>Confirm password</label>
      <div style="position: relative;">
        <input type="password" id="confirm_password" name="confirm_password" required minlength="8" style="padding-right: 40px; width: 100%;">
        <button type="button" onclick="togglePassword('confirm_password', this)" style="position: absolute; right: 8px; top: 50%; transform: translateY(-50%); background: none; border: none; cursor: pointer;">👁️</button>
      </div>
    </div>

    <div class="field"><label>I am a…</label>
      <select name="role">
        <option value="student">Student</option>
        <option value="teacher"<?= (($_POST['role'] ?? '')==='teacher')?' selected':'' ?>>Teacher</option>
      </select>
    </div>
    <button class="btn btn-primary btn-block">Create account</button>
  </form>
  <p class="muted" style="text-align:center;margin-top:16px">Already have an account? <a href="<?= SITE_URL ?>/login.php">Log in</a></p>
</div>

<!-- JavaScript to handle the toggle functionality -->
<script>
function togglePassword(inputId, button) {
  const input = document.getElementById(inputId);
  if (input.type === "password") {
    input.type = "text";
    button.textContent = "🙈"; // Icon or text when visible
  } else {
    input.type = "password";
    button.textContent = "👁️"; // Icon or text when hidden
  }
}
</script>
<?php include __DIR__ . '/includes/footer.php'; ?>
