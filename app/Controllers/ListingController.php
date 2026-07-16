<?php
require_once __DIR__ . '/../Models/Listing.php';
require_once __DIR__ . '/../Models/Kategori.php';

class ListingController extends Controller
{
    private Listing $listingModel;
    private Kategori $kategoriModel;

    public function __construct()
    {
        $this->listingModel = new Listing();
        $this->kategoriModel = new Kategori();

    }

    public function home(): void
    {
        $listings = $this->listingModel->allApproved();
        $this->view('listing/home', ['listings' => $listings]);
    }

    public function dashboard(): void
    {
        $this->requireLogin();
        if (Auth::isAdmin()) {
            $this->redirect('/admin/dashboard');
        }
        $myListings = $this->listingModel->findByUser(Auth::id());
        $this->view('listing/dashboard', ['myListings' => $myListings]);
    }

    public function show(string $id): void
    {
        $listing = $this->listingModel->find((int) $id);
        if (!$listing || ($listing['status'] !== 'approved' && $listing['penjual_id'] !== Auth::id() && !Auth::isAdmin())) {
            $_SESSION['flash_error'] = 'Barang tidak ditemukan.';
            $this->redirect('/');
        }
        $this->view('listing/show', ['listing' => $listing]);
    }

    public function createForm(): void
    {
        $this->requireLogin();
        $kategori = $this->kategoriModel->all();
        $this->view('listing/create', ['kategori' => $kategori]);
    }

    public function create(): void
    {
        $this->requireLogin();

        $namaBarang = $this->input('nama_barang');
        $kategoriId = $this->input('kategori_id');
        $deskripsi = $this->input('deskripsi');
        $harga = $this->input('harga');
        $kondisi = $this->input('kondisi');

        $errors = [];
        if (empty($namaBarang)) $errors[] = 'Nama barang wajib diisi.';
        if (empty($kategoriId) || !is_numeric($kategoriId)) $errors[] = 'Kategori wajib dipilih.';
        if (empty($harga) || !is_numeric($harga) || $harga <= 0) $errors[] = 'Harga harus berupa angka positif.';
        if (!in_array($kondisi, ['Baru', 'Like New', 'Bekas Layak Pakai'])) $errors[] = 'Kondisi barang tidak valid.';

        $fotoName = null;
        if (!empty($_FILES['foto']['name'])) {
            try {
                $fotoName = $this->handleUploadFoto($_FILES['foto']);
            } catch (Exception $e) {
                $errors[] = $e->getMessage();
            }
        }

        if (!empty($errors)) {
            $_SESSION['flash_error'] = implode(' ', $errors);
            $this->redirect('/listing/create');
        }

        try {
            $this->listingModel->create([
                'user_id' => Auth::id(),
                'kategori_id' => $kategoriId,
                'nama_barang' => htmlspecialchars($namaBarang),
                'deskripsi' => htmlspecialchars($deskripsi),
                'harga' => $harga,
                'kondisi' => $kondisi,
                'foto' => $fotoName,
                'status' => 'pending',
            ]);
            $_SESSION['flash_success'] = 'Barang berhasil diajukan, menunggu approval admin.';
            $this->redirect('/dashboard');
        } catch (Exception $e) {
            error_log('Create listing error: ' . $e->getMessage());
            $_SESSION['flash_error'] = 'Gagal menyimpan barang. Coba lagi.';
            $this->redirect('/listing/create');
        }
    }

    public function editForm(string $id): void
    {
        $this->requireLogin();
        $listing = $this->listingModel->find((int) $id);
        if (!$listing || ($listing['penjual_id'] !== Auth::id() && !Auth::isAdmin())) {
            $_SESSION['flash_error'] = 'Anda tidak berhak mengedit barang ini.';
            $this->redirect('/dashboard');
        }
        $kategori = $this->kategoriModel->all();
        $this->view('listing/edit', ['listing' => $listing, 'kategori' => $kategori]);
    }

