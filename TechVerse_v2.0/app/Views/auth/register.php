<?= $this->include('layouts/header') ?>

<main class="container my-auto py-5 main-content">
  <div class="row justify-content-center">
    <div class="col-12 col-sm-10 col-md-8 col-lg-5 col-xl-4">
      <div class="card border p-4 p-sm-5 bg-surface shadow-sm">
        <div class="text-center mb-4 border-bottom pb-3">
          <div class="label-md text-moss mb-1">READER ACCOUNT</div>
          <h1 class="h3 fw-bold mb-1">Create Account</h1>
          <p class="text-muted small mb-0">Join TechVerse to comment and engage with stories.</p>
        </div>

        <?php if (!empty($errors)): ?>
          <div class="alert alert-danger py-2 px-3 small mb-3" role="alert">
            <ul class="mb-0 ps-3">
              <?php foreach ($errors as $err): ?>
                <li><?= e($err) ?></li>
              <?php endforeach; ?>
            </ul>
          </div>
        <?php endif; ?>

        <form action="/register" method="POST">
          <?= csrf_field() ?>
          <div class="mb-3">
            <label for="reg-name" class="form-label label-md text-secondary">FULL NAME</label>
            <input type="text" class="form-control" id="reg-name" name="name" value="<?= e($name ?? '') ?>" required />
          </div>
          <div class="mb-3">
            <label for="reg-email" class="form-label label-md text-secondary">EMAIL ADDRESS</label>
            <input type="email" class="form-control" id="reg-email" name="email" value="<?= e($email ?? '') ?>" required />
          </div>
          <div class="mb-4">
            <label for="reg-password" class="form-label label-md text-secondary">PASSWORD (MIN 6 CHARS)</label>
            <input type="password" class="form-control" id="reg-password" name="password" minlength="6" required />
          </div>
          <button type="submit" class="btn btn-dark w-100 py-3 mb-3">REGISTER &rarr;</button>
        </form>

        <div class="text-center small">
          Already have an account? <a href="/login.php" class="text-moss fw-semibold">Sign in</a>
        </div>
      </div>
    </div>
  </div>
</main>

<?= $this->include('layouts/footer') ?>
