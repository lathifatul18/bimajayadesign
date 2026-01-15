<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\KasirModel;

class KasirController extends BaseController
{
    protected $kasirModel;

    public function __construct()
    {
        $this->kasirModel = new KasirModel();
    }

    // List semua kasir
    public function index()
    {
        $kasir = $this->kasirModel->getAllKasir();

        return view('admin/kasir/index', ['kasir' => $kasir]);
    }

    // Form tambah kasir
    public function create()
    {
        return view('admin/kasir/create');
    }

    // Simpan kasir baru
    public function store()
    {
        // Validasi
        if(!$this->validate([
            'nama_kasir' => 'required',
            'username'   => 'required|is_unique[kasir.username]',
            'password'   => 'required|min_length[6]',
            'no_telp'    => 'required',
            'status'     => 'required'
        ])) {
            return redirect()->back()->withInput()->with('validation', $this->validator);
        }

        $this->kasirModel->insert([
            'nama_kasir' => $this->request->getPost('nama_kasir'),
            'username'   => $this->request->getPost('username'),
            'password'   => password_hash($this->request->getPost('password'), PASSWORD_DEFAULT),
            'no_telp'    => $this->request->getPost('no_telp'),
            'status'     => $this->request->getPost('status')
        ]);

        return redirect()->to('/admin/kasir')->with('success', 'Kasir berhasil ditambahkan');
    }

    // Form edit kasir
    public function edit($id)
    {
        $kasir = $this->kasirModel->find($id);

        if(!$kasir) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Kasir tidak ditemukan');
        }

        return view('admin/kasir/edit', ['kasir' => $kasir]);
    }

    // Update kasir
    public function update($id)
    {
        $kasir = $this->kasirModel->find($id);
        if(!$kasir) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Kasir tidak ditemukan');
        }

        // Validasi (username unik, kecuali username sendiri)
        $rules = [
            'nama_kasir' => 'required',
            'username'   => 'required|is_unique[kasir.username,id_kasir,'.$id.']',
            'no_telp'    => 'required',
            'status'     => 'required'
        ];

        // Password opsional di edit
        if($this->request->getPost('password')) {
            $rules['password'] = 'min_length[6]';
        }

        if(!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('validation', $this->validator);
        }

        $data = [
            'nama_kasir' => $this->request->getPost('nama_kasir'),
            'username'   => $this->request->getPost('username'),
            'no_telp'    => $this->request->getPost('no_telp'),
            'status'     => $this->request->getPost('status')
        ];

        if($this->request->getPost('password')) {
            $data['password'] = password_hash($this->request->getPost('password'), PASSWORD_DEFAULT);
        }

        $this->kasirModel->update($id, $data);

        return redirect()->to('/admin/kasir')->with('success', 'Kasir berhasil diperbarui');
    }

    // Hapus kasir
    public function delete($id)
    {
        $kasir = $this->kasirModel->find($id);
        if(!$kasir) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Kasir tidak ditemukan');
        }

        $this->kasirModel->delete($id);

        return redirect()->to('/admin/kasir')->with('success', 'Kasir berhasil dihapus');
    }
}
