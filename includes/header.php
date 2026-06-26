<?php
require_once __DIR__ . '/functions.php';
$user = current_user();
$pageTitle = $pageTitle ?? SITE_NAME;
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($pageTitle) ?> · <?= e(SITE_NAME) ?></title>
<meta name="description" content="Share notes, past papers, and academic resources.">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?= SITE_URL ?>/assets/css/style.css">
<?php if (!empty($extraCss)) foreach ((array)$extraCss as $css) echo '<link rel="stylesheet" href="' . e($css) . '">'; ?>
<script>window.CSRF = '<?= e(csrf_token()) ?>';</script>
</head>
<body>
<nav class="nav">
  <div class="container nav-inner">
    <a class="brand" href="<?= SITE_URL ?>/index.php"><span class="dot"></span><?= e(setting('site_name', SITE_NAME)) ?></a>
    <button class="nav-toggle" aria-label="Menu">☰</button>
    <div class="nav-links">
      <a href="<?= SITE_URL ?>/index.php">Home</a>
      <a href="<?= SITE_URL ?>/resources.php">Resources</a>
      <a href="<?= SITE_URL ?>/resources.php?type=notes">Notes</a>
      <a href="<?= SITE_URL ?>/resources.php?type=past_paper">Past Papers</a>
    <a href="forum.php" style="color: #4a4a4a; font-weight: 500; text-decoration: none; margin-left: 15px;">💬 Q&A Forum</a>
      <a href="<?= SITE_URL ?>/contact.php">Contact</a>
      <button class="btn btn-ghost btn-sm" onclick="toggleTheme()" title="Toggle theme">🌓</button>
      <?php if ($user): ?>
        <?php $dash = $user['role'] === 'admin' ? '/admin/index.php' : ($user['role'] === 'teacher' ? '/teacher/dashboard.php' : '/student/dashboard.php'); ?>
        <a href="<?= SITE_URL . $dash ?>" class="btn btn-ghost btn-sm">Dashboard</a>
        <a href="<?= SITE_URL ?>/logout.php" class="btn btn-sm">Logout</a>
      <?php else: ?>
        <a href="<?= SITE_URL ?>/login.php" class="btn btn-ghost btn-sm">Login</a>
        <a href="<?= SITE_URL ?>/register.php" class="btn btn-primary btn-sm">Register</a>
      <?php endif; ?>
    </div>
  </div>
</nav>
<main class="container" style="padding-top: 24px; padding-bottom: 40px;">
<?php foreach (flash_pop() as $f): ?>
  <div class="flash <?= e($f['type']) ?>"><?= e($f['msg']) ?></div>
<?php endforeach; ?>
