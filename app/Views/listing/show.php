<div class="row g-4">
  <div class="col-md-5">
    <?php if ($listing['foto']): ?>
      <img src="<?= BASE_URL ?>/assets/uploads/barang/<?= htmlspecialchars($listing['foto']) ?>" class="img-fluid rounded shadow-sm">
    <?php else: ?>
      <div class="bg-secondary bg-opacity-25 d-flex align-items-center justify-content-center rounded" style="height:300px;">
        <i class="bi bi-image fs-1 text-muted"></i>
      </div>
    <?php endif; ?>
  </div>
  <div class="col-md-7">
    <h3><?= htmlspecialchars($listing['nama_barang']) ?></h3>
    <span class="badge bg-secondary badge-kondisi mb-2"><?= htmlspecialchars($listing['kondisi']) ?></span>
    <span class="badge bg-info text-dark mb-2"><?= htmlspecialchars($listing['nama_kategori']) ?></span>
    <h4 class="text-primary fw-bold mt-2">Rp <?= number_format($listing['harga'], 0, ',', '.') ?></h4>
    <p class="text-muted">Dijual oleh: <strong><?= htmlspecialchars($listing['nama_penjual']) ?></strong></p>
    <hr>
    <h6>Deskripsi</h6>
    <p><?= nl2br(htmlspecialchars($listing['deskripsi'])) ?></p>

    <?php if (Auth::check() && !Auth::isAdmin()): ?>
      <?php if ($listing['status'] === 'approved' && $listing['penjual_id'] !== Auth::id()): ?>
        <a href="<?= BASE_URL ?>/transaksi/create/<?= $listing['id'] ?>" class="btn btn-primary btn-lg mt-2">
          <i class="bi bi-bag-check"></i> Request Beli Barang Ini
        </a>
      <?php elseif ($listing['penjual_id'] === Auth::id()): ?>
        <a href="<?= BASE_URL ?>/listing/edit/<?= $listing['id'] ?>" class="btn btn-outline-primary mt-2">Edit Barang Ini</a>
      <?php elseif ($listing['status'] === 'terjual'): ?>
        <div class="alert alert-secondary mt-2">Barang ini sudah terjual.</div>
      <?php endif; ?>
    <?php elseif (!Auth::check()): ?>
      <a href="<?= BASE_URL ?>/login" class="btn btn-primary btn-lg mt-2">Login untuk Beli</a>
    <?php endif; ?>
  </div>
</div>
