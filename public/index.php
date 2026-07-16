<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../app/Core/Database.php';
require_once __DIR__ . '/../app/Core/Model.php';
require_once __DIR__ . '/../app/Core/Controller.php';
require_once __DIR__ . '/../app/Core/Auth.php';
require_once __DIR__ . '/../app/Core/Router.php';

$router = new Router();

$router->get('/', 'ListingController', 'home');

$router->get('/login', 'AuthController', 'loginForm');
$router->post('/login', 'AuthController', 'login');
$router->get('/register', 'AuthController', 'registerForm');
$router->post('/register', 'AuthController', 'register');
$router->get('/logout', 'AuthController', 'logout');

$router->get('/dashboard', 'ListingController', 'dashboard');
$router->get('/pembayaran', 'PembayaranController', 'index');
$router->post('/pembayaran/create', 'PembayaranController', 'store');
$router->get('/pembayaran/delete/{id}', 'PembayaranController', 'destroy');
$router->get('/listing/create', 'ListingController', 'createForm');
$router->post('/listing/create', 'ListingController', 'create');
$router->get('/listing/edit/{id}', 'ListingController', 'editForm');
$router->post('/listing/update/{id}', 'ListingController', 'update');
$router->get('/listing/delete/{id}', 'ListingController', 'delete');

$router->get('/listing/{id}', 'ListingController', 'show');

$router->get('/transaksi/create/{listingId}', 'TransaksiController', 'createForm');
$router->post('/transaksi/create/{listingId}', 'TransaksiController', 'create');
$router->get('/transaksi/riwayat', 'TransaksiController', 'riwayat');
$router->get('/transaksi/masuk', 'TransaksiController', 'masuk');
$router->post('/transaksi/konfirmasi/{id}', 'TransaksiController', 'konfirmasi');

$router->get('/admin/dashboard', 'AdminController', 'dashboard');
$router->get('/admin/listings', 'AdminController', 'listings');
$router->get('/admin/listing/approve/{id}', 'AdminController', 'approve');
$router->get('/admin/listing/reject/{id}', 'AdminController', 'reject');
$router->get('/admin/users', 'AdminController', 'users');
$router->get('/admin/users/delete/{id}', 'AdminController', 'deleteUser');
$router->get('/admin/kategori', 'AdminController', 'kategori');
$router->post('/admin/kategori/create', 'AdminController', 'createKategori');
$router->get('/admin/kategori/delete/{id}', 'AdminController', 'deleteKategori');
$router->get('/admin/transaksi', 'AdminController', 'transaksi');

$router->dispatch();