<div class="row">
  <div class="col-md-4">
    <div class="card shadow-sm">
      <div class="card-body">
        <h5 class="mb-3">💳 Tambah Rekening/E-Wallet</h5>
        <form method="POST" action="<?= BASE_URL ?>/pembayaran/create">
          <div class="mb-3">
            <label class="form-label">Jenis</label>
            <select name="jenis" class="form-select" required>
              <option value="Transfer Bank">Transfer Bank</option>
              <option value="E-Wallet">E-Wallet</option>
            </select>
          </div>
          <div class="mb-3">
            <label class="form-label">Nama Bank / E-Wallet</label>
            <input type="text" name="penyedia" class="form-control" required maxlength="50" placeholder="Contoh: BCA, DANA, OVO, GoPay">
          </div>
          <div class="mb-3">
            <label class="form-label">Nomor Rekening / No. HP</label>
            <input type="text" name="nomor_tujuan" class="form-control" required pattern="[0-9]{6,25}" placeholder="1234567890">
            <small class="text-muted">Hanya angka, 6-25 digit.</small>
          </div>
          <div class="mb-3">
            <label class="form-label">Atas Nama</label>
            <input type="text" name="atas_nama" class="form-control" required maxlength="100" placeholder="Nama pemilik rekening">
          </div>
          <button type="submit" class="btn btn-primary w-100">Tambah</button>
        </form>
      </div>
    </div>
  </div>

  <div class="col-md-8">
    <h5 class="mb-3">Rekening/E-Wallet Saya</h5>
    <?php if (empty($metode)): ?>
      <div class="alert alert-warning">
        Kamu belum punya rekening/e-wallet terdaftar. Pembeli tidak akan bisa memilih metode pembayaran saat checkout barangmu sampai kamu menambahkan minimal satu di sini.
      </div>
    <?php else: ?>
      <div class="table-responsive">
      <table class="table table-hover bg-white shadow-sm align-middle">
        <thead class="table-light">
          <tr><th>Jenis</th><th>Penyedia</th><th>Nomor Tujuan</th><th>Atas Nama</th><th>Aksi</th></tr>
        </thead>
        <tbody>
          <?php foreach ($metode as $m): ?>
            <tr>
              <td><span class="badge <?= $m['jenis'] === 'Transfer Bank' ? 'bg-primary' : 'bg-info text-dark' ?>"><?= htmlspecialchars($m['jenis']) ?></span></td>
              <td><?= htmlspecialchars($m['penyedia']) ?></td>
              <td><?= htmlspecialchars($m['nomor_tujuan']) ?></td>
              <td><?= htmlspecialchars($m['atas_nama']) ?></td>
              <td>
                <a href="<?= BASE_URL ?>/pembayaran/delete/<?= $m['id'] ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Hapus metode pembayaran ini?')"><i class="bi bi-trash"></i> Hapus</a>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
      </div>
    <?php endif; ?>
  </div>
</div>
