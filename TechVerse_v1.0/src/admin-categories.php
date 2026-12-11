<?php
/**
 * TechVerse - Admin Categories / Topics CRUD
 */
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/helpers.php';

require_login();

$errors = [];
$editId = isset($_GET['edit']) ? (int) $_GET['edit'] : null;
$editTopic = ['id' => null, 'name' => '', 'slug' => '', 'description' => ''];

if ($editId) {
    $stmtEdit = $pdo->prepare("SELECT * FROM topics WHERE id = :id LIMIT 1");
    $stmtEdit->execute([':id' => $editId]);
    $found = $stmtEdit->fetch();
    if ($found) {
        $editTopic = $found;
    } else {
        $_SESSION['flash_error'] = "Category #{$editId} not found.";
        header('Location: admin-categories.php');
        exit;
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf_token($_POST['csrf_token'] ?? '')) {
        $_SESSION['flash_error'] = 'Invalid security token. Please try again.';
        header('Location: admin-categories.php');
        exit;
    }

    $action = $_POST['action'] ?? 'save';

    if ($action === 'delete') {
        $delId = (int) ($_POST['id'] ?? 0);
        if ($delId > 0) {
            try {
                $stmtCount = $pdo->prepare("SELECT COUNT(*) FROM articles WHERE topic_id = :id");
                $stmtCount->execute([':id' => $delId]);
                if ((int) $stmtCount->fetchColumn() > 0) {
                    $_SESSION['flash_error'] = 'Cannot delete category while articles are assigned to it.';
                } else {
                    $stmtDel = $pdo->prepare("DELETE FROM topics WHERE id = :id");
                    $stmtDel->execute([':id' => $delId]);
                    $_SESSION['flash_success'] = 'Category deleted successfully.';
                }
            } catch (PDOException $e) {
                $_SESSION['flash_error'] = 'Failed to delete category.';
            }
        }
        header('Location: admin-categories.php');
        exit;
    }

    $id = !empty($_POST['id']) ? (int) $_POST['id'] : null;
    $name = trim($_POST['name'] ?? '');
    $slug = trim($_POST['slug'] ?? '');
    $description = trim($_POST['description'] ?? '');

    if (empty($name) || strlen($name) < 2) {
        $errors[] = 'Category name must be at least 2 characters.';
    }
    if (empty($slug)) {
        $slug = slugify($name);
    } else {
        $slug = slugify($slug);
    }

    if (empty($errors)) {
        if ($id) {
            $stmtCheck = $pdo->prepare("SELECT COUNT(*) FROM topics WHERE (slug = :slug OR name = :name) AND id != :id");
            $stmtCheck->execute([':slug' => $slug, ':name' => $name, ':id' => $id]);
        } else {
            $stmtCheck = $pdo->prepare("SELECT COUNT(*) FROM topics WHERE slug = :slug OR name = :name");
            $stmtCheck->execute([':slug' => $slug, ':name' => $name]);
        }

        if ((int) $stmtCheck->fetchColumn() > 0) {
            $errors[] = 'A category with that name or slug already exists.';
        } else {
            if ($id) {
                $stmtUpd = $pdo->prepare("UPDATE topics SET name = :name, slug = :slug, description = :description WHERE id = :id");
                $stmtUpd->execute([':name' => $name, ':slug' => $slug, ':description' => $description, ':id' => $id]);
                $_SESSION['flash_success'] = "Category \"{$name}\" updated.";
            } else {
                $stmtIns = $pdo->prepare("INSERT INTO topics (name, slug, description) VALUES (:name, :slug, :description)");
                $stmtIns->execute([':name' => $name, ':slug' => $slug, ':description' => $description]);
                $_SESSION['flash_success'] = "Category \"{$name}\" created.";
            }
            header('Location: admin-categories.php');
            exit;
        }
    }

    $editTopic = ['id' => $id, 'name' => $name, 'slug' => $slug, 'description' => $description];
}

