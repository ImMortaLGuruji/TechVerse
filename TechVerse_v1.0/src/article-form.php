<?php
/**
 * TechVerse - Article Create & Edit Editor
 */
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/helpers.php';

require_login();
$user = current_user();

$editId = isset($_GET['id']) ? (int) $_GET['id'] : null;
$isEdit = !empty($editId);
$errors = [];

// Fetch Topics for Dropdown
$stmtTopics = $pdo->query("SELECT * FROM topics ORDER BY name ASC");
$topics = $stmtTopics->fetchAll();

// Pre-fill Defaults
$article = [
  'title' => '',
  'slug' => '',
  'topic_id' => $topics[0]['id'] ?? 1,
  'excerpt' => '',
  'content' => '',
  'author' => $user['name'] ?? 'Editorial Desk',
  'source' => 'TechVerse',
  'image_url' => '/assets/images/tech-hero.svg',
  'read_time_minutes' => 5,
  'published' => 1,
  'published_at' => date('Y-m-d\TH:i'),
];

// If Edit Mode, load existing article using PDO prepared statement
if ($isEdit) {
  $stmtLoad = $pdo->prepare("SELECT * FROM articles WHERE id = :id LIMIT 1");
  $stmtLoad->execute([':id' => $editId]);
  $existing = $stmtLoad->fetch();

  if (!$existing) {
    $_SESSION['flash_error'] = "Article #{$editId} not found.";
    header('Location: admin-articles.php');
    exit;
  }
  $article = $existing;
  $article['published_at'] = date('Y-m-d\TH:i', strtotime($existing['published_at']));
}

