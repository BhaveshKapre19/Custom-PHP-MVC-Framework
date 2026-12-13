<div class="row g-3 mb-4">
  <div class="col-sm-6 col-xl-3">
    <div class="mtb-stat-card p-3 d-flex align-items-center justify-content-between">
      <div>
        <div class="text-secondary small fw-semibold">Total Posts</div>
        <div class="fs-3 fw-bold"><?= e((string) ($data['postCount'] ?? 0)) ?></div>
      </div>
      <div class="bg-primary-subtle text-primary p-3 rounded-3"><i class="fa-solid fa-newspaper fa-lg"></i></div>
    </div>
  </div>
  <div class="col-sm-6 col-xl-3">
    <div class="mtb-stat-card p-3 d-flex align-items-center justify-content-between">
      <div>
        <div class="text-secondary small fw-semibold">Categories</div>
        <div class="fs-3 fw-bold"><?= e((string) ($data['cateCount'] ?? 0)) ?></div>
      </div>
      <div class="bg-success-subtle text-success p-3 rounded-3"><i class="fa-solid fa-folder-tree fa-lg"></i></div>
    </div>
  </div>
  <div class="col-sm-6 col-xl-3">
    <div class="mtb-stat-card p-3 d-flex align-items-center justify-content-between">
      <div>
        <div class="text-secondary small fw-semibold">Users</div>
        <div class="fs-3 fw-bold"><?= e((string) ($data['userCount'] ?? 0)) ?></div>
      </div>
      <div class="bg-warning-subtle text-warning p-3 rounded-3"><i class="fa-solid fa-users fa-lg"></i></div>
    </div>
  </div>
  <div class="col-sm-6 col-xl-3">
    <div class="mtb-stat-card p-3 d-flex align-items-center justify-content-between">
      <div>
        <div class="text-secondary small fw-semibold">Subscribers</div>
        <div class="fs-3 fw-bold"><?= e((string) ($data['subCount'] ?? 0)) ?></div>
      </div>
      <div class="bg-info-subtle text-info p-3 rounded-3"><i class="fa-solid fa-envelope fa-lg"></i></div>
    </div>
  </div>
</div>
