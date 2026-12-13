<?php
$isAdmin = strtolower((string) ($_SESSION['user_role'] ?? '')) === 'admin';
$currentUserId = (int) ($_SESSION['user_id'] ?? 0);
?>

<div class="mtb-card p-4 mb-4">
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h2 class="h5 fw-bold mb-0">Posts</h2>
    <a href="<?= e(URLROOT) ?>/Admin/addPost" class="btn btn-primary btn-sm">
      <i class="fa-solid fa-plus me-1"></i>Add Post
    </a>
  </div>
  <div class="table-responsive">
    <table class="table table-hover align-middle mb-0">
      <thead class="table-light">
        <tr>
          <th>ID</th>
          <th>Image</th>
          <th>Title</th>
          <th>Category</th>
          <th>Created</th>
          <th>Status</th>
          <th class="text-end">Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach (($data['post_data'] ?? []) as $Pdata): ?>
          <?php $canModify = $isAdmin || (int) $Pdata->post_author === $currentUserId; ?>
          <tr>
            <td><?= e((string) $Pdata->post_id) ?></td>
            <td>
              <img src="<?= e(POSTIMAGE . $Pdata->post_header_image) ?>" alt="" width="72" height="44" class="rounded object-fit-cover" onerror="this.style.display='none'">
            </td>
            <td class="fw-semibold"><?= e($Pdata->post_title) ?></td>
            <td><span class="mtb-tag"><?= e($Pdata->categorie_name) ?></span></td>
            <td class="small text-secondary"><?= e($Pdata->post_created_at) ?></td>
            <td>
              <span class="badge <?= strtolower((string) $Pdata->post_status) === 'published' ? 'text-bg-success' : 'text-bg-warning' ?>">
                <?= e(ucfirst((string) $Pdata->post_status)) ?>
              </span>
            </td>
            <td class="text-end">
              <?php if ($canModify): ?>
                <div class="d-inline-flex gap-1">
                  <?php if (strtolower((string) $Pdata->post_status) === 'draft'): ?>
                    <form action="<?= e(URLROOT) ?>/Admin/PublishPost/<?= e((string) $Pdata->post_id) ?>" method="post">
                      <?= \App\Helpers\Csrf::field() ?>
                      <button type="submit" class="btn btn-sm btn-outline-success">Publish</button>
                    </form>
                  <?php else: ?>
                    <form action="<?= e(URLROOT) ?>/Admin/DraftPost/<?= e((string) $Pdata->post_id) ?>" method="post">
                      <?= \App\Helpers\Csrf::field() ?>
                      <button type="submit" class="btn btn-sm btn-outline-warning">Draft</button>
                    </form>
                  <?php endif; ?>
                  <a href="<?= e(URLROOT) ?>/Admin/editPost/<?= e((string) $Pdata->post_id) ?>" class="btn btn-sm btn-outline-primary">Edit</a>
                  <form action="<?= e(URLROOT) ?>/Admin/DeletePost/<?= e((string) $Pdata->post_id) ?>" method="post" onsubmit="return confirm('Delete this post?');">
                    <?= \App\Helpers\Csrf::field() ?>
                    <button type="submit" class="btn btn-sm btn-outline-danger">Delete</button>
                  </form>
                </div>
              <?php else: ?>
                <span class="text-secondary small">Read-only</span>
              <?php endif; ?>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<div class="mtb-card p-4 mb-4">
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h2 class="h5 fw-bold mb-0">Categories</h2>
    <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#CategorieModel">
      <i class="fa-solid fa-plus me-1"></i>Add Category
    </button>
  </div>
  <div class="table-responsive">
    <table class="table table-hover align-middle mb-0">
      <thead class="table-light">
        <tr>
          <th>ID</th>
          <th>Name</th>
          <th>Created</th>
          <th class="text-end">Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach (($data['cateData'] ?? []) as $dataCate): ?>
          <tr>
            <td><?= e((string) $dataCate->categorie_id) ?></td>
            <td class="fw-semibold"><?= e($dataCate->categorie_name) ?></td>
            <td class="small text-secondary"><?= e($dataCate->categorie_created_at) ?></td>
            <td class="text-end">
              <div class="d-inline-flex gap-1">
                <a href="<?= e(URLROOT) ?>/Admin/updateCategorie/<?= e((string) $dataCate->categorie_id) ?>" class="btn btn-sm btn-outline-primary">Edit</a>
                <form action="<?= e(URLROOT) ?>/Admin/DeleteCategorie/<?= e((string) $dataCate->categorie_id) ?>" method="post" onsubmit="return confirm('Delete this category?');">
                  <?= \App\Helpers\Csrf::field() ?>
                  <button type="submit" class="btn btn-sm btn-outline-danger">Delete</button>
                </form>
              </div>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<?php if ($isAdmin): ?>
  <div class="mtb-card p-4">
    <h2 class="h5 fw-bold mb-3">Users</h2>
    <div class="table-responsive">
      <table class="table table-hover align-middle mb-0">
        <thead class="table-light">
          <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Role</th>
            <th>Status</th>
            <th class="text-end">Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach (($data['usersData'] ?? []) as $dataUser): ?>
            <tr>
              <td><?= e((string) $dataUser->user_id) ?></td>
              <td class="fw-semibold"><?= e($dataUser->user_name) ?></td>
              <td><span class="badge text-bg-secondary"><?= e(ucfirst((string) $dataUser->user_role)) ?></span></td>
              <td>
                <span class="badge <?= (int) $dataUser->status === 1 ? 'text-bg-success' : 'text-bg-danger' ?>">
                  <?= (int) $dataUser->status === 1 ? 'Active' : 'Inactive' ?>
                </span>
              </td>
              <td class="text-end">
                <?php if ((int) $dataUser->user_id !== $currentUserId): ?>
                  <div class="d-inline-flex gap-1">
                    <?php if ((int) $dataUser->status === 0): ?>
                      <form action="<?= e(URLROOT) ?>/Admin/ActiveUser/<?= e((string) $dataUser->user_id) ?>" method="post">
                        <?= \App\Helpers\Csrf::field() ?>
                        <button type="submit" class="btn btn-sm btn-outline-success">Activate</button>
                      </form>
                    <?php else: ?>
                      <form action="<?= e(URLROOT) ?>/Admin/InActiveUser/<?= e((string) $dataUser->user_id) ?>" method="post">
                        <?= \App\Helpers\Csrf::field() ?>
                        <button type="submit" class="btn btn-sm btn-outline-warning">Deactivate</button>
                      </form>
                    <?php endif; ?>
                    <form action="<?= e(URLROOT) ?>/Admin/DeleteUser/<?= e((string) $dataUser->user_id) ?>" method="post" onsubmit="return confirm('Delete this user?');">
                      <?= \App\Helpers\Csrf::field() ?>
                      <button type="submit" class="btn btn-sm btn-outline-danger">Delete</button>
                    </form>
                  </div>
                <?php else: ?>
                  <span class="text-secondary small">Current user</span>
                <?php endif; ?>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
<?php endif; ?>
