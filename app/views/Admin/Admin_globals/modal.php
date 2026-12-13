<div class="modal fade" id="CategorieModel" tabindex="-1" aria-labelledby="CategorieModelLabel" aria-hidden="true">
  <div class="modal-dialog">
    <form class="modal-content" action="<?= e(URLROOT) ?>/Admin/AddCategorie" method="post">
      <?= \App\Helpers\Csrf::field() ?>
      <div class="modal-header">
        <h5 class="modal-title fw-bold" id="CategorieModelLabel">Add Category</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <label for="categorie_name" class="form-label fw-semibold">Category Name</label>
        <input type="text" id="categorie_name" name="categorie_name" class="form-control" required>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
        <button type="submit" class="btn btn-primary">Save Category</button>
      </div>
    </form>
  </div>
</div>
