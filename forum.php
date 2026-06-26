<?php
// forum.php
require_once 'config/config.php'; 
session_start();

// Force user to log in to see/interact with the Q&A section
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

// Helper function for HTML escaping (protects against XSS)
if (!function_exists('e')) {
    function e($text) {
        return htmlspecialchars($text ?? '', ENT_QUOTES, 'UTF-8');
    }
}

// Handle New Question Submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['ask_question'])) {
    $title = trim($_POST['title']);
    $body = trim($_POST['body']);
    $subject = $_POST['subject'];
    $user_id = $_SESSION['user_id'];

    if (!empty($title) && !empty($body)) {
        $stmt = $pdo->prepare("INSERT INTO forum_questions (user_id, title, body, subject) VALUES (?, ?, ?, ?)");
        $stmt->execute([$user_id, $title, $body, $subject]);
        header("Location: forum.php");
        exit;
    }
}

// Handle New Answer/Comment Submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_answer'])) {
    $question_id = $_POST['question_id'];
    $body = trim($_POST['body']);
    $user_id = $_SESSION['user_id'];

    if (!empty($body)) {
        $stmt = $pdo->prepare("INSERT INTO forum_answers (question_id, user_id, body) VALUES (?, ?, ?)");
        $stmt->execute([$question_id, $user_id, $body]);
        header("Location: forum.php?id=" . $question_id);
        exit;
    }
}

// Handle Voting (Like / Dislike)
if (isset($_GET['action']) && isset($_GET['answer_id']) && isset($_GET['q_id'])) {
    $answer_id = $_GET['answer_id'];
    $q_id = $_GET['q_id'];
    $action = $_GET['action'];

    if ($action === 'like') {
        $stmt = $pdo->prepare("UPDATE forum_answers SET likes = likes + 1 WHERE id = ?");
    } elseif ($action === 'dislike') {
        $stmt = $pdo->prepare("UPDATE forum_answers SET dislikes = dislikes + 1 WHERE id = ?");
    }
    
    $stmt->execute([$answer_id]);
    header("Location: forum.php?id=" . $q_id);
    exit;
}

