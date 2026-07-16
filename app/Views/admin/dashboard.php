<h3 class="mb-4">🔧 Admin Dashboard</h3>

<div class="row g-3">
  <div class="col-md-3">
    <div class="card shadow-sm text-center p-3">
      <div class="fs-2 fw-bold text-primary"><?= $totalListing ?></div>
      <div class="text-muted">Total Barang</div>
    </div>
  </div>
  <div class="col-md-3">
    <div class="card shadow-sm text-center p-3">
      <div class="fs-2 fw-bold text-warning"><?= $pendingCount ?></div>
      <div class="text-muted">Menunggu Approval</div>
    </div>
  </div>
  <div class="col-md-3">
    <div class="card shadow-sm text-center p-3">
      <div class="fs-2 fw-bold text-success"><?= $totalUser ?></div>
      <div class="text-muted">Total User</div>
    </div>
  </div>
  <div class="col-md-3">
    <div class="card shadow-sm text-center p-3">
      <div class="fs-2 fw-bold text-dark"><?= $totalTransaksi ?></div>
      <div class="text-muted">Total Transaksi</div>
    </div>
  </div>
</div>

<div class="mt-4">
  <a href="<?= BASE_URL ?>/admin/listings" class="btn btn-outline-primary me-2">Moderasi Barang</a>
  <a href="<?= BASE_URL ?>/admin/users" class="btn btn-outline-success me-2">Kelola User</a>
  <a href="<?= BASE_URL ?>/admin/kategori" class="btn btn-outline-secondary me-2">Kelola Kategori</a>
  <a href="<?= BASE_URL ?>/admin/transaksi" class="btn btn-outline-dark">Lihat Semua Transaksi</a>
</div>
