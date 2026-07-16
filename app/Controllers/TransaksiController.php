<?php
require_once __DIR__ . '/../Models/Transaksi.php';
require_once __DIR__ . '/../Models/Listing.php';
require_once __DIR__ . '/../Models/MetodePembayaran.php';

class TransaksiController extends Controller
{
    private Transaksi $transaksiModel;
    private Listing $listingModel;
    private MetodePembayaran $metodeModel;

    public function __construct()
    {
        $this->transaksiModel = new Transaksi();
        $this->listingModel = new Listing();
        $this->metodeModel = new MetodePembayaran();
    }

    public function createForm(string $listingId): void
    {
        $this->requireLogin();
        $listing = $this->listingModel->find((int) $listingId);
        if (!$listing || $listing['status'] !== 'approved') {
            $_SESSION['flash_error'] = 'Barang tidak tersedia.';
            $this->redirect('/');
        }
        if ($listing['penjual_id'] === Auth::id()) {
            $_SESSION['flash_error'] = 'Anda tidak bisa membeli barang milik sendiri.';
            $this->redirect('/listing/' . $listingId);
        }
        $metodeList = $this->metodeModel->findByUser((int) $listing['penjual_id']);
        $this->view('transaksi/create', ['listing' => $listing, 'metodeList' => $metodeList]);
    }

    public function create(string $listingId): void
    {
        $this->requireLogin();
        $listingId = (int) $listingId;
        $listing = $this->listingModel->find($listingId);

        if (!$listing || $listing['status'] !== 'approved') {
            $_SESSION['flash_error'] = 'Barang tidak tersedia untuk dibeli.';
            $this->redirect('/');
        }
        if ($listing['penjual_id'] === Auth::id()) {
            $_SESSION['flash_error'] = 'Anda tidak bisa membeli barang milik sendiri.';
            $this->redirect('/listing/' . $listingId);
        }
        if (empty($_FILES['bukti_bayar']['name'])) {
            $_SESSION['flash_error'] = 'Bukti transfer wajib diupload.';
            $this->redirect('/transaksi/create/' . $listingId);
        }

        $metodeId = null;
        $metodeSnapshot = null;
        $metodeList = $this->metodeModel->findByUser((int) $listing['penjual_id']);
        if (!empty($metodeList)) {
            $metodeIdInput = $this->input('metode_pembayaran_id');
            $metode = null;
            foreach ($metodeList as $m) {
                if ((string) $m['id'] === (string) $metodeIdInput) {
                    $metode = $m;
                    break;
                }
            }
            if (!$metode) {
                $_SESSION['flash_error'] = 'Pilih metode pembayaran yang valid terlebih dahulu.';
                $this->redirect('/transaksi/create/' . $listingId);
            }
            $metodeId = (int) $metode['id'];
            $metodeSnapshot = $metode['jenis'] . ' ' . $metode['penyedia'] . ' - ' . $metode['nomor_tujuan'] . ' a.n. ' . $metode['atas_nama'];
        }

        try {
            $buktiName = $this->handleUploadBukti($_FILES['bukti_bayar']);
            $this->transaksiModel->create($listingId, Auth::id(), $buktiName, $metodeId, $metodeSnapshot);
            $this->listingModel->updateStatus($listingId, 'terjual');
            $_SESSION['flash_success'] = 'Request pembelian terkirim, menunggu konfirmasi penjual.';
            $this->redirect('/transaksi/riwayat');
        } catch (Exception $e) {
            error_log('Create transaksi error: ' . $e->getMessage());
            $_SESSION['flash_error'] = $e->getMessage();
            $this->redirect('/transaksi/create/' . $listingId);
        }
    }

    public function riwayat(): void
    {
        $this->requireLogin();
        $riwayat = $this->transaksiModel->findByBuyer(Auth::id());
        $this->view('transaksi/riwayat', ['riwayat' => $riwayat]);
    }

    public function masuk(): void
    {
        $this->requireLogin();
        $masuk = $this->transaksiModel->findByPenjual(Auth::id());
        $this->view('transaksi/masuk', ['masuk' => $masuk]);
    }

    public function konfirmasi(string $id): void
    {
        $this->requireLogin();
        $id = (int) $id;
        $trx = $this->transaksiModel->find($id);
        if (!$trx || $trx['penjual_id'] !== Auth::id()) {
            $_SESSION['flash_error'] = 'Anda tidak berhak mengkonfirmasi transaksi ini.';
            $this->redirect('/transaksi/masuk');
        }
        $status = $this->input('status');
        if (!in_array($status, ['diterima', 'ditolak', 'selesai'])) {
            $_SESSION['flash_error'] = 'Status tidak valid.';
            $this->redirect('/transaksi/masuk');
        }
        try {
            $this->transaksiModel->updateStatus($id, $status);
            if ($status === 'ditolak') {
                $this->listingModel->updateStatus($trx['listing_id'], 'approved');
            }
            $_SESSION['flash_success'] = 'Status transaksi berhasil diperbarui.';
        } catch (Exception $e) {
            error_log('Konfirmasi transaksi error: ' . $e->getMessage());
            $_SESSION['flash_error'] = 'Gagal memperbarui status transaksi.';
        }
        $this->redirect('/transaksi/masuk');
    }

    private function handleUploadBukti(array $file): string
    {
        $allowedExt = ['jpg', 'jpeg', 'png', 'pdf'];
        $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));

        if ($file['error'] !== UPLOAD_ERR_OK) {
            throw new Exception('Terjadi kesalahan saat upload bukti bayar.');
        }
        if ($file['size'] > MAX_UPLOAD_SIZE) {
            throw new Exception('Ukuran file maksimal 2MB.');
        }
        if (!in_array($ext, $allowedExt)) {
            throw new Exception('Format file harus JPG, PNG, atau PDF.');
        }
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mime = finfo_file($finfo, $file['tmp_name']);
        finfo_close($finfo);
        if (!in_array($mime, ['image/jpeg', 'image/png', 'application/pdf'])) {
            throw new Exception('File bukti bayar tidak valid.');
        }

        $newName = uniqid('bukti_', true) . '.' . $ext;
        if (!move_uploaded_file($file['tmp_name'], UPLOAD_PATH_BUKTI . $newName)) {
            throw new Exception('Gagal menyimpan bukti bayar.');
        }
        return $newName;
    }
}
