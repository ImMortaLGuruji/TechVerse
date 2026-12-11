<?php
/**
 * TechVerse - Unified Application Footer
 * Renders global footer, mobile navigation, offcanvas drawer, and scripts.
 */
$isAdminSection = !empty($isAdminSection);
$activeNav = $activeNav ?? '';
$user = is_logged_in() ? current_user() : null;
?>

<?php if (!$isAdminSection): ?>
  <!-- Global Footer -->
  <footer class="border-top py-4 text-center text-muted small bg-white site-footer">
    <div class="container">
      <p class="mb-1 fw-semibold text-dark">
        &ldquo;Curated News. Deeper Insights. A Smarter Tomorrow.&rdquo;
      </p>
      <p class="mb-0 text-muted">&copy; <?= date('Y') ?> TechVerse. All rights reserved.</p>
    </div>
  </footer>

  <!-- Mobile Bottom Navigation Bar -->
  <nav class="fixed-bottom bg-white border-top d-lg-none py-1 shadow-sm mobile-nav" aria-label="Mobile navigation">
    <div class="d-flex justify-content-around text-center">
      <a class="btn btn-link text-decoration-none <?= ($activeNav === 'home') ? 'text-dark fw-bold' : 'text-muted' ?> p-1 d-flex flex-column align-items-center small"
        href="index.php">
        <i class="bi bi-house-door fs-5"></i>
        <span style="font-size: 0.72rem">Home</span>
      </a>
      <a class="btn btn-link text-decoration-none <?= ($activeNav === 'category') ? 'text-dark fw-bold' : 'text-muted' ?> p-1 d-flex flex-column align-items-center small"
        href="category.php">
        <i class="bi bi-grid fs-5"></i>
        <span style="font-size: 0.72rem">Topics</span>
      </a>
      <a class="btn btn-link text-decoration-none <?= ($activeNav === 'saved') ? 'text-dark fw-bold' : 'text-muted' ?> p-1 d-flex flex-column align-items-center small"
        href="saved.php">
        <i class="bi bi-bookmark fs-5"></i>
        <span style="font-size: 0.72rem">Saved</span>
      </a>
      <a class="btn btn-link text-decoration-none <?= ($activeNav === 'search') ? 'text-dark fw-bold' : 'text-muted' ?> p-1 d-flex flex-column align-items-center small"
        href="search.php">
        <i class="bi bi-search fs-5"></i>
        <span style="font-size: 0.72rem">Search</span>
      </a>
      <a class="btn btn-link text-decoration-none <?= ($activeNav === 'admin') ? 'text-dark fw-bold' : 'text-muted' ?> p-1 d-flex flex-column align-items-center small"
        href="<?= $user ? 'admin-articles.php' : 'login.php' ?>">
        <i class="bi bi-person fs-5"></i>
        <span style="font-size: 0.72rem"><?= $user ? 'Admin' : 'Login' ?></span>
      </a>
    </div>
  </nav>

  <!-- Mobile Offcanvas Menu -->
  <div class="offcanvas offcanvas-start" tabindex="-1" id="mobileMenuOffcanvas"
    aria-labelledby="mobileMenuOffcanvasLabel">
    <div class="offcanvas-header border-bottom">
      <h5 class="offcanvas-title fw-bold" id="mobileMenuOffcanvasLabel">TechVerse</h5>
      <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
    </div>
    <div class="offcanvas-body">
      <div class="list-group list-group-flush">
        <a class="list-group-item list-group-item-action d-flex align-items-center gap-3 py-3 border-0 <?= ($activeNav === 'home') ? 'active' : '' ?>"
          href="index.php">
          <i class="bi bi-house-door fs-5"></i><span class="fw-semibold">Home</span>
        </a>
        <a class="list-group-item list-group-item-action d-flex align-items-center gap-3 py-3 border-0 <?= ($activeNav === 'category') ? 'active' : '' ?>"
          href="category.php">
          <i class="bi bi-grid fs-5"></i><span class="fw-semibold">Topics</span>
        </a>
        <a class="list-group-item list-group-item-action d-flex align-items-center gap-3 py-3 border-0 <?= ($activeNav === 'saved') ? 'active' : '' ?>"
          href="saved.php">
          <i class="bi bi-bookmark fs-5"></i><span class="fw-semibold">Saved</span>
        </a>
        <a class="list-group-item list-group-item-action d-flex align-items-center gap-3 py-3 border-0 <?= ($activeNav === 'search') ? 'active' : '' ?>"
          href="search.php">
          <i class="bi bi-search fs-5"></i><span class="fw-semibold">Search</span>
        </a>
        <a class="list-group-item list-group-item-action d-flex align-items-center gap-3 py-3 border-0 <?= ($activeNav === 'admin') ? 'active' : '' ?>"
          href="admin-articles.php">
          <i class="bi bi-speedometer2 fs-5"></i><span class="fw-semibold">Admin Panel</span>
        </a>
        <?php if ($user): ?>
          <a class="list-group-item list-group-item-action d-flex align-items-center gap-3 py-3 border-0 text-danger"
            href="logout.php">
            <i class="bi bi-box-arrow-left fs-5"></i><span class="fw-semibold">Sign Out</span>
          </a>
        <?php else: ?>
          <a class="list-group-item list-group-item-action d-flex align-items-center gap-3 py-3 border-0" href="login.php">
            <i class="bi bi-box-arrow-in-right fs-5"></i><span class="fw-semibold">Sign In</span>
          </a>
        <?php endif; ?>
      </div>
    </div>
  </div>
<?php endif; ?>

<!-- Scripts -->
<script src="/assets/js/bootstrap.bundle.min.js"></script>
<script src="/assets/js/app.js" defer></script>
</body>

</html>