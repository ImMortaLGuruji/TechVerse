<?php
/**
 * TechVerse - Tech News Header
 * Clean, fast, modern tech publication layout without top bar clutter.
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
    content="<?= e($metaDescription ?? 'TechVerse - Breaking Technology News, In-Depth Analysis, and Product Reviews.') ?>" />
  <title><?= e($pageTitle ?? 'TechVerse - Technology News & Analysis') ?></title>

  <!-- Typography: Cormorant Garamond, IBM Plex Mono & Inter -->
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link
    href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,500;0,600;0,700;1,400;1,600&family=IBM+Plex+Mono:ital,wght@0,400;0,500;0,600;1,400&family=Inter:wght@400;500;600;700&display=swap"
    rel="stylesheet" />

  <!-- Stylesheets -->
  <link rel="stylesheet" href="/assets/css/bootstrap.min.css" />
  <link rel="stylesheet" href="/assets/css/bootstrap-icons.min.css" />
  <link rel="stylesheet" href="/assets/css/styles.css" />
</head>

<body class="<?= $bodyClass ?? '' ?>">

  <!-- Reading Progress Bar -->
  <div id="reading-progress-bar" role="progressbar" aria-label="Reading Progress"></div>

  <!-- Main Wall Container -->
  <div id="wall">
    <!-- WebGL Ambient Shader Field Background -->
    <canvas id="gl" aria-hidden="true"></canvas>

    <?php if ($isAdminSection): ?>
      <!-- Admin Header -->
      <header class="mast mast-admin py-2 px-3 sticky-top">
        <div class="container-fluid d-flex align-items-center justify-content-between">
          <div class="d-flex align-items-center gap-3">
            <a class="mast-brand-title fs-4 text-white text-decoration-none" href="/admin-articles.php">
              TechVerse
            </a>
            <span class="badge badge-moss">NEWSROOM ADMIN</span>
          </div>

          <nav class="d-flex align-items-center gap-3">
            <a href="/index.php" class="btn btn-outline-secondary btn-sm text-white" title="View Public Website">
              <i class="bi bi-box-arrow-up-right me-1"></i> Live Site
            </a>
            <div class="dropdown">
              <button class="btn btn-dark p-2 border" type="button" data-bs-toggle="dropdown" aria-expanded="false"
                title="Admin Account">
                <i class="bi bi-person-fill text-white"></i>
                <span class="d-none d-md-inline ms-1"><?= e($user['email'] ?? 'admin@techverse.io') ?></span>
              </button>
              <ul class="dropdown-menu dropdown-menu-end shadow-none border">
                <li>
                  <h6 class="dropdown-header">Staff Account</h6>
                </li>
                <li><span class="dropdown-item-text small text-muted"><?= e($user['email'] ?? 'admin@techverse.io') ?></span></li>
                <li><hr class="dropdown-divider my-1" /></li>
                <li>
                  <a class="dropdown-item text-danger small fw-semibold" href="/logout.php">
                    <i class="bi bi-box-arrow-left me-2"></i>Sign Out
                  </a>
                </li>
              </ul>
            </div>
          </nav>
        </div>
      </header>
    <?php else: ?>
      <!-- Main News Masthead -->
      <header class="mast site-header">
        <div class="container d-flex align-items-center justify-content-between py-2 py-lg-3">
          <!-- Left: Brand & Mobile Menu Trigger -->
          <div class="d-flex align-items-center gap-3">
            <button class="btn btn-link d-lg-none p-1 text-dark" id="mobile-menu-btn" data-bs-toggle="offcanvas"
              data-bs-target="#mobileMenuOffcanvas" aria-label="Open navigation menu">
              <i class="bi bi-list fs-3"></i>
            </button>

            <div>
              <a href="/index.php" class="navbar-brand mast-brand-title">
                TechVerse
              </a>
              <div class="mast-brand-subtitle d-none d-sm-block">
                Technology News, In-Depth Analysis &amp; Reviews
              </div>
            </div>
          </div>

          <!-- Center: Desktop Navigation Links -->
          <nav class="d-none d-lg-flex align-items-center gap-1 mast-nav-strip">
            <a class="nav-link <?= ($activeNav === 'home') ? 'active' : '' ?>" href="/index.php">News</a>
            <a class="nav-link <?= ($activeNav === 'category') ? 'active' : '' ?>" href="/category.php">Topics</a>
            <a class="nav-link <?= ($activeNav === 'saved') ? 'active' : '' ?>" href="/saved.php">Saved</a>
            <a class="nav-link <?= ($activeNav === 'admin') ? 'active' : '' ?>" href="/admin-articles.php">Admin</a>
          </nav>

          <!-- Right Chrome: Bookmarks, Search & Account Action -->
          <div class="d-flex align-items-center gap-2">
            <a class="btn btn-outline-dark btn-sm d-flex align-items-center gap-1" href="/saved.php" title="Saved Articles">
              <i class="bi bi-bookmark text-moss"></i>
              <span class="d-none d-sm-inline label-md">Saved</span>
              <span id="nav-saved-count" class="badge badge-moss ms-1" style="font-size: 8.5px; padding: 2px 6px;">0</span>
            </a>

            <a class="btn btn-outline-dark btn-sm d-flex align-items-center gap-2" href="/search.php" aria-label="Search articles">
              <i class="bi bi-search"></i>
              <span class="d-none d-md-inline label-md">Search</span>
            </a>

            <?php if ($user): ?>
              <a class="btn btn-dark btn-sm d-none d-sm-inline-flex align-items-center gap-1" href="/admin-articles.php">
                <i class="bi bi-speedometer2"></i>
                <span>Admin</span>
              </a>
              <a class="btn btn-dark p-2 d-inline-flex d-sm-none" href="/admin-articles.php" title="Admin Account">
                <i class="bi bi-person-fill"></i>
              </a>
            <?php else: ?>
              <a class="btn btn-dark btn-sm d-none d-sm-inline-flex align-items-center gap-1" href="/login.php">
                <i class="bi bi-person"></i>
                <span>Sign In</span>
              </a>
              <a class="btn btn-dark p-2 d-inline-flex d-sm-none" href="/login.php" title="Sign In">
                <i class="bi bi-person"></i>
              </a>
            <?php endif; ?>
          </div>
        </div>
      </header>
    <?php endif; ?>
