<?php require APPROOT . '/app/views/global/navbar.php'; ?>

<section class="container">
  <?php if (empty($data['searchData'])): ?>
    <div class="alert alert-light border text-center py-5">
      No matching articles found<?= !empty($data['searchKeyword']) ? ' for <strong>' . e($data['searchKeyword']) . '</strong>' : '' ?>.
    </div>
  <?php else: ?>
    <div class="row g-4">
      <?php foreach ($data['searchData'] as $post): ?>
        <?php require APPROOT . '/app/views/global/post_card.php'; ?>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>
</section>

<?php require APPROOT . '/app/views/global/footer.php'; ?>
