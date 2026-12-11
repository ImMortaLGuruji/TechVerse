<?= $this->include('layouts/header') ?>

<!-- Main Article Layout -->
<main class="container py-4 my-2 main-content" style="max-width: 1140px">
  <div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb label-md mb-0">
        <li class="breadcrumb-item"><a href="/index.php" class="text-decoration-none text-muted">Home</a></li>
        <li class="breadcrumb-item"><a href="/category.php?topic=<?= e($article['topic_slug'] ?? 'ai') ?>"
            class="text-decoration-none text-muted"><?= e($article['topic_name'] ?? 'Tech') ?></a></li>
        <li class="breadcrumb-item active text-dark fw-semibold" aria-current="page">Article</li>
      </ol>
    </nav>

    <!-- Reading Utility Toolbar -->
    <div class="d-flex align-items-center gap-2 label-md">
      <div class="btn-group btn-group-sm" role="group" aria-label="Font size controls">
        <button type="button" class="btn btn-light py-1 px-2 border" id="btn-font-decrease" title="Decrease font size">A-</button>
        <button type="button" class="btn btn-light py-1 px-2 border" id="btn-font-reset" title="Default font size">A</button>
        <button type="button" class="btn btn-light py-1 px-2 border" id="btn-font-increase" title="Increase font size">A+</button>
      </div>
      <button type="button" class="btn btn-light btn-sm py-1 px-2 border" onclick="window.print()" title="Print Article">
        <i class="bi bi-printer me-1"></i> Print
      </button>
    </div>
  </div>

  <!-- ARTICLE HEADER -->
  <header class="mb-4">
    <div class="d-flex align-items-center gap-2 mb-2">
      <span class="badge badge-moss">
        <?= e($article['topic_name'] ?? 'Technology') ?>
      </span>
      <span class="badge badge-parchment">Feature</span>
    </div>

    <h1 class="display-lg mb-3 article-title">
      <?= e($article['title']) ?>
    </h1>

    <div class="d-flex flex-wrap align-items-center gap-3 text-muted label-md py-2 border-top border-bottom my-3">
      <span class="fw-semibold text-dark">By <?= e($article['author']) ?></span>
      <span>&bull;</span>
      <time datetime="<?= e($article['published_at']) ?>"><?= format_date($article['published_at']) ?></time>
      <span>&bull;</span>
      <span class="text-moss"><i class="bi bi-clock me-1"></i><?= (int) $article['read_time_minutes'] ?> min read</span>
      <?php if (!empty($article['source'])): ?>
        <span>&bull;</span>
        <span>Source: <?= e($article['source']) ?></span>
      <?php endif; ?>
    </div>
  </header>

  <!-- MEDIA & ACTION ROW -->
  <div class="row g-4 mb-4 align-items-start">
    <div class="col-12 col-md-9">
      <figure class="mb-0 overflow-hidden border">
        <img
          src="<?= e(article_image($article['image_url'], $article['topic_slug'] ?? '')) ?>"
          alt="<?= e($article['title']) ?>"
          class="article-detail-img w-100"
          width="1200"
          height="675"
          fetchpriority="high" />
        <figcaption class="label-md text-muted mt-2 px-2 pb-1 d-flex justify-content-between align-items-center">
          <span><?= e($article['title']) ?></span>
          <span>PHOTO: <?= strtoupper(e($article['source'] ?: 'TechVerse')) ?></span>
        </figcaption>
      </figure>
    </div>

    <!-- Story Action Stack -->
    <aside class="col-12 col-md-3 d-flex flex-row flex-md-column gap-2" aria-label="Article actions">
      <button class="btn btn-dark w-100 py-3" id="article-save-btn" data-article-id="<?= (int) $article['id'] ?>">
        <i class="bi bi-bookmark"></i>
        <span>Save</span>
      </button>
      <button class="btn btn-outline-dark w-100 py-3" id="article-share-btn">
        <i class="bi bi-share"></i>
        <span>Share</span>
      </button>
      <a href="#comments" class="btn btn-outline-dark w-100 py-3 text-decoration-none">
        <i class="bi bi-chat-text"></i>
        <span>Comments</span>
      </a>
    </aside>
  </div>

  <!-- HASHTAG PILLS ROW -->
  <div class="d-flex flex-wrap gap-2 mb-4 pb-3 border-bottom">
    <a href="/category.php?topic=<?= e($article['topic_slug'] ?? 'ai') ?>"
      class="badge badge-parchment text-decoration-none px-3 py-2">
      #<?= strtoupper(e($article['topic_slug'] ?? 'tech')) ?>
    </a>
    <a href="/search.php?q=Innovation"
      class="badge badge-parchment text-decoration-none px-3 py-2">
      #INNOVATION
    </a>
    <a href="/search.php?q=Engineering"
      class="badge badge-parchment text-decoration-none px-3 py-2">
      #ENGINEERING
    </a>
  </div>

  <!-- ARTICLE BODY -->
  <article class="article-body mb-5" id="article-content-container">
    <p class="article-lead">
      <?= e($article['excerpt']) ?>
    </p>

    <?php foreach ($paragraphs as $idx => $para): ?>
      <?php $pClean = trim($para);
      if (empty($pClean))
        continue; ?>
      <p>
        <?= nl2br(e($pClean)) ?>
      </p>

      <?php if ($idx === 0): ?>
        <blockquote class="editorial-pullquote">
          <p>
            &ldquo;The real breakthrough is not simply scaling parameters, but orchestrating resilient systems that can
            reliably act in production.&rdquo;
          </p>
          <footer>TechVerse Staff Analysis</footer>
        </blockquote>
      <?php endif; ?>
    <?php endforeach; ?>
  </article>

  <!-- AUTHOR BIO CARD -->
  <section class="card border p-4 mb-5 bg-surface" aria-label="About the Author">
    <div class="d-flex align-items-center gap-3">
      <div
        class="bg-dark text-secondary d-flex align-items-center justify-content-center flex-shrink-0 fw-bold fs-4"
        style="width: 56px; height: 56px; font-family: var(--type-label-md-font);">
        <?= strtoupper(substr($article['author'], 0, 1)) ?>
      </div>
      <div>
        <div class="label-md text-moss mb-1">AUTHOR</div>
        <h2 class="h5 fw-bold mb-1"><?= e($article['author']) ?></h2>
        <p class="text-secondary small mb-0" style="font-family: var(--font-body); font-size: 1.1rem;">
          Technology reporter at TechVerse covering artificial intelligence, developer tools, and modern infrastructure.
        </p>
      </div>
    </div>
  </section>

  <!-- DISCUSSION SECTION -->
  <section id="comments" class="border-top pt-4 mb-5" aria-label="Comments">
    <div class="d-flex justify-content-between align-items-center mb-3">
      <div>
        <h2 class="h4 fw-bold mb-0">Comments &amp; Discussion</h2>
        <div class="label-md text-muted">Join the conversation</div>
      </div>
      <span class="badge badge-parchment" id="comment-count-badge"><?= count($comments ?? []) ?> Comments</span>
    </div>

    <?php if (!empty($flashSuccess)): ?>
      <div class="alert alert-success small mb-3"><?= e($flashSuccess) ?></div>
    <?php endif; ?>
    <?php if (!empty($flashError)): ?>
      <div class="alert alert-danger small mb-3"><?= e($flashError) ?></div>
    <?php endif; ?>

    <!-- Comment Submission Form -->
    <div class="card border p-3 bg-surface mb-4">
      <form id="comment-form" action="/article/<?= (int) ($article['id'] ?? 0) ?>/comment" method="POST" data-article-id="<?= (int) ($article['id'] ?? 0) ?>">
        <?= csrf_field() ?>
        <div class="row g-2 mb-2">
          <div class="col-12 col-sm-6">
            <input type="text" class="form-control" id="comment-name" name="author_name"
              placeholder="Your Name" value="<?= e(is_logged_in() ? current_user()['name'] : '') ?>" required />
          </div>
        </div>
        <div class="mb-2">
          <textarea class="form-control" id="comment-text" name="body" rows="3"
            placeholder="What are your thoughts on this story?" required></textarea>
        </div>
        <div class="d-flex justify-content-end">
          <button type="submit" class="btn btn-dark py-2 px-4">
            <i class="bi bi-chat-left-text me-1"></i> Post Comment
          </button>
        </div>
      </form>
    </div>

    <!-- Comments List -->
    <div id="comments-list">
      <?php if (empty($comments)): ?>
        <p class="text-muted small">No comments yet. Be the first to share your thoughts.</p>
      <?php else: ?>
        <?php foreach ($comments as $cm): ?>
          <div class="card border p-3 bg-surface mb-3 comment-card">
            <div class="d-flex align-items-center gap-2 mb-2">
              <div class="bg-dark text-secondary d-flex align-items-center justify-content-center fw-bold small"
                style="width: 32px; height: 32px; font-family: var(--type-label-md-font);">
                <?= e(strtoupper(substr($cm['author_name'], 0, 1))) ?>
              </div>
              <div>
                <span class="fw-semibold text-dark small" style="font-family: var(--font-sans);"><?= e($cm['author_name']) ?></span>
                <span class="label-md text-muted ms-2">&bull; <?= format_date($cm['created_at']) ?></span>
              </div>
            </div>
            <p class="mb-0 text-secondary" style="font-family: var(--font-body); font-size: 1.15rem; line-height: 1.6;">
              <?= e($cm['body']) ?>
            </p>
          </div>
        <?php endforeach; ?>
      <?php endif; ?>
    </div>
  </section>
</main>

<?= $this->include('layouts/footer') ?>
