# ThriftKu

Aplikasi web jual-beli barang preloved (bekas layak pakai) untuk mahasiswa, dibangun dengan PHP Native (MVC mandiri, tanpa framework), PDO, dan Bootstrap 5.

Tugas UAS: WEB 2

## Proses Bisnis

1. User mendaftar & login → bisa upload barang preloved untuk dijual (foto, harga, kondisi, kategori).
2. Barang yang diupload berstatus **pending** sampai di-approve oleh Admin (moderasi konten).
3. Barang yang **approved** tampil di etalase publik dan bisa di-request beli user lain.
4. Pembeli mengajukan request beli + upload bukti transfer → status barang otomatis jadi **terjual** (dikunci agar tidak double order).
5. Penjual menerima/menolak request tersebut. Jika ditolak, barang kembali berstatus **approved** dan bisa dibeli orang lain lagi.
6. Admin bisa memantau seluruh listing, transaksi, kategori, dan user dari dashboard admin.

**Update:** Sebelum pembeli mengunggah bukti transfer, sistem menampilkan pilihan rekening/e-wallet milik penjual (diinput penjual sendiri di menu **Rekening Saya**). Ini mencegah pembeli salah transfer ke nomor yang tidak seharusnya, dan histori transaksi tetap menyimpan salinan info rekening yang dipakai walau rekening itu nanti dihapus/diubah.

## Instalasi Lokal (XAMPP / Laragon)

1. Clone/copy folder project ini ke `htdocs` (XAMPP) atau `www` (Laragon).
2. Buat database dengan cara **import** file `database/schema.sql` melalui phpMyAdmin, atau via CLI:
   ```
   mysql -u root -p < database/schema.sql
   ```
   Perintah ini otomatis membuat database `thriftku` beserta tabel dan data sampel.
3. Sesuaikan koneksi database di `config/config.php` jika perlu (default: host `localhost`, user `root`, password kosong).
4. Sesuaikan `BASE_URL` di `config/config.php`:
   - Jika akses via `http://localhost/thriftku/public` → `define('BASE_URL', '/thriftku/public');`
   - Jika pakai virtual host (mis. `http://thriftku.test`) yang document root-nya sudah diarahkan ke folder `public/` → `define('BASE_URL', '');`
5. Pastikan folder `public/assets/uploads/barang` dan `public/assets/uploads/bukti` memiliki izin tulis (writable).
6. Aktifkan module `mod_rewrite` di Apache (untuk clean URL via `.htaccess`).
7. Buka di browser: `http://localhost/thriftku/public/`

## Tes Akun

Admin: admin@thriftku.com / password123
User: budi@mail.com / password123
User: Sari@mail.com / password123

Registrasi akun baru melalui halaman **Daftar** otomatis akan berperan sebagai `user` (tidak bisa mendaftar sebagai admin).

## Struktur Proyek (MVC Mandiri)

```
thriftku/
├── public/                  # Single gateway / document root
│   ├── index.php            # Front controller, semua request masuk lewat sini
│   ├── .htaccess             # Clean URL rewrite
│   └── assets/uploads/      # Foto barang & bukti bayar
├── app/
│   ├── Core/                # Router, Controller, Model, Database (PDO), Auth
│   ├── Controllers/         # AuthController, ListingController, TransaksiController, AdminController
│   ├── Models/               # User, Kategori, Listing, Transaksi
│   └── Views/                # Tampilan per fitur + layout header/footer
├── database/schema.sql      # Skema + data sampel
├── config/config.php        # Konfigurasi DB & aplikasi
└── README.md
```

Nama | NIM
Muhammad Shafa'i | 24042231059