$question_id = $_GET['id'] ?? null;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Academic Q&A Forum</title>
    <style>
        body { font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif; background: #f8f9fa; color: #212529; margin: 0; padding: 20px; }
        .container { max-width: 850px; margin: 0 auto; }
        .card { background: white; padding: 24px; margin-bottom: 20px; border-radius: 12px; border: 1px solid #e3e6f0; box-shadow: 0 2px 4px rgba(0,0,0,0.02); }
        .btn { display: inline-block; background: #007bff; color: white; border: none; padding: 10px 20px; border-radius: 6px; font-weight: 500; text-decoration: none; cursor: pointer; font-size: 14px; }
        .btn-secondary { background: #6c757d; }
        .btn-like { background: #e8f5e9; color: #2e7d32; margin-right: 8px; border: 1px solid #c8e6c9; }
        .btn-dislike { background: #ffebee; color: #c62828; border: 1px solid #ffcdd2; }
        .btn-like:hover { background: #c8e6c9; } .btn-dislike:hover { background: #ffcdd2; }
        .badge { background: #e9ecef; padding: 4px 10px; border-radius: 50px; font-size: 12px; color: #495057; font-weight: 500; }
        .answer-box { border-left: 4px solid #007bff; padding-left: 20px; margin-top: 15px; background: #fdfdfd; }
        .top-answer { border-left-color: #28a745; background: #f4fff4; }
        input, textarea, select { width: 100%; padding: 12px; margin: 10px 0 18px 0; border: 1px solid #ced4da; border-radius: 6px; box-sizing: border-box; font-size: 14px; }
        input:focus, textarea:focus, select:focus { outline: none; border-color: #80bdff; box-shadow: 0 0 0 0.2rem rgba(0,123,255,0.25); }
        .vote-container { display: flex; justify-content: space-between; align-items: center; margin-top: 15px; padding-top: 12px; border-top: 1px dashed #e3e6f0; }
        .score-tag { font-size: 14px; font-weight: 600; color: #495057; }
        .question-link { color: #007bff; text-decoration: none; font-size: 20px; font-weight: 600; }
        .question-link:hover { text-decoration: underline; }
        .meta-text { color: #6c757d; font-size: 13px; margin-top: 5px; }
    </style>
</head>
<body>
<div class="container">

    <?php if ($question_id): 
        // --- SINGLE QUESTION VIEW (CHAT THREAD) ---
        $stmt = $pdo->prepare("SELECT * FROM forum_questions WHERE id = ?");
        $stmt->execute([$question_id]);
        $question = $stmt->fetch();
        
        if (!$question) { echo "<h2>Question not found.</h2><a href='forum.php'>Back</a>"; exit; }

        $stmt = $pdo->prepare("SELECT *, (likes - dislikes) as net_score FROM forum_answers WHERE question_id = ? ORDER BY net_score DESC, id ASC");
        $stmt->execute([$question_id]);
        $answers = $stmt->fetchAll();
    ?>
        <div style="margin-bottom: 20px;">
            <a href="forum.php" class="btn btn-secondary" style="padding: 6px 12px;">← Back to Discussions</a>
        </div>
        
        <div class="card">
            <span class="badge"><?= e($question['subject']) ?></span>
            <h1 style="margin: 10px 0; font-size: 24px;"><?= e($question['title']) ?></h1>
            <p style="font-size: 16px; line-height: 1.6; color: #333; white-space: pre-line;"><?= e($question['body']) ?></p>
        </div>

        <h3 style="margin-top: 30px;">Comments & Solutions (<?= count($answers) ?>)</h3>
        <?php foreach ($answers as $index => $answer): 
            $is_top = ($index === 0 && $answer['net_score'] > 0);
        ?>
            <div class="card answer-box <?= $is_top ? 'top-answer' : '' ?>">
                <p style="font-size: 15px; line-height: 1.5; white-space: pre-line; margin: 0;"><?= e($answer['body']) ?></p>
                <div class="vote-container">
                    <span class="score-tag">
                        Score: <?= $answer['net_score'] ?> 
                        <small style="font-weight:normal; color:#6c757d;">(👍 <?= $answer['likes'] ?> | 👎 <?= $answer['dislikes'] ?>)</small>
                        <?= $is_top ? ' ⭐ <span style="color:#28a745;">Top Answer</span>' : '' ?>
                    </span>
                    <div>
                        <a href="forum.php?action=like&answer_id=<?= $answer['id'] ?>&q_id=<?= $question_id ?>" class="btn btn-like">👍 Upvote</a>
                        <a href="forum.php?action=dislike&answer_id=<?= $answer['id'] ?>&q_id=<?= $question_id ?>" class="btn btn-dislike">👎 Downvote</a>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>

        <!-- Reply Entry Box -->
        <div class="card" style="margin-top: 30px;">
            <h3 style="margin-top:0;">Add to the conversation</h3>
            <form method="post">
                <input type="hidden" name="question_id" value="<?= $question_id ?>">
                <textarea name="body" rows="4" placeholder="Type your answer, suggestion, or explanation..." required></textarea>
                <button type="submit" name="submit_answer" class="btn">Post Comment</button>
            </form>
        </div>

    <?php else: 
        // --- ALL QUESTIONS LIST VIEW ---
    ?>
        <h1 style="font-size: 28px; margin-bottom: 5px;">Academic Q&A Forum</h1>
        <p style="color: #6c757d; margin-bottom: 25px;">Ask questions, share solutions, and upvote the best responses.</p>
        
        <!-- Ask Form -->
        <div class="card">
            <h3 style="margin-top: 0; color: #333;">Ask a New Question</h3>
            <form method="post">
                <label style="font-weight:600; font-size:14px;">Question Title</label>
                <input type="text" name="title" placeholder="e.g., How do you balance redox reactions in acidic solutions?" required>
                
                <label style="font-weight:600; font-size:14px;">Subject Category</label>
                <select name="subject" required>
                    <option value="Mathematics">Mathematics</option>
                    <option value="Chemistry">Chemistry</option>
                    <option value="Physics">Physics</option>
                    <option value="Biology">Biology</option>
                </select>
                
                <label style="font-weight:600; font-size:14px;">Details / Context</label>
                <textarea name="body" rows="4" placeholder="Provide background steps, code, formulas, or specific areas you're stuck on..." required></textarea>
                
                <button type="submit" name="ask_question" class="btn">Submit Question</button>
            </form>
        </div>

        <h2 style="margin-top: 40px; font-size: 22px;">Active Discussions</h2>
        <?php
        $questions = $pdo->query("SELECT q.*, (SELECT COUNT(*) FROM forum_answers WHERE question_id = q.id) as reply_count FROM forum_questions q ORDER BY id DESC")->fetchAll();
        if (count($questions) === 0): ?>
            <div class="card" style="text-align: center; color: #6c757d; padding: 40px;">
                <p style="font-size: 16px; margin: 0;">No questions here yet. Start the conversation!</p>
            </div>
        <?php else:
        foreach ($questions as $q):
        ?>
            <div class="card">
                <span class="badge"><?= e($q['subject']) ?></span>
                <div style="margin-top: 8px;">
                    <a href="forum.php?id=<?= $q['id'] ?>" class="question-link"><?= e($q['title']) ?></a>
                </div>
                <div class="meta-text">
                    💬 <?= $q['reply_count'] ?> replies · Posted on <?= date('M d, Y', strtotime($q['created_at'])) ?>
                </div>
            </div>
        <?php endforeach; 
        endif; ?>
    <?php endif; ?>

</div>
</body>
</html>