<h3 class="mb-4">🏷️ Kelola Kategori</h3>

<div class="row">
  <div class="col-md-4">
    <div class="card shadow-sm">
      <div class="card-body">
        <h6 class="mb-3">Tambah Kategori</h6>
        <form method="POST" action="<?= BASE_URL ?>/admin/kategori/create">
          <div class="mb-3">
            <input type="text" name="nama_kategori" class="form-control" required maxlength="50" placeholder="Contoh: Outerwear">
          </div>
          <button type="submit" class="btn btn-primary w-100">Tambah</button>
        </form>
      </div>
    </div>
  </div>
  <div class="col-md-8">
    <table class="table table-hover bg-white shadow-sm align-middle">
      <thead class="table-light">
        <tr><th>Nama Kategori</th><th>Aksi</th></tr>
      </thead>
      <tbody>
        <?php foreach ($kategori as $k): ?>
          <tr>
            <td><?= htmlspecialchars($k['nama_kategori']) ?></td>
            <td>
              <a href="<?= BASE_URL ?>/admin/kategori/delete/<?= $k['id'] ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Hapus kategori ini?')"><i class="bi bi-trash"></i> Hapus</a>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>
