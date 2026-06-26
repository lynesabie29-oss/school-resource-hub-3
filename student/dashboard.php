<?php
require_once __DIR__ . '/../includes/functions.php';
require_role('student');
$pageTitle = 'Student dashboard';
$pdo = db(); $uid = current_user()['id'];
$mine = $pdo->prepare("SELECT r.*, s.name AS subject FROM resources r LEFT JOIN subjects s ON s.id=r.subject_id WHERE r.user_id=? ORDER BY r.created_at DESC LIMIT 20");
$mine->execute([$uid]);
$bookmarks = $pdo->prepare("SELECT r.*, s.name AS subject FROM bookmarks b JOIN resources r ON r.id=b.resource_id LEFT JOIN subjects s ON s.id=r.subject_id WHERE b.user_id=? ORDER BY b.created_at DESC LIMIT 10");
$bookmarks->execute([$uid]);
$downloads = (int)$pdo->prepare('SELECT COUNT(*) FROM downloads WHERE user_id=?')->execute([$uid]) ? (int)$pdo->query("SELECT COUNT(*) FROM downloads WHERE user_id=$uid")->fetchColumn() : 0;
include __DIR__ . '/../includes/header.php'; ?>
<h1>Hello, <?= e(current_user()['name']) ?> 👋</h1>
<div class="stat-grid">
  <div class="stat"><div class="label">My uploads</div><div class="value"><?= $mine->rowCount() ?></div></div>
  <div class="stat"><div class="label">Bookmarks</div><div class="value"><?= $bookmarks->rowCount() ?></div></div>
  <div class="stat"><div class="label">Downloads</div><div class="value"><?= $downloads ?></div></div>
</div>
<div style="display:flex;gap:10px;margin-bottom:18px">
  <a class="btn btn-primary" href="<?= SITE_URL ?>/upload.php">Upload new resource</a>
  <a class="btn btn-ghost" href="<?= SITE_URL ?>/profile.php">Edit profile</a>
</div>
<h2>My uploads</h2>
<?php $rows = $mine->fetchAll(); if (!$rows): ?><div class="empty"><div class="emoji">📥</div>Nothing uploaded yet.</div>
<?php else: ?>
<table class="table">
  <thead>
    <tr>
      <th>Title</th>
      <th>Subject</th>
      <th>Type</th>
      <th>Status</th>
      <th>Downloads</th>
      <th>Date</th>
      <th>Action</th> <!-- 1. Added Action header -->
    </tr>
  </thead>
  <tbody>
  <?php foreach ($rows as $r): ?>
    <tr>
      <td><a href="<?= SITE_URL ?>/resource.php?id=<?= $r['id'] ?>"><?= e($r['title']) ?></a></td>
      <td><?= e($r['subject'] ?? '—') ?></td>
      <td><?= e($r['type']) ?></td>
      <td><span class="badge <?= e($r['status']) ?>"><?= e($r['status']) ?></span></td>
      <td><?= (int)$r['downloads'] ?></td>
      <td><?= e(date('M j, Y', strtotime($r['created_at']))) ?></td>
      <td>
        <!-- 2. Added the Delete Link with confirmation pop-up -->
        <a href="delete_resource.php?id=<?= $r['id'] ?>" 
           onclick="return confirm('Are you sure you want to permanently delete this resource?');" 
           style="color: #dc3545; text-decoration: none; font-weight: bold;">
           🗑️ Delete
        </a>
      </td>
    </tr>
  <?php endforeach; ?>
  </tbody>
</table>
<?php endif; ?>

<h2 style="margin-top:28px">My bookmarks</h2>
<div class="grid">
  <?php foreach ($bookmarks as $b): ?>
    <a class="card" href="<?= SITE_URL ?>/resource.php?id=<?= $b['id'] ?>">
      <span class="pill"><?= e($b['type']) ?></span>
      <h3><?= e($b['title']) ?></h3>
      <div class="meta"><span><?= e($b['subject'] ?? '') ?></span><span>⬇ <?= (int)$b['downloads'] ?></span></div>
    </a>
  <?php endforeach; ?>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
