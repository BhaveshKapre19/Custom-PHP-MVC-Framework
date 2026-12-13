<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($data['title'] ?? SITENAME) ?> — <?= e(SITENAME) ?></title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;600&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">
  <link href="<?= e(URLROOT) ?>/css/app.css" rel="stylesheet">
</head>
<body>
  <nav class="navbar navbar-expand-lg navbar-dark fixed-top mtb-navbar">
    <div class="container">
      <a class="navbar-brand fw-bold tracking-tight" href="<?= e(URLROOT) ?>">
        <i class="fa-solid fa-terminal text-primary me-2"></i><?= e(SITENAME) ?>
      </a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mtbNav" aria-controls="mtbNav" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="mtbNav">
        <ul class="navbar-nav me-auto mb-2 mb-lg-0">
          <li class="nav-item">
            <a class="nav-link" href="<?= e(URLROOT) ?>/posts">Articles</a>
          </li>
          <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">Categories</a>
            <ul class="dropdown-menu">
              <?php foreach (($data['categorie'] ?? []) as $cat): ?>
                <li>
                  <a class="dropdown-item" href="<?= e(URLROOT) ?>/posts/categorie/<?= rawurlencode((string) $cat->categorie_name) ?>">
                    <?= e($cat->categorie_name) ?>
                  </a>
                </li>
              <?php endforeach; ?>
            </ul>
          </li>
          <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">Authors</a>
            <ul class="dropdown-menu">
              <?php foreach (($data['user'] ?? []) as $author): ?>
                <li>
                  <a class="dropdown-item" href="<?= e(URLROOT) ?>/posts/Author/<?= e((string) $author->user_id) ?>">
                    <?= e($author->user_name) ?>
                  </a>
                </li>
              <?php endforeach; ?>
            </ul>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="<?= e(URLROOT) ?>/home/aboutUs">About</a>
          </li>
        </ul>

        <form class="d-flex me-lg-3 my-2 my-lg-0" method="get" action="<?= e(URLROOT) ?>/posts/Search" role="search">
          <input class="form-control form-control-sm me-2 bg-dark text-white border-secondary" type="search" name="search" placeholder="Search tags or titles..." value="<?= e($data['searchKeyword'] ?? '') ?>" aria-label="Search">
          <button class="btn btn-sm btn-primary" type="submit"><i class="fa-solid fa-magnifying-glass"></i></button>
        </form>

        <div class="d-flex gap-2">
          <?php if (isLoggedIn()): ?>
            <a href="<?= e(URLROOT) ?>/Admin" class="btn btn-sm btn-outline-light">Dashboard</a>
            <a href="<?= e(URLROOT) ?>/users/logout" class="btn btn-sm btn-outline-danger">Logout</a>
          <?php else: ?>
            <a href="<?= e(URLROOT) ?>/users/login" class="btn btn-sm btn-outline-light">Login</a>
            <a href="<?= e(URLROOT) ?>/users/register" class="btn btn-sm btn-primary">Register</a>
          <?php endif; ?>
        </div>
      </div>
    </div>
  </nav>

  <header class="mtb-hero text-center">
    <div class="container">
      <h1 class="display-4 fw-bold mb-2"><?= e($data['banner_Header_Text'] ?? SITENAME) ?></h1>
      <?php if (!empty($data['banner_Sub_Text'])): ?>
        <p class="lead text-white-50 mb-0"><?= e($data['banner_Sub_Text']) ?></p>
      <?php endif; ?>
    </div>
  </header>

  <main class="py-5">
