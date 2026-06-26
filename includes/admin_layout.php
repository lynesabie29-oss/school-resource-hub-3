<?php
require_once __DIR__ . '/functions.php';
require_role('admin');
$pageTitle = $pageTitle ?? 'Admin';
$current = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html><html lang="en"><head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title><?= e($pageTitle) ?> · Admin</title>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?= SITE_URL ?>/assets/css/style.css">
<link rel="stylesheet" href="<?= SITE_URL ?>/assets/css/admin.css">
<script>window.CSRF = '<?= e(csrf_token()) ?>';</script>
</head><body>
<div class="admin-shell">
  <aside class="admin-side">
    <a class="brand" href="<?= SITE_URL ?>/admin/index.php"><span class="dot"></span>Admin</a>
    <a href="index.php" class="<?= $current==='index.php'?'active':'' ?>">Dashboard</a>
    <a href="resources.php" class="<?= $current==='resources.php'?'active':'' ?>">Resources</a>
    <a href="approvals.php" class="<?= $current==='approvals.php'?'active':'' ?>">Approvals</a>
    <a href="users.php" class="<?= $current==='users.php'?'active':'' ?>">Users</a>
    <a href="subjects.php" class="<?= $current==='subjects.php'?'active':'' ?>">Subjects</a>
    <a href="categories.php" class="<?= $current==='categories.php'?'active':'' ?>">Categories</a>
    <a href="comments.php" class="<?= $current==='comments.php'?'active':'' ?>">Comments</a>
    <a href="messages.php" class="<?= $current==='messages.php'?'active':'' ?>">Messages</a>
    <a href="settings.php" class="<?= $current==='settings.php'?'active':'' ?>">Settings</a>
    <a href="<?= SITE_URL ?>/index.php">← Back to site</a>
    <a href="<?= SITE_URL ?>/logout.php">Logout</a>
  </aside>
  <main class="admin-main">
    <div class="admin-topbar">
      <h1 style="margin:0"><?= e($pageTitle) ?></h1>
      <div><button class="btn btn-ghost btn-sm" onclick="toggleTheme()">🌓</button></div>
    </div>
    <?php foreach (flash_pop() as $f): ?><div class="flash <?= e($f['type']) ?>"><?= e($f['msg']) ?></div><?php endforeach; ?>
