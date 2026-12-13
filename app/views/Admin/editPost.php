<?php require APPROOT . '/app/views/Admin/Admin_globals/navbar.php'; ?>

<div class="mtb-card p-4" style="max-width: 820px;">
  <h1 class="h4 fw-bold mb-4">Edit Post</h1>

  <form action="<?= e(URLROOT) ?>/Admin/editPost/<?= e((string) $data['post_id']) ?>" method="post" enctype="multipart/form-data">
    <?= \App\Helpers\Csrf::field() ?>

    <div class="mb-3">
      <label for="post_title" class="form-label fw-semibold">Post Title</label>
      <input type="text" id="post_title" name="post_title" class="form-control <?= !empty($data['post_title_error']) ? 'is-invalid' : '' ?>" value="<?= e($data['post_title'] ?? '') ?>">
      <div class="invalid-feedback"><?= e($data['post_title_error'] ?? '') ?></div>
    </div>

    <div class="row g-3 mb-3">
      <div class="col-md-6">
        <label for="post_categorie" class="form-label fw-semibold">Category</label>
        <select id="post_categorie" name="post_categorie" class="form-select <?= !empty($data['post_categorie_error']) ? 'is-invalid' : '' ?>">
          <option value="">Select category...</option>
          <?php foreach (($data['categories'] ?? []) as $cat): ?>
            <option value="<?= e((string) $cat->categorie_id) ?>" <?= (string) ($data['post_categorie'] ?? '') === (string) $cat->categorie_id ? 'selected' : '' ?>>
              <?= e($cat->categorie_name) ?>
            </option>
          <?php endforeach; ?>
        </select>
        <div class="invalid-feedback"><?= e($data['post_categorie_error'] ?? '') ?></div>
      </div>

      <div class="col-md-6">
        <label for="postHeaderImg" class="form-label fw-semibold">Replace Header Image (optional)</label>
        <input type="file" id="postHeaderImg" name="postHeaderImg" accept="image/jpeg,image/png,image/webp" class="form-control <?= !empty($data['post_image_error']) ? 'is-invalid' : '' ?>">
        <div class="invalid-feedback"><?= e($data['post_image_error'] ?? '') ?></div>
      </div>
    </div>

    <div class="mb-3">
      <label for="post_tags" class="form-label fw-semibold">Tags (comma-separated)</label>
      <input type="text" id="post_tags" name="post_tags" class="form-control <?= !empty($data['post_tags_error']) ? 'is-invalid' : '' ?>" value="<?= e($data['post_tags'] ?? '') ?>">
      <div class="invalid-feedback"><?= e($data['post_tags_error'] ?? '') ?></div>
    </div>

    <div class="mb-4">
      <label for="post_content" class="form-label fw-semibold">Content</label>
      <textarea id="post_content" name="post_content" rows="10" class="form-control <?= !empty($data['post_content_error']) ? 'is-invalid' : '' ?>"><?= e($data['post_content'] ?? '') ?></textarea>
      <div class="invalid-feedback"><?= e($data['post_content_error'] ?? '') ?></div>
    </div>

    <div class="d-flex gap-2">
      <button type="submit" class="btn btn-primary px-4">Save Changes</button>
      <a href="<?= e(URLROOT) ?>/Admin" class="btn btn-light">Cancel</a>
    </div>
  </form>
</div>

<?php require APPROOT . '/app/views/Admin/Admin_globals/footer.php'; ?>
