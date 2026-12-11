<?= $this->include('layouts/header') ?>

<!-- Admin Main Dashboard Content -->
<main class="container-fluid px-3 px-lg-4 py-4 main-content">
  <nav aria-label="breadcrumb" class="mb-3">
    <ol class="breadcrumb label-md">
      <li class="breadcrumb-item"><a href="/index.php" class="text-decoration-none text-muted">TechVerse</a></li>
      <li class="breadcrumb-item active text-dark fw-semibold" aria-current="page">Admin Dashboard</li>
    </ol>
  </nav>

  <!-- Header & Action Row -->
  <header class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-3 mb-4 border-bottom pb-3">
    <div>
      <span class="badge badge-moss mb-1">Newsroom</span>
      <h1 class="display-lg mb-1">Articles Management</h1>
      <p class="text-secondary small mb-0" style="font-family: var(--font-body); font-size: 1.25rem;">
        Publish, update, and manage technology news articles across all categories.
      </p>
    </div>
    <div class="d-flex align-items-center gap-2">
      <a href="/index.php" class="btn btn-outline-dark btn-sm" target="_blank">
        <i class="bi bi-box-arrow-up-right me-1"></i> View Live Site
      </a>
      <a href="/article-form.php" class="btn btn-dark btn-sm py-2 px-3">
        <i class="bi bi-plus-lg me-1"></i> New Article
      </a>
    </div>
  </header>

  <!-- Flash Alert Banners -->
  <?php if (!empty($flashSuccess)): ?>
    <div class="alert alert-success alert-dismissible fade show d-flex align-items-center gap-2 mb-4 border" role="alert">
      <i class="bi bi-check-circle-fill flex-shrink-0 fs-5 text-success"></i>
      <div><?= e($flashSuccess) ?></div>
      <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
  <?php endif; ?>

  <?php if (!empty($flashError)): ?>
    <div class="alert alert-danger alert-dismissible fade show d-flex align-items-center gap-2 mb-4 border" role="alert">
      <i class="bi bi-exclamation-triangle-fill flex-shrink-0 fs-5 text-danger"></i>
      <div><?= e($flashError) ?></div>
      <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
  <?php endif; ?>

  <!-- KPI Metric Cards Grid -->
  <section class="row g-3 mb-4" aria-label="Performance metrics">
    <div class="col-6 col-md-3">
      <div class="card border p-3 bg-surface h-100">
        <div class="d-flex justify-content-between align-items-start">
          <div>
            <span class="label-md text-muted">Total Articles</span>
            <h2 class="h3 fw-bold mb-0 mt-1"><?= $kpis['total'] ?? 0 ?></h2>
            <div class="small text-muted mt-1" style="font-size: 8.5px; font-family: var(--type-label-md-font);">ALL STORIES</div>
          </div>
          <div class="text-moss p-2 bg-light border"><i class="bi bi-newspaper fs-4"></i></div>
        </div>
      </div>
    </div>
    <div class="col-6 col-md-3">
      <div class="card border p-3 bg-surface h-100">
        <div class="d-flex justify-content-between align-items-start">
          <div>
            <span class="label-md text-muted">Published</span>
            <h2 class="h3 fw-bold mb-0 mt-1 text-moss"><?= $kpis['published'] ?? 0 ?></h2>
            <div class="small text-muted mt-1" style="font-size: 8.5px; font-family: var(--type-label-md-font);">LIVE ON SITE</div>
          </div>
          <div class="text-moss p-2 bg-light border"><i class="bi bi-check2-circle fs-4"></i></div>
        </div>
      </div>
    </div>
    <div class="col-6 col-md-3">
      <div class="card border p-3 bg-surface h-100">
        <div class="d-flex justify-content-between align-items-start">
          <div>
            <span class="label-md text-muted">Drafts</span>
            <h2 class="h3 fw-bold mb-0 mt-1 text-warning"><?= $kpis['drafts'] ?? 0 ?></h2>
            <div class="small text-muted mt-1" style="font-size: 8.5px; font-family: var(--type-label-md-font);">UNPUBLISHED</div>
          </div>
          <div class="text-warning p-2 bg-light border"><i class="bi bi-pencil-square fs-4"></i></div>
        </div>
      </div>
    </div>
    <div class="col-6 col-md-3">
      <div class="card border p-3 bg-surface h-100">
        <div class="d-flex justify-content-between align-items-start">
          <div>
            <span class="label-md text-muted">Monthly Readers</span>
            <h2 class="h3 fw-bold mb-0 mt-1"><?= $kpis['monthly_views'] ?? '48.2k' ?></h2>
            <div class="small text-info mt-1" style="font-size: 8.5px; font-family: var(--type-label-md-font);">&uarr; 14.8% THIS MONTH</div>
          </div>
          <div class="text-info p-2 bg-light border"><i class="bi bi-graph-up fs-4"></i></div>
        </div>
      </div>
    </div>
  </section>

  <!-- Table Filter Controls -->
  <div class="card border bg-surface mb-4">
    <div class="card-body p-3">
      <form action="/admin-articles.php" method="GET" class="row g-2 align-items-center">
        <div class="col-12 col-md-5">
          <div class="input-group input-group-sm">
            <span class="input-group-text bg-white text-muted"><i class="bi bi-search"></i></span>
            <input type="text" class="form-control" name="search" placeholder="Filter articles by title..."
              value="<?= e($searchTitle ?? '') ?>" />
          </div>
        </div>
        <div class="col-6 col-md-3">
          <select class="form-select form-select-sm" name="topic_id" onchange="this.form.submit()">
            <option value="">All Categories</option>
            <?php foreach ($topicsList as $tp): ?>
              <option value="<?= $tp['id'] ?>" <?= ((string)($filterTopic ?? '') === (string)$tp['id']) ? 'selected' : '' ?>>
                <?= e($tp['name']) ?>
              </option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="col-6 col-md-2">
          <select class="form-select form-select-sm" name="status" onchange="this.form.submit()">
            <option value="">All Statuses</option>
            <option value="published" <?= (($filterStatus ?? '') === 'published') ? 'selected' : '' ?>>Published</option>
            <option value="draft" <?= (($filterStatus ?? '') === 'draft') ? 'selected' : '' ?>>Draft</option>
          </select>
        </div>
        <div class="col-12 col-md-2 text-md-end d-flex align-items-center justify-content-md-end gap-2">
          <?php if (!empty($searchTitle) || !empty($filterTopic) || !empty($filterStatus)): ?>
            <a href="/admin-articles.php" class="btn btn-outline-secondary btn-sm" title="Clear Filters">
              <i class="bi bi-x-circle"></i> Reset
            </a>
          <?php endif; ?>
          <span class="text-muted small label-md"><?= count($articles) ?> ARTICLES</span>
        </div>
      </form>
    </div>

    <!-- Articles Data Table -->
    <div class="table-responsive">
      <table class="table table-hover align-middle mb-0">
        <thead class="table-light small text-uppercase text-secondary border-bottom">
          <tr>
            <th scope="col" class="ps-3" style="width: 50px">ID</th>
            <th scope="col">Article Title</th>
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
              <td colspan="7" class="text-center py-5 text-muted">
                <i class="bi bi-journal-x fs-2 d-block mb-2 text-secondary"></i>
                <div class="label-md">No articles found matching the filter criteria.</div>
              </td>
            </tr>
          <?php else: ?>
            <?php foreach ($articles as $art): ?>
              <tr>
                <td class="ps-3 text-muted small fw-semibold">#<?= $art['id'] ?></td>
                <td>
                  <div class="d-flex align-items-center gap-2">
                    <img src="<?= e(article_image($art['image_url'], $art['topic_slug'] ?? '')) ?>"
                      alt="<?= e($art['title']) ?>"
                      class="admin-table-thumb border flex-shrink-0"
                      width="48"
                      height="36"
                      loading="lazy" />
                    <div class="overflow-hidden">
                      <div class="fw-semibold text-dark text-truncate" style="max-width: 340px; font-family: var(--font-body); font-size: 1.15rem;">
                        <?= e($art['title']) ?>
                      </div>
                      <div class="text-muted small text-truncate" style="max-width: 340px; font-size: 8.5px; font-family: var(--type-label-md-font);">
                        <?= e($art['source'] ?: 'TechVerse') ?> &bull; <?= (int) $art['read_time_minutes'] ?> min read
                      </div>
                    </div>
                  </div>
                </td>
                <td>
                  <span class="badge badge-parchment text-moss"><?= e($art['topic_name'] ?? 'Tech') ?></span>
                </td>
                <td class="small fw-semibold"><?= e($art['author']) ?></td>
                <td>
                  <?php if ($art['published']): ?>
                    <span class="badge badge-moss">Published</span>
                  <?php else: ?>
                    <span class="badge badge-parchment text-warning">Draft</span>
                  <?php endif; ?>
                </td>
                <td class="small text-muted label-md" style="font-size: 8.5px;"><?= format_date($art['published_at']) ?></td>
                <td class="text-end pe-3">
                  <div class="btn-group btn-group-sm">
                    <a href="/article-form.php?id=<?= $art['id'] ?>" class="btn btn-outline-secondary" title="Edit Article">
                      <i class="bi bi-pencil"></i>
                    </a>
                    <a href="/article.php?id=<?= $art['id'] ?>" class="btn btn-outline-secondary" title="View Article"
                      target="_blank">
                      <i class="bi bi-eye"></i>
                    </a>
                    <a href="/delete-article.php?id=<?= $art['id'] ?>&token=<?= $csrf_token ?>"
                      class="btn btn-outline-danger" title="Delete Article"
                      onclick="return confirm('Are you sure you want to permanently delete this article?');">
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
  <?php if (!empty($pager)): ?>
    <div class="d-flex justify-content-between align-items-center mt-3">
      <div class="small text-muted">
        <a href="/admin/comments" class="text-moss fw-semibold text-decoration-none"><i class="bi bi-chat-dots me-1"></i>Moderate Reader Comments</a>
      </div>
      <div><?= $pager->links() ?></div>
    </div>
  <?php endif; ?>
</main>

<?= $this->include('layouts/footer') ?>
