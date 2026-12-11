<?php
/**
 * TechVerse - Editorial Authentication Portal
 */
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/helpers.php';

// Redirect if already logged in
if (is_logged_in()) {
  header('Location: admin-articles.php');
  exit;
}

$error = get_flash('flash_error');

// Handle Login Form Submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  if (!verify_csrf_token($_POST['csrf_token'] ?? '')) {
    $error = 'Invalid security token. Please refresh and try again.';
  } else {
  $email = trim($_POST['email'] ?? '');
  $password = $_POST['password'] ?? '';

  if (empty($email) || empty($password)) {
    $error = 'Please enter both your email address and password.';
  } else {
    // Query user using PDO prepared statement
    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = :email LIMIT 1");
    $stmt->execute([':email' => $email]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password_hash'])) {
      // Regenerate session ID to prevent session fixation
      session_regenerate_id(true);

      $_SESSION['user_id'] = $user['id'];
      $_SESSION['user_name'] = $user['name'];
      $_SESSION['user_email'] = $user['email'];
      $_SESSION['user_role'] = $user['role'];

      header('Location: admin-articles.php');
      exit;
    } else {
      $error = 'Invalid email address or password. Please try again.';
    }
  }
  }
}

$pageTitle = "TechVerse - Sign In";
$bodyClass = "bg-light text-dark d-flex flex-column min-vh-100";
require_once __DIR__ . '/includes/header.php';
?>

<!-- Login Form View -->
<main class="container my-auto py-5 main-content">
  <div class="row justify-content-center">
    <div class="col-12 col-sm-10 col-md-8 col-lg-5 col-xl-4">
      <div class="card border-0 shadow-sm rounded-4 p-4 p-sm-5 bg-white">
        <div class="text-center mb-4">
          <div class="bg-dark text-white rounded-circle d-inline-flex align-items-center justify-content-center mb-3"
            style="width: 56px; height: 56px">
            <i class="bi bi-shield-lock fs-3"></i>
          </div>
          <h1 class="h4 fw-bold mb-1">Editorial Portal</h1>
          <p class="text-muted small mb-0">Sign in to manage news coverage and articles</p>
        </div>

        <?php if (!empty($error)): ?>
          <div class="alert alert-danger py-2 px-3 small d-flex align-items-center gap-2 mb-3" role="alert">
            <i class="bi bi-exclamation-triangle-fill flex-shrink-0"></i>
            <div><?= e($error) ?></div>
          </div>
        <?php endif; ?>

        <form action="login.php" method="POST">
          <input type="hidden" name="csrf_token" value="<?= e(get_csrf_token()) ?>" />
          <div class="mb-3">
            <label for="login-email" class="form-label small fw-semibold text-secondary">Email address</label>
            <div class="input-group">
              <span class="input-group-text bg-white border-end-0 text-muted"><i class="bi bi-envelope"></i></span>
              <input type="email" class="form-control border-start-0 ps-1" id="login-email" name="email"
                value="<?= e($_POST['email'] ?? 'admin@techverse.io') ?>" required autofocus />
            </div>
          </div>

          <div class="mb-3">
            <div class="d-flex justify-content-between align-items-center mb-1">
              <label for="login-password" class="form-label small fw-semibold text-secondary mb-0">Password</label>
              <a href="#" id="forgot-password-link" role="button" class="small text-muted text-decoration-none">Forgot?</a>
            </div>
            <div class="input-group">
              <span class="input-group-text bg-white border-end-0 text-muted"><i class="bi bi-lock"></i></span>
              <input type="password" class="form-control border-start-0 ps-1" id="login-password" name="password"
                value="admin123" required />
            </div>
          </div>

          <div class="form-check mb-4">
            <input class="form-check-input" type="checkbox" id="remember-me" name="remember" checked />
            <label class="form-check-label small text-secondary" for="remember-me">
              Remember this device
            </label>
          </div>

          <button type="submit" class="btn btn-dark w-100 py-2 fw-semibold mb-3">
            Sign In
          </button>
        </form>

        <div class="bg-light p-3 rounded-3 small border text-muted">
          <div class="fw-semibold text-dark mb-1"><i class="bi bi-info-circle me-1"></i> Demo Credentials:</div>
          <div><strong>Email:</strong> <code>admin@techverse.io</code></div>
          <div><strong>Password:</strong> <code>admin123</code></div>
        </div>
      </div>
    </div>
  </div>
</main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>