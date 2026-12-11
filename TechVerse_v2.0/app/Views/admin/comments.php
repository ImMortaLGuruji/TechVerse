<?= $this->include('layouts/header') ?>

<main class="container-fluid px-3 px-lg-4 py-4 main-content">
  <nav aria-label="breadcrumb" class="mb-3">
    <ol class="breadcrumb small">
      <li class="breadcrumb-item"><a href="/index.php" class="text-decoration-none text-muted">TechVerse</a></li>
      <li class="breadcrumb-item"><a href="/admin-articles.php" class="text-decoration-none text-muted">Admin Dashboard</a></li>
      <li class="breadcrumb-item active text-dark fw-semibold" aria-current="page">Comment Moderation</li>
    </ol>
  </nav>

  <header class="d-flex justify-content-between align-items-center mb-4">
    <div>
      <h1 class="h3 fw-bold mb-1">Reader Comment Moderation</h1>
      <p class="text-muted small mb-0">Approve or reject submitted comments before/after publication.</p>
    </div>
    <a href="/admin-articles.php" class="btn btn-outline-dark btn-sm">&larr; Back to Articles</a>
  </header>

  <?php if (!empty($flashSuccess)): ?>
    <div class="alert alert-success small mb-3"><?= e($flashSuccess) ?></div>
  <?php endif; ?>
  <?php if (!empty($flashError)): ?>
    <div class="alert alert-danger small mb-3"><?= e($flashError) ?></div>
  <?php endif; ?>

  <div class="card border bg-surface overflow-hidden">
    <div class="table-responsive">
      <table class="table table-hover align-middle mb-0">
        <thead class="table-light">
          <tr>
            <th>Author</th>
            <th>Comment</th>
            <th>Article</th>
            <th>Status</th>
            <th class="text-end">Moderation</th>
          </tr>
        </thead>
        <tbody>
          <?php if (empty($comments)): ?>
            <tr><td colspan="5" class="text-center py-4 text-muted">No comments found.</td></tr>
          <?php else: ?>
            <?php foreach ($comments as $cm): ?>
              <tr>
                <td class="fw-semibold small"><?= e($cm['author_name']) ?></td>
                <td class="small"><?= e($cm['body']) ?></td>
                <td class="small"><a href="/article.php?id=<?= (int) $cm['article_id'] ?>" class="text-dark"><?= e($cm['article_title'] ?? 'Article #' . $cm['article_id']) ?></a></td>
                <td>
                  <span class="badge <?= $cm['status'] === 'approved' ? 'badge-moss' : ($cm['status'] === 'rejected' ? 'bg-danger text-white' : 'badge-parchment text-warning') ?>">
                    <?= e(ucfirst($cm['status'])) ?>
                  </span>
                </td>
                <td class="text-end text-nowrap">
                  <form action="/admin/comments/<?= (int) $cm['id'] ?>" method="POST" class="d-inline-flex gap-1">
                    <?= csrf_field() ?>
                    <button type="submit" name="status" value="approved" class="btn btn-outline-success btn-sm">Approve</button>
                    <button type="submit" name="status" value="rejected" class="btn btn-outline-danger btn-sm">Reject</button>
                  </form>
                </td>
              </tr>
            <?php endforeach; ?>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</main>

<?= $this->include('layouts/footer') ?>
