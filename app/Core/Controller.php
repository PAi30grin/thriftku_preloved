<?php
abstract class Controller
{
    protected function view(string $view, array $data = []): void
    {
        extract($data);
        $viewFile = __DIR__ . '/../Views/' . $view . '.php';
        if (!file_exists($viewFile)) {
            http_response_code(404);
            die('View tidak ditemukan: ' . htmlspecialchars($view));
        }
        require __DIR__ . '/../Views/layout/header.php';
        require $viewFile;
        require __DIR__ . '/../Views/layout/footer.php';
    }

    protected function redirect(string $path): void
    {
        header('Location: ' . BASE_URL . $path);
        exit;
    }

    protected function requireLogin(): void
    {
        if (!Auth::check()) {
            $_SESSION['flash_error'] = 'Silakan login terlebih dahulu.';
            $this->redirect('/login');
        }
    }

    protected function requireRole(string $role): void
    {
        $this->requireLogin();
        if (Auth::user()['role'] !== $role) {
            $_SESSION['flash_error'] = 'Akses ditolak. Anda tidak memiliki izin untuk halaman tersebut.';
            $this->redirect('/dashboard');
        }
    }

    protected function input(string $key, $default = '')
    {
        $value = $_POST[$key] ?? $_GET[$key] ?? $default;
        return is_string($value) ? trim($value) : $value;
    }
}
