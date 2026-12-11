<?php
/**
 * TechVerse - Category & Topics Feed
 */
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/helpers.php';

$selectedTopicSlug = trim($_GET['topic'] ?? '');

// 1. Fetch All Topics from MySQL
$stmtTopics = $pdo->query("SELECT * FROM topics ORDER BY id ASC");
$topics = $stmtTopics->fetchAll();

// 2. Fetch Stories (Filtered by topic if selected, or all)
if (!empty($selectedTopicSlug)) {
  $stmtArticles = $pdo->prepare("
        SELECT a.*, t.name AS topic_name, t.slug AS topic_slug
        FROM articles a
        JOIN topics t ON a.topic_id = t.id
        WHERE a.published = 1 AND t.slug = :slug
        ORDER BY a.published_at DESC
    ");
  $stmtArticles->execute([':slug' => $selectedTopicSlug]);
} else {
  $stmtArticles = $pdo->query("
        SELECT a.*, t.name AS topic_name, t.slug AS topic_slug
        FROM articles a
        JOIN topics t ON a.topic_id = t.id
        WHERE a.published = 1
        ORDER BY a.published_at DESC
        LIMIT 8
    ");
}
$articles = $stmtArticles->fetchAll();

// 3. Fetch "Popular Right Now"
$stmtPopular = $pdo->query("
    SELECT id, title 
    FROM articles 
    WHERE published = 1 
    ORDER BY published_at DESC 
    LIMIT 3
");
$popular = $stmtPopular->fetchAll();

// Map icons to topics
$iconMap = [
  'ai' => '<i class="bi bi-cpu fs-1 mb-2 d-block"></i>',
  'space' => '<i class="bi bi-rocket-takeoff fs-1 mb-2 d-block"></i>',
  'startups' => '<i class="bi bi-graph-up-arrow fs-1 mb-2 d-block"></i>',
  'cybersecurity' => '<i class="bi bi-shield-lock fs-1 mb-2 d-block"></i>',
  'gadgets' => '<i class="bi bi-phone fs-1 mb-2 d-block"></i>',
  'science' => '<svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" fill="currentColor" class="bi bi-flask mb-2 d-block mx-auto" viewBox="0 0 16 16" aria-hidden="true"><path d="M6 1.5a.5.5 0 0 1 .5-.5h3a.5.5 0 0 1 0 1H9v2.172a2 2 0 0 0 .586 1.414l3.707 3.707a3 3 0 0 1 .879 2.121V13a2 2 0 0 1-2 2H3.828a2 2 0 0 1-2-2v-1.086a3 3 0 0 1 .879-2.121l3.707-3.707A2 2 0 0 0 7 4.672V2h-.5a.5.5 0 0 1-.5-.5zm1 3.172V2h2v2.672a3 3 0 0 1 .879 2.121l3.707 3.707a2 2 0 0 1 .414 1.5H2a2 2 0 0 1 .414-1.5l3.707-3.707A3 3 0 0 1 7 4.672z"/></svg>',
  'policy' => '<i class="bi bi-bank fs-1 mb-2 d-block"></i>',
  'more' => '<i class="bi bi-three-dots fs-1 mb-2 d-block"></i>',
];

$pageTitle = "TechVerse - Explore Topics";
$activeNav = 'category';
require_once __DIR__ . '/includes/header.php';
?>

<!-- Main Topics Container -->
<main class="container py-4 my-2 main-content">
  <nav aria-label="breadcrumb" class="mb-3">
    <ol class="breadcrumb small">
      <li class="breadcrumb-item"><a href="index.php" class="text-decoration-none text-muted">Home</a></li>
      <li class="breadcrumb-item active text-dark fw-semibold" aria-current="page">Explore Topics</li>
    </ol>
  </nav>

  <header class="d-flex justify-content-between align-items-end mb-4">
    <div>
      <h1 class="h3 fw-bold mb-1">Explore Topics</h1>
      <p class="text-secondary small mb-0">Follow curated categories across engineering, science, and the startup
        ecosystem.</p>
    </div>
    <?php if (!empty($selectedTopicSlug)): ?>
      <a href="category.php" class="btn btn-outline-dark btn-sm rounded-pill px-3">
        <i class="bi bi-x-circle me-1"></i> Clear Filter
      </a>
    <?php endif; ?>
  </header>

  <!-- 4x2 TOPIC TILES GRID -->
  <section class="mb-5" aria-label="Topic Categories Grid">
    <div class="row row-cols-2 row-cols-md-4 g-3">
      <?php foreach ($topics as $tp): ?>
        <?php $isActive = ($selectedTopicSlug === $tp['slug']); ?>
        <div class="col">
          <a href="category.php?topic=<?= e($tp['slug']) ?>"
            class="card h-100 text-center p-3 text-decoration-none <?= $isActive ? 'bg-dark text-white border-dark shadow' : 'border bg-light text-dark shadow-sm' ?> rounded-3 topic-card">
            <div class="card-body p-0 d-flex flex-column align-items-center justify-content-center">
              <?= $iconMap[$tp['slug']] ?? '<i class="bi bi-tag fs-1 mb-2 d-block"></i>' ?>
              <span class="fw-semibold small"><?= e($tp['name']) ?></span>
            </div>
          </a>
        </div>
      <?php endforeach; ?>
    </div>
  </section>

  <!-- 2-COLUMN SECTION: Popular Right Now + Category Feed -->
  <div class="row g-4 mb-5">

    <!-- POPULAR RIGHT NOW (Left Column, col-lg-4) -->
    <aside class="col-lg-4" aria-label="Popular Right Now">
      <h2 class="h5 fw-bold mb-3">Popular Right Now</h2>
      <div class="list-group border rounded-3 shadow-sm overflow-hidden">
        <?php foreach ($popular as $idx => $p): ?>
          <a href="article.php?id=<?= $p['id'] ?>"
            class="list-group-item list-group-item-action d-flex align-items-center gap-3 py-3 border-bottom">
            <span class="badge text-bg-dark rounded-circle p-2 flex-shrink-0"
              style="width: 28px; height: 28px; display: inline-flex; align-items: center; justify-content: center;">
              <?= $idx + 1 ?>
            </span>
            <span class="fw-semibold small text-truncate text-dark">
              <?= e($p['title']) ?>
            </span>
          </a>
        <?php endforeach; ?>
      </div>
    </aside>

    <!-- CATEGORY STORIES FEED (Right Column, col-lg-8) -->
    <section class="col-lg-8" aria-label="Category Stories">
      <h2 class="h5 fw-bold mb-3">
        <?= !empty($selectedTopicSlug) ? 'Stories in ' . e(ucfirst($selectedTopicSlug)) : 'Featured Stories Across All Topics' ?>
      </h2>

      <?php if (empty($articles)): ?>
        <div class="alert alert-light border rounded-3 p-4 text-center text-muted">
          <i class="bi bi-inbox fs-2 d-block mb-2 text-secondary"></i>
          <p class="mb-0">No published articles found in this category.</p>
        </div>
      <?php else: ?>
        <div class="row row-cols-1 row-cols-md-2 g-3">
          <?php foreach ($articles as $art): ?>
            <div class="col">
              <article class="card h-100 border rounded-3 overflow-hidden shadow-sm">
                <a href="article.php?id=<?= $art['id'] ?>">
                  <div class="category-card-image"
                    style="background-image: url('<?= e(article_image($art['image_url'], $art['topic_slug'] ?? '')) ?>'); height: 140px; background-size: cover; background-position: center;">
                  </div>
                </a>
                <div class="card-body d-flex flex-column p-3">
                  <span class="badge text-bg-light border text-muted w-auto mb-2 align-self-start">
                    <?= e($art['topic_name'] ?? 'Tech') ?>
                  </span>
                  <h3 class="h6 fw-bold mb-2">
                    <a href="article.php?id=<?= $art['id'] ?>" class="text-decoration-none text-dark">
                      <?= e($art['title']) ?>
                    </a>
                  </h3>
                  <p class="card-text text-secondary small line-clamp-2 mb-3">
                    <?= e($art['excerpt']) ?>
                  </p>
                  <footer class="text-muted small mt-auto">
                    By <?= e($art['author']) ?> &bull; <?= format_date($art['published_at']) ?>
                  </footer>
                </div>
              </article>
            </div>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>
    </section>
  </div>
</main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>