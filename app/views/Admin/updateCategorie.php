<?php require APPROOT . '/app/views/Admin/Admin_globals/navbar.php'; ?>

<div class="mtb-card p-4" style="max-width: 520px;">
  <h1 class="h4 fw-bold mb-4">Edit Category</h1>

  <form action="<?= e(URLROOT) ?>/Admin/updateCategorie/<?= e((string) $data['categorie_id']) ?>" method="post">
    <?= \App\Helpers\Csrf::field() ?>

    <div class="mb-4">
      <label for="categorie_name" class="form-label fw-semibold">Category Name</label>
      <input type="text" id="categorie_name" name="categorie_name" class="form-control <?= !empty($data['cate_error']) ? 'is-invalid' : '' ?>" value="<?= e($data['catename'] ?? '') ?>">
      <div class="invalid-feedback"><?= e($data['cate_error'] ?? '') ?></div>
    </div>

    <div class="d-flex gap-2">
      <button type="submit" class="btn btn-primary px-4">Update Category</button>
      <a href="<?= e(URLROOT) ?>/Admin" class="btn btn-light">Cancel</a>
    </div>
  </form>
</div>

<?php require APPROOT . '/app/views/Admin/Admin_globals/footer.php'; ?>
