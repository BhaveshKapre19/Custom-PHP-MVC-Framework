<?php
/** @var object $post */
$excerpt = mb_substr(trim(strip_tags((string) ($post->post_body ?? ''))), 0, 160);
?>
<div class="col-md-6 col-lg-4">
  <article class="mtb-card h-100 d-flex flex-column">
    <?php if (!empty($post->post_header_image)): ?>
      <img
        src="<?= e(POSTIMAGE . $post->post_header_image) ?>"
        alt="<?= e($post->post_title) ?>"
        class="mtb-card-img"
        onerror="this.style.display='none'"
      >
    <?php endif; ?>
    <div class="p-4 d-flex flex-column flex-grow-1">
      <div class="d-flex justify-content-between align-items-center mb-2 small text-secondary">
        <span><i class="fa-regular fa-clock me-1"></i><?= e(date('M d, Y', strtotime((string) ($post->post_created_at ?? 'now')))) ?></span>
        <?php if (!empty($post->categorie_name)): ?>
          <span class="mtb-tag"><?= e($post->categorie_name) ?></span>
        <?php endif; ?>
      </div>
      <h2 class="h5 fw-bold mb-2">
        <a href="<?= e(URLROOT) ?>/posts/viewpost/<?= e((string) $post->post_id) ?>" class="text-decoration-none text-dark stretched-link">
          <?= e($post->post_title) ?>
        </a>
      </h2>
      <p class="text-secondary small flex-grow-1 mb-3"><?= e($excerpt) ?>...</p>
      <div class="d-flex align-items-center justify-content-between pt-2 border-top small">
        <span class="fw-semibold text-dark"><?= e($post->user_name ?? 'Author') ?></span>
        <span class="text-primary fw-semibold">Read more <i class="fa-solid fa-arrow-right ms-1"></i></span>
      </div>
    </div>
  </article>
</div>
