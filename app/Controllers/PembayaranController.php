<?php
require_once __DIR__ . '/../Models/MetodePembayaran.php';

class PembayaranController extends Controller
{
    private MetodePembayaran $metodeModel;

    public function __construct()
    {
        $this->metodeModel = new MetodePembayaran();
    }

    public function index(): void
    {
        $this->requireLogin();
        $metode = $this->metodeModel->findByUser(Auth::id());
        $this->view('pembayaran/index', ['metode' => $metode]);
    }

    public function store(): void
    {
        $this->requireLogin();

        $jenis = $this->input('jenis');
        $penyedia = $this->input('penyedia');
        $nomorTujuan = $this->input('nomor_tujuan');
        $atasNama = $this->input('atas_nama');

        $errors = [];
        if (!in_array($jenis, ['Transfer Bank', 'E-Wallet'])) $errors[] = 'Jenis metode pembayaran tidak valid.';
        if (empty($penyedia)) $errors[] = 'Nama bank/e-wallet wajib diisi.';
        if (empty($nomorTujuan) || !preg_match('/^[0-9]{6,25}$/', $nomorTujuan)) $errors[] = 'Nomor tujuan harus berupa angka (6-25 digit).';
        if (empty($atasNama)) $errors[] = 'Nama pemilik rekening wajib diisi.';

        if (!empty($errors)) {
            $_SESSION['flash_error'] = implode(' ', $errors);
            $this->redirect('/pembayaran');
        }

        try {
            $this->metodeModel->create([
                'user_id' => Auth::id(),
                'jenis' => $jenis,
                'penyedia' => htmlspecialchars($penyedia),
                'nomor_tujuan' => $nomorTujuan,
                'atas_nama' => htmlspecialchars($atasNama),
            ]);
            $_SESSION['flash_success'] = 'Metode pembayaran berhasil ditambahkan.';
        } catch (Exception $e) {
            error_log('Create metode pembayaran error: ' . $e->getMessage());
            $_SESSION['flash_error'] = 'Gagal menyimpan metode pembayaran.';
        }
        $this->redirect('/pembayaran');
    }

    public function destroy(string $id): void
    {
        $this->requireLogin();
        try {
            $this->metodeModel->delete((int) $id, Auth::id());
            $_SESSION['flash_success'] = 'Metode pembayaran berhasil dihapus.';
        } catch (Exception $e) {
            error_log('Delete metode pembayaran error: ' . $e->getMessage());
            $_SESSION['flash_error'] = 'Gagal menghapus metode pembayaran.';
        }
        $this->redirect('/pembayaran');
    }
}
