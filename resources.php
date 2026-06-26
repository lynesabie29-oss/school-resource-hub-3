<?php
require_once __DIR__ . '/includes/functions.php';
$pageTitle = 'Resources';
$pdo = db();

$type = $_GET['type'] ?? '';
$subject = (int)($_GET['subject'] ?? 0);
$class = (int)($_GET['class'] ?? 0);
$sort = $_GET['sort'] ?? 'newest';
$q = clean($_GET['q'] ?? '');
$page = max(1, (int)($_GET['page'] ?? 1));
$per = 12; $off = ($page - 1) * $per;

$where = ["r.status='approved'"]; $params = [];
if (in_array($type, ['notes','past_paper'], true)) { $where[] = 'r.type = ?'; $params[] = $type; }
if ($subject) { $where[] = 'r.subject_id = ?'; $params[] = $subject; }
if ($class) { $where[] = 'r.class_id = ?'; $params[] = $class; }
if ($q !== '') { $where[] = '(r.title LIKE ? OR r.description LIKE ?)'; $params[] = "%$q%"; $params[] = "%$q%"; }
$whereSql = implode(' AND ', $where);

$order = match ($sort) {
    'downloads' => 'r.downloads DESC',
    'popular'   => '(r.downloads + r.views) DESC',
    default     => 'r.created_at DESC',
};

$cnt = $pdo->prepare("SELECT COUNT(*) FROM resources r WHERE $whereSql");
$cnt->execute($params); $total = (int)$cnt->fetchColumn();

$sql = "SELECT r.*, s.name AS subject, u.name AS author
        FROM resources r LEFT JOIN subjects s ON s.id=r.subject_id LEFT JOIN users u ON u.id=r.user_id
        WHERE $whereSql ORDER BY $order LIMIT $per OFFSET $off";
$stmt = $pdo->prepare($sql); $stmt->execute($params); $rows = $stmt->fetchAll();

$subjects = $pdo->query('SELECT * FROM subjects ORDER BY name')->fetchAll();
$classes  = $pdo->query('SELECT * FROM classes ORDER BY id')->fetchAll();
include __DIR__ . '/includes/header.php';
?>
<h1 style="margin-top:0">Browse resources</h1>
<form method="get" class="filters">
  <input name="q" placeholder="Search…" value="<?= e($q) ?>">
  <select name="type">
    <option value="">All types</option>
    <option value="notes"<?= $type==='notes'?' selected':'' ?>>Notes</option>
    <option value="past_paper"<?= $type==='past_paper'?' selected':'' ?>>Past Papers</option>
  </select>
  <select name="subject">
    <option value="0">All subjects</option>
    <?php foreach ($subjects as $s): ?>
      <option value="<?= (int)$s['id'] ?>"<?= $subject===(int)$s['id']?' selected':'' ?>><?= e($s['name']) ?></option>
    <?php endforeach; ?>
  </select>
  <select name="class">
    <option value="0">All classes</option>
    <?php foreach ($classes as $c): ?>
      <option value="<?= (int)$c['id'] ?>"<?= $class===(int)$c['id']?' selected':'' ?>><?= e($c['name']) ?></option>
    <?php endforeach; ?>
  </select>
  <select name="sort">
    <option value="newest"<?= $sort==='newest'?' selected':'' ?>>Newest</option>
    <option value="downloads"<?= $sort==='downloads'?' selected':'' ?>>Most downloaded</option>
    <option value="popular"<?= $sort==='popular'?' selected':'' ?>>Most popular</option>
  </select>
  <button class="btn btn-primary">Apply</button>
</form>

<?php if (!$rows): ?>
  <div class="empty"><div class="emoji">📭</div>No resources match your filters.</div>
<?php else: ?>
  <div class="grid">
    <?php foreach ($rows as $r): ?>
      <a class="card" href="<?= SITE_URL ?>/resource.php?id=<?= (int)$r['id'] ?>">
        <span class="pill"><?= e($r['type'] === 'notes' ? 'Notes' : 'Past Paper') ?></span>
        <h3><?= e($r['title']) ?></h3>
        <p style="color:var(--muted);margin:0;font-size:.9rem"><?= e(mb_strimwidth((string)$r['description'], 0, 100, '…')) ?></p>
        <div class="meta">
          <span><?= e($r['subject'] ?? 'General') ?></span>
          <span>⬇ <?= (int)$r['downloads'] ?></span>
        </div>
      </a>
    <?php endforeach; ?>
  </div>
  <?php $pages = max(1, (int)ceil($total / $per)); if ($pages > 1): ?>
    <div style="display:flex;gap:6px;justify-content:center;margin-top:24px;flex-wrap:wrap">
      <?php for ($i = 1; $i <= $pages; $i++):
        $qs = $_GET; $qs['page'] = $i; ?>
        <a class="btn btn-sm <?= $i===$page?'btn-primary':'btn-ghost' ?>" href="?<?= http_build_query($qs) ?>"><?= $i ?></a>
      <?php endfor; ?>
    </div>
  <?php endif; ?>
<?php endif; ?>
<?php include __DIR__ . '/includes/footer.php'; ?>
