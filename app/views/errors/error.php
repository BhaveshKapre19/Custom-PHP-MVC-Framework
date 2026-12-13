<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e((string) ($data['code'] ?? 404)) ?> — <?= e(SITENAME) ?></title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="<?= e(URLROOT) ?>/css/app.css" rel="stylesheet">
</head>
<body class="bg-light">
  <main class="container d-flex align-items-center justify-content-center" style="min-height: 100vh;">
    <div class="mtb-card p-5 text-center" style="max-width: 480px;">
      <span class="badge text-bg-primary mb-3 px-3 py-2 fs-6">HTTP <?= e((string) ($data['code'] ?? 404)) ?></span>
      <h1 class="h3 fw-bold mb-2">Something went wrong</h1>
      <p class="text-secondary mb-4"><?= e((string) ($data['message'] ?? 'Page not found.')) ?></p>
      <a href="<?= e(URLROOT) ?>" class="btn btn-primary px-4">Back to Home</a>
    </div>
  </main>
</body>
</html>
