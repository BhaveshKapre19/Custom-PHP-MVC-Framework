<?php require APPROOT . '/app/views/global/navbar.php'; ?>

<section class="container">
  <?php if (empty($data['post'])): ?>
    <div class="alert alert-light border text-center py-5">No published articles found.</div>
  <?php else: ?>
    <div class="row g-4">
      <?php foreach ($data['post'] as $post): ?>
        <?php require APPROOT . '/app/views/global/post_card.php'; ?>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>
</section>

<?php require APPROOT . '/app/views/global/footer.php'; ?>
