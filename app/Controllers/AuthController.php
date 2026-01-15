<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\AdminModel;

class AuthController extends BaseController
{
    public function login()
    {
        if (session()->get('isLoggedIn')) {
        session()->setFlashdata(
            'error',
            'Sesi login Anda masih aktif. Silakan logout terlebih dahulu.'
        );

        return session()->get('role') === 'kasir'
            ? redirect()->to('/kasir/dashboard')
            : redirect()->to('/admin/dashboard');
    }

    return view('auth/login');
    }

    public function attempt()
    {
        $username = $this->request->getPost('username');
        $password = $this->request->getPost('password');

        if (!$username || !$password) {
            return redirect()->back()->with('error', 'Username dan password wajib diisi');
        }

        $adminModel = new AdminModel();

        $user = $adminModel
            ->where('username', $username)
            ->where('status', 'aktif')
            ->first();

        if (!$user) {
            return redirect()->back()->with('error', 'Akun tidak ditemukan atau nonaktif');
        }

        if (!password_verify($password, $user['password'])) {
            return redirect()->back()->with('error', 'Password salah');
        }

        session()->set([
            'isLoggedIn' => true,
            'id_admin'   => $user['id_admin'],
            'nama'       => $user['nama_admin'],
            'username'   => $user['username'],
            'role'       => $user['role'], // admin | kasir
        ]);

        return $user['role'] === 'kasir'
            ? redirect()->to('/kasir/dashboard')
            : redirect()->to('/admin/dashboard');
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to('/login');
    }
}
