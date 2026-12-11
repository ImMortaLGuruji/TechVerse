<?= $this->include('layouts/header') ?>

<!-- Main Topics Container -->
<main class="container py-4 my-2 main-content">
  <nav aria-label="breadcrumb" class="mb-3">
    <ol class="breadcrumb label-md">
      <li class="breadcrumb-item"><a href="/index.php" class="text-decoration-none text-muted">Home</a></li>
      <li class="breadcrumb-item active text-dark fw-semibold" aria-current="page">Explore Topics</li>
    </ol>
  </nav>

  <header class="d-flex flex-column flex-md-row justify-content-between align-items-md-end gap-3 mb-4 border-bottom pb-3">
    <div>
      <span class="badge badge-moss mb-1">Categories</span>
      <h1 class="display-lg mb-1">Explore Topics</h1>
      <p class="text-secondary small mb-0" style="font-family: var(--font-body); font-size: 1.25rem;">
        Browse our reporting by topic across AI, commercial space, hardware, startups, and security.
      </p>
    </div>
    <?php if (!empty($selectedTopicSlug)): ?>
      <a href="/category.php" class="btn btn-outline-dark btn-sm">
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
          <a href="/category.php?topic=<?= e($tp['slug']) ?>"
            class="card h-100 text-center p-3 text-decoration-none <?= $isActive ? 'bg-dark text-white border-dark shadow' : 'border bg-surface text-dark' ?> topic-card">
            <div class="card-body p-0 d-flex flex-column align-items-center justify-content-center">
              <div class="mb-2 fs-2 <?= $isActive ? 'text-moss' : 'text-dark' ?>">
                <?= $iconMap[$tp['slug']] ?? '<i class="bi bi-tag"></i>' ?>
              </div>
              <span class="label-md fw-bold <?= $isActive ? 'text-secondary' : 'text-dark' ?>"><?= e($tp['name']) ?></span>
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
      <div class="d-flex align-items-center justify-content-between mb-3 border-bottom pb-2">
        <div>
          <h2 class="label-md text-dark mb-0 fw-bold" style="letter-spacing: 2px;">Trending Stories</h2>
          <div class="text-muted" style="font-size: 8px; font-family: var(--type-label-md-font);">MOST READ THIS WEEK</div>
        </div>
        <span class="badge badge-parchment text-moss">POPULAR</span>
      </div>

      <div class="list-group border shadow-none overflow-hidden">
        <?php foreach ($popular as $idx => $p): ?>
          <a href="/article.php?id=<?= $p['id'] ?>"
            class="list-group-item list-group-item-action d-flex align-items-center gap-3 py-3 border-bottom bg-surface">
            <span class="badge bg-dark text-secondary flex-shrink-0"
              style="width: 28px; height: 28px; display: inline-flex; align-items: center; justify-content: center; font-size: 10px;">
              0<?= $idx + 1 ?>
            </span>
            <span class="fw-semibold small text-truncate text-dark" style="font-family: var(--font-body); font-size: 1.1rem;">
              <?= e($p['title']) ?>
            </span>
          </a>
        <?php endforeach; ?>
      </div>
    </aside>

    <!-- CATEGORY STORIES FEED (Right Column, col-lg-8) -->
    <section class="col-lg-8" aria-label="Category Stories">
      <div class="d-flex align-items-center justify-content-between mb-3 border-bottom pb-2">
        <h2 class="label-md text-dark mb-0 fw-bold" style="letter-spacing: 2px;">
          <?= !empty($selectedTopicSlug) ? 'Stories in ' . strtoupper(e($selectedTopicSlug)) : 'Featured Stories' ?>
        </h2>
        <span class="badge badge-parchment"><?= count($articles) ?> Articles</span>
      </div>

      <?php if (empty($articles)): ?>
        <div class="alert alert-light border p-5 text-center text-muted bg-surface">
          <i class="bi bi-inbox fs-1 d-block mb-2 text-secondary"></i>
          <p class="mb-1 label-md text-dark fw-bold">No published articles found in this category.</p>
          <p class="small mb-3" style="font-family: var(--font-body); font-size: 1.1rem;">Check back soon for new stories.</p>
          <a href="/category.php" class="btn btn-dark btn-sm">Browse All Topics</a>
        </div>
      <?php else: ?>
        <div class="row row-cols-1 row-cols-md-2 g-3">
          <?php foreach ($articles as $art): ?>
            <div class="col">
              <article class="card h-100 border overflow-hidden">
                <div class="position-relative overflow-hidden">
                  <a href="/article.php?id=<?= $art['id'] ?>" class="d-block">
                    <img src="<?= e(article_image($art['image_url'], $art['topic_slug'] ?? '')) ?>"
                      alt="<?= e($art['title']) ?>"
                      class="category-card-img w-100 border-bottom"
                      width="600"
                      height="375"
                      loading="lazy" />
                  </a>
                  <div class="position-absolute top-0 end-0 p-2">
                    <button class="card-bookmark-btn bg-white border p-1 shadow-sm" data-article-id="<?= (int) $art['id'] ?>" title="Save article" aria-label="Save article">
                      <i class="bi bi-bookmark fs-6"></i>
                    </button>
                  </div>
                </div>
                <div class="card-body d-flex flex-column p-3">
                  <div class="d-flex justify-content-between align-items-center mb-2">
                    <span class="badge badge-parchment text-moss">
                      <?= e($art['topic_name'] ?? 'Tech') ?>
                    </span>
                    <span class="label-md text-muted" style="font-size: 8px;">
                      <?= (int) ($art['read_time_minutes'] ?? 4) ?> MIN READ
                    </span>
                  </div>
                  <h3 class="card-title h5 fw-bold mb-2">
                    <a href="/article.php?id=<?= $art['id'] ?>" class="text-decoration-none text-dark">
                      <?= e($art['title']) ?>
                    </a>
                  </h3>
                  <p class="card-text text-secondary small mb-3 line-clamp-2" style="font-size: 0.95rem; line-height: 1.55;">
                    <?= e($art['excerpt']) ?>
                  </p>
                  <footer class="label-md text-muted mt-auto pt-2 border-top d-flex justify-content-between align-items-center">
                    <span>By <?= e($art['author']) ?></span>
                    <time datetime="<?= e($art['published_at']) ?>"><?= format_date($art['published_at']) ?></time>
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

<?= $this->include('layouts/footer') ?>
