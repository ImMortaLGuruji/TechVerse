<?php
/**
 * TechVerse - CodeIgniter 4 Service Verification Suite
 *
 * Runs self-contained diagnostics against the database, authentication,
 * CodeIgniter 4 Models, Query Builder, and CRUD workflows.
 */

echo "=========================================================\n";
echo " TECHVERSE CODEIGNITER 4 SERVICE VERIFICATION SUITE\n";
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

// 1. Bootstrap CodeIgniter 4 Test Environment
echo "1. Bootstrapping CodeIgniter 4 & Database...\n";
require_once dirname(__DIR__) . '/vendor/autoload.php';
if (!defined('FCPATH')) {
    define('FCPATH', dirname(__DIR__) . '/public/');
}
require_once dirname(__DIR__) . '/app/Config/Paths.php';
$paths = new \Config\Paths();
if (!defined('ENVIRONMENT')) {
    define('ENVIRONMENT', 'development');
}
require_once $paths->systemDirectory . '/Boot.php';
\CodeIgniter\Boot::bootConsole($paths);

$db = \Config\Database::connect();
assert_test($db instanceof \CodeIgniter\Database\BaseConnection, "CodeIgniter Database connection established");
assert_test($db->DBDriver === 'MySQLi', "Database driver is MySQLi (active: {$db->DBDriver})");

// 2. Schema Integrity Verification
echo "\n2. Testing Database Tables & Schema...\n";
$tables = $db->listTables();
assert_test(in_array('topics', $tables, true), "Table 'topics' exists");
assert_test(in_array('articles', $tables, true), "Table 'articles' exists");
assert_test(in_array('users', $tables, true), "Table 'users' exists");

$topicModel = new \App\Models\TopicModel();
$topics = $topicModel->getTopicsList();
assert_test(count($topics) >= 6, "TopicModel returned " . count($topics) . " categories");

$articleModel = new \App\Models\ArticleModel();
$totalArticles = $articleModel->countAllResults();
assert_test($totalArticles >= 6, "ArticleModel counted $totalArticles articles in database");

// 3. UserModel & Authentication Verification
echo "\n3. Testing UserModel & Security...\n";
$userModel = new \App\Models\UserModel();
$user = $userModel->findByEmail('admin@techverse.io');
assert_test(!empty($user), "UserModel found admin user 'admin@techverse.io'");
assert_test(password_verify('admin123', $user['password_hash'] ?? ''), "Bcrypt password hash matches 'admin123'");

// 4. ArticleModel Feeds (Hero, Top, Latest)
echo "\n4. Testing ArticleModel Public Feeds...\n";
$hero = $articleModel->getHeroStory();
assert_test(!empty($hero['title']), "Hero story: \"{$hero['title']}\"");

$heroId = $hero['id'] ?? 0;
$topNews = $articleModel->getTopNews($heroId, 3);
assert_test(count($topNews) >= 1, "Top news sidebar returned " . count($topNews) . " stories");

$topIds = array_map(static fn($item) => (int) $item['id'], $topNews);
$topIds[] = (int) $heroId;
$latest = $articleModel->getLatestNews($topIds, 6);
assert_test(count($latest) >= 1, "Latest news grid returned " . count($latest) . " stories");

// 5. ArticleModel Search Engine & Tab Counts
echo "\n5. Testing Search Engine & Filtering...\n";
$searchCounts = $articleModel->getSearchCounts('AI');
assert_test($searchCounts['total'] >= 1, "Search for 'AI' found {$searchCounts['total']} total results");
$searchResults = $articleModel->searchArticles('AI', 'all');
assert_test(!empty($searchResults), "Search returned populated results array");

// 6. ArticleModel CRUD Lifecycle
echo "\n6. Testing Admin Article CRUD Lifecycle...\n";
$testTitle = "CI4 Model Test Story " . time();
$testSlug = "ci4-test-" . time();
$newArticleId = $articleModel->insert([
    'topic_id'          => 1,
    'title'             => $testTitle,
    'slug'              => $testSlug,
    'excerpt'           => 'This is a test summary for CodeIgniter 4 Model verification.',
    'content'           => 'Complete test content for verifying CodeIgniter 4 Query Builder and model bindings.',
    'author'            => 'CI4 Test Runner',
    'source'            => 'TechVerse Test Suite',
    'image_url'         => '/assets/images/tech-hero.svg',
    'read_time_minutes' => 3,
    'published'         => 1,
    'published_at'      => date('Y-m-d H:i:s'),
]);
assert_test($newArticleId > 0, "ArticleModel inserted record with ID #$newArticleId");

// Read
$readArt = $articleModel->find($newArticleId);
assert_test($readArt && $readArt['title'] === $testTitle, "ArticleModel read matches title");

// Update
$updatedTitle = $testTitle . " [CI4 UPDATED]";
$articleModel->update($newArticleId, ['title' => $updatedTitle]);
$updatedArt = $articleModel->find($newArticleId);
assert_test($updatedArt && $updatedArt['title'] === $updatedTitle, "ArticleModel updated title successfully");

// Delete
$articleModel->delete($newArticleId);
$deletedArt = $articleModel->find($newArticleId);
assert_test(empty($deletedArt), "ArticleModel purged record successfully");

// 7. Helpers Verification
echo "\n7. Testing Application Helpers...\n";
assert_test(slugify('Hello CodeIgniter 4 World') === 'hello-codeigniter-4-world', "slugify() produced clean slug");
assert_test(article_image('assets/images/tech-hero.svg') === '/assets/images/tech-hero.svg', "article_image() normalized path");

// 8. KPI Metrics Verification
echo "\n8. Testing Admin KPI Metrics...\n";
$kpis = $articleModel->getKpiMetrics();
assert_test(isset($kpis['total']) && $kpis['total'] > 0, "KPI metrics calculated total articles: {$kpis['total']}");
assert_test(isset($kpis['published']), "KPI metrics calculated published articles: {$kpis['published']}");

// Summary
echo "\n=========================================================\n";
if ($failed) {
    echo "❌ SERVICE VERIFICATION FAILED\n";
    exit(1);
} else {
    echo "✅ ALL CODEIGNITER 4 SERVICE DIAGNOSTICS PASSED 100% SUCCESFULLY!\n";
    echo "=========================================================\n";
    exit(0);
}
