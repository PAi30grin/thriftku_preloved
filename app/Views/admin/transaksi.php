<h3 class="mb-4">💳 Semua Transaksi</h3>

<?php if (empty($transaksi)): ?>
  <div class="alert alert-info">Belum ada transaksi yang terjadi.</div>
<?php else: ?>
<div class="table-responsive">
<table class="table table-hover bg-white shadow-sm align-middle">
  <thead class="table-light">
    <tr>
      <th>Barang</th>
      <th>Pembeli</th>
      <th>Penjual</th>
      <th>Tanggal</th>
      <th>Status</th>
    </tr>
  </thead>
  <tbody>
    <?php foreach ($transaksi as $t): ?>
      <tr>
        <td><?= htmlspecialchars($t['nama_barang']) ?></td>
        <td><?= htmlspecialchars($t['nama_buyer']) ?></td>
        <td><?= htmlspecialchars($t['nama_penjual']) ?></td>
        <td><?= date('d M Y H:i', strtotime($t['created_at'])) ?></td>
        <td>
          <?php
            $badgeClass = match($t['status']) {
              'diterima', 'selesai' => 'bg-success',
              'menunggu' => 'bg-warning text-dark',
              'ditolak' => 'bg-danger',
              default => 'bg-secondary',
            };
          ?>
          <span class="badge <?= $badgeClass ?>"><?= htmlspecialchars($t['status']) ?></span>
        </td>
      </tr>
    <?php endforeach; ?>
  </tbody>
</table>
</div>
<?php endif; ?>
