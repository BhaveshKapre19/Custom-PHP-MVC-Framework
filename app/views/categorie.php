<?php require APPROOT . '/app/views/global/navbar.php'; ?>

<section class="container">
  <?php if (empty($data['catePostData'])): ?>
    <div class="alert alert-light border text-center py-5">No published articles in this category yet.</div>
  <?php else: ?>
    <div class="row g-4">
      <?php foreach ($data['catePostData'] as $post): ?>
        <?php require APPROOT . '/app/views/global/post_card.php'; ?>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>
</section>

<?php require APPROOT . '/app/views/global/footer.php'; ?>
