<h3 class="mb-4">🧺 Moderasi Barang</h3>

<div class="table-responsive">
<table class="table table-hover bg-white shadow-sm align-middle">
  <thead class="table-light">
    <tr>
      <th>Foto</th>
      <th>Nama Barang</th>
      <th>Penjual</th>
      <th>Kategori</th>
      <th>Harga</th>
      <th>Status</th>
      <th>Aksi</th>
    </tr>
  </thead>
  <tbody>
    <?php foreach ($listings as $item): ?>
      <tr>
        <td style="width:70px;">
          <?php if ($item['foto']): ?>
            <img src="<?= BASE_URL ?>/assets/uploads/barang/<?= htmlspecialchars($item['foto']) ?>" style="width:55px;height:55px;object-fit:cover;border-radius:8px;">
          <?php else: ?>
            <i class="bi bi-image fs-4 text-muted"></i>
          <?php endif; ?>
        </td>
        <td><?= htmlspecialchars($item['nama_barang']) ?></td>
        <td><?= htmlspecialchars($item['nama_penjual']) ?></td>
        <td><?= htmlspecialchars($item['nama_kategori']) ?></td>
        <td>Rp <?= number_format($item['harga'], 0, ',', '.') ?></td>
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
          <?php if ($item['status'] === 'pending'): ?>
            <a href="<?= BASE_URL ?>/admin/listing/approve/<?= $item['id'] ?>" class="btn btn-sm btn-success"><i class="bi bi-check-lg"></i> Approve</a>
            <a href="<?= BASE_URL ?>/admin/listing/reject/<?= $item['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Tolak barang ini?')"><i class="bi bi-x-lg"></i> Reject</a>
          <?php else: ?>
            <a href="<?= BASE_URL ?>/listing/<?= $item['id'] ?>" class="btn btn-sm btn-outline-secondary">Lihat</a>
          <?php endif; ?>
        </td>
      </tr>
    <?php endforeach; ?>
  </tbody>
</table>
</div>
