<div class="d-flex justify-content-between align-items-center mb-4">
  <h3>📦 Barang Jualan Saya</h3>
  <a href="<?= BASE_URL ?>/listing/create" class="btn btn-success"><i class="bi bi-plus-circle"></i> Jual Barang Baru</a>
</div>

<?php if (empty($myListings)): ?>
  <div class="alert alert-info">Kamu belum punya barang yang dijual. Yuk mulai jualan barang preloved kamu!</div>
<?php else: ?>
<div class="table-responsive">
<table class="table table-hover align-middle bg-white shadow-sm">
  <thead class="table-light">
    <tr>
      <th>Foto</th>
      <th>Nama Barang</th>
      <th>Kategori</th>
      <th>Harga</th>
      <th>Kondisi</th>
      <th>Status</th>
      <th>Aksi</th>
    </tr>
  </thead>
  <tbody>
    <?php foreach ($myListings as $item): ?>
      <tr>
        <td style="width:70px;">
          <?php if ($item['foto']): ?>
            <img src="<?= BASE_URL ?>/assets/uploads/barang/<?= htmlspecialchars($item['foto']) ?>" style="width:60px;height:60px;object-fit:cover;border-radius:8px;">
          <?php else: ?>
            <i class="bi bi-image fs-3 text-muted"></i>
          <?php endif; ?>
        </td>
        <td><?= htmlspecialchars($item['nama_barang']) ?></td>
        <td><?= htmlspecialchars($item['nama_kategori']) ?></td>
        <td>Rp <?= number_format($item['harga'], 0, ',', '.') ?></td>
        <td><span class="badge bg-secondary"><?= htmlspecialchars($item['kondisi']) ?></span></td>
        <td>
          <?php
            $badgeClass = match($item['status']) {
              'approved' => 'bg-success',
              'pending' => 'bg-warning text-dark',
              'rejected' => 'bg-danger',
              'terjual' => 'bg-dark',
              default => 'bg-secondary',
            };
          ?>
          <span class="badge <?= $badgeClass ?>"><?= htmlspecialchars($item['status']) ?></span>
        </td>
        <td>
          <a href="<?= BASE_URL ?>/listing/edit/<?= $item['id'] ?>" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i></a>
          <a href="<?= BASE_URL ?>/listing/delete/<?= $item['id'] ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Yakin mau hapus barang ini?')"><i class="bi bi-trash"></i></a>
        </td>
      </tr>
    <?php endforeach; ?>
  </tbody>
</table>
</div>
<?php endif; ?>
