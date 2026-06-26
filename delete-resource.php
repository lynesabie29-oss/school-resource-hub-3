<?php
// Include your database connection config here
require_once '../db.php'; 
session_start();

// Ensure user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit;
}

$resource_id = $_GET['id'] ?? null;
$user_id = $_SESSION['user_id'];

if ($resource_id) {
    // 1. Fetch file details to confirm ownership and get the file path
    $stmt = $pdo->prepare("SELECT file_path FROM resources WHERE id = ? AND user_id = ?");
    $stmt->execute([$resource_id, $user_id]);
    $resource = $stmt->fetch();

    if ($resource) {
        // 2. Delete physical file from the local server directory
        if (file_exists($resource['file_path'])) {
            unlink($resource['file_path']);
        }

        // 3. Delete the record from the MySQL database
        $delete_stmt = $pdo->prepare("DELETE FROM resources WHERE id = ?");
        $delete_stmt->execute([$resource_id]);
    }
}

// Redirect back to the dashboard table
header("Location: dashboard.php");
exit;