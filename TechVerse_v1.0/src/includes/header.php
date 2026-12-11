<?php
/**
 * TechVerse - Unified Application Header
 * Renders HTML head, typography, styles, and context-aware navigation.
 */
$isAdminSection = !empty($isAdminSection);
$activeNav = $activeNav ?? '';
$user = is_logged_in() ? current_user() : null;
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <meta name="description"
    content="<?= e($metaDescription ?? 'TechVerse - Curated News. Deeper Insights. A Smarter Tomorrow.') ?>" />
  <title><?= e($pageTitle ?? 'TechVerse') ?></title>

  <!-- Typography: Inter & Newsreader -->
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link
    href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Newsreader:ital,opsz,wght@0,6..72,400;0,6..72,500;1,6..72,400&display=swap"
    rel="stylesheet" />

  <!-- Bootstrap 5.3 & Icons (Local First) -->
  <link rel="stylesheet" href="/assets/css/bootstrap.min.css" />
  <link rel="stylesheet" href="/assets/css/bootstrap-icons.min.css" />
  <link rel="stylesheet" href="/assets/css/styles.css" />
</head>

<body class="<?= $bodyClass ?? 'bg-white text-dark' ?>">

  <?php if ($isAdminSection): ?>
    <!-- Admin Navigation Header -->
    <header class="navbar navbar-expand-lg navbar-dark bg-dark sticky-top py-2 border-bottom border-secondary">
      <div class="container-fluid px-3 px-lg-4 d-flex align-items-center justify-content-between">
        <div class="d-flex align-items-center gap-2">
          <a class="navbar-brand fw-bold fs-4 text-white mb-0 py-0" href="admin-articles.php">
            TechVerse
            <span class="badge text-bg-secondary fs-6 fw-normal ms-1">Admin</span>
          </a>
        </div>

        <nav class="d-flex align-items-center gap-3">
          <a href="index.php" class="btn btn-outline-light btn-sm d-flex align-items-center gap-1"
            title="View Public Website">
            <i class="bi bi-box-arrow-up-right"></i>
            <span class="d-none d-sm-inline">Live Site</span>
          </a>
          <div class="dropdown">
            <button class="btn btn-dark rounded-circle p-0 d-flex align-items-center justify-content-center border"
              type="button" data-bs-toggle="dropdown" aria-expanded="false" style="width: 36px; height: 36px"
              title="Admin Account">
              <i class="bi bi-person-fill text-white"></i>
            </button>
            <ul class="dropdown-menu dropdown-menu-end shadow">
              <li>
                <h6 class="dropdown-header">Editorial Desk</h6>
              </li>
              <li><span
                  class="dropdown-item-text small text-muted"><?= e($user['email'] ?? 'admin@techverse.io') ?></span></li>
              <li>
                <hr class="dropdown-divider" />
              </li>
              <li><a class="dropdown-item text-danger" href="logout.php"><i class="bi bi-box-arrow-left me-2"></i>Sign
                  Out</a></li>
            </ul>
          </div>
        </nav>
      </div>
    </header>
  <?php else: ?>
    <!-- Public Main Navigation Header -->
    <header class="navbar navbar-expand-lg bg-white border-bottom sticky-top py-2 site-header">
      <div class="container d-flex align-items-center justify-content-between">
        <button class="btn d-lg-none p-1 text-dark" id="mobile-menu-btn" data-bs-toggle="offcanvas"
          data-bs-target="#mobileMenuOffcanvas" aria-label="Open mobile menu">
          <i class="bi bi-list fs-3"></i>
        </button>

        <a class="navbar-brand fw-bold fs-3 text-dark mb-0 py-0" href="index.php">
          TechVerse
        </a>

        <nav class="d-none d-lg-flex align-items-center gap-4 ms-4 me-auto">
          <a class="nav-link <?= ($activeNav === 'home') ? 'text-dark fw-bold active' : 'text-secondary' ?> position-relative"
            href="index.php">Home</a>
          <a class="nav-link <?= ($activeNav === 'category') ? 'text-dark fw-bold active' : 'text-secondary' ?> position-relative"
            href="category.php">Topics</a>
          <a class="nav-link <?= ($activeNav === 'saved') ? 'text-dark fw-bold active' : 'text-secondary' ?> position-relative"
            href="saved.php">Saved</a>
          <a class="nav-link <?= ($activeNav === 'admin') ? 'text-dark fw-bold active' : 'text-secondary' ?> position-relative"
            href="admin-articles.php">Admin</a>
        </nav>

        <div class="d-flex align-items-center gap-2">
          <a class="btn btn-link text-dark p-1" href="search.php" aria-label="Search">
            <i class="bi bi-search fs-5"></i>
          </a>
          <?php if ($user): ?>
            <a class="btn btn-dark btn-sm rounded-pill px-3 d-none d-sm-inline-block" href="admin-articles.php">
              Admin Panel
            </a>
            <a class="btn btn-dark rounded-circle p-0 d-flex d-sm-none align-items-center justify-content-center"
              href="admin-articles.php" style="width: 34px; height: 34px" title="Admin Account">
              <i class="bi bi-person-fill fs-5"></i>
            </a>
          <?php else: ?>
            <a class="btn btn-dark btn-sm rounded-pill px-3 d-none d-sm-inline-block" href="login.php">
              Login
            </a>
            <a class="btn btn-dark rounded-circle p-0 d-flex d-sm-none align-items-center justify-content-center" href="login.php"
              style="width: 34px; height: 34px" title="Sign In">
              <i class="bi bi-person fs-5"></i>
            </a>
          <?php endif; ?>
        </div>
      </div>
    </header>
  <?php endif; ?>