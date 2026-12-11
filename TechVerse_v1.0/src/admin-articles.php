<?php
/**
 * TechVerse - Admin Articles Management Dashboard
 */
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/helpers.php';

require_login();
$user = current_user();

$flashSuccess = get_flash('flash_success');
$flashError = get_flash('flash_error');

// 1. Fetch KPI Metrics
$totalArticles = (int) $pdo->query("SELECT COUNT(*) FROM articles")->fetchColumn();
$publishedCount = (int) $pdo->query("SELECT COUNT(*) FROM articles WHERE published = 1")->fetchColumn();
$draftCount = (int) $pdo->query("SELECT COUNT(*) FROM articles WHERE published = 0")->fetchColumn();
$monthlyViews = "48.2k";

// 2. Fetch Topics for Filter Dropdown
$stmtTopics = $pdo->query("SELECT * FROM topics ORDER BY name ASC");
$topicsList = $stmtTopics->fetchAll();

// 3. Handle Filters & Search Query
$searchTitle = trim($_GET['search'] ?? '');
$filterTopic = trim($_GET['topic_id'] ?? '');
$filterStatus = trim($_GET['status'] ?? '');

$sql = "
    SELECT a.*, t.name AS topic_name 
    FROM articles a 
    JOIN topics t ON a.topic_id = t.id 
    WHERE 1=1
";
$params = [];

if (!empty($searchTitle)) {
  $sql .= " AND a.title LIKE :title";
  $params[':title'] = "%{$searchTitle}%";
}
if (!empty($filterTopic)) {
  $sql .= " AND a.topic_id = :topic_id";
  $params[':topic_id'] = (int) $filterTopic;
}
if ($filterStatus === 'published') {
  $sql .= " AND a.published = 1";
} elseif ($filterStatus === 'draft') {
  $sql .= " AND a.published = 0";
}

$sql .= " ORDER BY a.created_at DESC";

$stmtArticles = $pdo->prepare($sql);
$stmtArticles->execute($params);
$articles = $stmtArticles->fetchAll();
$csrf_token = get_csrf_token();

$pageTitle = "TechVerse - Admin Articles Dashboard";
$isAdminSection = true;
$bodyClass = "bg-light text-dark";
require_once __DIR__ . '/includes/header.php';
?>

