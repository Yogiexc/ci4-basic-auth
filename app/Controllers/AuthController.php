<?php

namespace App\Controllers;

use App\Models\UserModel;

class AuthController extends BaseController
{
    protected $userModel;
    protected $session;

    public function __construct()
    {
        $this->userModel = new UserModel();
        $this->session = session();
    }

    // ==================== REGISTER ====================
    
    /**
     * Tampilkan halaman register
     */
    public function register()
    {
        // Kalau sudah login, redirect ke dashboard
        if ($this->session->get('isLoggedIn')) {
            return redirect()->to('/dashboard');
        }

        return view('auth/register');
    }

    /**
     * Proses registrasi user
     */
    public function registerProcess()
    {
        // Validasi input
        $validation = $this->validate([
            'username' => [
                'rules'  => 'required|min_length[3]|max_length[50]|alpha_numeric',
                'errors' => [
                    'required'      => 'Username wajib diisi',
                    'min_length'    => 'Username minimal 3 karakter',
                    'alpha_numeric' => 'Username hanya boleh huruf dan angka'
                ]
            ],
            'email' => [
                'rules'  => 'required|valid_email|max_length[100]',
                'errors' => [
                    'required'    => 'Email wajib diisi',
                    'valid_email' => 'Format email tidak valid'
                ]
            ],
            'password' => [
                'rules'  => 'required|min_length[6]',
                'errors' => [
                    'required'   => 'Password wajib diisi',
                    'min_length' => 'Password minimal 6 karakter'
                ]
            ],
            'confirm_password' => [
                'rules'  => 'required|matches[password]',
                'errors' => [
                    'required' => 'Konfirmasi password wajib diisi',
                    'matches'  => 'Password tidak sama'
                ]
            ]
        ]);

        if (!$validation) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        // Cek email sudah terdaftar atau belum
        if ($this->userModel->isEmailExists($this->request->getPost('email'))) {
            return redirect()->back()->withInput()->with('error', 'Email sudah terdaftar');
        }

        // Cek username sudah terdaftar atau belum
        if ($this->userModel->isUsernameExists($this->request->getPost('username'))) {
            return redirect()->back()->withInput()->with('error', 'Username sudah digunakan');
        }

        // Siapkan data untuk disimpan
        $data = [
            'username' => $this->request->getPost('username'),
            'email'    => $this->request->getPost('email'),
            'password' => $this->request->getPost('password'),
        ];

        // Simpan user baru (password otomatis di-hash di Model)
        if ($this->userModel->registerUser($data)) {
            return redirect()->to('/login')->with('success', 'Registrasi berhasil! Silakan login');
        } else {
            return redirect()->back()->withInput()->with('error', 'Registrasi gagal, coba lagi');
        }
    }

    // ==================== LOGIN ====================
    
    /**
     * Tampilkan halaman login
     */
    public function login()
    {
        // Kalau sudah login, redirect ke dashboard
        if ($this->session->get('isLoggedIn')) {
            return redirect()->to('/dashboard');
        }

        return view('auth/login');
    }

    /**
     * Proses login user
     */
    public function loginProcess()
    {
        // Validasi input
        $validation = $this->validate([
            'email' => [
                'rules'  => 'required|valid_email',
                'errors' => [
                    'required'    => 'Email wajib diisi',
                    'valid_email' => 'Format email tidak valid'
                ]
            ],
            'password' => [
                'rules'  => 'required',
                'errors' => [
                    'required' => 'Password wajib diisi'
                ]
            ]
        ]);

        if (!$validation) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $email = $this->request->getPost('email');
        $password = $this->request->getPost('password');

        // Cari user berdasarkan email
        $user = $this->userModel->getUserByEmail($email);

        // Cek apakah user ada dan password cocok
        if ($user && password_verify($password, $user['password'])) {
            // Set session
            $sessionData = [
                'user_id'     => $user['id'],
                'username'    => $user['username'],
                'email'       => $user['email'],
                'isLoggedIn'  => true
            ];

            $this->session->set($sessionData);

            return redirect()->to('/dashboard')->with('success', 'Login berhasil!');
        } else {
            return redirect()->back()->withInput()->with('error', 'Email atau password salah');
        }
    }

    // ==================== LOGOUT ====================
    
    /**
     * Proses logout user
     */
    public function logout()
    {
        // Destroy semua session
        $this->session->destroy();

        return redirect()->to('/login')->with('success', 'Logout berhasil');
    }
}