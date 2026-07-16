<h3 class="mb-4">👥 Kelola User</h3>

<div class="table-responsive">
<table class="table table-hover bg-white shadow-sm align-middle">
  <thead class="table-light">
    <tr>
      <th>Nama</th>
      <th>Email</th>
      <th>Role</th>
      <th>Terdaftar</th>
      <th>Aksi</th>
    </tr>
  </thead>
  <tbody>
    <?php foreach ($users as $u): ?>
      <tr>
        <td><?= htmlspecialchars($u['nama']) ?></td>
        <td><?= htmlspecialchars($u['email']) ?></td>
        <td><span class="badge <?= $u['role'] === 'admin' ? 'bg-primary' : 'bg-secondary' ?>"><?= htmlspecialchars($u['role']) ?></span></td>
        <td><?= date('d M Y', strtotime($u['created_at'])) ?></td>
        <td>
          <?php if ($u['role'] !== 'admin'): ?>
            <a href="<?= BASE_URL ?>/admin/users/delete/<?= $u['id'] ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Hapus user ini beserta seluruh datanya?')"><i class="bi bi-trash"></i> Hapus</a>
          <?php else: ?>
            <span class="text-muted small">-</span>
          <?php endif; ?>
        </td>
      </tr>
    <?php endforeach; ?>
  </tbody>
</table>
</div>
