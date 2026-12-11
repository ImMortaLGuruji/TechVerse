<?php
/**
 * TechVerse - Automated Service Verification Suite
 *
 * Runs self-contained diagnostics against the database, authentication,
 * PDO prepared statements, and CRUD workflows.
 */

echo "=========================================================\n";
echo " TECHVERSE DEPLOYABLE SERVICE VERIFICATION TEST SUITE\n";
echo "=========================================================\n\n";

$failed = false;
function assert_test($condition, $name)
{
    global $failed;
    if ($condition) {
        echo " [PASS] $name\n";
    } else {
        echo " [FAIL] $name\n";
        $failed = true;
    }
}

// 1. Database Connection & PDO Verification
echo "1. Testing Database & PDO Drivers...\n";
require_once dirname(__DIR__) . '/src/config/database.php';
assert_test(isset($pdo) && $pdo instanceof PDO, "PDO connection successfully established");
$driver = $pdo->getAttribute(PDO::ATTR_DRIVER_NAME);
assert_test($driver === 'mysql', "Database driver is MySQL (active driver: $driver)");

// 2. Schema Integrity Verification
echo "\n2. Testing Database Tables & Schema...\n";
$tables = $pdo->query("SHOW TABLES")->fetchAll(PDO::FETCH_COLUMN);
assert_test(in_array('topics', $tables), "Table 'topics' exists");
assert_test(in_array('articles', $tables), "Table 'articles' exists");
assert_test(in_array('users', $tables), "Table 'users' exists");

$topicCount = (int) $pdo->query("SELECT COUNT(*) FROM topics")->fetchColumn();
assert_test($topicCount >= 6, "Topics populated (found $topicCount topics)");

$articleCount = (int) $pdo->query("SELECT COUNT(*) FROM articles")->fetchColumn();
assert_test($articleCount >= 6, "Articles populated (found $articleCount articles)");

// 3. User Authentication & Password Hashing Verification
echo "\n3. Testing User Authentication & Security...\n";
$stmtUser = $pdo->prepare("SELECT * FROM users WHERE email = :email LIMIT 1");
$stmtUser->execute([':email' => 'admin@techverse.io']);
$user = $stmtUser->fetch();
assert_test(!empty($user), "Admin user 'admin@techverse.io' found");
assert_test(password_verify('admin123', $user['password_hash'] ?? ''), "Bcrypt password hash matches 'admin123'");

// 4. Public Query Performance (Prepared Statements)
echo "\n4. Testing Public Prepared Statement Feeds...\n";
$stmtHero = $pdo->prepare("
    SELECT a.*, t.name AS topic_name 
    FROM articles a 
    JOIN topics t ON a.topic_id = t.id 
    WHERE a.published = 1 
    ORDER BY a.published_at DESC 
    LIMIT 1
");
$stmtHero->execute();
$hero = $stmtHero->fetch();
assert_test(!empty($hero['title']), "Hero query returned: \"{$hero['title']}\"");

$stmtTop = $pdo->prepare("
    SELECT a.*, t.name AS topic_name 
    FROM articles a 
    JOIN topics t ON a.topic_id = t.id 
    WHERE a.published = 1 AND a.id != :hero_id 
    ORDER BY a.published_at DESC 
    LIMIT 3
");
$stmtTop->execute([':hero_id' => $hero['id']]);
$top = $stmtTop->fetchAll();
assert_test(count($top) >= 1, "Top news sidebar returned " . count($top) . " stories");

// 5. Search Prepared Statement
echo "\n5. Testing Search Engine...\n";
$stmtSearch = $pdo->prepare("
    SELECT a.*, t.name AS topic_name 
    FROM articles a 
    JOIN topics t ON a.topic_id = t.id 
    WHERE a.published = 1 
      AND (a.title LIKE :q1 OR a.excerpt LIKE :q2 OR a.author LIKE :q3 OR t.name LIKE :q4)
    ORDER BY a.published_at DESC
");
$term = '%AI%';
$stmtSearch->execute([':q1' => $term, ':q2' => $term, ':q3' => $term, ':q4' => $term]);
$results = $stmtSearch->fetchAll();
assert_test(count($results) >= 1, "Search for '%AI%' returned " . count($results) . " matching stories");

// 6. Admin CRUD Lifecycle
echo "\n6. Testing Admin CRUD Lifecycle (Create, Read, Update, Delete)...\n";
$testTitle = "Automated Service Test Story " . time();
$testSlug = "auto-test-" . time();
$stmtInsert = $pdo->prepare("
    INSERT INTO articles 
        (topic_id, title, slug, excerpt, content, author, source, image_url, read_time_minutes, published, published_at, created_at)
    VALUES 
        (1, :title, :slug, 'This is a test summary for validation.', 'Complete test content for verifying database transactions and prepared statement parameter bindings.', 'QA Bot', 'TechVerse Test Suite', 'https://example.com/test.jpg', 3, 1, NOW(), NOW())
");
$stmtInsert->execute([
    ':title' => $testTitle,
    ':slug' => $testSlug,
]);
$newId = (int) $pdo->lastInsertId();
assert_test($newId > 0, "Article inserted with ID #$newId");

// Read
$stmtRead = $pdo->prepare("SELECT * FROM articles WHERE id = :id");
$stmtRead->execute([':id' => $newId]);
$readArt = $stmtRead->fetch();
assert_test($readArt && $readArt['title'] === $testTitle, "Article read back from database matches title");

// Update
$updatedTitle = $testTitle . " [MODIFIED]";
$stmtUpdate = $pdo->prepare("UPDATE articles SET title = :title WHERE id = :id");
$stmtUpdate->execute([':title' => $updatedTitle, ':id' => $newId]);
$stmtRead->execute([':id' => $newId]);
$updatedArt = $stmtRead->fetch();
assert_test($updatedArt && $updatedArt['title'] === $updatedTitle, "Article updated and persisted");

// Delete
$stmtDelete = $pdo->prepare("DELETE FROM articles WHERE id = :id");
$stmtDelete->execute([':id' => $newId]);
$stmtRead->execute([':id' => $newId]);
$deletedArt = $stmtRead->fetch();
assert_test(empty($deletedArt), "Article deleted and purged from database");

// 7. Upload Directory Verification
echo "\n7. Testing Storage Directory...\n";
$uploadDir = dirname(__DIR__) . '/uploads';
assert_test(is_dir($uploadDir), "Uploads directory exists: $uploadDir");
assert_test(is_writable($uploadDir), "Uploads directory has write permissions");

// Summary
echo "\n=========================================================\n";
if ($failed) {
    echo "❌ SERVICE VERIFICATION FAILED\n";
    exit(1);
} else {
    echo "✅ ALL SERVICE DIAGNOSTICS PASSED 100% SUCCESFULLY!\n";
    echo "The TechVerse service is ready for production deployment.\n";
    echo "=========================================================\n";
    exit(0);
}
