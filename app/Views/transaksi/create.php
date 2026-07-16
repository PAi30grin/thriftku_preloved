<div class="row justify-content-center">
  <div class="col-md-6">
    <div class="card shadow-sm">
      <div class="card-body p-4">
        <h4 class="mb-3">🧾 Request Beli Barang</h4>
        <div class="d-flex gap-3 mb-3 p-2 bg-light rounded">
          <?php if ($listing['foto']): ?>
            <img src="<?= BASE_URL ?>/assets/uploads/barang/<?= htmlspecialchars($listing['foto']) ?>" style="width:70px;height:70px;object-fit:cover;border-radius:8px;">
          <?php endif; ?>
          <div>
            <strong><?= htmlspecialchars($listing['nama_barang']) ?></strong><br>
            <span class="text-primary fw-bold">Rp <?= number_format($listing['harga'], 0, ',', '.') ?></span><br>
            <small class="text-muted">Penjual: <?= htmlspecialchars($listing['nama_penjual']) ?></small>
          </div>
        </div>

        <form method="POST" action="<?= BASE_URL ?>/transaksi/create/<?= $listing['id'] ?>" enctype="multipart/form-data">
          <?php if (!empty($metodeList)): ?>
          <div class="mb-3">
            <label class="form-label">Pilih Metode Pembayaran</label>
            <select name="metode_pembayaran_id" class="form-select" required>
              <option value="">-- Pilih rekening/e-wallet tujuan --</option>
              <?php foreach ($metodeList as $m): ?>
                <option value="<?= $m['id'] ?>">
                  <?= htmlspecialchars($m['jenis']) ?> - <?= htmlspecialchars($m['penyedia']) ?> - <?= htmlspecialchars($m['nomor_tujuan']) ?> a.n. <?= htmlspecialchars($m['atas_nama']) ?>
                </option>
              <?php endforeach; ?>
            </select>
            <small class="text-muted">Transfer sesuai harga barang ke nomor yang kamu pilih, baru upload buktinya di bawah.</small>
          </div>
          <?php else: ?>
          <div class="alert alert-warning">
            <i class="bi bi-exclamation-triangle"></i> Penjual belum mendaftarkan rekening/e-wallet. Silakan hubungi penjual secara langsung untuk info pembayaran sebelum upload bukti transfer.
          </div>
          <?php endif; ?>
          <div class="mb-3">
            <label class="form-label">Upload Bukti Transfer</label>
            <input type="file" name="bukti_bayar" class="form-control" accept=".jpg,.jpeg,.png,.pdf" required>
            <small class="text-muted">Maksimal 2MB, format JPG/PNG/PDF.</small>
          </div>
          <button type="submit" class="btn btn-primary w-100">Kirim Request Pembelian</button>
        </form>
      </div>
    </div>
  </div>
</div>