<!-- Admin Main Dashboard Content -->
<main class="container-fluid px-3 px-lg-4 py-4 main-content">
  <nav aria-label="breadcrumb" class="mb-3">
    <ol class="breadcrumb small">
      <li class="breadcrumb-item"><a href="index.php" class="text-decoration-none text-muted">TechVerse</a></li>
      <li class="breadcrumb-item active text-dark fw-semibold" aria-current="page">Admin Dashboard</li>
    </ol>
  </nav>

  <!-- Header & Action Row -->
  <header class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-3 mb-4">
    <div>
      <h1 class="h3 fw-bold page-heading mb-1">Articles Management</h1>
      <p class="text-muted small mb-0">Create, review, publish, and manage all technology editorial content.</p>
    </div>
    <div class="d-flex gap-2">
      <a href="admin-categories.php"
        class="btn btn-outline-dark btn-sm px-3 py-2 fw-semibold d-inline-flex align-items-center gap-2">
        <i class="bi bi-tags"></i>
        <span>Categories</span>
      </a>
      <a href="article-form.php"
        class="btn btn-dark btn-sm px-3 py-2 fw-semibold d-inline-flex align-items-center gap-2">
        <i class="bi bi-plus-lg"></i>
        <span>Create Article</span>
      </a>
    </div>
  </header>

  <!-- Flash Alert Banners -->
  <?php if ($flashSuccess): ?>
    <div class="alert alert-success alert-dismissible fade show d-flex align-items-center gap-2 mb-4" role="alert">
      <i class="bi bi-check-circle-fill flex-shrink-0 fs-5"></i>
      <div><?= e($flashSuccess) ?></div>
      <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
  <?php endif; ?>

  <?php if ($flashError): ?>
    <div class="alert alert-danger alert-dismissible fade show d-flex align-items-center gap-2 mb-4" role="alert">
      <i class="bi bi-exclamation-triangle-fill flex-shrink-0 fs-5"></i>
      <div><?= e($flashError) ?></div>
      <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
  <?php endif; ?>

  <!-- KPI Metric Cards Grid -->
  <section class="row g-3 mb-4" aria-label="Performance metrics">
    <div class="col-6 col-md-3">
      <div class="card border rounded-3 p-3 bg-white shadow-sm h-100">
        <div class="d-flex justify-content-between align-items-start">
          <div>
            <span class="text-muted small text-uppercase fw-semibold">Total Articles</span>
            <h2 class="h3 fw-bold mb-0 mt-1"><?= $totalArticles ?></h2>
          </div>
          <div class="bg-primary-subtle text-primary p-2 rounded-3"><i class="bi bi-newspaper fs-4"></i></div>
        </div>
      </div>
    </div>
    <div class="col-6 col-md-3">
      <div class="card border rounded-3 p-3 bg-white shadow-sm h-100">
        <div class="d-flex justify-content-between align-items-start">
          <div>
            <span class="text-muted small text-uppercase fw-semibold">Published</span>
            <h2 class="h3 fw-bold mb-0 mt-1 text-success"><?= $publishedCount ?></h2>
          </div>
          <div class="bg-success-subtle text-success p-2 rounded-3"><i class="bi bi-check2-circle fs-4"></i></div>
        </div>
      </div>
    </div>
    <div class="col-6 col-md-3">
      <div class="card border rounded-3 p-3 bg-white shadow-sm h-100">
        <div class="d-flex justify-content-between align-items-start">
          <div>
            <span class="text-muted small text-uppercase fw-semibold">Drafts</span>
            <h2 class="h3 fw-bold mb-0 mt-1 text-warning"><?= $draftCount ?></h2>
          </div>
          <div class="bg-warning-subtle text-warning p-2 rounded-3"><i class="bi bi-pencil-square fs-4"></i></div>
        </div>
      </div>
    </div>
    <div class="col-6 col-md-3">
      <div class="card border rounded-3 p-3 bg-white shadow-sm h-100">
        <div class="d-flex justify-content-between align-items-start">
          <div>
            <span class="text-muted small text-uppercase fw-semibold">Monthly Views</span>
            <h2 class="h3 fw-bold mb-0 mt-1"><?= $monthlyViews ?></h2>
          </div>
          <div class="bg-info-subtle text-info p-2 rounded-3"><i class="bi bi-graph-up fs-4"></i></div>
        </div>
      </div>
    </div>
  </section>

  <!-- Table Filter Controls -->
  <div class="card border rounded-3 bg-white shadow-sm mb-4">
    <div class="card-body p-3">
      <form action="admin-articles.php" method="GET" class="row g-2 align-items-center">
        <div class="col-12 col-md-5">
          <div class="input-group input-group-sm">
            <span class="input-group-text bg-white text-muted"><i class="bi bi-search"></i></span>
            <input type="text" class="form-control" name="search" placeholder="Filter articles by title..."
              value="<?= e($searchTitle) ?>" />
          </div>
        </div>
        <div class="col-6 col-md-3">
          <select class="form-select form-select-sm" name="topic_id" onchange="this.form.submit()">
            <option value="">All Categories</option>
            <?php foreach ($topicsList as $tp): ?>
              <option value="<?= $tp['id'] ?>" <?= ($filterTopic == $tp['id']) ? 'selected' : '' ?>>
                <?= e($tp['name']) ?>
              </option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="col-6 col-md-2">
          <select class="form-select form-select-sm" name="status" onchange="this.form.submit()">
            <option value="">All Statuses</option>
            <option value="published" <?= ($filterStatus === 'published') ? 'selected' : '' ?>>Published</option>
            <option value="draft" <?= ($filterStatus === 'draft') ? 'selected' : '' ?>>Draft</option>
          </select>
        </div>
        <div class="col-12 col-md-2 text-md-end d-flex align-items-center justify-content-md-end gap-2">
          <?php if (!empty($searchTitle) || !empty($filterTopic) || !empty($filterStatus)): ?>
            <a href="admin-articles.php" class="btn btn-outline-secondary btn-sm" title="Clear Filters">
              <i class="bi bi-x-circle"></i> Reset
            </a>
          <?php endif; ?>
          <span class="text-muted small">Showing <?= count($articles) ?> results</span>
        </div>
      </form>
    </div>

    <!-- Articles Data Table -->
    <div class="table-responsive">
      <table class="table table-hover align-middle mb-0">
        <thead class="table-light small text-uppercase text-secondary">
          <tr>
            <th scope="col" class="ps-3" style="width: 50px">ID</th>
            <th scope="col">Article Details</th>
            <th scope="col">Category</th>
            <th scope="col">Author</th>
            <th scope="col">Status</th>
            <th scope="col">Date</th>
            <th scope="col" class="text-end pe-3" style="width: 140px">Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php if (empty($articles)): ?>
            <tr>
              <td colspan="7" class="text-center py-4 text-muted">
                No articles found matching the filter criteria.
              </td>
            </tr>
          <?php else: ?>
            <?php foreach ($articles as $art): ?>
              <tr>
                <td class="ps-3 text-muted small fw-semibold">#<?= $art['id'] ?></td>
                <td>
                  <div class="d-flex align-items-center gap-2">
                    <div class="rounded border flex-shrink-0"
                      style="background-image: url('<?= e(article_image($art['image_url'], $art['topic_slug'] ?? '')) ?>'); width: 48px; height: 36px; background-size: cover; background-position: center;">
                    </div>
                    <div class="overflow-hidden">
                      <div class="fw-semibold text-dark text-truncate" style="max-width: 320px;">
                        <?= e($art['title']) ?>
                      </div>
                      <div class="text-muted small text-truncate" style="max-width: 320px;">
                        <?= e($art['source'] ?: 'TechVerse') ?> &bull; <?= (int) $art['read_time_minutes'] ?> min read
                      </div>
                    </div>
                  </div>
                </td>
                <td>
                  <span class="badge text-bg-light border text-dark"><?= e($art['topic_name'] ?? 'Tech') ?></span>
                </td>
                <td class="small"><?= e($art['author']) ?></td>
                <td>
                  <?php if ($art['published']): ?>
                    <span class="badge bg-success-subtle text-success border border-success-subtle">Published</span>
                  <?php else: ?>
                    <span class="badge bg-warning-subtle text-warning border border-warning-subtle">Draft</span>
                  <?php endif; ?>
                </td>
                <td class="small text-muted"><?= format_date($art['published_at']) ?></td>
                <td class="text-end pe-3">
                  <div class="btn-group btn-group-sm">
                    <a href="article-form.php?id=<?= $art['id'] ?>" class="btn btn-outline-secondary" title="Edit Article">
                      <i class="bi bi-pencil"></i>
                    </a>
                    <a href="article.php?id=<?= $art['id'] ?>" class="btn btn-outline-secondary" title="View Article"
                      target="_blank">
                      <i class="bi bi-eye"></i>
                    </a>
                    <a href="delete-article.php?id=<?= $art['id'] ?>&token=<?= $csrf_token ?>"
                      class="btn btn-outline-danger" title="Delete Article"
                      onclick="return confirm('Are you sure you want to delete this article?');">
                      <i class="bi bi-trash"></i>
                    </a>
                  </div>
                </td>
              </tr>
            <?php endforeach; ?>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>