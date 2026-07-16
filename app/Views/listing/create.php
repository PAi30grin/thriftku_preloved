<div class="row justify-content-center">
  <div class="col-md-7">
    <div class="card shadow-sm">
      <div class="card-body p-4">
        <h4 class="mb-3">🛍️ Jual Barang Preloved Kamu</h4>
        <form method="POST" action="<?= BASE_URL ?>/listing/create" enctype="multipart/form-data">
          <div class="mb-3">
            <label class="form-label">Nama Barang</label>
            <input type="text" name="nama_barang" class="form-control" required maxlength="100" placeholder="Contoh: Jaket Denim Uniqlo">
          </div>
          <div class="mb-3">
            <label class="form-label">Kategori</label>
            <select name="kategori_id" class="form-select" required>
              <option value="">-- Pilih Kategori --</option>
              <?php foreach ($kategori as $k): ?>
                <option value="<?= $k['id'] ?>"><?= htmlspecialchars($k['nama_kategori']) ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="mb-3">
            <label class="form-label">Deskripsi</label>
            <textarea name="deskripsi" class="form-control" rows="4" required placeholder="Jelasin kondisi, ukuran, alasan jual, dll."></textarea>
          </div>
          <div class="row">
            <div class="col-md-6 mb-3">
              <label class="form-label">Harga (Rp)</label>
              <input type="number" name="harga" class="form-control" required min="1" placeholder="50000">
            </div>
            <div class="col-md-6 mb-3">
              <label class="form-label">Kondisi</label>
              <select name="kondisi" class="form-select" required>
                <option value="Baru">Baru</option>
                <option value="Like New">Like New</option>
                <option value="Bekas Layak Pakai">Bekas Layak Pakai</option>
              </select>
            </div>
          </div>
          <div class="mb-3">
            <label class="form-label">Foto Barang</label>
            <input type="file" name="foto" class="form-control" accept=".jpg,.jpeg,.png" required>
            <small class="text-muted">Maksimal 2MB, format JPG/PNG.</small>
          </div>
          <div class="alert alert-warning small">
            <i class="bi bi-info-circle"></i> Barang yang kamu jual akan direview admin dulu sebelum tampil di etalase.
          </div>
          <button type="submit" class="btn btn-success w-100">Ajukan Barang</button>
        </form>
      </div>
    </div>
  </div>
</div>
