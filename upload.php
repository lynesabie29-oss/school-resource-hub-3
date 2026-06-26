<?php
require_once __DIR__ . '/includes/functions.php';
require_role('student','teacher','admin');
$pageTitle = 'Upload resource';
$pdo = db();
$err = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $title = clean($_POST['title'] ?? '');
    $desc = clean($_POST['description'] ?? '');
    $subject = (int)($_POST['subject_id'] ?? 0) ?: null;
    $category = (int)($_POST['category_id'] ?? 0) ?: null;
    $class = (int)($_POST['class_id'] ?? 0) ?: null;
    $year = (int)($_POST['year'] ?? 0) ?: null;
    $exam = clean($_POST['exam_type'] ?? '');
    $type = in_array($_POST['type'] ?? '', ['notes','past_paper'], true) ? $_POST['type'] : 'notes';

    if ($title === '' || empty($_FILES['file']['name'])) {
        $err = 'Title and file are required.';
    } else {
        $up = handle_upload($_FILES['file']);
        if (!$up['ok']) { $err = $up['error']; }
        else {
            $status = user_role() === 'admin' ? 'approved' : 'pending';
            $pdo->prepare("INSERT INTO resources
                (user_id,title,description,subject_id,category_id,class_id,year,exam_type,file_name,file_size,file_ext,type,status)
                VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?)")
                ->execute([current_user()['id'], $title, $desc, $subject, $category, $class, $year, $exam,
                           $up['name'], $up['size'], $up['ext'], $type, $status]);
            flash('success', $status === 'approved' ? 'Uploaded and published.' : 'Uploaded — awaiting admin approval.');
            redirect(user_role() === 'teacher' ? '/teacher/dashboard.php' : '/student/dashboard.php');
        }
    }
}

$subjects = $pdo->query('SELECT * FROM subjects ORDER BY name')->fetchAll();
$cats = $pdo->query('SELECT * FROM categories ORDER BY name')->fetchAll();
$classes = $pdo->query('SELECT * FROM classes ORDER BY id')->fetchAll();
include __DIR__ . '/includes/header.php'; ?>
<div class="form-card" style="max-width:600px">
  <h1>Upload a resource</h1>
  <p class="muted">Max <?= human_size(MAX_UPLOAD_BYTES) ?>. Allowed: <?= implode(', ', ALLOWED_EXT) ?>.</p>
  <?php if ($err): ?><div class="flash error"><?= e($err) ?></div><?php endif; ?>
  <form method="post" enctype="multipart/form-data">
    <?= csrf_field() ?>
    <div class="field"><label>Title</label><input name="title" required></div>
    <div class="field"><label>Description</label><textarea name="description" rows="4"></textarea></div>
    <div class="field-row">
      <div class="field"><label>Type</label>
        <select name="type"><option value="notes">Notes</option><option value="past_paper">Past Paper</option></select>
      </div>
      <div class="field"><label>Subject</label>
        <select name="subject_id"><option value="0">—</option>
          <?php foreach ($subjects as $s): ?><option value="<?= $s['id'] ?>"><?= e($s['name']) ?></option><?php endforeach; ?>
        </select>
      </div>
    </div>
    <div class="field-row">
      <div class="field"><label>Category</label>
        <select name="category_id"><option value="0">—</option>
          <?php foreach ($cats as $c): ?><option value="<?= $c['id'] ?>"><?= e($c['name']) ?></option><?php endforeach; ?>
        </select>
      </div>
      <div class="field"><label>Class</label>
        <select name="class_id"><option value="0">—</option>
          <?php foreach ($classes as $cl): ?><option value="<?= $cl['id'] ?>"><?= e($cl['name']) ?></option><?php endforeach; ?>
        </select>
      </div>
    </div>
    <div class="field-row">
      <div class="field"><label>Year</label><input type="number" name="year" min="1990" max="2100"></div>
      <div class="field"><label>Exam type</label><input name="exam_type" placeholder="e.g. KCSE, Mock"></div>
    </div>
    <div class="field"><label>File</label><input type="file" name="file" required></div>
    <button class="btn btn-primary btn-block">Upload</button>
  </form>
</div>
<?php include __DIR__ . '/includes/footer.php'; ?>
