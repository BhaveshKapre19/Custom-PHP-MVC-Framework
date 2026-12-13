<?php require APPROOT . '/app/views/global/navbar.php'; ?>

<section class="container mb-5">
  <div class="d-flex justify-content-between align-items-center mb-4">
    <div>
      <h2 class="h3 fw-bold mb-1">Latest Articles</h2>
      <p class="text-secondary mb-0">Fresh tutorials, architecture notes, and engineering guides.</p>
    </div>
    <a href="<?= e(URLROOT) ?>/posts" class="btn btn-outline-primary btn-sm">View all <i class="fa-solid fa-arrow-right ms-1"></i></a>
  </div>

  <?php if (empty($data['post'])): ?>
    <div class="alert alert-light border text-center py-5">No published posts yet.</div>
  <?php else: ?>
    <div class="row g-4">
      <?php foreach ($data['post'] as $post): ?>
        <?php require APPROOT . '/app/views/global/post_card.php'; ?>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>
</section>

<section class="container pt-4 border-top">
  <div class="text-center mb-4">
    <h2 class="h3 fw-bold mb-1">Our Authors</h2>
    <p class="text-secondary mb-0">Contributors sharing practical software engineering knowledge.</p>
  </div>

  <div class="row g-4 justify-content-center">
    <?php foreach (($data['user'] ?? []) as $author): ?>
      <div class="col-md-6 col-lg-4">
        <div class="mtb-card p-4 text-center h-100">
          <img
            src="<?= e(GetImageURLOfUsers($author->user_name, $author->user_id, $author->user_image)) ?>"
            alt="<?= e($author->user_name) ?>"
            class="mtb-avatar mb-3"
          >
          <h3 class="h5 fw-bold mb-1">
            <a href="<?= e(URLROOT) ?>/posts/Author/<?= e((string) $author->user_id) ?>" class="text-decoration-none text-dark">
              <?= e($author->user_name) ?>
            </a>
          </h3>
          <p class="text-secondary small mb-3"><?= e($author->user_bio ?: 'Technical writer & developer.') ?></p>
          <div class="d-flex justify-content-center gap-3">
            <?php if (!empty($author->user_facebook_link)): ?>
              <a href="<?= e($author->user_facebook_link) ?>" target="_blank" rel="noopener noreferrer" class="text-primary"><i class="fa-brands fa-facebook fa-lg"></i></a>
            <?php endif; ?>
            <?php if (!empty($author->user_twitter_link)): ?>
              <a href="<?= e($author->user_twitter_link) ?>" target="_blank" rel="noopener noreferrer" class="text-info"><i class="fa-brands fa-x-twitter fa-lg"></i></a>
            <?php endif; ?>
            <?php if (!empty($author->user_youtube_link)): ?>
              <a href="<?= e($author->user_youtube_link) ?>" target="_blank" rel="noopener noreferrer" class="text-danger"><i class="fa-brands fa-youtube fa-lg"></i></a>
            <?php endif; ?>
          </div>
        </div>
      </div>
    <?php endforeach; ?>
  </div>
</section>

<?php require APPROOT . '/app/views/global/footer.php'; ?>
