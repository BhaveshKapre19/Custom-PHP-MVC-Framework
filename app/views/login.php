<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Login — <?= e(SITENAME) ?></title>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="<?= e(URLROOT) ?>/css/app.css" rel="stylesheet">
</head>
<body class="bg-light">
  <main class="container d-flex align-items-center justify-content-center py-5" style="min-height: 100vh;">
    <div class="mtb-card p-4 p-md-5 w-100" style="max-width: 440px;">
      <div class="text-center mb-4">
        <a href="<?= e(URLROOT) ?>" class="text-decoration-none fw-bold fs-4 text-dark"><?= e(SITENAME) ?></a>
        <p class="text-secondary small mt-1 mb-0">Sign in to your account</p>
      </div>

      <?php flash('register_success'); ?>
      <?php flash('auth_error'); ?>

      <form action="<?= e(URLROOT) ?>/users/login" method="post" novalidate>
        <?= \App\Helpers\Csrf::field() ?>

        <div class="mb-3">
          <label for="email" class="form-label fw-semibold">Email</label>
          <input
            type="email"
            id="email"
            name="email"
            class="form-control <?= !empty($data['email_error']) ? 'is-invalid' : '' ?>"
            value="<?= e($data['email'] ?? '') ?>"
            required
          >
          <div class="invalid-feedback"><?= e($data['email_error'] ?? '') ?></div>
        </div>

        <div class="mb-4">
          <label for="password" class="form-label fw-semibold">Password</label>
          <input
            type="password"
            id="password"
            name="password"
            class="form-control <?= !empty($data['password_error']) ? 'is-invalid' : '' ?>"
            required
          >
          <div class="invalid-feedback"><?= e($data['password_error'] ?? '') ?></div>
        </div>

        <button type="submit" class="btn btn-primary w-100 py-2 fw-semibold mb-3">Sign In</button>
        <div class="text-center small text-secondary">
          Don't have an account? <a href="<?= e(URLROOT) ?>/users/register" class="fw-semibold text-decoration-none">Register</a>
        </div>
      </form>
    </div>
  </main>
</body>
</html>
