<?php
/**
 * TechVerse - Public Home Feed
 */
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/helpers.php';

// 1. Fetch Featured Hero Story
$stmtHero = $pdo->prepare("
    SELECT a.*, t.name AS topic_name, t.slug AS topic_slug 
    FROM articles a 
    JOIN topics t ON a.topic_id = t.id 
    WHERE a.published = 1 
    ORDER BY a.published_at DESC 
    LIMIT 1
");
$stmtHero->execute();
$hero = $stmtHero->fetch();
$heroId = $hero['id'] ?? 0;

// 2. Fetch Top News Sidebar (3 Stories, excluding Hero)
$stmtTop = $pdo->prepare("
    SELECT a.*, t.name AS topic_name 
    FROM articles a 
    JOIN topics t ON a.topic_id = t.id 
    WHERE a.published = 1 AND a.id != :hero_id 
    ORDER BY a.published_at DESC 
    LIMIT 3
");
$stmtTop->execute([':hero_id' => $heroId]);
$topNews = $stmtTop->fetchAll();

// 3. Fetch Latest News Grid (Remaining Stories)
$topIds = array_map(fn($item) => (int) $item['id'], $topNews);
$topIds[] = (int) $heroId;
$placeholders = implode(',', array_fill(0, count($topIds), '?'));

$stmtLatest = $pdo->prepare("
    SELECT a.*, t.name AS topic_name 
    FROM articles a 
    JOIN topics t ON a.topic_id = t.id 
    WHERE a.published = 1 AND a.id NOT IN ($placeholders)
    ORDER BY a.published_at DESC 
    LIMIT 6
");
$stmtLatest->execute($topIds);
$latestNews = $stmtLatest->fetchAll();

// Fallback if fewer than 3 extra stories exist
if (empty($latestNews)) {
  $stmtAll = $pdo->query("
        SELECT a.*, t.name AS topic_name 
        FROM articles a 
        JOIN topics t ON a.topic_id = t.id 
        WHERE a.published = 1 
        ORDER BY a.published_at DESC 
        LIMIT 3
    ");
  $latestNews = $stmtAll->fetchAll();
}

$pageTitle = "TechVerse - Curated News. Deeper Insights.";
$activeNav = 'home';
require_once __DIR__ . '/includes/header.php';
?>

<!-- Mobile Quick Filter Chips -->
<div class="d-lg-none border-bottom py-2 px-3 bg-white">
  <div class="d-flex gap-2 overflow-x-auto text-nowrap">
    <a href="index.php" class="btn btn-dark btn-sm rounded-pill px-3">For You</a>
    <a href="category.php" class="btn btn-light btn-sm rounded-pill px-3 border">Latest</a>
    <a href="category.php?topic=ai" class="btn btn-light btn-sm rounded-pill px-3 border">Trending</a>
  </div>
</div>

<!-- Main Content Area -->
<main class="container py-4 my-2 main-content">
  <div class="row g-4 mb-5">

    <!-- HERO FEATURED STORY (Left Column, col-lg-8) -->
    <section class="col-lg-8" aria-label="Featured Story">
      <?php if ($hero): ?>
        <article class="h-100 d-flex flex-column" id="home-featured">
          <a href="article.php?id=<?= $hero['id'] ?>" class="text-decoration-none text-dark d-block">
            <div class="featured-image-box rounded-3 overflow-hidden mb-3 border shadow-sm"
              style="background-image: url('<?= e(article_image($hero['image_url'], $hero['topic_slug'] ?? '')) ?>'); min-height: 320px;">
            </div>
          </a>

          <header>
            <h1 class="h2 fw-bold mb-2">
              <a href="article.php?id=<?= $hero['id'] ?>" class="text-decoration-none text-dark">
                <?= e($hero['title']) ?>
              </a>
            </h1>
          </header>

          <p class="text-secondary mb-3">
            <?= e($hero['excerpt']) ?>
          </p>

          <footer class="text-muted small mt-auto">
            By <?= e($hero['author']) ?> &bull;
            <?= format_date($hero['published_at']) ?> &bull;
            <?= (int) $hero['read_time_minutes'] ?> min read
          </footer>
        </article>
      <?php endif; ?>
    </section>

    <!-- TOP NEWS SIDEBAR (Right Column, col-lg-4) -->
    <aside class="col-lg-4 ps-lg-4 border-start-lg" aria-label="Top News">
      <h2 class="h5 fw-bold mb-3">Top News</h2>
      <div class="d-flex flex-column gap-3">
        <?php foreach ($topNews as $item): ?>
          <article class="d-flex align-items-center gap-3">
            <a href="article.php?id=<?= $item['id'] ?>" class="flex-shrink-0 text-decoration-none">
              <div class="top-news-thumb rounded border"
                style="background-image: url('<?= e(article_image($item['image_url'], $item['topic_slug'] ?? '')) ?>'); width: 80px; height: 80px; background-size: cover; background-position: center;">
              </div>
            </a>
            <div class="overflow-hidden" style="min-width: 0;">
              <h3 class="h6 fw-bold mb-1 text-truncate">
                <a href="article.php?id=<?= $item['id'] ?>" class="text-decoration-none text-dark">
                  <?= e($item['title']) ?>
                </a>
              </h3>
              <footer class="text-muted small">
                <?= e($item['source'] ?: 'TechVerse') ?> &bull; <?= format_date($item['published_at']) ?>
              </footer>
            </div>
          </article>
        <?php endforeach; ?>
      </div>
    </aside>
  </div>

  <hr class="my-5 text-muted" />

  <!-- LATEST NEWS 3-COLUMN GRID -->
  <section aria-label="Latest News">
    <div class="d-flex justify-content-between align-items-center mb-4">
      <h2 class="h4 fw-bold mb-0">Latest News</h2>
      <a href="category.php" class="text-decoration-none text-dark small fw-semibold flex-shrink-0">
        Explore All &rarr;
      </a>
    </div>

    <div class="row row-cols-1 row-cols-md-3 g-4">
      <?php foreach ($latestNews as $item): ?>
        <div class="col">
          <article class="card h-100 border rounded-3 overflow-hidden shadow-sm">
            <a href="article.php?id=<?= $item['id'] ?>">
              <div class="latest-card-image"
                style="background-image: url('<?= e(article_image($item['image_url'], $item['topic_slug'] ?? '')) ?>'); height: 160px; background-size: cover; background-position: center;">
              </div>
            </a>
            <div class="card-body d-flex flex-column p-3">
              <span class="badge text-bg-light border text-muted w-auto mb-2 align-self-start">
                <?= e($item['topic_name'] ?? 'Tech') ?>
              </span>
              <h3 class="card-title h6 fw-bold mb-2">
                <a href="article.php?id=<?= $item['id'] ?>" class="text-decoration-none text-dark">
                  <?= e($item['title']) ?>
                </a>
              </h3>
              <p class="card-text text-secondary small line-clamp-2 mb-3">
                <?= e($item['excerpt']) ?>
              </p>
              <footer class="text-muted small mt-auto">
                By <?= e($item['author']) ?> &bull; <?= format_date($item['published_at']) ?>
              </footer>
            </div>
          </article>
        </div>
      <?php endforeach; ?>
    </div>
  </section>
</main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>