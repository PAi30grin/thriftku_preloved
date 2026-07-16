<?php
require_once __DIR__ . '/../Models/Listing.php';
require_once __DIR__ . '/../Models/Kategori.php';
require_once __DIR__ . '/../Models/User.php';
require_once __DIR__ . '/../Models/Transaksi.php';

class AdminController extends Controller
{
    private Listing $listingModel;
    private Kategori $kategoriModel;
    private User $userModel;
    private Transaksi $transaksiModel;

    public function __construct()
    {
        $this->listingModel = new Listing();
        $this->kategoriModel = new Kategori();
        $this->userModel = new User();
        $this->transaksiModel = new Transaksi();
    }

    public function dashboard(): void
    {
        $this->requireRole('admin');
        $listings = $this->listingModel->allWithRelasi();
        $pendingCount = count(array_filter($listings, fn($l) => $l['status'] === 'pending'));
        $this->view('admin/dashboard', [
            'totalListing' => count($listings),
            'pendingCount' => $pendingCount,
            'totalUser' => count($this->userModel->all()),
            'totalTransaksi' => count($this->transaksiModel->all()),
        ]);
    }

    public function listings(): void
    {
        $this->requireRole('admin');
        $listings = $this->listingModel->allWithRelasi();
        $this->view('admin/listings', ['listings' => $listings]);
    }

    public function approve(string $id): void
    {
        $this->requireRole('admin');
        $this->listingModel->updateStatus((int) $id, 'approved');
        $_SESSION['flash_success'] = 'Barang berhasil di-approve.';
        $this->redirect('/admin/listings');
    }

    public function reject(string $id): void
    {
        $this->requireRole('admin');
        $this->listingModel->updateStatus((int) $id, 'rejected');
        $_SESSION['flash_success'] = 'Barang berhasil ditolak.';
        $this->redirect('/admin/listings');
    }

    public function users(): void
    {
        $this->requireRole('admin');
        $users = $this->userModel->all();
        $this->view('admin/users', ['users' => $users]);
    }

    public function deleteUser(string $id): void
    {
        $this->requireRole('admin');
        if ((int) $id === Auth::id()) {
            $_SESSION['flash_error'] = 'Tidak bisa menghapus akun sendiri.';
            $this->redirect('/admin/users');
        }
        $this->userModel->delete((int) $id);
        $_SESSION['flash_success'] = 'User berhasil dihapus.';
        $this->redirect('/admin/users');
    }

    public function kategori(): void
    {
        $this->requireRole('admin');
        $kategori = $this->kategoriModel->all();
        $this->view('admin/kategori', ['kategori' => $kategori]);
    }

    public function createKategori(): void
    {
        $this->requireRole('admin');
        $nama = $this->input('nama_kategori');
        if (empty($nama)) {
            $_SESSION['flash_error'] = 'Nama kategori wajib diisi.';
        } else {
            try {
                $this->kategoriModel->create(htmlspecialchars($nama));
                $_SESSION['flash_success'] = 'Kategori berhasil ditambahkan.';
            } catch (Exception $e) {
                error_log('Create kategori error: ' . $e->getMessage());
                $_SESSION['flash_error'] = 'Gagal menambahkan kategori.';
            }
        }
        $this->redirect('/admin/kategori');
    }

    public function deleteKategori(string $id): void
    {
        $this->requireRole('admin');
        try {
            $this->kategoriModel->delete((int) $id);
            $_SESSION['flash_success'] = 'Kategori berhasil dihapus.';
        } catch (Exception $e) {
            $_SESSION['flash_error'] = 'Kategori tidak bisa dihapus karena masih dipakai barang.';
        }
        $this->redirect('/admin/kategori');
    }

    public function transaksi(): void
    {
        $this->requireRole('admin');
        $transaksi = $this->transaksiModel->all();
        $this->view('admin/transaksi', ['transaksi' => $transaksi]);
    }
}
