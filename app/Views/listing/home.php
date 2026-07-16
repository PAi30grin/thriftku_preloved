<div class="d-flex justify-content-between align-items-center mb-4">
  <h3>🧺 Etalase Barang Preloved</h3>
  <?php if (Auth::check() && !Auth::isAdmin()): ?>
    <a href="<?= BASE_URL ?>/listing/create" class="btn btn-success"><i class="bi bi-plus-circle"></i> Jual Barang</a>
  <?php endif; ?>
</div>

<?php if (empty($listings)): ?>
  <div class="alert alert-info">Belum ada barang yang tersedia saat ini.</div>
<?php else: ?>
<div class="row g-4">
  <?php foreach ($listings as $item): ?>
    <div class="col-md-3">
      <div class="card h-100 shadow-sm card-barang">
        <?php if ($item['foto']): ?>
          <img src="<?= BASE_URL ?>/assets/uploads/barang/<?= htmlspecialchars($item['foto']) ?>" class="card-img-top" alt="foto barang">
        <?php else: ?>
          <div class="card-img-top bg-secondary bg-opacity-25 d-flex align-items-center justify-content-center" style="height:200px;">
            <i class="bi bi-image fs-1 text-muted"></i>
          </div>
        <?php endif; ?>
        <div class="card-body d-flex flex-column">
          <h6 class="card-title mb-1"><?= htmlspecialchars($item['nama_barang']) ?></h6>
          <span class="badge bg-secondary badge-kondisi mb-2 align-self-start"><?= htmlspecialchars($item['kondisi']) ?></span>
          <p class="text-primary fw-bold mb-1">Rp <?= number_format($item['harga'], 0, ',', '.') ?></p>
          <small class="text-muted mb-2"><?= htmlspecialchars($item['nama_kategori']) ?> · oleh <?= htmlspecialchars($item['nama_penjual']) ?></small>
          <a href="<?= BASE_URL ?>/listing/<?= $item['id'] ?>" class="btn btn-outline-primary btn-sm mt-auto">Lihat Detail</a>
        </div>
      </div>
    </div>
  <?php endforeach; ?>
</div>
<?php endif; ?>
