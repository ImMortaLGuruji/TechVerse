<?php
/**
 * TechVerse - My Library (Saved Articles)
 */
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/helpers.php';

$activeTab = $_GET['tab'] ?? 'saved';

// Fetch articles for saved view (demo shows top 3 stories from MySQL)
$stmt = $pdo->query("
    SELECT a.*, t.name AS topic_name, t.slug AS topic_slug 
    FROM articles a 
    JOIN topics t ON a.topic_id = t.id 
    WHERE a.published = 1 
    ORDER BY a.published_at DESC 
    LIMIT 3
");
$savedArticles = $stmt->fetchAll();
$savedCount = count($savedArticles);

$pageTitle = "TechVerse - My Library (" . ucfirst($activeTab) . ")";
$activeNav = 'saved';
require_once __DIR__ . '/includes/header.php';
?>

<!-- Saved Library Main Container -->
<main class="container py-4 my-2 main-content">
  <nav aria-label="breadcrumb" class="mb-3">
    <ol class="breadcrumb small">
      <li class="breadcrumb-item"><a href="index.php" class="text-decoration-none text-muted">Home</a></li>
      <li class="breadcrumb-item active text-dark fw-semibold" aria-current="page">Saved Library</li>
    </ol>
  </nav>

  <header class="d-flex justify-content-between align-items-center mb-4">
    <div>
      <h1 class="h3 fw-bold mb-1">My Library</h1>
      <p class="text-secondary small mb-0">Manage bookmarks, reading list, and reading history.</p>
    </div>
    <?php if ($activeTab === 'saved'): ?>
      <span class="badge text-bg-light border text-muted px-3 py-2" id="saved-count-badge">
        <?= $savedCount ?> Articles Bookmarked
      </span>
    <?php endif; ?>
  </header>

  <div class="row g-4 mb-5">
    <!-- Left Column: Library Sidebar Nav (col-lg-3) -->
    <aside class="col-lg-3" aria-label="Library Navigation">
      <div class="list-group border rounded-3 shadow-sm mb-4">
        <a href="saved.php?tab=saved"
          class="list-group-item list-group-item-action d-flex align-items-center gap-2 py-3 <?= ($activeTab === 'saved') ? 'active bg-dark border-dark' : 'text-secondary' ?>">
          <i class="bi bi-bookmark-fill"></i>
          <span class="fw-semibold">Saved Articles</span>
        </a>
        <a href="saved.php?tab=history"
          class="list-group-item list-group-item-action d-flex align-items-center gap-2 py-3 <?= ($activeTab === 'history') ? 'active bg-dark border-dark' : 'text-secondary' ?>">
          <i class="bi bi-clock-history"></i>
          <span>Reading History</span>
        </a>
        <a href="saved.php?tab=collections"
          class="list-group-item list-group-item-action d-flex align-items-center gap-2 py-3 <?= ($activeTab === 'collections') ? 'active bg-dark border-dark' : 'text-secondary' ?>">
          <i class="bi bi-folder2"></i>
          <span>Collections</span>
        </a>
        <a href="saved.php?tab=preferences"
          class="list-group-item list-group-item-action d-flex align-items-center gap-2 py-3 <?= ($activeTab === 'preferences') ? 'active bg-dark border-dark' : 'text-secondary' ?>">
          <i class="bi bi-gear"></i>
          <span>Preferences</span>
        </a>
      </div>
    </aside>

    <!-- Right Column: Content Area (col-lg-9) -->
    <section class="col-lg-9" aria-label="Library Content">
      <?php if ($activeTab === 'saved'): ?>
        <div class="d-flex flex-column gap-3" id="saved-list-container">
          <?php foreach ($savedArticles as $art): ?>
            <article class="card border rounded-3 p-3 saved-row-card shadow-sm" data-article-id="<?= $art['id'] ?>">
              <div class="d-flex align-items-center gap-3">
                <a href="article.php?id=<?= $art['id'] ?>" class="flex-shrink-0 text-decoration-none">
                  <div class="saved-row-thumb rounded border"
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
                  <footer class="text-muted small">
                    By <?= e($art['author']) ?> &bull; <?= format_date($art['published_at']) ?> &bull;
                    <?= (int) $art['read_time_minutes'] ?> min read
                  </footer>
                </div>
                <div class="flex-shrink-0 ms-2">
                  <button type="button" class="btn btn-outline-danger btn-sm border-0" title="Remove bookmark"
                    aria-label="Remove bookmark">
                    <i class="bi bi-trash fs-6"></i>
                  </button>
                </div>
              </div>
            </article>
          <?php endforeach; ?>
        </div>
      <?php elseif ($activeTab === 'history'): ?>
        <div class="card border rounded-3 p-4 bg-white shadow-sm">
          <div class="d-flex justify-content-between align-items-center mb-3">
            <h2 class="h5 fw-bold mb-0">Recent Reading History</h2>
            <button class="btn btn-outline-secondary btn-sm rounded-pill px-3" onclick="alert('Reading history cleared!')">
              <i class="bi bi-trash me-1"></i> Clear History
            </button>
          </div>
          <p class="text-muted small">Articles you have read over the past 30 days are logged locally on this device.</p>
          <div class="list-group list-group-flush border-top">
            <?php foreach ($savedArticles as $art): ?>
              <div class="list-group-item d-flex justify-content-between align-items-center px-0 py-3">
                <div>
                  <a href="article.php?id=<?= $art['id'] ?>" class="text-dark fw-semibold text-decoration-none">
                    <?= e($art['title']) ?>
                  </a>
                  <div class="text-muted small"><?= e($art['topic_name']) ?> &bull; Read yesterday</div>
                </div>
                <span class="badge text-bg-light border text-muted"><?= (int)$art['read_time_minutes'] ?>m</span>
              </div>
            <?php endforeach; ?>
          </div>
        </div>
      <?php elseif ($activeTab === 'collections'): ?>
        <div class="row row-cols-1 row-cols-md-2 g-3">
          <div class="col">
            <div class="card border rounded-3 p-3 bg-white shadow-sm h-100">
              <div class="d-flex align-items-center gap-3 mb-2">
                <div class="bg-primary-subtle text-primary p-2 rounded-3"><i class="bi bi-cpu fs-4"></i></div>
                <div>
                  <h3 class="h6 fw-bold mb-0">AI &amp; Neural Systems</h3>
                  <span class="text-muted small">4 stories curated</span>
                </div>
              </div>
              <p class="text-secondary small mb-3">Foundational coverage on autonomous workflows and machine intelligence.</p>
              <a href="category.php?topic=ai" class="btn btn-outline-dark btn-sm rounded-pill mt-auto">Open Collection &rarr;</a>
            </div>
          </div>
          <div class="col">
            <div class="card border rounded-3 p-3 bg-white shadow-sm h-100">
              <div class="d-flex align-items-center gap-3 mb-2">
                <div class="bg-info-subtle text-info p-2 rounded-3"><i class="bi bi-rocket-takeoff fs-4"></i></div>
                <div>
                  <h3 class="h6 fw-bold mb-0">Orbital &amp; Aerospace</h3>
                  <span class="text-muted small">3 stories curated</span>
                </div>
              </div>
              <p class="text-secondary small mb-3">Deep dive into commercial rockets, satellite payloads, and propulsion.</p>
              <a href="category.php?topic=space" class="btn btn-outline-dark btn-sm rounded-pill mt-auto">Open Collection &rarr;</a>
            </div>
          </div>
        </div>
      <?php elseif ($activeTab === 'preferences'): ?>
        <div class="card border rounded-3 p-4 bg-white shadow-sm">
          <h2 class="h5 fw-bold mb-3">Reader Preferences</h2>
          <div class="mb-3">
            <label class="form-label fw-semibold small">Editorial Text Size</label>
            <select class="form-select form-select-sm" style="max-width: 240px">
              <option selected>Standard (1.125rem)</option>
              <option>Compact (1.0rem)</option>
              <option>Large (1.25rem)</option>
            </select>
          </div>
          <div class="form-check form-switch mb-3">
            <input class="form-check-input" type="checkbox" id="pref-digest" checked>
            <label class="form-check-label small fw-semibold" for="pref-digest">Weekly Editorial Digest</label>
            <div class="small text-muted">Receive a weekly digest of top tech breakthroughs.</div>
          </div>
          <div>
            <button class="btn btn-dark btn-sm rounded-pill px-4" onclick="alert('Preferences saved successfully!')">Save Preferences</button>
          </div>
        </div>
      <?php endif; ?>
    </section>
  </div>
</main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>