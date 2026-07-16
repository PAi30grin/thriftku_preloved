CREATE DATABASE IF NOT EXISTS thriftku CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE thriftku;

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin','user') NOT NULL DEFAULT 'user',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE kategori (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama_kategori VARCHAR(50) NOT NULL
) ENGINE=InnoDB;

CREATE TABLE listing_barang (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    kategori_id INT NOT NULL,
    nama_barang VARCHAR(150) NOT NULL,
    deskripsi TEXT,
    harga DECIMAL(12,2) NOT NULL,
    kondisi ENUM('Baru','Like New','Bekas Layak Pakai') NOT NULL DEFAULT 'Bekas Layak Pakai',
    foto VARCHAR(255) DEFAULT NULL,
    status ENUM('pending','approved','rejected','terjual') NOT NULL DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (kategori_id) REFERENCES kategori(id) ON DELETE RESTRICT
) ENGINE=InnoDB;

CREATE TABLE metode_pembayaran (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    jenis ENUM('Transfer Bank','E-Wallet') NOT NULL,
    penyedia VARCHAR(50) NOT NULL,
    nomor_tujuan VARCHAR(50) NOT NULL,
    atas_nama VARCHAR(100) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE transaksi (
    id INT AUTO_INCREMENT PRIMARY KEY,
    listing_id INT NOT NULL,
    buyer_id INT NOT NULL,
    bukti_bayar VARCHAR(255) DEFAULT NULL,
    metode_pembayaran_id INT DEFAULT NULL,
    metode_pembayaran_snapshot VARCHAR(150) DEFAULT NULL,
    status ENUM('menunggu','diterima','ditolak','selesai') NOT NULL DEFAULT 'menunggu',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (listing_id) REFERENCES listing_barang(id) ON DELETE CASCADE,
    FOREIGN KEY (buyer_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (metode_pembayaran_id) REFERENCES metode_pembayaran(id) ON DELETE SET NULL
) ENGINE=InnoDB;

INSERT INTO users (nama, email, password, role) VALUES
('Admin ThriftKu', 'admin@thriftku.com', '$2b$10$/leMUYarmlx1TfO8w5XTDOkTIQsmazJpCqAfT.f84Awvi.oHM.byy', 'admin'),
('Budi Santoso', 'budi@mail.com', '$2b$10$/leMUYarmlx1TfO8w5XTDOkTIQsmazJpCqAfT.f84Awvi.oHM.byy', 'user'),
('Sari Dewi', 'sari@mail.com', '$2b$10$/leMUYarmlx1TfO8w5XTDOkTIQsmazJpCqAfT.f84Awvi.oHM.byy', 'user');

INSERT INTO kategori (nama_kategori) VALUES
('Pakaian Pria'), ('Pakaian Wanita'), ('Sepatu'), ('Tas'), ('Aksesoris'), ('Elektronik');

INSERT INTO listing_barang (user_id, kategori_id, nama_barang, deskripsi, harga, kondisi, status) VALUES
(2, 1, 'Kemeja Flanel Uniqlo', 'Dipakai 2x, masih bagus, size L', 75000, 'Like New', 'approved'),
(2, 3, 'Sepatu Vans Old Skool', 'Preloved, sedikit kotor di sol', 250000, 'Bekas Layak Pakai', 'approved'),
(3, 2, 'Dress Rajut Zara', 'Baru dicoba doang, masih ada tag', 120000, 'Baru', 'pending');

INSERT INTO metode_pembayaran (user_id, jenis, penyedia, nomor_tujuan, atas_nama) VALUES
(2, 'Transfer Bank', 'BCA', '1234567890', 'Budi Santoso'),
(2, 'E-Wallet', 'DANA', '081234567890', 'Budi Santoso'),
(3, 'Transfer Bank', 'BNI', '9876543210', 'Sari Dewi'),
(3, 'E-Wallet', 'OVO', '081298765432', 'Sari Dewi');