    public function update(string $id): void
    {
        $this->requireLogin();
        $id = (int) $id;
        $listing = $this->listingModel->find($id);
        if (!$listing || ($listing['penjual_id'] !== Auth::id() && !Auth::isAdmin())) {
            $_SESSION['flash_error'] = 'Anda tidak berhak mengedit barang ini.';
            $this->redirect('/dashboard');
        }

        $namaBarang = $this->input('nama_barang');
        $kategoriId = $this->input('kategori_id');
        $deskripsi = $this->input('deskripsi');
        $harga = $this->input('harga');
        $kondisi = $this->input('kondisi');

        $errors = [];
        if (empty($namaBarang)) $errors[] = 'Nama barang wajib diisi.';
        if (empty($harga) || !is_numeric($harga) || $harga <= 0) $errors[] = 'Harga harus berupa angka positif.';
        if (!in_array($kondisi, ['Baru', 'Like New', 'Bekas Layak Pakai'])) $errors[] = 'Kondisi barang tidak valid.';

        if (!empty($errors)) {
            $_SESSION['flash_error'] = implode(' ', $errors);
            $this->redirect('/listing/edit/' . $id);
        }

        try {
            $this->listingModel->update($id, [
                'kategori_id' => $kategoriId,
                'nama_barang' => htmlspecialchars($namaBarang),
                'deskripsi' => htmlspecialchars($deskripsi),
                'harga' => $harga,
                'kondisi' => $kondisi,
            ]);

            if (!empty($_FILES['foto']['name'])) {
                $fotoName = $this->handleUploadFoto($_FILES['foto']);
                $this->listingModel->updateFoto($id, $fotoName);
            }

            $_SESSION['flash_success'] = 'Barang berhasil diperbarui.';
            $this->redirect('/dashboard');
        } catch (Exception $e) {
            error_log('Update listing error: ' . $e->getMessage());
            $_SESSION['flash_error'] = 'Gagal memperbarui barang: ' . $e->getMessage();
            $this->redirect('/listing/edit/' . $id);
        }
    }

    public function delete(string $id): void
    {
        $this->requireLogin();
        $id = (int) $id;
        $listing = $this->listingModel->find($id);
        if (!$listing || ($listing['penjual_id'] !== Auth::id() && !Auth::isAdmin())) {
            $_SESSION['flash_error'] = 'Anda tidak berhak menghapus barang ini.';
            $this->redirect('/dashboard');
        }
        try {
            $this->listingModel->delete($id);
            $_SESSION['flash_success'] = 'Barang berhasil dihapus.';
        } catch (Exception $e) {
            error_log('Delete listing error: ' . $e->getMessage());
            $_SESSION['flash_error'] = 'Gagal menghapus barang.';
        }
        $this->redirect(Auth::isAdmin() ? '/admin/listings' : '/dashboard');
    }

    private function handleUploadFoto(array $file): string
    {
        $allowedExt = ['jpg', 'jpeg', 'png'];
        $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));

        if ($file['error'] !== UPLOAD_ERR_OK) {
            throw new Exception('Terjadi kesalahan saat upload file.');
        }
        if ($file['size'] > MAX_UPLOAD_SIZE) {
            throw new Exception('Ukuran file maksimal 2MB.');
        }
        if (!in_array($ext, $allowedExt)) {
            throw new Exception('Format file harus JPG atau PNG.');
        }

        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mime = finfo_file($finfo, $file['tmp_name']);
        finfo_close($finfo);
        if (!in_array($mime, ['image/jpeg', 'image/png'])) {
            throw new Exception('File yang diupload bukan gambar yang valid.');
        }

        $newName = uniqid('barang_', true) . '.' . $ext;
        if (!move_uploaded_file($file['tmp_name'], UPLOAD_PATH_BARANG . $newName)) {
            throw new Exception('Gagal menyimpan file ke server.');
        }
        return $newName;
    }
}
