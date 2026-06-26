<?php
require_once __DIR__ . '/includes/functions.php';
$id = (int)($_GET['id'] ?? 0);
$pdo = db();
$stmt = $pdo->prepare("SELECT r.*, s.name AS subject, c.name AS category, cl.name AS class_name, u.name AS author, u.id AS author_id
    FROM resources r
    LEFT JOIN subjects s ON s.id=r.subject_id
    LEFT JOIN categories c ON c.id=r.category_id
    LEFT JOIN classes cl ON cl.id=r.class_id
    LEFT JOIN users u ON u.id=r.user_id
    WHERE r.id=?");
$stmt->execute([$id]); $r = $stmt->fetch();
if (!$r || ($r['status'] !== 'approved' && (current_user()['id'] ?? 0) !== (int)$r['user_id'] && user_role() !== 'admin')) {
    http_response_code(404); include __DIR__ . '/404.php'; exit;
}
$pdo->prepare('UPDATE resources SET views = views + 1 WHERE id=?')->execute([$id]);

// Comment post
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['comment'])) {
    require_login(); csrf_check();
    $body = clean($_POST['comment']);
    if ($body !== '') {
        $pdo->prepare('INSERT INTO comments (resource_id,user_id,body) VALUES (?,?,?)')
            ->execute([$id, current_user()['id'], $body]);
        flash('success', 'Comment posted.');
    }
    redirect('/resource.php?id=' . $id);
}

$comments = $pdo->prepare("SELECT c.*, u.name AS author FROM comments c JOIN users u ON u.id=c.user_id WHERE c.resource_id=? ORDER BY c.created_at DESC");
$comments->execute([$id]);
$likes = (int)$pdo->query("SELECT COUNT(*) FROM likes WHERE resource_id=$id")->fetchColumn();
$liked = is_logged_in() && $pdo->prepare('SELECT 1 FROM likes WHERE user_id=? AND resource_id=?')->execute([current_user()['id'], $id]) && $pdo->query("SELECT 1 FROM likes WHERE user_id=" . (int)current_user()['id'] . " AND resource_id=$id")->fetchColumn();
$pageTitle = $r['title'];
include __DIR__ . '/includes/header.php';
?>
<div class="detail">
  <div>
    <div class="panel">
      <span class="pill"><?= e($r['type'] === 'notes' ? 'Notes' : 'Past Paper') ?></span>
      <h1 style="margin:8px 0"><?= e($r['title']) ?></h1>
      <p style="color:var(--muted)">By <?= e($r['author']) ?> · <?= time_ago($r['created_at']) ?> · <?= (int)$r['views'] ?> views · <?= (int)$r['downloads'] ?> downloads</p>
      <p><?= nl2br(e($r['description'])) ?></p>
      <div style="display:flex;gap:10px;flex-wrap:wrap;margin-top:18px">
        <a class="btn btn-primary" href="<?= SITE_URL ?>/download.php?id=<?= $id ?>">⬇ Download (<?= human_size((int)$r['file_size']) ?>)</a>
        <?php if (is_logged_in()): ?>
          <button class="btn" data-like="<?= $id ?>">❤ <span class="cnt"><?= $likes ?></span></button>
          <button class="btn" data-bookmark="<?= $id ?>">🔖 Bookmark</button>
        <?php endif; ?>
      </div>
    </div>

    <div class="panel" style="margin-top:18px">
      <h2 style="margin-top:0">Comments</h2>
      <?php if (is_logged_in()): ?>
        <form method="post">
          <?= csrf_field() ?>
          <div class="field"><textarea name="comment" rows="3" required placeholder="Add a comment…"></textarea></div>
          <button class="btn btn-primary">Post</button>
        </form>
      <?php else: ?>
        <p class="muted"><a href="<?= SITE_URL ?>/login.php">Log in</a> to post a comment.</p>
      <?php endif; ?>
      <div style="margin-top:18px">
        <?php $hasAny = false; foreach ($comments as $c): $hasAny = true; ?>
          <div class="comment">
            <span class="who"><?= e($c['author']) ?></span><span class="when"><?= time_ago($c['created_at']) ?></span>
            <p style="margin:6px 0 0"><?= nl2br(e($c['body'])) ?></p>
          </div>
        <?php endforeach; if (!$hasAny): ?><p class="muted">No comments yet.</p><?php endif; ?>
      </div>
    </div>
  </div>

  <aside>
    <div class="panel">
      <h3 style="margin-top:0">Details</h3>
      <p style="margin:4px 0"><strong>Subject:</strong> <?= e($r['subject'] ?? '—') ?></p>
      <p style="margin:4px 0"><strong>Category:</strong> <?= e($r['category'] ?? '—') ?></p>
      <p style="margin:4px 0"><strong>Class:</strong> <?= e($r['class_name'] ?? '—') ?></p>
      <p style="margin:4px 0"><strong>Year:</strong> <?= e($r['year'] ?? '—') ?></p>
      <p style="margin:4px 0"><strong>Exam type:</strong> <?= e($r['exam_type'] ?? '—') ?></p>
      <p style="margin:4px 0"><strong>File:</strong> <?= e(strtoupper($r['file_ext'])) ?> · <?= human_size((int)$r['file_size']) ?></p>
    </div>
  </aside>
</div>
<?php include __DIR__ . '/includes/footer.php'; ?>