// Handle Form Submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  if (!verify_csrf_token($_POST['csrf_token'] ?? '')) {
    $errors['csrf'] = 'Invalid security token. Please refresh the page and try again.';
  }
  $title = trim($_POST['title'] ?? '');
  $slug = trim($_POST['slug'] ?? '');
  $topic_id = (int) ($_POST['topic_id'] ?? 0);
  $excerpt = trim($_POST['excerpt'] ?? '');
  $content = trim($_POST['content'] ?? '');
  $author = trim($_POST['author'] ?? '');
  $source = trim($_POST['source'] ?? '');
  $read_time = (int) ($_POST['read_time_minutes'] ?? 5);
  $published = isset($_POST['published']) ? 1 : 0;
  $image_url = trim($_POST['image_url'] ?? $article['image_url']);

  // 1. Server-Side Validation
  if (empty($title) || strlen($title) < 5) {
    $errors['title'] = 'Title is required and must be at least 5 characters.';
  }

  if (empty($slug)) {
    $slug = slugify($title);
  }

  // Check slug uniqueness
  if ($isEdit) {
    $stmtSlug = $pdo->prepare("SELECT COUNT(*) FROM articles WHERE slug = :slug AND id != :id");
    $stmtSlug->execute([':slug' => $slug, ':id' => $editId]);
  } else {
    $stmtSlug = $pdo->prepare("SELECT COUNT(*) FROM articles WHERE slug = :slug");
    $stmtSlug->execute([':slug' => $slug]);
  }
  if ($stmtSlug->fetchColumn() > 0) {
    $slug = $slug . '-' . time();
  }

  if (empty($topic_id)) {
    $errors['topic_id'] = 'Please select a valid topic / category.';
  }

  if (empty($excerpt) || strlen($excerpt) < 10) {
    $errors['excerpt'] = 'Summary / Excerpt must be at least 10 characters.';
  }

  if (empty($content) || strlen($content) < 20) {
    $errors['content'] = 'Full article body must be at least 20 characters.';
  }

  if (empty($author)) {
    $errors['author'] = 'Author name is required.';
  }

  if (empty($source)) {
    $source = 'TechVerse';
  }

  if ($read_time <= 0) {
    $read_time = max(1, (int) ceil(str_word_count($content) / 200));
  }

  // 2. File Image Upload Handling
  if (isset($_FILES['image_file']) && $_FILES['image_file']['error'] === UPLOAD_ERR_OK) {
    $fileTmp = $_FILES['image_file']['tmp_name'];
    $fileName = $_FILES['image_file']['name'];
    $fileSize = $_FILES['image_file']['size'];
    $fileExt = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));

    $allowedExts = ['jpg', 'jpeg', 'png', 'webp', 'gif'];
    $maxBytes = 5 * 1024 * 1024; // 5 MB

    if (!in_array($fileExt, $allowedExts)) {
      $errors['image_file'] = 'Invalid image format. Allowed: JPG, PNG, WEBP, GIF.';
    } elseif ($fileSize > $maxBytes) {
      $errors['image_file'] = 'Uploaded image exceeds the 5MB file size limit.';
    } else {
      $finfo = finfo_open(FILEINFO_MIME_TYPE);
      $mimeType = finfo_file($finfo, $fileTmp);
      finfo_close($finfo);

      $allowedMimes = ['image/jpeg', 'image/png', 'image/webp', 'image/gif'];
      if (!in_array($mimeType, $allowedMimes)) {
        $errors['image_file'] = 'Uploaded file is not a valid image.';
      } else {
        $uploadDir = dirname(__DIR__) . '/uploads';
        if (!is_dir($uploadDir)) {
          mkdir($uploadDir, 0755, true);
        }
        $uniqueName = 'art_' . uniqid() . '.' . $fileExt;
        $destPath = $uploadDir . '/' . $uniqueName;

        if (move_uploaded_file($fileTmp, $destPath)) {
          $image_url = 'uploads/' . $uniqueName;
        } else {
          $errors['image_file'] = 'Failed to move uploaded image to storage folder.';
        }
      }
    }
  }

  $article = [
    'title' => $title,
    'slug' => $slug,
    'topic_id' => $topic_id,
    'excerpt' => $excerpt,
    'content' => $content,
    'author' => $author,
    'source' => $source,
    'image_url' => $image_url,
    'read_time_minutes' => $read_time,
    'published' => $published,
    'published_at' => $article['published_at'],
  ];

  // 3. Database Execution
  if (empty($errors)) {
    if ($isEdit) {
      $stmtUpdate = $pdo->prepare("
                UPDATE articles SET 
                    topic_id = :topic_id,
                    title = :title,
                    slug = :slug,
                    excerpt = :excerpt,
                    content = :content,
                    author = :author,
                    source = :source,
                    image_url = :image_url,
                    read_time_minutes = :read_time,
                    published = :published
                WHERE id = :id
            ");
      $stmtUpdate->execute([
        ':topic_id' => $topic_id,
        ':title' => $title,
        ':slug' => $slug,
        ':excerpt' => $excerpt,
        ':content' => $content,
        ':author' => $author,
        ':source' => $source,
        ':image_url' => $image_url,
        ':read_time' => $read_time,
        ':published' => $published,
        ':id' => $editId,
      ]);

      $_SESSION['flash_success'] = "Article \"{$title}\" updated successfully!";
      header('Location: admin-articles.php');
      exit;
    } else {
      $stmtInsert = $pdo->prepare("
                INSERT INTO articles 
                    (topic_id, title, slug, excerpt, content, author, source, image_url, read_time_minutes, published, published_at, created_at)
                VALUES 
                    (:topic_id, :title, :slug, :excerpt, :content, :author, :source, :image_url, :read_time, :published, NOW(), NOW())
            ");
      $stmtInsert->execute([
        ':topic_id' => $topic_id,
        ':title' => $title,
        ':slug' => $slug,
        ':excerpt' => $excerpt,
        ':content' => $content,
        ':author' => $author,
        ':source' => $source,
        ':image_url' => $image_url,
        ':read_time' => $read_time,
        ':published' => $published,
      ]);

      $_SESSION['flash_success'] = "New story \"{$title}\" created successfully!";
      header('Location: admin-articles.php');
      exit;
    }
  }
}

$pageTitle = $isEdit ? "Edit Article - TechVerse Admin" : "Create Article - TechVerse Admin";
$isAdminSection = true;
$bodyClass = "bg-light text-dark";
require_once __DIR__ . '/includes/header.php';
?>

<!-- Main Form Content -->
<main class="container-fluid px-3 px-lg-4 py-4 main-content">
  <nav aria-label="breadcrumb" class="mb-3">
    <ol class="breadcrumb small">
      <li class="breadcrumb-item"><a href="index.php" class="text-decoration-none text-muted">TechVerse</a></li>
      <li class="breadcrumb-item"><a href="admin-articles.php" class="text-decoration-none text-muted">Admin</a></li>
      <li class="breadcrumb-item active text-dark fw-semibold" aria-current="page">
        <?= $isEdit ? 'Edit Story' : 'New Story' ?></li>
    </ol>
  </nav>

  <!-- Header Actions -->
  <header class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-3 mb-4">
    <div>
      <h1 class="h3 fw-bold page-heading mb-1"><?= $isEdit ? 'Edit Article' : 'Create Article' ?></h1>
      <p class="text-muted small mb-0">Fill in the story details, upload image, excerpt, and publishing options below.
      </p>
    </div>
    <div class="d-flex gap-2">
      <a href="admin-articles.php" class="btn btn-outline-secondary btn-sm px-3 py-2">Discard</a>
      <button type="submit" form="article-editor-form"
        class="btn btn-dark btn-sm px-3 py-2 fw-semibold d-inline-flex align-items-center gap-1">
        <i class="bi bi-cloud-arrow-up"></i> <?= $isEdit ? 'Update Article' : 'Save Article' ?>
      </button>
    </div>
  </header>

  <!-- Validation Error Alert Banner -->
  <?php if (!empty($errors)): ?>
    <div class="alert alert-danger d-flex align-items-center gap-2 mb-4" role="alert">
      <i class="bi bi-exclamation-triangle-fill flex-shrink-0 fs-5"></i>
      <div>
        <strong>Please correct the following errors:</strong>
        <ul class="mb-0 mt-1 ps-3">
          <?php foreach ($errors as $field => $msg): ?>
            <li><?= e($msg) ?></li>
          <?php endforeach; ?>
        </ul>
      </div>
    </div>
  <?php endif; ?>

  <!-- Form Container -->
  <form id="article-editor-form" action="article-form.php<?= $isEdit ? '?id=' . $editId : '' ?>" method="POST"
    enctype="multipart/form-data">
    <input type="hidden" name="csrf_token" value="<?= e(get_csrf_token()) ?>" />
    <div class="row g-4">

      <!-- Left Column: Primary Content (col-lg-8) -->
      <div class="col-lg-8">
        <div class="card border rounded-3 p-4 bg-white shadow-sm mb-4">

          <!-- Article Title -->
          <div class="mb-3">
            <label for="article-title" class="form-label fw-semibold">Article Title <span
                class="text-danger">*</span></label>
            <input type="text" class="form-control form-control-lg <?= isset($errors['title']) ? 'is-invalid' : '' ?>"
              id="article-title" name="title" value="<?= e($article['title']) ?>"
              placeholder="e.g. AI Breakthrough Changes Drug Discovery" required />
          </div>

          <!-- URL Slug Prefix Input Group -->
          <div class="mb-3">
            <label for="article-slug" class="form-label fw-semibold">URL Slug</label>
            <div class="input-group">
              <span class="input-group-text bg-light text-muted">techverse.io/news/</span>
              <input type="text" class="form-control" id="article-slug" name="slug" value="<?= e($article['slug']) ?>"
                placeholder="auto-generated-from-title" />
            </div>
          </div>

          <!-- Primary Topic / Category -->
          <div class="mb-3">
            <label for="article-category" class="form-label fw-semibold">Primary Category / Topic <span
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
            <label for="article-excerpt" class="form-label fw-semibold">Article Summary / Excerpt <span
                class="text-danger">*</span></label>
            <textarea class="form-control <?= isset($errors['excerpt']) ? 'is-invalid' : '' ?>" id="article-excerpt"
              name="excerpt" rows="3" placeholder="Brief 1-2 sentence lead summary..."
              required><?= e($article['excerpt']) ?></textarea>
          </div>

          <!-- Full Article Body -->
          <div class="mb-0">
            <label for="article-content" class="form-label fw-semibold">Full Article Body <span
                class="text-danger">*</span></label>
            <textarea class="form-control font-monospace <?= isset($errors['content']) ? 'is-invalid' : '' ?>"
              id="article-content" name="content" rows="12"
              placeholder="Write or paste your full editorial story here..."
              required><?= e($article['content'] ?: $article['excerpt']) ?></textarea>
          </div>
        </div>
      </div>

      <!-- Right Column: Publishing Controls & Image Upload (col-lg-4) -->
      <div class="col-lg-4">

        <!-- Publishing Status Box -->
        <div class="card border rounded-3 p-4 bg-white shadow-sm mb-4">
          <h2 class="h6 fw-bold text-uppercase text-secondary mb-3">Publishing Status</h2>

          <div class="form-check form-switch mb-3">
            <input class="form-check-input" type="checkbox" role="switch" id="status-switch" name="published" value="1"
              <?= $article['published'] ? 'checked' : '' ?> />
            <label class="form-check-label fw-semibold" for="status-switch">
              Published Live
            </label>
            <div class="small text-muted">When checked, article is publicly visible on home and category feeds.</div>
          </div>

          <div class="d-grid gap-2">
            <button type="submit" class="btn btn-dark fw-semibold py-2">
              <?= $isEdit ? 'Save Changes' : 'Save &amp; Publish' ?>
            </button>
          </div>
        </div>

        <!-- Editorial Metadata Box -->
        <div class="card border rounded-3 p-4 bg-white shadow-sm mb-4">
          <h2 class="h6 fw-bold text-uppercase text-secondary mb-3">Editorial Metadata</h2>

          <div class="mb-3">
            <label for="article-author" class="form-label fw-semibold small">Author Name <span
                class="text-danger">*</span></label>
            <input type="text" class="form-control" id="article-author" name="author"
              value="<?= e($article['author']) ?>" required />
          </div>

          <div class="mb-3">
            <label for="article-source" class="form-label fw-semibold small">News Source</label>
            <input type="text" class="form-control" id="article-source" name="source"
              value="<?= e($article['source']) ?>" placeholder="e.g. Wired, Nature, TechVerse" />
          </div>

          <div class="mb-0">
            <label for="article-read-time" class="form-label fw-semibold small">Estimated Read Time (minutes)</label>
            <input type="number" class="form-control" id="article-read-time" name="read_time_minutes"
              value="<?= (int) $article['read_time_minutes'] ?>" min="1" max="60" />
          </div>
        </div>

        <!-- Featured Image & File Upload Box -->
        <div class="card border rounded-3 p-4 bg-white shadow-sm">
          <h2 class="h6 fw-bold text-uppercase text-secondary mb-3">Featured Image</h2>

          <!-- 1. File Upload (multipart/form-data) -->
          <div class="mb-3">
            <label for="image-file" class="form-label fw-semibold small">
              <i class="bi bi-upload me-1"></i> Upload Image File
            </label>
            <input type="file"
              class="form-control form-control-sm <?= isset($errors['image_file']) ? 'is-invalid' : '' ?>"
              id="image-file" name="image_file" accept="image/jpeg,image/png,image/webp,image/gif" />
            <div class="form-text small">Upload JPG, PNG, or WEBP (Max: 5MB). Saved to <code>/uploads</code>.</div>
          </div>

          <div class="text-center text-muted small my-2">&mdash; OR Image URL &mdash;</div>

          <!-- 2. Image URL Input -->
          <div class="mb-3">
            <label for="article-image" class="form-label fw-semibold small">Image Web Address (URL)</label>
            <input type="text" class="form-control form-control-sm" id="article-image" name="image_url"
              value="<?= e($article['image_url']) ?>" placeholder="https://... or uploads/..." />
          </div>

          <!-- Live Image Preview Box -->
          <div class="border rounded p-1 bg-light text-center">
            <img
              src="<?= e(article_image($article['image_url'])) ?>"
              alt="Featured Image Preview" class="img-fluid rounded"
              style="max-height: 140px; object-fit: cover; width: 100%" />
          </div>
        </div>
      </div>
    </div>
  </form>
</main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>