<?php
require_once __DIR__ . '/includes/functions.php';
if (setting('maintenance') === '1' && (current_user()['role'] ?? '') !== 'admin') {
    include __DIR__ . '/maintenance.php'; exit;
}
$pageTitle = 'Home';
$pdo = db();

$featured = $pdo->query("SELECT r.*, s.name AS subject, u.name AS author
    FROM resources r LEFT JOIN subjects s ON s.id=r.subject_id LEFT JOIN users u ON u.id=r.user_id
    WHERE r.status='approved' ORDER BY r.is_featured DESC, r.downloads DESC LIMIT 6")->fetchAll();

$recent = $pdo->query("SELECT r.*, s.name AS subject, u.name AS author
    FROM resources r LEFT JOIN subjects s ON s.id=r.subject_id LEFT JOIN users u ON u.id=r.user_id
    WHERE r.status='approved' ORDER BY r.created_at DESC LIMIT 6")->fetchAll();

include __DIR__ . '/includes/header.php';
?>
<section class="hero">
  <div class="container">
    <h1>Share knowledge.<br>Learn together.</h1>
    <p>Notes, past papers, and revision material — uploaded by students and teachers, curated for everyone.</p>
    <div class="search-hero">
      <input id="liveSearch" type="text" placeholder="Search notes, past papers, subjects…">
      <a class="btn btn-primary" href="<?= SITE_URL ?>/resources.php">Browse all</a>
    </div>
    <div class="hero-actions">
      <a class="btn btn-primary" href="<?= SITE_URL ?>/register.php">Get started</a>
      <a class="btn btn-ghost" href="<?= SITE_URL ?>/resources.php">Explore resources</a>
    </div>

    <div class="carousel">
      <div class="carousel-track">
        <div class="carousel-slide"><img src="https://images.unsplash.com/photo-1523580846011-d3a5bc25702b?auto=format&fit=crop&w=1600&q=70" alt="Students collaborating"><div class="carousel-caption">Collaborate with classmates worldwide</div></div>
        <div class="carousel-slide"><img src="https://images.unsplash.com/photo-1497633762265-9d179a990aa6?auto=format&fit=crop&w=1600&q=70" alt="Library"><div class="carousel-caption">Thousands of notes at your fingertips</div></div>
        <div class="carousel-slide"><img src="https://images.unsplash.com/photo-1571260899304-425eee4c7efc?auto=format&fit=crop&w=1600&q=70" alt="Classroom"><div class="carousel-caption">Past papers from every subject</div></div>
        <div class="carousel-slide"><img src="https://images.unsplash.com/photo-1532094349884-543bc11b234d?auto=format&fit=crop&w=1600&q=70" alt="Science lab"><div class="carousel-caption">Learn faster with shared knowledge</div></div>
      </div>
      <button class="carousel-nav prev">‹</button>
      <button class="carousel-nav next">›</button>
      <div class="carousel-dots"></div>
    </div>

    <div id="liveResults" class="grid" style="margin-top:24px"></div>
  </div>
</section>

<section>
  <div class="container">
    <h2 class="section-title">Featured resources</h2>
    <p class="section-sub">Most downloaded notes and past papers across the platform.</p>
    <div class="grid">
      <?php if (!$featured): ?>
        <div class="empty"><div class="emoji">📚</div>No resources yet. Be the first to upload!</div>
      <?php else: foreach ($featured as $r): ?>
        <a class="card" href="<?= SITE_URL ?>/resource.php?id=<?= (int)$r['id'] ?>">
          <span class="pill"><?= e($r['type'] === 'notes' ? 'Notes' : 'Past Paper') ?></span>
          <h3><?= e($r['title']) ?></h3>
          <p style="color:var(--muted);margin:0;font-size:.9rem"><?= e(mb_strimwidth((string)$r['description'], 0, 100, '…')) ?></p>
          <div class="meta">
            <span><?= e($r['subject'] ?? 'General') ?></span>
            <span>⬇ <?= (int)$r['downloads'] ?></span>
          </div>
        </a>
      <?php endforeach; endif; ?>
    </div>
  </div>
</section>

<section style="background:var(--surface)">
  <div class="container">
    <h2 class="section-title">Recently uploaded</h2>
    <p class="section-sub">Fresh contributions from the community.</p>
    <div class="grid">
      <?php foreach ($recent as $r): ?>
        <a class="card" href="<?= SITE_URL ?>/resource.php?id=<?= (int)$r['id'] ?>">
          <span class="pill"><?= e($r['type'] === 'notes' ? 'Notes' : 'Past Paper') ?></span>
          <h3><?= e($r['title']) ?></h3>
          <div class="meta">
            <span>by <?= e($r['author']) ?></span>
            <span><?= time_ago($r['created_at']) ?></span>
          </div>
        </a>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section>
  <div class="container">
    <h2 class="section-title">Why choose us</h2>
    <div class="grid">
      <div class="card"><h3>📖 Curated</h3><p style="color:var(--muted);margin:0">All uploads reviewed by teachers and admins before publication.</p></div>
      <div class="card"><h3>⚡ Fast</h3><p style="color:var(--muted);margin:0">Modern interface with live search and instant downloads.</p></div>
      <div class="card"><h3>🔒 Secure</h3><p style="color:var(--muted);margin:0">Prepared statements, CSRF protection, hardened sessions.</p></div>
      <div class="card"><h3>🌍 Open</h3><p style="color:var(--muted);margin:0">Free access for every student. Built for community learning.</p></div>
    </div>
  </div>
</section>

<section style="background:var(--surface)">
  <div class="container">
    <h2 class="section-title">FAQ</h2>
    <details class="card"><summary style="cursor:pointer;font-weight:600">Is it free?</summary><p style="color:var(--muted)">Yes — students and teachers register and use everything for free.</p></details>
    <details class="card" style="margin-top:10px"><summary style="cursor:pointer;font-weight:600">Can anyone upload?</summary><p style="color:var(--muted)">Registered students and teachers can upload. Admin approval is required before public visibility.</p></details>
    <details class="card" style="margin-top:10px"><summary style="cursor:pointer;font-weight:600">What file types are supported?</summary><p style="color:var(--muted)">PDF, DOC/DOCX, PPT/PPTX, ZIP/RAR, and common image formats.</p></details>
  </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
