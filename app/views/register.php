<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Register — <?= e(SITENAME) ?></title>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="<?= e(URLROOT) ?>/css/app.css" rel="stylesheet">
</head>
<body class="bg-light">
  <main class="container d-flex align-items-center justify-content-center py-5" style="min-height: 100vh;">
    <div class="mtb-card p-4 p-md-5 w-100" style="max-width: 460px;">
      <div class="text-center mb-4">
        <a href="<?= e(URLROOT) ?>" class="text-decoration-none fw-bold fs-4 text-dark"><?= e(SITENAME) ?></a>
        <p class="text-secondary small mt-1 mb-0">Create a new account</p>
      </div>

      <?php flash('register_error'); ?>

      <form action="<?= e(URLROOT) ?>/users/register" method="post" novalidate>
        <?= \App\Helpers\Csrf::field() ?>

        <div class="mb-3">
          <label for="name" class="form-label fw-semibold">Full Name</label>
          <input
            type="text"
            id="name"
            name="name"
            class="form-control <?= !empty($data['name_error']) ? 'is-invalid' : '' ?>"
            value="<?= e($data['name'] ?? '') ?>"
            required
          >
          <div class="invalid-feedback"><?= e($data['name_error'] ?? '') ?></div>
        </div>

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

        <div class="mb-3">
          <label for="password" class="form-label fw-semibold">Password (min 8 chars)</label>
          <input
            type="password"
            id="password"
            name="password"
            class="form-control <?= !empty($data['password_error']) ? 'is-invalid' : '' ?>"
            required
          >
          <div class="invalid-feedback"><?= e($data['password_error'] ?? '') ?></div>
        </div>

        <div class="mb-4">
          <label for="confirm_password" class="form-label fw-semibold">Confirm Password</label>
          <input
            type="password"
            id="confirm_password"
            name="confirm_password"
            class="form-control <?= !empty($data['confirm_password_error']) ? 'is-invalid' : '' ?>"
            required
          >
          <div class="invalid-feedback"><?= e($data['confirm_password_error'] ?? '') ?></div>
        </div>

        <button type="submit" class="btn btn-primary w-100 py-2 fw-semibold mb-3">Create Account</button>
        <div class="text-center small text-secondary">
          Already have an account? <a href="<?= e(URLROOT) ?>/users/login" class="fw-semibold text-decoration-none">Sign in</a>
        </div>
      </form>
    </div>
  </main>
</body>
</html>
