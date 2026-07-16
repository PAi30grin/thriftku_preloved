<div class="row justify-content-center">
  <div class="col-md-7">
    <div class="card shadow-sm">
      <div class="card-body p-4">
        <h4 class="mb-3">✏️ Edit Barang</h4>
        <form method="POST" action="<?= BASE_URL ?>/listing/update/<?= $listing['id'] ?>" enctype="multipart/form-data">
          <div class="mb-3">
            <label class="form-label">Nama Barang</label>
            <input type="text" name="nama_barang" class="form-control" required maxlength="100" value="<?= htmlspecialchars($listing['nama_barang']) ?>">
          </div>
          <div class="mb-3">
            <label class="form-label">Kategori</label>
            <select name="kategori_id" class="form-select" required>
              <?php foreach ($kategori as $k): ?>
                <option value="<?= $k['id'] ?>" <?= $k['id'] == $listing['kategori_id'] ? 'selected' : '' ?>><?= htmlspecialchars($k['nama_kategori']) ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="mb-3">
            <label class="form-label">Deskripsi</label>
            <textarea name="deskripsi" class="form-control" rows="4" required><?= htmlspecialchars($listing['deskripsi']) ?></textarea>
          </div>
          <div class="row">
            <div class="col-md-6 mb-3">
              <label class="form-label">Harga (Rp)</label>
              <input type="number" name="harga" class="form-control" required min="1" value="<?= $listing['harga'] ?>">
            </div>
            <div class="col-md-6 mb-3">
              <label class="form-label">Kondisi</label>
              <select name="kondisi" class="form-select" required>
                <?php foreach (['Baru', 'Like New', 'Bekas Layak Pakai'] as $opt): ?>
                  <option value="<?= $opt ?>" <?= $listing['kondisi'] === $opt ? 'selected' : '' ?>><?= $opt ?></option>
                <?php endforeach; ?>
              </select>
            </div>
          </div>
          <div class="mb-3">
            <label class="form-label">Ganti Foto (opsional)</label>
            <?php if ($listing['foto']): ?>
              <div class="mb-2"><img src="<?= BASE_URL ?>/assets/uploads/barang/<?= htmlspecialchars($listing['foto']) ?>" style="width:100px;border-radius:8px;"></div>
            <?php endif; ?>
            <input type="file" name="foto" class="form-control" accept=".jpg,.jpeg,.png">
            <small class="text-muted">Kosongkan jika tidak ingin mengganti foto. Maksimal 2MB, JPG/PNG.</small>
          </div>
          <button type="submit" class="btn btn-primary w-100">Simpan Perubahan</button>
        </form>
      </div>
    </div>
  </div>
</div>
