<?php require APPROOT . '/app/views/global/navbar.php'; ?>

<section class="container">
  <?php if (empty($data['AuthPostData'])): ?>
    <div class="alert alert-light border text-center py-5">This author hasn't published any articles yet.</div>
  <?php else: ?>
    <div class="row g-4">
      <?php foreach ($data['AuthPostData'] as $post): ?>
        <?php require APPROOT . '/app/views/global/post_card.php'; ?>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>
</section>

<?php require APPROOT . '/app/views/global/footer.php'; ?>
