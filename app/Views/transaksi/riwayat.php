<h3 class="mb-4">🛒 Riwayat Pembelian Saya</h3>

<?php if (empty($riwayat)): ?>
  <div class="alert alert-info">Kamu belum pernah beli barang apapun.</div>
<?php else: ?>
<div class="table-responsive">
<table class="table table-hover bg-white shadow-sm align-middle">
  <thead class="table-light">
    <tr>
      <th>Barang</th>
      <th>Penjual</th>
      <th>Harga</th>
      <th>Metode Bayar</th>
      <th>Tanggal</th>
      <th>Status</th>
    </tr>
  </thead>
  <tbody>
    <?php foreach ($riwayat as $t): ?>
      <tr>
        <td><?= htmlspecialchars($t['nama_barang']) ?></td>
        <td><?= htmlspecialchars($t['nama_penjual']) ?></td>
        <td>Rp <?= number_format($t['harga'], 0, ',', '.') ?></td>
        <td><small><?= $t['metode_pembayaran_snapshot'] ? htmlspecialchars($t['metode_pembayaran_snapshot']) : '-' ?></small></td>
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
