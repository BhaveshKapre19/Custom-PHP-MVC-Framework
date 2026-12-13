<?php require APPROOT . '/app/views/global/navbar.php'; ?>

<section class="container" style="max-width: 780px;">
  <div class="mtb-card p-4 p-md-5">
    <h2 class="h3 fw-bold mb-3">About <?= e(SITENAME) ?></h2>
    <p class="text-secondary lead mb-3">
      <?= e(SITENAME) ?> (My Technical Blog) is a clean, lightweight publishing platform built on a custom PHP 8.3 MVC framework.
    </p>
    <p class="text-secondary mb-0">
      It focuses on clarity, security, and fast reading experiences without heavy framework overhead.
    </p>
  </div>
</section>

<?php require APPROOT . '/app/views/global/footer.php'; ?>
