<div class="row justify-content-center">
  <div class="col-md-5">
    <div class="card shadow-sm border-0">
      <div class="card-body p-4">
        <h4 class="mb-3 text-center">Login ThriftKu</h4>
        <form method="POST" action="<?= BASE_URL ?>/login">
          <div class="mb-3">
            <label class="form-label">Email</label>
            <input type="email" name="email" class="form-control" required>
          </div>
          <div class="mb-3">
            <label class="form-label">Password</label>
            <input type="password" name="password" class="form-control" required>
          </div>
          <button type="submit" class="btn btn-primary w-100">Login</button>
        </form>
        <p class="text-center mt-3 mb-0">Belum punya akun? <a href="<?= BASE_URL ?>/register">Daftar di sini</a></p>
      </div>
    </div>
  </div>
</div>
