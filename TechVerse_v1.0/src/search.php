<?php
/**
 * TechVerse - Search & Filter Interface
 */
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/helpers.php';

$query = trim($_GET['q'] ?? '');
$activeTab = trim($_GET['tab'] ?? 'all');

$results = [];
$totalCount = 0;
$articleCount = 0;
$authorCount = 0;
$topicCount = 0;

if (!empty($query)) {
  $searchTerm = "%{$query}%";

  // Dynamic counts for tabs
  $stmtArt = $pdo->prepare("SELECT COUNT(*) FROM articles WHERE published = 1 AND (title LIKE :q1 OR excerpt LIKE :q2)");
  $stmtArt->execute([':q1' => $searchTerm, ':q2' => $searchTerm]);
  $articleCount = (int) $stmtArt->fetchColumn();

  $stmtAuth = $pdo->prepare("SELECT COUNT(*) FROM articles WHERE published = 1 AND author LIKE :q");
  $stmtAuth->execute([':q' => $searchTerm]);
  $authorCount = (int) $stmtAuth->fetchColumn();

  $stmtTop = $pdo->prepare("SELECT COUNT(*) FROM articles a JOIN topics t ON a.topic_id = t.id WHERE a.published = 1 AND (t.name LIKE :q1 OR t.description LIKE :q2)");
  $stmtTop->execute([':q1' => $searchTerm, ':q2' => $searchTerm]);
  $topicCount = (int) $stmtTop->fetchColumn();

  // Search Articles based on selected active tab
  if ($activeTab === 'articles') {
    $stmt = $pdo->prepare("
          SELECT a.*, t.name AS topic_name, t.slug AS topic_slug 
          FROM articles a 
          JOIN topics t ON a.topic_id = t.id 
          WHERE a.published = 1 AND (a.title LIKE :q1 OR a.excerpt LIKE :q2)
          ORDER BY a.published_at DESC
      ");
    $stmt->execute([':q1' => $searchTerm, ':q2' => $searchTerm]);
  } elseif ($activeTab === 'authors') {
    $stmt = $pdo->prepare("
          SELECT a.*, t.name AS topic_name, t.slug AS topic_slug 
          FROM articles a 
          JOIN topics t ON a.topic_id = t.id 
          WHERE a.published = 1 AND a.author LIKE :q
          ORDER BY a.published_at DESC
      ");
    $stmt->execute([':q' => $searchTerm]);
  } elseif ($activeTab === 'topics') {
    $stmt = $pdo->prepare("
          SELECT a.*, t.name AS topic_name, t.slug AS topic_slug 
          FROM articles a 
          JOIN topics t ON a.topic_id = t.id 
          WHERE a.published = 1 AND (t.name LIKE :q1 OR t.description LIKE :q2)
          ORDER BY a.published_at DESC
      ");
    $stmt->execute([':q1' => $searchTerm, ':q2' => $searchTerm]);
  } else {
    $stmt = $pdo->prepare("
          SELECT a.*, t.name AS topic_name, t.slug AS topic_slug 
          FROM articles a 
          JOIN topics t ON a.topic_id = t.id 
          WHERE a.published = 1 
            AND (a.title LIKE :q1 OR a.excerpt LIKE :q2 OR a.author LIKE :q3 OR t.name LIKE :q4)
          ORDER BY a.published_at DESC
      ");
    $stmt->execute([
      ':q1' => $searchTerm,
      ':q2' => $searchTerm,
      ':q3' => $searchTerm,
      ':q4' => $searchTerm,
    ]);
  }
  $results = $stmt->fetchAll();
  $totalCount = count($results);
} else {
  // Default search preview: show recent published articles
  $stmtDefault = $pdo->query("
        SELECT a.*, t.name AS topic_name, t.slug AS topic_slug 
        FROM articles a 
        JOIN topics t ON a.topic_id = t.id 
        WHERE a.published = 1 
        ORDER BY a.published_at DESC 
        LIMIT 4
    ");
  $results = $stmtDefault->fetchAll();
  $totalCount = count($results);
  $articleCount = $totalCount;
  $authorCount = 1;
  $topicCount = 0;
}

$pageTitle = !empty($query) ? "Search: " . e($query) . " - TechVerse" : "Search Articles - TechVerse";
$activeNav = 'search';
require_once __DIR__ . '/includes/header.php';
?>

<!-- Search Main Container -->
<main class="container py-4 my-2 main-content" style="max-width: 860px">
  <nav aria-label="breadcrumb" class="mb-3">
    <ol class="breadcrumb small">
      <li class="breadcrumb-item"><a href="index.php" class="text-decoration-none text-muted">Home</a></li>
      <li class="breadcrumb-item active text-dark fw-semibold" aria-current="page">Search</li>
    </ol>
  </nav>

  <!-- Pill Search Input Form -->
  <section class="mb-4" aria-label="Search form">
    <form action="search.php" method="GET" class="position-relative">
      <div class="input-group input-group-lg rounded-pill border shadow-sm p-1 bg-white align-items-center">
        <span class="input-group-text bg-transparent border-0 text-muted ps-3">
          <i class="bi bi-search fs-5"></i>
        </span>
        <input type="text" class="form-control border-0 shadow-none px-2" name="q"
          placeholder="Search technology articles, topics, or authors..." value="<?= e($query) ?>"
          aria-label="Search query" autofocus />
        <?php if (!empty($query)): ?>
          <a href="search.php" class="btn btn-link text-muted p-1 me-2 text-decoration-none" title="Clear search">
            <i class="bi bi-x-lg"></i>
          </a>
        <?php endif; ?>
        <button class="btn btn-dark rounded-pill px-4 me-1 fw-semibold" type="submit">
          Search
        </button>
      </div>
    </form>
  </section>

  <!-- Filter Tabs Row -->
  <nav class="nav nav-underline justify-content-center mb-4 border-bottom pb-2 gap-3" aria-label="Search filter tabs">
    <a class="nav-link <?= ($activeTab === 'all') ? 'active text-dark fw-bold' : 'text-muted' ?>"
      href="search.php?q=<?= urlencode($query) ?>&tab=all">
      All <span class="badge rounded-pill bg-light text-muted border ms-1"><?= $totalCount ?></span>
    </a>
    <a class="nav-link <?= ($activeTab === 'articles') ? 'active text-dark fw-bold' : 'text-muted' ?>"
      href="search.php?q=<?= urlencode($query) ?>&tab=articles">
      Articles <span class="badge rounded-pill bg-light text-muted border ms-1"><?= $articleCount ?></span>
    </a>
    <a class="nav-link <?= ($activeTab === 'authors') ? 'active text-dark fw-bold' : 'text-muted' ?>"
      href="search.php?q=<?= urlencode($query) ?>&tab=authors">
      Authors <span class="badge rounded-pill bg-light text-muted border ms-1"><?= $authorCount ?></span>
    </a>
    <a class="nav-link <?= ($activeTab === 'topics') ? 'active text-dark fw-bold' : 'text-muted' ?>"
      href="search.php?q=<?= urlencode($query) ?>&tab=topics">
      Topics <span class="badge rounded-pill bg-light text-muted border ms-1"><?= $topicCount ?></span>
    </a>
  </nav>

  <!-- Results Count Label -->
  <div class="d-flex justify-content-between align-items-center mb-3">
    <span class="text-muted small">
      <?= !empty($query) ? "Showing {$totalCount} results for \"" . e($query) . "\"" : "Suggested Stories" ?>
    </span>
  </div>

  <!-- Search Results Cards -->
  <section class="d-flex flex-column gap-3 mb-5" aria-label="Search Results">
    <?php if (empty($results)): ?>
      <div class="alert alert-light border rounded-3 p-4 text-center text-muted">
        <i class="bi bi-search fs-2 d-block mb-2 text-secondary"></i>
        <p class="mb-1 fw-semibold text-dark">No matching articles found</p>
        <p class="small mb-0">Try searching for keywords like "AI", "Space", "Quantum", "Startups", or author names.</p>
      </div>
    <?php else: ?>
      <?php foreach ($results as $art): ?>
        <article class="card border rounded-3 p-3 search-row-card shadow-sm">
          <div class="d-flex align-items-center gap-3">
            <a href="article.php?id=<?= $art['id'] ?>" class="flex-shrink-0 text-decoration-none">
              <div class="search-row-thumb rounded border"
                style="background-image: url('<?= e(article_image($art['image_url'], $art['topic_slug'] ?? '')) ?>'); width: 96px; height: 68px; background-size: cover; background-position: center;">
              </div>
            </a>
            <div class="flex-grow-1 overflow-hidden">
              <span class="badge text-bg-light border text-muted small mb-1">
                <?= e($art['topic_name'] ?? 'Tech') ?>
              </span>
              <h3 class="h6 fw-bold mb-1 text-truncate">
                <a href="article.php?id=<?= $art['id'] ?>" class="text-decoration-none text-dark">
                  <?= e($art['title']) ?>
                </a>
              </h3>
              <p class="card-text text-secondary small text-truncate mb-1 d-none d-sm-block">
                <?= e($art['excerpt']) ?>
              </p>
              <footer class="text-muted small">
                <?= e($art['author'] ?: 'TechVerse') ?> &bull; <?= format_date($art['published_at']) ?>
              </footer>
            </div>
          </div>
        </article>
      <?php endforeach; ?>
    <?php endif; ?>
  </section>
</main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>