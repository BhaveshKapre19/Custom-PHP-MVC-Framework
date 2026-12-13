<?php require APPROOT . '/app/views/global/navbar.php'; ?>

<?php $post = $data['postData']; ?>
<article class="container" style="max-width: 820px;">
  <div class="mtb-card p-4 p-md-5">
    <div class="d-flex flex-wrap align-items-center gap-3 text-secondary small mb-3">
      <span class="mtb-tag"><?= e($post->categorie_name ?? 'General') ?></span>
      <span><i class="fa-regular fa-user me-1"></i>
        <a href="<?= e(URLROOT) ?>/posts/Author/<?= e((string) $post->user_id) ?>" class="text-decoration-none fw-semibold text-dark">
          <?= e($post->user_name) ?>
        </a>
      </span>
      <span><i class="fa-regular fa-clock me-1"></i><?= e(date('M d, Y', strtotime((string) ($post->post_created_at ?? 'now')))) ?></span>
    </div>

    <?php if (!empty($post->post_header_image)): ?>
      <img
        src="<?= e(POSTIMAGE . $post->post_header_image) ?>"
        alt="<?= e($post->post_title) ?>"
        class="img-fluid rounded-3 mb-4 w-100"
        style="max-height: 420px; object-fit: cover;"
        onerror="this.style.display='none'"
      >
    <?php endif; ?>

    <div class="mtb-article-body mb-4">
      <?= sanitizeRichHtml((string) $post->post_body) ?>
    </div>

    <?php if (!empty($post->post_tags)): ?>
      <div class="pt-3 border-top d-flex flex-wrap gap-2">
        <?php foreach (array_filter(array_map('trim', explode(',', (string) $post->post_tags))) as $tag): ?>
          <a href="<?= e(URLROOT) ?>/posts/Search?search=<?= urlencode($tag) ?>" class="mtb-tag text-decoration-none">
            #<?= e($tag) ?>
          </a>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </div>
</article>

<?php require APPROOT . '/app/views/global/footer.php'; ?>
