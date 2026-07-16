<?php
require_once __DIR__ . '/../Models/User.php';

class AuthController extends Controller
{
    private User $userModel;

    public function __construct()
    {
        $this->userModel = new User();
    }

    public function loginForm(): void
    {
        if (Auth::check()) $this->redirect('/dashboard');
        $this->view('auth/login');
    }

    public function login(): void
    {
        $email = $this->input('email');
        $password = $this->input('password');

        if (empty($email) || empty($password)) {
            $_SESSION['flash_error'] = 'Email dan password wajib diisi.';
            $this->redirect('/login');
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $_SESSION['flash_error'] = 'Format email tidak valid.';
            $this->redirect('/login');
        }

        try {
            $user = $this->userModel->findByEmail($email);
            if (!$user || !password_verify($password, $user['password'])) {
                $_SESSION['flash_error'] = 'Email atau password salah.';
                $this->redirect('/login');
            }
            Auth::login($user);
            $this->redirect('/dashboard');
        } catch (Exception $e) {
            error_log('Login error: ' . $e->getMessage());
            $_SESSION['flash_error'] = 'Terjadi kesalahan, coba lagi.';
            $this->redirect('/login');
        }
    }

    public function registerForm(): void
    {
        if (Auth::check()) $this->redirect('/dashboard');
        $this->view('auth/register');
    }

    public function register(): void
    {
        $nama = $this->input('nama');
        $email = $this->input('email');
        $password = $this->input('password');
        $confirm = $this->input('confirm_password');

        if (empty($nama) || empty($email) || empty($password) || empty($confirm)) {
            $_SESSION['flash_error'] = 'Semua field wajib diisi.';
            $this->redirect('/register');
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $_SESSION['flash_error'] = 'Format email tidak valid.';
            $this->redirect('/register');
        }
        if (strlen($password) < 6) {
            $_SESSION['flash_error'] = 'Password minimal 6 karakter.';
            $this->redirect('/register');
        }
        if ($password !== $confirm) {
            $_SESSION['flash_error'] = 'Konfirmasi password tidak cocok.';
            $this->redirect('/register');
        }

        try {
            if ($this->userModel->findByEmail($email)) {
                $_SESSION['flash_error'] = 'Email sudah terdaftar.';
                $this->redirect('/register');
            }

            $this->userModel->create($nama, $email, $password, 'user');
            $_SESSION['flash_success'] = 'Registrasi berhasil, silakan login.';
            $this->redirect('/login');
        } catch (Exception $e) {
            error_log('Register error: ' . $e->getMessage());
            $_SESSION['flash_error'] = 'Terjadi kesalahan saat registrasi.';
            $this->redirect('/register');
        }
    }

    public function logout(): void
    {
        Auth::logout();
        $this->redirect('/login');
    }
}
