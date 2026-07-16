<h3 class="mb-4">📥 Order Masuk (Barang Saya yang Di-request)</h3>

<?php if (empty($masuk)): ?>
  <div class="alert alert-info">Belum ada yang request beli barang kamu.</div>
<?php else: ?>
<div class="table-responsive">
<table class="table table-hover bg-white shadow-sm align-middle">
  <thead class="table-light">
    <tr>
      <th>Barang</th>
      <th>Pembeli</th>
      <th>Harga</th>
      <th>Metode Bayar</th>
      <th>Bukti Bayar</th>
      <th>Status</th>
      <th>Aksi</th>
    </tr>
  </thead>
  <tbody>
    <?php foreach ($masuk as $t): ?>
      <tr>
        <td><?= htmlspecialchars($t['nama_barang']) ?></td>
        <td><?= htmlspecialchars($t['nama_buyer']) ?></td>
        <td>Rp <?= number_format($t['harga'], 0, ',', '.') ?></td>
        <td><small><?= $t['metode_pembayaran_snapshot'] ? htmlspecialchars($t['metode_pembayaran_snapshot']) : '-' ?></small></td>
        <td>
          <?php if ($t['bukti_bayar']): ?>
            <a href="<?= BASE_URL ?>/assets/uploads/bukti/<?= htmlspecialchars($t['bukti_bayar']) ?>" target="_blank" class="btn btn-sm btn-outline-secondary">
              <i class="bi bi-file-earmark-image"></i> Lihat Bukti
            </a>
          <?php endif; ?>
        </td>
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
        <td>
          <?php if ($t['status'] === 'menunggu'): ?>
            <form method="POST" action="<?= BASE_URL ?>/transaksi/konfirmasi/<?= $t['id'] ?>" class="d-inline">
              <input type="hidden" name="status" value="diterima">
              <button type="submit" class="btn btn-sm btn-success">Terima</button>
            </form>
            <form method="POST" action="<?= BASE_URL ?>/transaksi/konfirmasi/<?= $t['id'] ?>" class="d-inline">
              <input type="hidden" name="status" value="ditolak">
              <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Tolak request beli ini?')">Tolak</button>
            </form>
          <?php elseif ($t['status'] === 'diterima'): ?>
            <form method="POST" action="<?= BASE_URL ?>/transaksi/konfirmasi/<?= $t['id'] ?>" class="d-inline">
              <input type="hidden" name="status" value="selesai">
              <button type="submit" class="btn btn-sm btn-dark">Selesaikan</button>
            </form>
          <?php else: ?>
            <span class="text-muted small">-</span>
          <?php endif; ?>
        </td>
      </tr>
    <?php endforeach; ?>
  </tbody>
</table>
</div>
<?php endif; ?>
