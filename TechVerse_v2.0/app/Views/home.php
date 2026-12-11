<?= $this->include('layouts/header') ?>

<!-- Mobile Quick Filter Chips -->
<div class="d-lg-none border-bottom py-2 px-3 bg-white">
  <div class="d-flex gap-2 overflow-x-auto text-nowrap">
    <a href="/index.php" class="btn btn-dark btn-sm">All News</a>
    <a href="/category.php?topic=ai" class="btn btn-light btn-sm border">AI</a>
    <a href="/category.php?topic=space" class="btn btn-light btn-sm border">Space</a>
    <a href="/category.php?topic=gadgets" class="btn btn-light btn-sm border">Gadgets</a>
    <a href="/category.php?topic=startups" class="btn btn-light btn-sm border">Startups</a>
    <a href="/category.php?topic=cybersecurity" class="btn btn-light btn-sm border">Security</a>
  </div>
</div>

<!-- Main Content Area -->
<main class="container py-4 my-2 main-content">
  <div class="row g-4 mb-5">

    <!-- PRIMARY COLUMN (Left Column, col-lg-8) -->
    <section class="col-lg-8" aria-label="Top Story and Latest Coverage">
      <?php if ($hero): ?>
        <!-- Top Story -->
        <article class="mb-4 pb-4 border-bottom" id="home-featured">
          <a href="/article.php?id=<?= $hero['id'] ?>" class="text-decoration-none text-dark d-block">
            <figure class="featured-image-box mb-3 border">
              <img src="<?= e(article_image($hero['image_url'], $hero['topic_slug'] ?? '')) ?>"
                alt="<?= e($hero['title']) ?>"
                class="featured-hero-img w-100"
                width="1200"
                height="675"
                fetchpriority="high" />
            </figure>
          </a>

          <header>
            <div class="d-flex align-items-center justify-content-between gap-2 mb-2">
              <div class="d-flex align-items-center gap-2">
                <span class="badge badge-moss">Top Story</span>
                <span class="badge badge-parchment"><?= e($hero['topic_name'] ?? 'Tech') ?></span>
              </div>
              <button class="card-bookmark-btn" data-article-id="<?= (int) $hero['id'] ?>" title="Save article" aria-label="Save article">
                <i class="bi bi-bookmark fs-5"></i>
              </button>
            </div>
            <h1 class="display-lg mb-2">
              <a href="/article.php?id=<?= $hero['id'] ?>" class="text-decoration-none text-dark">
                <?= e($hero['title']) ?>
              </a>
            </h1>
          </header>

          <p class="text-secondary mb-3" style="font-family: var(--font-body); font-size: 1.25rem; line-height: 1.65;">
            <?= e($hero['excerpt']) ?>
          </p>

          <footer class="label-md text-muted pt-2 border-top d-flex flex-wrap gap-2 align-items-center justify-content-between">
            <div class="d-flex flex-wrap align-items-center gap-2">
              <span class="fw-bold text-dark">By <?= e($hero['author']) ?></span>
              <span>&bull;</span>
              <time datetime="<?= e($hero['published_at']) ?>"><?= format_date($hero['published_at']) ?></time>
              <span>&bull;</span>
              <span class="text-moss"><i class="bi bi-clock me-1"></i><?= (int) $hero['read_time_minutes'] ?> min read</span>
            </div>
            <a href="/article.php?id=<?= $hero['id'] ?>" class="btn-link text-moss label-md text-decoration-none">
              Read Story &rarr;
            </a>
          </footer>
        </article>
      <?php endif; ?>

      <!-- MORE NEWS & REPORTS (Directly following Top Story in the same column) -->
      <section aria-label="More Technology Stories" class="pt-2">
        <div class="d-flex justify-content-between align-items-center mb-3 border-bottom pb-2">
          <div>
            <h2 class="label-md text-dark mb-0 fw-bold" style="letter-spacing: 2px;">More News &amp; Reports</h2>
            <div class="text-muted" style="font-size: 8px; font-family: var(--type-label-md-font);">LATEST ENGINEERING STORIES</div>
          </div>
          <a href="/category.php" class="btn btn-outline-dark btn-sm" style="font-size: 0.75rem; padding: 0.25rem 0.6rem;">
            View All &rarr;
          </a>
        </div>

        <div class="row row-cols-1 row-cols-md-2 g-3">
          <?php foreach ($latestNews as $item): ?>
            <div class="col">
              <article class="card h-100 border bg-surface overflow-hidden">
                <div class="position-relative overflow-hidden">
                  <a href="/article.php?id=<?= $item['id'] ?>" class="d-block">
                    <img src="<?= e(article_image($item['image_url'], $item['topic_slug'] ?? '')) ?>"
                      alt="<?= e($item['title']) ?>"
                      class="latest-card-img w-100 border-bottom"
                      width="600"
                      height="375" />
                  </a>
                  <div class="position-absolute top-0 end-0 p-2">
                    <button class="card-bookmark-btn bg-white border p-1 shadow-sm" data-article-id="<?= (int) $item['id'] ?>" title="Save article" aria-label="Save article">
                      <i class="bi bi-bookmark fs-6"></i>
                    </button>
                  </div>
                </div>
                <div class="card-body d-flex flex-column p-3">
                  <div class="d-flex align-items-center justify-content-between mb-2">
                    <span class="badge badge-parchment text-moss" style="font-size: 8.5px;">
                      <?= e($item['topic_name'] ?? 'Tech') ?>
                    </span>
                    <span class="label-md text-muted" style="font-size: 8px;">
                      <?= (int) ($item['read_time_minutes'] ?? 4) ?> MIN READ
                    </span>
                  </div>
                  <h3 class="card-title h6 fw-bold mb-2">
                    <a href="/article.php?id=<?= $item['id'] ?>" class="text-decoration-none text-dark">
                      <?= e($item['title']) ?>
                    </a>
                  </h3>
                  <p class="card-text text-secondary small mb-3 line-clamp-2" style="font-size: 0.9rem; line-height: 1.5;">
                    <?= e($item['excerpt']) ?>
                  </p>
                  <footer class="label-md text-muted mt-auto pt-2 border-top d-flex justify-content-between align-items-center" style="font-size: 8.5px;">
                    <span>By <?= e($item['author']) ?></span>
                    <time datetime="<?= e($item['published_at']) ?>"><?= format_date($item['published_at']) ?></time>
                  </footer>
                </div>
              </article>
            </div>
          <?php endforeach; ?>
        </div>
      </section>
    </section>

    <!-- TRENDING NEWS SIDEBAR (Right Column, col-lg-4: Enlarged cards with thumbnail on top) -->
    <aside class="col-lg-4 ps-lg-4 border-start" aria-label="Trending News">
      <div class="d-flex align-items-center justify-content-between mb-3 border-bottom pb-2">
        <div>
          <h2 class="label-md text-dark mb-0 fw-bold" style="letter-spacing: 2px;">Trending News</h2>
          <div class="text-muted" style="font-size: 8px; font-family: var(--type-label-md-font);">TOP STORIES FOR ENGINEERS</div>
        </div>
        <span class="badge badge-moss">TRENDING NOW</span>
      </div>

      <!-- Bigger Trending News Boxes with Thumbnail on Top & Title Below -->
      <div class="d-flex flex-column gap-3 mb-4">
        <?php foreach ($topNews as $idx => $item): ?>
          <article class="card border bg-surface overflow-hidden trending-news-card">
            <div class="trending-card-thumb-wrap">
              <a href="/article.php?id=<?= $item['id'] ?>" class="d-block w-100 h-100">
                <img src="<?= e(article_image($item['image_url'], $item['topic_slug'] ?? '')) ?>"
                  alt="<?= e($item['title']) ?>"
                  class="trending-card-img"
                  width="400"
                  height="225" />
              </a>
              <span class="trending-rank-badge">
                #0<?= $idx + 1 ?> TRENDING
              </span>
              <button class="card-bookmark-btn position-absolute top-0 end-0 m-2 bg-white border p-1 shadow-sm"
                data-article-id="<?= (int) $item['id'] ?>" title="Save article" aria-label="Save article">
                <i class="bi bi-bookmark fs-6"></i>
              </button>
            </div>
            <div class="p-3">
              <div class="d-flex align-items-center justify-content-between mb-2">
                <span class="badge badge-parchment text-moss" style="font-size: 8.5px;">
                  <?= e($item['topic_name'] ?? 'Tech') ?>
                </span>
                <span class="label-md text-muted" style="font-size: 8px;">
                  <i class="bi bi-clock me-1"></i><?= (int) ($item['read_time_minutes'] ?? 4) ?> MIN READ
                </span>
              </div>
              <h3 class="h6 fw-bold mb-2">
                <a href="/article.php?id=<?= $item['id'] ?>" class="text-decoration-none text-dark">
                  <?= e($item['title']) ?>
                </a>
              </h3>
              <p class="text-secondary small mb-2 line-clamp-2" style="font-size: 0.9rem; line-height: 1.5;">
                <?= e($item['excerpt']) ?>
              </p>
              <footer class="label-md text-muted pt-2 border-top d-flex justify-content-between align-items-center" style="font-size: 8.5px;">
                <span>By <?= e($item['author']) ?></span>
                <time datetime="<?= e($item['published_at']) ?>"><?= format_date($item['published_at']) ?></time>
              </footer>
            </div>
          </article>
        <?php endforeach; ?>
      </div>
    </aside>
  </div>

  <!-- Newsletter Signup Banner -->
  <section class="card border p-4 p-md-5 my-5 bg-surface" aria-label="Newsletter Subscription">
    <div class="row align-items-center g-4">
      <div class="col-12 col-lg-7">
        <span class="badge badge-moss mb-2">TechVerse Daily</span>
        <h2 class="display-lg mb-2" style="font-size: clamp(26px, 1.8rem + 1vw, 38px);">Stay Ahead of the Tech Curve</h2>
        <p class="text-secondary mb-0" style="font-family: var(--font-body); font-size: 1.2rem; line-height: 1.6;">
          Get our top stories, analysis of emerging technologies, and product breakdowns delivered to your inbox every morning.
        </p>
      </div>
      <div class="col-12 col-lg-5">
        <form id="newsletter-form" class="d-flex flex-column gap-2" onsubmit="event.preventDefault(); alert('Thanks for subscribing to TechVerse Daily!'); this.reset();">
          <div class="input-group">
            <input type="email" class="form-control" placeholder="Enter your email address..." required aria-label="Email address for newsletter" />
            <button class="btn btn-dark px-4" type="submit">Subscribe</button>
          </div>
          <div class="label-md text-muted" style="font-size: 8.5px;">
            NO SPAM &bull; FREE DAILY NEWSLETTER &bull; UNSUBSCRIBE ANYTIME
          </div>
        </form>
      </div>
    </div>
  </section>
</main>

<?= $this->include('layouts/footer') ?>
