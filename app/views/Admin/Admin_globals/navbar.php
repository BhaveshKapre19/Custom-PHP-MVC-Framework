<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Admin — <?= e(SITENAME) ?></title>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">
  <link href="<?= e(URLROOT) ?>/css/app.css" rel="stylesheet">
</head>
<body class="bg-light">
  <div class="container-fluid">
    <div class="row">
      <aside class="col-lg-2 col-md-3 p-3 mtb-sidebar d-flex flex-column">
        <a href="<?= e(URLROOT) ?>/Admin" class="text-white text-decoration-none fw-bold fs-4 px-2 py-3 border-bottom border-secondary-subtle mb-3">
          <i class="fa-solid fa-terminal text-primary me-2"></i><?= e(SITENAME) ?>
        </a>
        <ul class="nav flex-column gap-1 flex-grow-1">
          <li class="nav-item">
            <a class="nav-link <?= ($data['actClass'] ?? '') === 'Home' ? 'active' : '' ?>" href="<?= e(URLROOT) ?>/Admin">
              <i class="fa-solid fa-gauge me-2"></i>Dashboard
            </a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="<?= e(URLROOT) ?>/Admin/addPost">
              <i class="fa-solid fa-pen-to-square me-2"></i>New Post
            </a>
          </li>
          <li class="nav-item">
            <a class="nav-link <?= ($data['actClass'] ?? '') === 'Profile' ? 'active' : '' ?>" href="<?= e(URLROOT) ?>/Admin/Profile">
              <i class="fa-solid fa-user-gear me-2"></i>Profile
            </a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="<?= e(URLROOT) ?>" target="_blank">
              <i class="fa-solid fa-arrow-up-right-from-square me-2"></i>View Site
            </a>
          </li>
        </ul>
        <div class="pt-3 border-top border-secondary-subtle">
          <div class="small text-secondary px-2 mb-2">
            Signed in as <strong class="text-white"><?= e($_SESSION['user_name'] ?? '') ?></strong>
          </div>
          <a href="<?= e(URLROOT) ?>/users/logout" class="btn btn-sm btn-outline-danger w-100">
            <i class="fa-solid fa-right-from-bracket me-1"></i>Logout
          </a>
        </div>
      </aside>

      <div class="col-lg-10 col-md-9 p-4">
        <?php flash('admin_msg'); ?>
