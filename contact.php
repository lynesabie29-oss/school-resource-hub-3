<?php
require_once __DIR__ . '/includes/functions.php';
$pageTitle = 'Contact'; $ok = $err = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $name = clean($_POST['name'] ?? ''); $email = clean($_POST['email'] ?? '');
    $subject = clean($_POST['subject'] ?? ''); $body = clean($_POST['body'] ?? '');
    if ($name === '' || !valid_email($email) || $subject === '' || $body === '') $err = 'Please fill all fields.';
    else {
        db()->prepare('INSERT INTO messages (name,email,subject,body) VALUES (?,?,?,?)')
            ->execute([$name, $email, $subject, $body]);
        $ok = 'Thanks! Your message has been sent.';
    }
}
include __DIR__ . '/includes/header.php'; ?>
<div class="form-card" style="max-width:560px">
  <h1>Contact us</h1>
  <p class="muted">Questions, feedback, or partnership ideas — we'd love to hear from you.</p>
  <?php if ($err): ?><div class="flash error"><?= e($err) ?></div><?php endif; ?>
  <?php if ($ok): ?><div class="flash success"><?= e($ok) ?></div><?php endif; ?>
  <form method="post">
    <?= csrf_field() ?>
    <div class="field-row">
      <div class="field"><label>Name</label><input name="name" required></div>
      <div class="field"><label>Email</label><input type="email" name="email" required></div>
    </div>
    <div class="field"><label>Subject</label><input name="subject" required></div>
    <div class="field"><label>Message</label><textarea name="body" rows="5" required></textarea></div>
    <button class="btn btn-primary btn-block">Send message</button>
  </form>
</div>
<?php include __DIR__ . '/includes/footer.php'; ?>
