<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/auth.php';

require_login();

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
$token = $_GET['token'] ?? '';

// Verify CSRF token
if (!verify_csrf_token($token)) {
    $_SESSION['flash_error'] = 'Invalid request security token.';
    header('Location: admin-articles.php');
    exit;
}

if ($id > 0) {
    try {
        // Fetch article title for friendly alert
        $stmtFind = $pdo->prepare("SELECT title FROM articles WHERE id = :id");
        $stmtFind->execute([':id' => $id]);
        $artTitle = $stmtFind->fetchColumn();

        // Delete using PDO prepared statement
        $stmtDelete = $pdo->prepare("DELETE FROM articles WHERE id = :id");
        $stmtDelete->execute([':id' => $id]);

        $_SESSION['flash_success'] = "Article \"" . ($artTitle ?: "#{$id}") . "\" was permanently deleted.";
    } catch (PDOException $e) {
        $_SESSION['flash_error'] = "Could not delete article: " . $e->getMessage();
    }
} else {
    $_SESSION['flash_error'] = "Invalid article ID specified.";
}

header('Location: admin-articles.php');
exit;
