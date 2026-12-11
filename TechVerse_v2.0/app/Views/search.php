<?= $this->include('layouts/header') ?>

<!-- Search Main Container -->
<main class="container py-4 my-2 main-content" style="max-width: 1140px">
  <nav aria-label="breadcrumb" class="mb-3">
    <ol class="breadcrumb label-md">
      <li class="breadcrumb-item"><a href="/index.php" class="text-decoration-none text-muted">Home</a></li>
      <li class="breadcrumb-item active text-dark fw-semibold" aria-current="page">Search</li>
    </ol>
  </nav>

  <!-- Query Input Form -->
  <section class="mb-4" aria-label="Search form">
    <div class="mb-2">
      <span class="badge badge-moss mb-1">Search</span>
      <h1 class="display-lg mb-1">Search TechVerse</h1>
      <p class="text-secondary small mb-3" style="font-family: var(--font-body); font-size: 1.25rem;">
        Search through our reporting, topics, and technology coverage.
      </p>
    </div>

    <form action="/search.php" method="GET" class="position-relative">
      <div class="input-group input-group-lg border bg-surface align-items-center p-1 shadow-sm">
        <span class="input-group-text bg-transparent border-0 text-muted ps-3">
          <i class="bi bi-search fs-5 text-moss"></i>
        </span>
        <input type="text" class="form-control border-0 shadow-none px-2" name="q"
          placeholder="Search articles, topics, keywords, or authors..." value="<?= e($query) ?>"
          aria-label="Search query" autofocus />
        <?php if (!empty($query)): ?>
          <a href="/search.php" class="btn btn-link text-muted p-2 me-2 text-decoration-none" title="Clear search">
            <i class="bi bi-x-lg"></i>
          </a>
        <?php endif; ?>
        <button class="btn btn-dark px-4 fw-semibold" type="submit">
          Search
        </button>
      </div>
    </form>

    <!-- Suggested Query Tags -->
    <div class="d-flex flex-wrap align-items-center gap-2 mt-3">
      <span class="label-md text-muted">TRENDING SEARCHES:</span>
      <a href="/search.php?q=Quantum" class="badge badge-parchment text-decoration-none">Quantum Computing</a>
      <a href="/search.php?q=AI" class="badge badge-parchment text-decoration-none">AI Agents</a>
      <a href="/search.php?q=Space" class="badge badge-parchment text-decoration-none">Space</a>
      <a href="/search.php?q=Silicon" class="badge badge-parchment text-decoration-none">Semiconductors</a>
      <a href="/search.php?q=Security" class="badge badge-parchment text-decoration-none">Cybersecurity</a>
    </div>
  </section>

  <!-- Filter Tabs Row -->
  <nav class="nav nav-underline justify-content-center mb-4 border-bottom pb-2 gap-3" aria-label="Search filter tabs">
    <a class="nav-link <?= ($activeTab === 'all') ? 'active text-dark fw-bold' : 'text-muted' ?>"
      href="/search.php?q=<?= urlencode($query) ?>&tab=all">
      ALL <span class="badge badge-parchment ms-1"><?= $totalCount ?></span>
    </a>
    <a class="nav-link <?= ($activeTab === 'articles') ? 'active text-dark fw-bold' : 'text-muted' ?>"
      href="/search.php?q=<?= urlencode($query) ?>&tab=articles">
      ARTICLES <span class="badge badge-parchment ms-1"><?= $articleCount ?></span>
    </a>
    <a class="nav-link <?= ($activeTab === 'authors') ? 'active text-dark fw-bold' : 'text-muted' ?>"
      href="/search.php?q=<?= urlencode($query) ?>&tab=authors">
      AUTHORS <span class="badge badge-parchment ms-1"><?= $authorCount ?></span>
    </a>
    <a class="nav-link <?= ($activeTab === 'topics') ? 'active text-dark fw-bold' : 'text-muted' ?>"
      href="/search.php?q=<?= urlencode($query) ?>&tab=topics">
      TOPICS <span class="badge badge-parchment ms-1"><?= $topicCount ?></span>
    </a>
  </nav>

  <!-- Results Count Label -->
  <div class="d-flex justify-content-between align-items-center mb-3">
    <span class="label-md text-muted">
      <?= !empty($query) ? "SHOWING {$totalCount} RESULTS FOR \"" . strtoupper(e($query)) . "\"" : "RECENT STORIES" ?>
    </span>
  </div>

  <!-- Search Results Cards -->
  <section class="d-flex flex-column gap-3 mb-5" aria-label="Search Results">
    <?php if (empty($results)): ?>
      <div class="alert alert-light border p-5 text-center text-muted bg-surface">
        <i class="bi bi-search fs-1 d-block mb-2 text-secondary"></i>
        <p class="mb-1 fw-bold text-dark label-md">No articles found matching your query</p>
        <p class="small mb-3" style="font-family: var(--font-body); font-size: 1.15rem;">
          Try searching for keywords like &ldquo;AI&rdquo;, &ldquo;Space&rdquo;, &ldquo;Quantum&rdquo;, or author names.
        </p>
        <a href="/index.php" class="btn btn-dark btn-sm">Return to Front Page</a>
      </div>
    <?php else: ?>
      <?php foreach ($results as $art): ?>
        <article class="card border p-3 search-row-card bg-surface">
          <div class="d-flex align-items-center gap-3">
            <a href="/article.php?id=<?= $art['id'] ?>" class="flex-shrink-0 text-decoration-none">
              <img src="<?= e(article_image($art['image_url'], $art['topic_slug'] ?? '')) ?>"
                alt="<?= e($art['title']) ?>"
                class="search-row-thumb border"
                width="108"
                height="70"
                loading="lazy" />
            </a>
            <div class="flex-grow-1 overflow-hidden">
              <div class="d-flex align-items-center gap-2 mb-1">
                <span class="badge badge-parchment text-moss">
                  <?= e($art['topic_name'] ?? 'Tech') ?>
                </span>
                <span class="label-md text-muted" style="font-size: 8px;">
                  <?= (int) ($art['read_time_minutes'] ?? 4) ?> MIN READ
                </span>
              </div>
              <h3 class="h5 fw-bold mb-1 text-truncate">
                <a href="/article.php?id=<?= $art['id'] ?>" class="text-decoration-none text-dark">
                  <?= e($art['title']) ?>
                </a>
              </h3>
              <p class="card-text text-secondary small text-truncate mb-1 d-none d-sm-block" style="font-family: var(--font-body); font-size: 1.05rem;">
                <?= e($art['excerpt']) ?>
              </p>
              <footer class="label-md text-muted">
                By <?= e($art['author'] ?: 'TechVerse') ?> &bull; <?= format_date($art['published_at']) ?>
              </footer>
            </div>
            <div class="flex-shrink-0 ms-2">
              <button class="card-bookmark-btn" data-article-id="<?= (int) $art['id'] ?>" title="Save article" aria-label="Save article">
                <i class="bi bi-bookmark fs-5"></i>
              </button>
            </div>
          </div>
        </article>
      <?php endforeach; ?>
    <?php endif; ?>
  </section>
</main>

<?= $this->include('layouts/footer') ?>
