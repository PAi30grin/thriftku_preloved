<?php

define('DB_HOST', 'localhost');
define('DB_NAME', 'thriftku');
define('DB_USER', 'root');
define('DB_PASS', '');

define('BASE_URL', '/thriftku/public');

define('UPLOAD_PATH_BARANG', __DIR__ . '/../public/assets/uploads/barang/');
define('UPLOAD_PATH_BUKTI', __DIR__ . '/../public/assets/uploads/bukti/');
define('MAX_UPLOAD_SIZE', 2 * 1024 * 1024); 

session_start();
error_reporting(E_ALL);
ini_set('display_errors', 0); 