$topics = $pdo->query("
    SELECT t.*, COUNT(a.id) AS article_count
    FROM topics t
    LEFT JOIN articles a ON a.topic_id = t.id
    GROUP BY t.id
    ORDER BY t.name ASC
")->fetchAll();

$flashSuccess = get_flash('flash_success');
$flashError = get_flash('flash_error');
$csrfToken = get_csrf_token();

$pageTitle = "TechVerse - Manage Categories";
$isAdminSection = true;
$bodyClass = "bg-light text-dark";
require_once __DIR__ . '/includes/header.php';
?>

<main class="container-fluid px-3 px-lg-4 py-4 main-content">
  <nav aria-label="breadcrumb" class="mb-3">
    <ol class="breadcrumb small">
      <li class="breadcrumb-item"><a href="index.php" class="text-decoration-none text-muted">TechVerse</a></li>
      <li class="breadcrumb-item"><a href="admin-articles.php" class="text-decoration-none text-muted">Admin Dashboard</a></li>
      <li class="breadcrumb-item active text-dark fw-semibold" aria-current="page">Categories</li>
    </ol>
  </nav>

  <header class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-3 mb-4">
    <div>
      <h1 class="h3 fw-bold page-heading mb-1">Categories Management</h1>
      <p class="text-muted small mb-0">Create, edit, and organize newsroom topics.</p>
    </div>
    <a href="admin-articles.php" class="btn btn-outline-dark btn-sm px-3 py-2 fw-semibold">
      <i class="bi bi-arrow-left me-1"></i> Back to Articles
    </a>
  </header>

  <?php if ($flashSuccess): ?>
    <div class="alert alert-success alert-dismissible fade show" role="alert">
      <?= e($flashSuccess) ?>
      <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
  <?php endif; ?>
  <?php if ($flashError): ?>
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
      <?= e($flashError) ?>
      <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
  <?php endif; ?>
  <?php if (!empty($errors)): ?>
    <div class="alert alert-danger" role="alert">
      <ul class="mb-0 ps-3">
        <?php foreach ($errors as $err): ?>
          <li><?= e($err) ?></li>
        <?php endforeach; ?>
      </ul>
    </div>
  <?php endif; ?>

  <div class="row g-4">
    <div class="col-lg-4">
      <div class="card border rounded-3 p-4 bg-white shadow-sm">
        <h2 class="h5 fw-bold mb-3"><?= $editTopic['id'] ? 'Edit Category' : 'Add New Category' ?></h2>
        <form action="admin-categories.php" method="POST">
          <input type="hidden" name="csrf_token" value="<?= e($csrfToken) ?>" />
          <?php if ($editTopic['id']): ?>
            <input type="hidden" name="id" value="<?= (int) $editTopic['id'] ?>" />
          <?php endif; ?>
          <div class="mb-3">
            <label for="cat-name" class="form-label small fw-semibold">Name <span class="text-danger">*</span></label>
            <input type="text" id="cat-name" name="name" class="form-control" value="<?= e($editTopic['name']) ?>" required />
          </div>
          <div class="mb-3">
            <label for="cat-slug" class="form-label small fw-semibold">Slug (optional)</label>
            <input type="text" id="cat-slug" name="slug" class="form-control" value="<?= e($editTopic['slug']) ?>" placeholder="auto-generated" />
          </div>
          <div class="mb-3">
            <label for="cat-desc" class="form-label small fw-semibold">Description</label>
            <textarea id="cat-desc" name="description" class="form-control" rows="3"><?= e($editTopic['description']) ?></textarea>
          </div>
          <div class="d-flex gap-2">
            <button type="submit" class="btn btn-dark btn-sm px-3 py-2 fw-semibold">
              <?= $editTopic['id'] ? 'Update Category' : 'Create Category' ?>
            </button>
            <?php if ($editTopic['id']): ?>
              <a href="admin-categories.php" class="btn btn-outline-secondary btn-sm px-3 py-2">Cancel</a>
            <?php endif; ?>
          </div>
        </form>
      </div>
    </div>

    <div class="col-lg-8">
      <div class="card border rounded-3 bg-white shadow-sm overflow-hidden">
        <div class="table-responsive">
          <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
              <tr>
                <th>Name</th>
                <th>Slug</th>
                <th>Articles</th>
                <th class="text-end">Actions</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($topics as $tp): ?>
                <tr>
                  <td class="fw-semibold"><?= e($tp['name']) ?></td>
                  <td><code><?= e($tp['slug']) ?></code></td>
                  <td><span class="badge text-bg-light border"><?= (int) $tp['article_count'] ?></span></td>
                  <td class="text-end">
                    <a href="admin-categories.php?edit=<?= (int) $tp['id'] ?>" class="btn btn-outline-secondary btn-sm">
                      <i class="bi bi-pencil"></i>
                    </a>
                    <form action="admin-categories.php" method="POST" class="d-inline"
                      onsubmit="return confirm('Delete this category?');">
                      <input type="hidden" name="csrf_token" value="<?= e($csrfToken) ?>" />
                      <input type="hidden" name="action" value="delete" />
                      <input type="hidden" name="id" value="<?= (int) $tp['id'] ?>" />
                      <button type="submit" class="btn btn-outline-danger btn-sm" <?= ((int) $tp['article_count'] > 0) ? 'disabled title="Has articles"' : '' ?>>
                        <i class="bi bi-trash"></i>
                      </button>
                    </form>
                  </td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
