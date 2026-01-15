<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\AdminModel;

class AdminController extends BaseController
{
    protected $adminModel;

    public function __construct()
    {
        $this->adminModel = new AdminModel();
    }

    public function index()
    {
        $admin = $this->adminModel->getAllAdmin();

        $data = [
            'admin' => $admin
        ];
        return view('admin/mimin/index', $data);
    }
    public function create()
    {
        return view('admin/mimin/create');
    }
    public function store()
    {
        $this->adminModel->insert([
            'nama_admin' => $this->request->getPost('nama_admin'),
            'username'   => $this->request->getPost('username'),
            'password'   => password_hash(
                $this->request->getPost('password'),
                PASSWORD_DEFAULT
            ),
            'role'   => $this->request->getPost('role'),
            'status' => 'aktif'
        ]);

        return redirect()->to('admin/mimin');
    }

    public function update($id)
    {
        $data = [
            'nama_admin' => $this->request->getPost('nama_admin'),
            'username'   => $this->request->getPost('username'),
            'role'       => $this->request->getPost('role'),
            'status'     => $this->request->getPost('status'),
        ];

        if ($this->request->getPost('password')) {
            $data['password'] = password_hash(
                $this->request->getPost('password'),
                PASSWORD_DEFAULT
            );
        }

        $this->adminModel->update($id, $data);

        return redirect()->to('admin/mimin')
        ->with('success', 'Data admin berhasil diperbarui');
    }
    public function edit($id)
    {
        $admin = $this->adminModel->find($id);

        if (!$admin) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Admin tidak ditemukan');
        }

        return view('admin/mimin/edit', [
            'admin' => $admin
        ]);
    }
    public function delete($id)
    {
        $this->adminModel->update($id, [
            'status' => 'nonaktif'
        ]);

        return redirect()->back();
    }
    public function hash()
    {
        echo password_hash('admin123', PASSWORD_DEFAULT);
    }
    
}
