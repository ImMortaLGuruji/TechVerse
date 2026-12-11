<?= $this->include('layouts/header') ?>

<!-- Saved Library Main Container -->
<main class="container py-4 my-2 main-content">
  <nav aria-label="breadcrumb" class="mb-3">
    <ol class="breadcrumb label-md">
      <li class="breadcrumb-item"><a href="/index.php" class="text-decoration-none text-muted">Home</a></li>
      <li class="breadcrumb-item active text-dark fw-semibold" aria-current="page">Saved Library</li>
    </ol>
  </nav>

  <header class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4 border-bottom pb-3">
    <div>
      <span class="badge badge-moss mb-1">Bookmarks</span>
      <h1 class="display-lg mb-1">My Library</h1>
      <p class="text-secondary small mb-0" style="font-family: var(--font-body); font-size: 1.25rem;">
        Your bookmarked articles, reading list, and recently read stories.
      </p>
    </div>
    <?php if ($activeTab === 'saved'): ?>
      <span class="badge badge-parchment px-3 py-2 label-md text-moss" id="saved-count-badge">
        <?= $savedCount ?> ARTICLES BOOKMARKED
      </span>
    <?php endif; ?>
  </header>

  <div class="row g-4 mb-5">
    <!-- Left Column: Library Sidebar Nav -->
    <aside class="col-lg-3" aria-label="Library Navigation">
      <div class="list-group border mb-4">
        <a href="/saved.php?tab=saved"
          class="list-group-item list-group-item-action d-flex align-items-center gap-2 py-3 <?= ($activeTab === 'saved') ? 'active bg-dark border-dark text-secondary' : 'text-dark bg-surface' ?>">
          <i class="bi bi-bookmark-fill text-moss"></i>
          <span class="label-md">Saved Articles</span>
        </a>
        <a href="/saved.php?tab=history"
          class="list-group-item list-group-item-action d-flex align-items-center gap-2 py-3 <?= ($activeTab === 'history') ? 'active bg-dark border-dark text-secondary' : 'text-dark bg-surface' ?>">
          <i class="bi bi-clock-history"></i>
          <span class="label-md">Reading History</span>
        </a>
        <a href="/saved.php?tab=preferences"
          class="list-group-item list-group-item-action d-flex align-items-center gap-2 py-3 <?= ($activeTab === 'preferences') ? 'active bg-dark border-dark text-secondary' : 'text-dark bg-surface' ?>">
          <i class="bi bi-sliders"></i>
          <span class="label-md">Preferences</span>
        </a>
      </div>
    </aside>

    <!-- Right Column: Content Area -->
    <section class="col-lg-9" aria-label="Library Content">
      <?php if ($activeTab === 'saved'): ?>
        <div class="d-flex flex-column gap-3" id="saved-list-container">
          <?php if (empty($savedArticles)): ?>
            <div class="card border p-5 text-center bg-surface">
              <i class="bi bi-bookmark fs-1 text-muted mb-2"></i>
              <h3 class="h4 fw-bold mb-1">No Bookmarked Articles Yet</h3>
              <p class="text-secondary small mb-3" style="font-family: var(--font-body); font-size: 1.15rem;">
                Click the bookmark button on any article to save it to your reading list.
              </p>
              <div>
                <a href="/index.php" class="btn btn-dark btn-sm">Explore Front Page &rarr;</a>
              </div>
            </div>
          <?php else: ?>
            <?php foreach ($savedArticles as $art): ?>
              <article class="card border p-3 saved-row-card bg-surface" data-article-id="<?= $art['id'] ?>">
                <div class="d-flex align-items-center gap-3">
                  <a href="/article.php?id=<?= $art['id'] ?>" class="flex-shrink-0 text-decoration-none">
                    <img src="<?= e(article_image($art['image_url'], $art['topic_slug'] ?? '')) ?>"
                      alt="<?= e($art['title']) ?>"
                      class="saved-row-thumb border"
                      width="108"
                      height="70"
                      loading="lazy" />
                  </a>
                  <div class="flex-grow-1 overflow-hidden">
                    <span class="badge badge-parchment mb-1 text-moss">
                      <?= e($art['topic_name'] ?? 'Tech') ?>
                    </span>
                    <h3 class="h5 fw-bold mb-1 text-truncate">
                      <a href="/article.php?id=<?= $art['id'] ?>" class="text-decoration-none text-dark">
                        <?= e($art['title']) ?>
                      </a>
                    </h3>
                    <footer class="label-md text-muted">
                      By <?= e($art['author']) ?> &bull; <?= format_date($art['published_at']) ?> &bull;
                      <span class="text-moss"><?= (int) $art['read_time_minutes'] ?> min read</span>
                    </footer>
                  </div>
                  <div class="flex-shrink-0 ms-2 d-flex align-items-center gap-2">
                    <a href="/article.php?id=<?= $art['id'] ?>" class="btn btn-outline-dark btn-sm d-none d-sm-inline-flex">
                      Read
                    </a>
                    <button type="button" class="btn btn-outline-danger btn-sm border" title="Remove bookmark"
                      aria-label="Remove bookmark">
                      <i class="bi bi-trash fs-6"></i>
                    </button>
                  </div>
                </div>
              </article>
            <?php endforeach; ?>
          <?php endif; ?>
        </div>
      <?php elseif ($activeTab === 'history'): ?>
        <div class="card border p-4 bg-surface">
          <div class="d-flex justify-content-between align-items-center mb-3">
            <div>
              <h2 class="h4 fw-bold mb-0">Recently Read Articles</h2>
              <div class="label-md text-muted">Your browser history</div>
            </div>
            <button class="btn btn-outline-secondary btn-sm" onclick="alert('Reading history cleared!')">
              <i class="bi bi-trash me-1"></i> Clear History
            </button>
          </div>
          <div class="list-group list-group-flush border-top">
            <?php foreach ($savedArticles as $art): ?>
              <div class="list-group-item d-flex justify-content-between align-items-center px-0 py-3 bg-surface">
                <div>
                  <a href="/article.php?id=<?= $art['id'] ?>" class="text-dark fw-semibold text-decoration-none" style="font-family: var(--font-body); font-size: 1.2rem;">
                    <?= e($art['title']) ?>
                  </a>
                  <div class="label-md text-muted mt-1">
                    Read on <?= format_date($art['published_at']) ?> &bull; <?= (int) $art['read_time_minutes'] ?> min read
                  </div>
                </div>
                <a href="/article.php?id=<?= $art['id'] ?>" class="btn btn-outline-dark btn-sm">
                  Read Again &rarr;
                </a>
              </div>
            <?php endforeach; ?>
          </div>
        </div>
      <?php else: ?>
        <div class="card border p-4 bg-surface">
          <h2 class="h4 fw-bold mb-1">Reading Preferences</h2>
          <div class="label-md text-muted mb-4">CUSTOMIZE YOUR READING EXPERIENCE</div>

          <div class="row g-4">
            <div class="col-12 col-md-6">
              <div class="border p-3">
                <div class="label-md text-dark fw-bold mb-2">BACKGROUND STYLE</div>
                <div class="d-flex flex-column gap-2">
                  <div class="form-check">
                    <input class="form-check-input" type="radio" name="theme-pref" id="theme-tactile" checked>
                    <label class="form-check-label" for="theme-tactile">
                      <strong>Warm Paper (Default)</strong>
                      <div class="text-muted small">Warm parchment canvas for comfortable reading.</div>
                    </label>
                  </div>
                  <div class="form-check">
                    <input class="form-check-input" type="radio" name="theme-pref" id="theme-clean">
                    <label class="form-check-label" for="theme-clean">
                      <strong>Clean White</strong>
                      <div class="text-muted small">High-contrast white background.</div>
                    </label>
                  </div>
                </div>
              </div>
            </div>

            <div class="col-12 col-md-6">
              <div class="border p-3">
                <div class="label-md text-dark fw-bold mb-2">ARTICLE FONT SIZE</div>
                <div class="d-flex flex-column gap-2">
                  <div class="form-check">
                    <input class="form-check-input" type="radio" name="font-pref" id="font-standard" checked>
                    <label class="form-check-label" for="font-standard">
                      <strong>Standard (1.3rem)</strong>
                      <div class="text-muted small">Standard newspaper font size.</div>
                    </label>
                  </div>
                  <div class="form-check">
                    <input class="form-check-input" type="radio" name="font-pref" id="font-large">
                    <label class="form-check-label" for="font-large">
                      <strong>Larger (1.45rem)</strong>
                      <div class="text-muted small">Easier reading on high-res displays.</div>
                    </label>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <div class="mt-4 pt-3 border-top d-flex justify-content-end">
            <button type="button" class="btn btn-dark btn-sm" onclick="alert('Preferences saved!')">
              Save Preferences
            </button>
          </div>
        </div>
      <?php endif; ?>
    </section>
  </div>
</main>

<?= $this->include('layouts/footer') ?>
