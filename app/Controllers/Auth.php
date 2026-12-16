<?php

namespace App\Controllers;

use App\Models\UserModel;

class Auth extends BaseController
{
    protected UserModel $userModel;

    public function __construct()
    {
        $this->userModel = new UserModel();
    }

    /**
     * Halaman Login
     */
    public function login()
    {
        if (session()->get('logged_in')) {
            return redirect()->to(base_url('dashboard'));
        }

        return view('auth/login', [
            'title' => 'Login Sistem Inventaris',
        ]);
    }

    /**
     * Proses Login POST
     */
    public function attemptLogin()
    {
        $email    = trim((string) $this->request->getPost('email'));
        $password = (string) $this->request->getPost('password');

        if (empty($email) || empty($password)) {
            session()->setFlashdata('error', 'Email dan password wajib diisi.');
            return redirect()->back()->withInput();
        }

        $user = $this->userModel->getByEmail($email);

        if (! $user || ! password_verify($password, $user['password'])) {
            session()->setFlashdata('error', 'Email atau kata sandi yang Anda masukkan salah.');
            return redirect()->back()->withInput();
        }

        // Regenerasi session ID untuk mencegah session fixation
        session()->regenerate();

        // Simpan data login ke session
        session()->set([
            'id_user'   => $user['id_user'],
            'nama'      => $user['nama'],
            'email'     => $user['email'],
            'role'      => $user['role'],
            'logged_in' => true,
        ]);

        session()->setFlashdata('success', 'Selamat datang kembali, ' . esc($user['nama']) . '!');
        return redirect()->to(base_url('dashboard'));
    }

    /**
     * Logout
     */
    public function logout()
    {
        session()->destroy();
        return redirect()->to(base_url('login'))->with('success', 'Anda telah berhasil keluar.');
    }
}

