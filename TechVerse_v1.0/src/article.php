<?php
/**
 * TechVerse - Article Reader View
 */
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/helpers.php';

$articleId = (int) ($_GET['id'] ?? 1);
$slug = trim($_GET['slug'] ?? '');

// Fetch Article using PDO prepared statement
if (!empty($slug)) {
  $stmt = $pdo->prepare("
        SELECT a.*, t.name AS topic_name, t.slug AS topic_slug 
        FROM articles a 
        JOIN topics t ON a.topic_id = t.id 
        WHERE a.slug = :slug LIMIT 1
    ");
  $stmt->execute([':slug' => $slug]);
} else {
  $stmt = $pdo->prepare("
        SELECT a.*, t.name AS topic_name, t.slug AS topic_slug 
        FROM articles a 
        JOIN topics t ON a.topic_id = t.id 
        WHERE a.id = :id LIMIT 1
    ");
  $stmt->execute([':id' => $articleId]);
}
$article = $stmt->fetch();

// If article not found, fallback to first published story
if (!$article) {
  $stmtFallback = $pdo->query("
        SELECT a.*, t.name AS topic_name, t.slug AS topic_slug 
        FROM articles a 
        JOIN topics t ON a.topic_id = t.id 
        WHERE a.published = 1 
        ORDER BY a.published_at DESC LIMIT 1
    ");
  $article = $stmtFallback->fetch();
}

$title = $article['title'] ?? "Article Not Found";
$paragraphs = !empty($article['content']) ? explode("\n\n", $article['content']) : [$article['excerpt'] ?? ''];

$pageTitle = e($title) . " - TechVerse";
$metaDescription = e($article['excerpt'] ?? '');
$activeNav = '';
require_once __DIR__ . '/includes/header.php';
?>

<!-- Main Article Layout -->
<main class="container py-4 my-2 main-content" style="max-width: 900px">
  <nav aria-label="breadcrumb" class="mb-3">
    <ol class="breadcrumb small">
      <li class="breadcrumb-item"><a href="index.php" class="text-decoration-none text-muted">Home</a></li>
      <li class="breadcrumb-item"><a href="category.php?topic=<?= e($article['topic_slug'] ?? 'ai') ?>"
          class="text-decoration-none text-muted"><?= e($article['topic_name'] ?? 'Tech') ?></a></li>
      <li class="breadcrumb-item active text-dark fw-semibold" aria-current="page">Story</li>
    </ol>
  </nav>

  <!-- ARTICLE HEADER -->
  <header class="mb-4">
    <span class="badge text-bg-light border text-muted mb-2">
      <?= e($article['topic_name'] ?? 'Technology') ?>
    </span>

    <h1 class="display-6 fw-bold mb-3 article-title">
      <?= e($article['title']) ?>
    </h1>

    <div class="d-flex align-items-center gap-2 text-muted small py-2 border-top border-bottom">
      <span class="fw-semibold text-dark"><?= e($article['author']) ?></span>
      <span>&bull;</span>
      <time datetime="<?= e($article['published_at']) ?>"><?= format_date($article['published_at']) ?></time>
      <span>&bull;</span>
      <span><?= (int) $article['read_time_minutes'] ?> min read</span>
      <span class="ms-auto d-none d-sm-inline badge text-bg-secondary-subtle text-secondary border">Verified
        Story</span>
    </div>
  </header>

  <!-- MEDIA & ACTION STACK ROW -->
  <div class="row g-3 mb-4 align-items-start">
    <div class="col-12 col-md-9">
      <figure class="mb-0">
        <img
          src="<?= e(article_image($article['image_url'], $article['topic_slug'] ?? '')) ?>"
          alt="<?= e($article['title']) ?>" class="img-fluid rounded-3 w-100 shadow-sm border"
          style="max-height: 420px; object-fit: cover;" />
        <figcaption class="text-muted small mt-2 fst-italic">
          Editorial coverage on <?= e($article['topic_name'] ?? 'tech developments') ?>. Source:
          <?= e($article['source'] ?: 'TechVerse') ?>.
        </figcaption>
      </figure>
    </div>

    <!-- Action Stack -->
    <aside class="col-12 col-md-3 d-flex flex-row flex-md-column gap-2" aria-label="Story actions">
      <button class="btn btn-outline-secondary w-100 d-flex align-items-center justify-content-center gap-2 py-2"
        id="article-save-btn" data-article-id="<?= (int) $article['id'] ?>">
        <i class="bi bi-bookmark"></i>
        <span>Save</span>
      </button>
      <button class="btn btn-outline-secondary w-100 d-flex align-items-center justify-content-center gap-2 py-2"
        id="article-share-btn">
        <i class="bi bi-share"></i>
        <span>Share</span>
      </button>
      <a href="#comments"
        class="btn btn-outline-secondary w-100 d-flex align-items-center justify-content-center gap-2 py-2 text-decoration-none">
        <i class="bi bi-chat-text"></i>
        <span>Discuss</span>
      </a>
    </aside>
  </div>

  <!-- HASHTAG PILLS ROW -->
  <div class="d-flex flex-wrap gap-2 mb-4 pb-3 border-bottom">
    <a href="category.php?topic=<?= e($article['topic_slug'] ?? 'ai') ?>"
      class="badge rounded-pill text-bg-light border text-decoration-none text-secondary px-3 py-2">
      #<?= e($article['topic_name'] ?? 'Tech') ?>
    </a>
    <a href="search.php?q=Innovation"
      class="badge rounded-pill text-bg-light border text-decoration-none text-secondary px-3 py-2">
      #Innovation
    </a>
    <a href="search.php?q=Research"
      class="badge rounded-pill text-bg-light border text-decoration-none text-secondary px-3 py-2">
      #Engineering
    </a>
  </div>

  <!-- EDITORIAL ARTICLE BODY -->
  <article class="article-body mb-5" style="font-size: 1.125rem; line-height: 1.8;">
    <p class="lead fw-normal text-secondary mb-4 border-start border-3 border-dark ps-3">
      <?= e($article['excerpt']) ?>
    </p>

    <?php foreach ($paragraphs as $idx => $para): ?>
      <?php $pClean = trim($para);
      if (empty($pClean))
        continue; ?>
      <p class="mb-4">
        <?= nl2br(e($pClean)) ?>
      </p>

      <?php if ($idx === 0): ?>
        <blockquote class="blockquote border-start border-4 border-dark ps-4 py-2 my-4 bg-light rounded-end">
          <p class="mb-2 fst-italic fs-5">
            &ldquo;The real breakthrough is not simply scaling parameters, but orchestrating resilient systems that can
            reliably act in production.&rdquo;
          </p>
          <footer class="blockquote-footer small mt-1">TechVerse Senior Analyst Desk</footer>
        </blockquote>
      <?php endif; ?>
    <?php endforeach; ?>
  </article>

  <!-- AUTHOR BIO CARD -->
  <section class="card border rounded-3 p-4 mb-5 bg-light" aria-label="Author Profile">
    <div class="d-flex align-items-center gap-3">
      <div
        class="bg-dark text-white rounded-circle d-flex align-items-center justify-content-center flex-shrink-0 fw-bold fs-4"
        style="width: 56px; height: 56px">
        <?= strtoupper(substr($article['author'], 0, 1)) ?>
      </div>
      <div>
        <h2 class="h6 fw-bold mb-1"><?= e($article['author']) ?></h2>
        <p class="text-secondary small mb-0">Covering technology systems, engineering architectures, and digital
          transformation for TechVerse.</p>
      </div>
    </div>
  </section>

  <!-- DISCUSSION SECTION -->
  <section id="comments" class="border-top pt-4 mb-5" aria-label="Discussion">
    <div class="d-flex justify-content-between align-items-center mb-3">
      <h2 class="h5 fw-bold mb-0">Discussion</h2>
      <span class="badge text-bg-light border text-muted" id="comment-count-badge">2 Responses</span>
    </div>

    <!-- Comment Submission Form -->
    <div class="card border rounded-3 p-3 bg-white shadow-sm mb-4">
      <form id="comment-form">
        <div class="row g-2 mb-2">
          <div class="col-12 col-sm-6">
            <input type="text" class="form-control form-control-sm" id="comment-name"
              placeholder="Your Name" value="<?= e(is_logged_in() ? current_user()['name'] : '') ?>" required />
          </div>
        </div>
        <div class="mb-2">
          <textarea class="form-control form-control-sm" id="comment-text" rows="3"
            placeholder="Share your perspective or ask a question regarding this story..." required></textarea>
        </div>
        <div class="d-flex justify-content-end">
          <button type="submit" class="btn btn-dark btn-sm rounded-pill px-4 fw-semibold">
            <i class="bi bi-send me-1"></i> Post Comment
          </button>
        </div>
      </form>
    </div>

    <!-- Comments List -->
    <div id="comments-list">
      <div class="card border rounded-3 p-3 bg-white mb-3 shadow-sm comment-card">
        <div class="d-flex align-items-center gap-2 mb-2">
          <div class="bg-dark text-white rounded-circle d-flex align-items-center justify-content-center fw-bold small"
            style="width: 32px; height: 32px">
            D
          </div>
          <div>
            <span class="fw-semibold text-dark small">Dev Team Lead</span>
            <span class="text-muted small">&bull; 2 hours ago</span>
          </div>
        </div>
        <p class="mb-0 text-secondary small">
          Very insightful breakdown. Moving from prompt chains to autonomous planning loops is definitely the biggest architectural shift this year.
        </p>
      </div>

      <div class="card border rounded-3 p-3 bg-white mb-3 shadow-sm comment-card">
        <div class="d-flex align-items-center gap-2 mb-2">
          <div class="bg-secondary text-white rounded-circle d-flex align-items-center justify-content-center fw-bold small"
            style="width: 32px; height: 32px">
            R
          </div>
          <div>
            <span class="fw-semibold text-dark small">Research Fellow</span>
            <span class="text-muted small">&bull; 5 hours ago</span>
          </div>
        </div>
        <p class="mb-0 text-secondary small">
          State management and deterministic tool verification remain the key production challenges. Looking forward to the follow-up piece!
        </p>
      </div>
    </div>
  </section>
</main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>