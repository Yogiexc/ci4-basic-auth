<?php

namespace App\Controllers;

class DashboardController extends BaseController
{
    protected $session;

    public function __construct()
    {
        $this->session = session();
    }

    /**
     * Halaman dashboard (hanya bisa diakses kalau sudah login)
     */
    public function index()
    {
        // Cek apakah user sudah login
        if (!$this->session->get('isLoggedIn')) {
            return redirect()->to('/login')->with('error', 'Anda harus login dulu');
        }

        // Ambil data user dari session
        $data = [
            'username' => $this->session->get('username'),
            'email'    => $this->session->get('email')
        ];

        return view('dashboard', $data);
    }
}