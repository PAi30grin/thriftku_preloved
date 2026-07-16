<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>ThriftKu Market Kampus</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
<style>
  body { background: #fdf6f0; }
  .navbar-brand { font-weight: 700; letter-spacing: -0.5px; }
  .card-barang img { height: 200px; object-fit: cover; }
  .badge-kondisi { font-size: .75rem; }
  footer { background: #212529; color: #adb5bd; }
</style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark" style="background:#6f42c1;">
  <div class="container">
    <a class="navbar-brand" href="<?= BASE_URL ?>/">🛍️ ThriftKu</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMain">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navMain">
      <ul class="navbar-nav me-auto">
        <li class="nav-item"><a class="nav-link" href="<?= BASE_URL ?>/">Etalase</a></li>
        <?php if (Auth::check()): ?>
          <?php if (Auth::isAdmin()): ?>
            <li class="nav-item"><a class="nav-link" href="<?= BASE_URL ?>/admin/dashboard">Admin Dashboard</a></li>
            <li class="nav-item"><a class="nav-link" href="<?= BASE_URL ?>/admin/listings">Moderasi Barang</a></li>
            <li class="nav-item"><a class="nav-link" href="<?= BASE_URL ?>/admin/users">Kelola User</a></li>
            <li class="nav-item"><a class="nav-link" href="<?= BASE_URL ?>/admin/kategori">Kategori</a></li>
            <li class="nav-item"><a class="nav-link" href="<?= BASE_URL ?>/admin/transaksi">Transaksi</a></li>
          <?php else: ?>
            <li class="nav-item"><a class="nav-link" href="<?= BASE_URL ?>/dashboard">Barang Saya</a></li>
            <li class="nav-item"><a class="nav-link" href="<?= BASE_URL ?>/pembayaran">Rekening Saya</a></li>
            <li class="nav-item"><a class="nav-link" href="<?= BASE_URL ?>/transaksi/masuk">Order Masuk</a></li>
            <li class="nav-item"><a class="nav-link" href="<?= BASE_URL ?>/transaksi/riwayat">Riwayat Beli</a></li>
          <?php endif; ?>
        <?php endif; ?>
      </ul>
      <ul class="navbar-nav">
        <?php if (Auth::check()): ?>
          <li class="nav-item"><span class="nav-link text-white-50">Halo, <?= htmlspecialchars(Auth::user()['nama']) ?> (<?= Auth::user()['role'] ?>)</span></li>
          <li class="nav-item"><a class="nav-link" href="<?= BASE_URL ?>/logout">Logout</a></li>
        <?php else: ?>
          <li class="nav-item"><a class="nav-link" href="<?= BASE_URL ?>/login">Login</a></li>
          <li class="nav-item"><a class="nav-link" href="<?= BASE_URL ?>/register">Daftar</a></li>
        <?php endif; ?>
      </ul>
    </div>
  </div>
</nav>

<div class="container mt-4 mb-5">
  <?php if (!empty($_SESSION['flash_success'])): ?>
    <div class="alert alert-success alert-dismissible fade show" role="alert">
      <?= htmlspecialchars($_SESSION['flash_success']); unset($_SESSION['flash_success']); ?>
      <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
  <?php endif; ?>
  <?php if (!empty($_SESSION['flash_error'])): ?>
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
      <?= htmlspecialchars($_SESSION['flash_error']); unset($_SESSION['flash_error']); ?>
      <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
  <?php endif; ?>
