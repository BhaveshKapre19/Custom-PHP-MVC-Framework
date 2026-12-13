<?php require APPROOT . '/app/views/Admin/Admin_globals/navbar.php'; ?>

<div class="mtb-card p-4" style="max-width: 720px;">
  <h1 class="h4 fw-bold mb-4">Profile Settings</h1>

  <form action="<?= e(URLROOT) ?>/Admin/Profile" method="post" enctype="multipart/form-data">
    <?= \App\Helpers\Csrf::field() ?>

    <div class="row g-3 mb-3">
      <div class="col-md-6">
        <label for="name" class="form-label fw-semibold">Name</label>
        <input type="text" id="name" name="name" class="form-control <?= !empty($data['name_error']) ? 'is-invalid' : '' ?>" value="<?= e($data['userName'] ?? '') ?>">
        <div class="invalid-feedback"><?= e($data['name_error'] ?? '') ?></div>
      </div>

      <div class="col-md-6">
        <label for="email" class="form-label fw-semibold">Email</label>
        <input type="email" id="email" name="email" class="form-control <?= !empty($data['email_error']) ? 'is-invalid' : '' ?>" value="<?= e($data['userEmail'] ?? '') ?>">
        <div class="invalid-feedback"><?= e($data['email_error'] ?? '') ?></div>
      </div>
    </div>

    <div class="mb-3">
      <label for="bio" class="form-label fw-semibold">Bio</label>
      <textarea id="bio" name="bio" rows="3" class="form-control"><?= e($data['userBio'] ?? '') ?></textarea>
    </div>

    <div class="row g-3 mb-3">
      <div class="col-md-4">
        <label for="fbLink" class="form-label fw-semibold">Facebook URL</label>
        <input type="url" id="fbLink" name="fbLink" class="form-control" value="<?= e($data['userfblink'] ?? '') ?>">
      </div>
      <div class="col-md-4">
        <label for="twiterlink" class="form-label fw-semibold">X / Twitter URL</label>
        <input type="url" id="twiterlink" name="twiterlink" class="form-control" value="<?= e($data['usertwlink'] ?? '') ?>">
      </div>
      <div class="col-md-4">
        <label for="ytLink" class="form-label fw-semibold">YouTube URL</label>
        <input type="url" id="ytLink" name="ytLink" class="form-control" value="<?= e($data['userYtlink'] ?? '') ?>">
      </div>
    </div>

    <div class="mb-4">
      <label for="profImg" class="form-label fw-semibold">Profile Image (JPG/PNG/WebP, max 2 MB)</label>
      <input type="file" id="profImg" name="profImg" accept="image/jpeg,image/png,image/webp" class="form-control <?= !empty($data['image_error']) ? 'is-invalid' : '' ?>">
      <div class="invalid-feedback"><?= e($data['image_error'] ?? '') ?></div>
    </div>

    <div class="d-flex gap-2">
      <button type="submit" class="btn btn-primary px-4">Update Profile</button>
      <a href="<?= e(URLROOT) ?>/Admin" class="btn btn-light">Back</a>
    </div>
  </form>
</div>

<?php require APPROOT . '/app/views/Admin/Admin_globals/footer.php'; ?>
