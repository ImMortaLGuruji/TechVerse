<?php
/**
 * TechVerse - Unified Application Footer
 * Modern technology publication footer.
 */
$isAdminSection = !empty($isAdminSection);
$activeNav = $activeNav ?? '';
$user = is_logged_in() ? current_user() : null;
?>

<?php if (!$isAdminSection): ?>
  <!-- Editorial Footer -->
  <footer class="site-footer">
    <div class="container">
      <div class="row g-4 mb-4">
        <div class="col-12 col-md-5">
          <div class="footer-brand mb-2">TechVerse</div>
          <p class="small text-secondary mb-3" style="font-family: var(--font-body); font-size: 1.15rem; line-height: 1.65;">
            TechVerse is an independent news publication delivering breaking technology news, in-depth investigations, and reviews across artificial intelligence, computing architectures, space exploration, and emerging hardware.
          </p>
          <div class="label-md text-white-50">
            INDEPENDENT TECH REPORTING &bull; EST. 2024
          </div>
        </div>

        <div class="col-6 col-md-3">
          <h6 class="label-md text-white mb-3" style="letter-spacing: 2px;">TOPICS</h6>
          <ul class="list-unstyled d-flex flex-column gap-2 mb-0" style="font-family: var(--type-label-md-font); font-size: 10px; letter-spacing: 1.5px;">
            <li><a href="/index.php" class="text-uppercase">&rarr; Front Page</a></li>
            <li><a href="/category.php?topic=ai" class="text-uppercase">&rarr; Artificial Intelligence</a></li>
            <li><a href="/category.php?topic=space" class="text-uppercase">&rarr; Commercial Space</a></li>
            <li><a href="/category.php?topic=startups" class="text-uppercase">&rarr; Startups &amp; VC</a></li>
            <li><a href="/category.php?topic=cybersecurity" class="text-uppercase">&rarr; Cybersecurity</a></li>
            <li><a href="/category.php?topic=gadgets" class="text-uppercase">&rarr; Gadgets &amp; Hardware</a></li>
          </ul>
        </div>

        <div class="col-6 col-md-4">
          <h6 class="label-md text-white mb-3" style="letter-spacing: 2px;">ABOUT TECHVERSE</h6>
          <ul class="list-unstyled d-flex flex-column gap-2 mb-2" style="font-family: var(--type-label-md-font); font-size: 10px; letter-spacing: 1.5px;">
            <li><a href="/saved.php" class="text-uppercase">&rarr; Your Reading List</a></li>
            <li><a href="/search.php" class="text-uppercase">&rarr; Article Archive</a></li>
            <li><a href="/admin-articles.php" class="text-uppercase">&rarr; Editorial Newsroom</a></li>
            <li><a href="/login.php" class="text-uppercase">&rarr; Staff Login</a></li>
          </ul>
          <p class="small text-secondary mb-0" style="font-family: var(--font-body); font-size: 1.05rem; line-height: 1.5;">
            Rigorous reporting on technology that matters.
          </p>
        </div>
      </div>

      <div class="border-top border-secondary pt-3 mt-4 d-flex flex-column flex-md-row justify-content-between align-items-center gap-2 small">
        <div class="label-md text-white-50">
          &copy; <?= date('Y') ?> TECHVERSE MEDIA. ALL RIGHTS RESERVED.
        </div>
        <div class="label-md text-white-50">
          TECHNOLOGY NEWS &bull; REVIEWS &bull; ANALYSIS
        </div>
      </div>
    </div>
  </footer>

  <!-- Mobile Bottom Navigation Bar -->
  <nav class="fixed-bottom bg-white border-top d-lg-none py-2 mobile-nav" aria-label="Mobile navigation">
    <div class="d-flex justify-content-around text-center">
      <a class="btn-link text-decoration-none <?= ($activeNav === 'home') ? 'text-moss fw-bold' : 'text-charcoal' ?> p-1 d-flex flex-column align-items-center"
        href="/index.php">
        <i class="bi bi-newspaper fs-5"></i>
        <span class="label-md" style="font-size: 8px;">News</span>
      </a>
      <a class="btn-link text-decoration-none <?= ($activeNav === 'category') ? 'text-moss fw-bold' : 'text-charcoal' ?> p-1 d-flex flex-column align-items-center"
        href="/category.php">
        <i class="bi bi-grid fs-5"></i>
        <span class="label-md" style="font-size: 8px;">Topics</span>
      </a>
      <a class="btn-link text-decoration-none <?= ($activeNav === 'saved') ? 'text-moss fw-bold' : 'text-charcoal' ?> p-1 d-flex flex-column align-items-center"
        href="/saved.php">
        <i class="bi bi-bookmark fs-5"></i>
        <span class="label-md" style="font-size: 8px;">Saved</span>
      </a>
      <a class="btn-link text-decoration-none <?= ($activeNav === 'search') ? 'text-moss fw-bold' : 'text-charcoal' ?> p-1 d-flex flex-column align-items-center"
        href="/search.php">
        <i class="bi bi-search fs-5"></i>
        <span class="label-md" style="font-size: 8px;">Search</span>
      </a>
      <a class="btn-link text-decoration-none <?= ($activeNav === 'admin') ? 'text-moss fw-bold' : 'text-charcoal' ?> p-1 d-flex flex-column align-items-center"
        href="<?= $user ? '/admin-articles.php' : '/login.php' ?>">
        <i class="bi bi-person fs-5"></i>
        <span class="label-md" style="font-size: 8px;"><?= $user ? 'Admin' : 'Login' ?></span>
      </a>
    </div>
  </nav>

  <!-- Mobile Offcanvas Menu -->
  <div class="offcanvas offcanvas-start border-end" tabindex="-1" id="mobileMenuOffcanvas"
    aria-labelledby="mobileMenuOffcanvasLabel">
    <div class="offcanvas-header border-bottom bg-parchment">
      <div>
        <h5 class="offcanvas-title font-display fw-bold mb-0" id="mobileMenuOffcanvasLabel">TECHVERSE</h5>
        <div class="label-md text-muted" style="font-size: 8px;">TECHNOLOGY NEWS</div>
      </div>
      <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
    </div>
    <div class="offcanvas-body p-0">
      <div class="list-group list-group-flush">
        <a class="list-group-item list-group-item-action d-flex align-items-center gap-3 py-3 border-bottom <?= ($activeNav === 'home') ? 'bg-secondary fw-bold text-dark' : 'text-dark' ?>"
          href="/index.php">
          <i class="bi bi-newspaper fs-5 text-moss"></i><span class="label-md">Top News</span>
        </a>
        <a class="list-group-item list-group-item-action d-flex align-items-center gap-3 py-3 border-bottom <?= ($activeNav === 'category') ? 'bg-secondary fw-bold text-dark' : 'text-dark' ?>"
          href="/category.php">
          <i class="bi bi-grid fs-5 text-moss"></i><span class="label-md">Topics</span>
        </a>
        <a class="list-group-item list-group-item-action d-flex align-items-center gap-3 py-3 border-bottom <?= ($activeNav === 'saved') ? 'bg-secondary fw-bold text-dark' : 'text-dark' ?>"
          href="/saved.php">
          <i class="bi bi-bookmark fs-5 text-moss"></i><span class="label-md">Reading List</span>
        </a>
        <a class="list-group-item list-group-item-action d-flex align-items-center gap-3 py-3 border-bottom <?= ($activeNav === 'search') ? 'bg-secondary fw-bold text-dark' : 'text-dark' ?>"
          href="/search.php">
          <i class="bi bi-search fs-5 text-moss"></i><span class="label-md">Search</span>
        </a>
        <a class="list-group-item list-group-item-action d-flex align-items-center gap-3 py-3 border-bottom <?= ($activeNav === 'admin') ? 'bg-secondary fw-bold text-dark' : 'text-dark' ?>"
          href="/admin-articles.php">
          <i class="bi bi-speedometer2 fs-5 text-moss"></i><span class="label-md">Newsroom Admin</span>
        </a>
        <?php if ($user): ?>
          <a class="list-group-item list-group-item-action d-flex align-items-center gap-3 py-3 text-danger"
            href="/logout.php">
            <i class="bi bi-box-arrow-left fs-5"></i><span class="label-md">Sign Out</span>
          </a>
        <?php else: ?>
          <a class="list-group-item list-group-item-action d-flex align-items-center gap-3 py-3" href="/login.php">
            <i class="bi bi-box-arrow-in-right fs-5 text-moss"></i><span class="label-md">Staff Sign In</span>
          </a>
        <?php endif; ?>
      </div>
    </div>
  </div>
<?php endif; ?>

  <!-- Global Toast Notification Container -->
  <div id="techverse-toast" class="techverse-toast" role="status" aria-live="polite">
    <i class="bi bi-check-circle text-moss fs-6"></i>
    <span id="techverse-toast-message">Notification</span>
  </div>

  </div><!-- /#wall -->

  <!-- Scripts -->
  <script src="https://code.jquery.com/jquery-3.7.1.min.js" integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>
  <script src="/assets/js/bootstrap.bundle.min.js"></script>
  <script src="/assets/js/webgl-field.js" defer></script>
  <script src="/assets/js/app.js" defer></script>
  <script src="/assets/js/api-client.js" defer></script>
</body>
</html>
