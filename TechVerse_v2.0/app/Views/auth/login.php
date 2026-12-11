<?= $this->include('layouts/header') ?>

<!-- Login Form View -->
<main class="container my-auto py-5 main-content">
  <div class="row justify-content-center">
    <div class="col-12 col-sm-10 col-md-8 col-lg-5 col-xl-4">
      <div class="card border p-4 p-sm-5 bg-surface shadow-sm">
        <div class="text-center mb-4 border-bottom pb-3">
          <div class="bg-dark text-white d-inline-flex align-items-center justify-content-center mb-3"
            style="width: 56px; height: 56px">
            <i class="bi bi-person-badge fs-3 text-white"></i>
          </div>
          <div class="label-md text-moss mb-1">STAFF PORTAL</div>
          <h1 class="h3 fw-bold mb-1">Newsroom Sign In</h1>
          <p class="text-muted small mb-0" style="font-family: var(--font-body); font-size: 1.15rem;">
            Sign in to create, edit, and publish stories on TechVerse.
          </p>
        </div>

        <?php if (!empty($error)): ?>
          <div class="alert alert-danger py-2 px-3 small d-flex align-items-center gap-2 mb-3 border" role="alert">
            <i class="bi bi-exclamation-triangle-fill flex-shrink-0 text-danger"></i>
            <div class="label-md text-danger"><?= e($error) ?></div>
          </div>
        <?php endif; ?>

        <form action="/login.php" method="POST">
          <?= csrf_field() ?>
          <div class="mb-3">
            <label for="login-email" class="form-label label-md text-secondary">EMAIL ADDRESS</label>
            <div class="input-group">
              <span class="input-group-text bg-secondary border-end-0 text-dark"><i class="bi bi-envelope"></i></span>
              <input type="email" class="form-control border-start-0 ps-2" id="login-email" name="email"
                value="<?= e($email ?? 'admin@techverse.io') ?>" required autofocus />
            </div>
          </div>

          <div class="mb-3">
            <div class="d-flex justify-content-between align-items-center mb-1">
              <label for="login-password" class="form-label label-md text-secondary mb-0">PASSWORD</label>
              <a href="#" id="forgot-password-link" role="button" class="label-md text-muted text-decoration-none">FORGOT?</a>
            </div>
            <div class="input-group">
              <span class="input-group-text bg-secondary border-end-0 text-dark"><i class="bi bi-lock"></i></span>
              <input type="password" class="form-control border-start-0 border-end-0 ps-2" id="login-password" name="password"
                value="admin123" required />
              <button class="btn btn-outline-secondary border-start-0 bg-white" type="button" id="toggle-password-btn" title="Toggle password visibility">
                <i class="bi bi-eye"></i>
              </button>
            </div>
          </div>

          <div class="form-check mb-4">
            <input class="form-check-input" type="checkbox" id="remember-me" name="remember" checked />
            <label class="form-check-label label-md text-secondary" for="remember-me">
              REMEMBER THIS DEVICE
            </label>
          </div>

          <button type="submit" class="btn btn-dark w-100 py-3 mb-3">
            SIGN IN &rarr;
          </button>
        </form>

        <div class="bg-parchment p-3 border text-dark">
          <div class="d-flex justify-content-between align-items-center mb-2">
            <div class="label-md text-dark fw-bold"><i class="bi bi-info-circle me-1 text-moss"></i> DEMO CREDENTIALS:</div>
            <button type="button" class="btn btn-outline-dark btn-sm py-0 px-2" id="btn-fill-demo" style="font-size: 8px;">
              Autofill
            </button>
          </div>
          <div class="small label-md"><strong>EMAIL:</strong> <code>admin@techverse.io</code></div>
          <div class="small label-md"><strong>PASSWORD:</strong> <code>admin123</code></div>
          <div class="small label-md mt-1 text-muted">Other roles: <code>editor@techverse.io</code>, <code>reporter@techverse.io</code>, <code>reader@techverse.io</code></div>
        </div>
        <div class="text-center mt-3 small">
          New reader? <a href="/register" class="text-moss fw-semibold">Create an account</a>
        </div>
      </div>
    </div>
  </div>
</main>

<?= $this->include('layouts/footer') ?>
