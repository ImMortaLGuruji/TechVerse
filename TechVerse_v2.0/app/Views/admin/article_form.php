<?= $this->include('layouts/header') ?>

<!-- Main Form Content -->
<main class="container-fluid px-3 px-lg-4 py-4 main-content">
  <nav aria-label="breadcrumb" class="mb-3">
    <ol class="breadcrumb label-md">
      <li class="breadcrumb-item"><a href="/index.php" class="text-decoration-none text-muted">TechVerse</a></li>
      <li class="breadcrumb-item"><a href="/admin-articles.php" class="text-decoration-none text-muted">Admin</a></li>
      <li class="breadcrumb-item active text-dark fw-semibold" aria-current="page">
        <?= $isEdit ? 'Edit Story' : 'New Story' ?></li>
    </ol>
  </nav>

  <!-- Header Actions -->
  <header class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-3 mb-4 border-bottom pb-3">
    <div>
      <span class="badge badge-moss mb-1">Editor</span>
      <h1 class="display-lg mb-1"><?= $isEdit ? 'Edit Article' : 'Create Article' ?></h1>
      <p class="text-secondary small mb-0" style="font-family: var(--font-body); font-size: 1.25rem;">
        Fill in the story headline, body copy, featured image, and publishing options.
      </p>
    </div>
    <div class="d-flex gap-2">
      <a href="/admin-articles.php" class="btn btn-outline-dark btn-sm">Discard</a>
      <button type="submit" form="article-editor-form"
        class="btn btn-dark btn-sm">
        <i class="bi bi-cloud-arrow-up me-1"></i> <?= $isEdit ? 'Update Article' : 'Publish Article' ?>
      </button>
    </div>
  </header>

  <!-- Validation Error Alert Banner -->
  <?php if (!empty($errors)): ?>
    <div class="alert alert-danger d-flex align-items-center gap-2 mb-4 border" role="alert">
      <i class="bi bi-exclamation-triangle-fill flex-shrink-0 fs-5 text-danger"></i>
      <div>
        <strong class="label-md text-danger">Please correct the following errors:</strong>
        <ul class="mb-0 mt-1 ps-3 small">
          <?php foreach ($errors as $field => $msg): ?>
            <li><?= e($msg) ?></li>
          <?php endforeach; ?>
        </ul>
      </div>
    </div>
  <?php endif; ?>

  <!-- Form Container -->
  <form id="article-editor-form" action="/article-form.php<?= $isEdit ? '?id=' . $editId : '' ?>" method="POST"
    enctype="multipart/form-data">
    <?= csrf_field() ?>
    <div class="row g-4">

      <!-- Left Column: Primary Content (col-lg-8) -->
      <div class="col-lg-8">
        <div class="card border p-4 bg-surface mb-4">

          <!-- Article Title -->
          <div class="mb-3">
            <label for="article-title" class="form-label fw-semibold">Article Headline <span
                class="text-danger">*</span></label>
            <input type="text" class="form-control form-control-lg <?= isset($errors['title']) ? 'is-invalid' : '' ?>"
              id="article-title" name="title" value="<?= e($article['title']) ?>"
              placeholder="e.g. OpenAI Releases New Autonomous Reasoning Capabilities" required />
          </div>

          <!-- URL Slug Prefix Input Group -->
          <div class="mb-3">
            <label for="article-slug" class="form-label fw-semibold">URL Slug</label>
            <div class="input-group">
              <span class="input-group-text bg-light text-muted">techverse.io/news/</span>
              <input type="text" class="form-control" id="article-slug" name="slug" value="<?= e($article['slug']) ?>"
                placeholder="auto-generated-from-headline" />
            </div>
          </div>

          <!-- Primary Topic / Category -->
          <div class="mb-3">
            <label for="article-category" class="form-label fw-semibold">Category <span
                class="text-danger">*</span></label>
            <select class="form-select <?= isset($errors['topic_id']) ? 'is-invalid' : '' ?>" id="article-category"
              name="topic_id" required>
              <?php foreach ($topics as $tp): ?>
                <option value="<?= $tp['id'] ?>" <?= ((int) $article['topic_id'] === (int) $tp['id']) ? 'selected' : '' ?>>
                  <?= e($tp['name']) ?>
                </option>
              <?php endforeach; ?>
            </select>
          </div>

          <!-- Excerpt / Summary -->
          <div class="mb-3">
            <label for="article-excerpt" class="form-label fw-semibold">Short Summary / Subdeck <span
                class="text-danger">*</span></label>
            <textarea class="form-control <?= isset($errors['excerpt']) ? 'is-invalid' : '' ?>" id="article-excerpt"
              name="excerpt" rows="3" placeholder="A 1-2 sentence summary of the story..."
              required><?= e($article['excerpt']) ?></textarea>
          </div>

          <!-- Full Article Body -->
          <div class="mb-0">
            <label for="article-content" class="form-label fw-semibold">Full Story Content <span
                class="text-danger">*</span></label>
            <textarea class="form-control font-monospace <?= isset($errors['content']) ? 'is-invalid' : '' ?>"
              id="article-content" name="content" rows="12"
              placeholder="Write or paste your article text here..."
              required><?= e($article['content'] ?: $article['excerpt']) ?></textarea>
          </div>
        </div>
      </div>

      <!-- Right Column: Publishing Controls & Image Upload (col-lg-4) -->
      <div class="col-lg-4">

        <!-- Publishing Status Box -->
        <div class="card border p-4 bg-surface mb-4">
          <h2 class="label-md text-secondary mb-3">PUBLISHING OPTIONS</h2>

          <div class="form-check form-switch mb-3">
            <input class="form-check-input" type="checkbox" role="switch" id="status-switch" name="published" value="1"
              <?= $article['published'] ? 'checked' : '' ?> />
            <label class="form-check-label fw-semibold" for="status-switch">
              Publish Story Live
            </label>
            <div class="small text-muted">When published, this story is immediately visible to public readers.</div>
          </div>

          <div class="d-grid gap-2">
            <button type="submit" class="btn btn-dark fw-semibold py-2">
              <?= $isEdit ? 'Save Changes' : 'Publish Article' ?>
            </button>
          </div>
        </div>

        <!-- Editorial Metadata Box -->
        <div class="card border p-4 bg-surface mb-4">
          <h2 class="label-md text-secondary mb-3">ARTICLE DETAILS</h2>

          <div class="mb-3">
            <label for="article-author" class="form-label fw-semibold small">Author / Byline <span
                class="text-danger">*</span></label>
            <input type="text" class="form-control" id="article-author" name="author"
              value="<?= e($article['author']) ?>" required />
          </div>

          <div class="mb-3">
            <label for="article-source" class="form-label fw-semibold small">Original Source / Outlet</label>
            <input type="text" class="form-control" id="article-source" name="source"
              value="<?= e($article['source']) ?>" placeholder="e.g. TechVerse, Reuters, AP" />
          </div>

          <div class="mb-0">
            <label for="article-read-time" class="form-label fw-semibold small">Estimated Read Time (minutes)</label>
            <input type="number" class="form-control" id="article-read-time" name="read_time_minutes"
              value="<?= (int) $article['read_time_minutes'] ?>" min="1" max="60" />
          </div>
        </div>

        <!-- Featured Image & File Upload Box -->
        <div class="card border p-4 bg-surface">
          <h2 class="label-md text-secondary mb-3">FEATURED IMAGE</h2>

          <!-- 1. File Upload (multipart/form-data) -->
          <div class="mb-3">
            <label for="image-file" class="form-label fw-semibold small">
              <i class="bi bi-upload me-1"></i> Upload Image File
            </label>
            <input type="file"
              class="form-control form-control-sm <?= isset($errors['image_file']) ? 'is-invalid' : '' ?>"
              id="image-file" name="image_file" accept="image/jpeg,image/png,image/webp,image/gif" />
            <div class="form-text small">Upload JPG, PNG, or WEBP (Max 5MB).</div>
          </div>

          <div class="text-center text-muted small my-2">&mdash; OR Image URL &mdash;</div>

          <!-- 2. Image URL Input -->
          <div class="mb-3">
            <label for="article-image" class="form-label fw-semibold small">Image Web Address (URL)</label>
            <input type="text" class="form-control form-control-sm" id="article-image" name="image_url"
              value="<?= e($article['image_url']) ?>" placeholder="https://... or uploads/..." />
          </div>

          <!-- Live Image Preview Box -->
          <div class="border p-1 bg-light text-center overflow-hidden">
            <img
              src="<?= e(article_image($article['image_url'])) ?>"
              alt="Featured Image Preview"
              class="form-image-preview w-100"
              width="600"
              height="338" />
          </div>
        </div>
      </div>
    </div>
  </form>
</main>

<?= $this->include('layouts/footer') ?>
