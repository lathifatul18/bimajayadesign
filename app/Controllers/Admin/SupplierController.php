<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\SupplierModel;

class SupplierController extends BaseController
{
    protected $supplierModel;

    public function __construct()
    {
        $this->supplierModel = new SupplierModel();
    }

    public function index()
    {
        $supplier = $this->supplierModel->getAllSupplier();

        $data = [
            'supplier' => $supplier
        ];
        return view('admin/supplier/index', $data);
    }
    public function create()
    {
        return view('admin/supplier/create');
    }
    public function store()
    {
        $this->supplierModel->insert([
            'nama_supplier'   => $this->request->getPost('nama_supplier'),
            'alamat'          => $this->request->getPost('alamat'),
            'no_telp'         => $this->request->getPost('no_telp'),
            'barang_diterima' => $this->request->getPost('barang_diterima'),
            'jumlah'          => $this->request->getPost('jumlah')
        ]);

        return redirect()->to(base_url('admin/supplier'));
    }
    public function edit($id)
    {
        return view('admin/supplier/edit', [
            'supplier' => $this->supplierModel->find($id)
        ]);
    }

    public function update($id)
    {
        $this->supplierModel->update($id, [
            'nama_supplier'   => $this->request->getPost('nama_supplier'),
            'alamat'          => $this->request->getPost('alamat'),
            'no_telp'         => $this->request->getPost('no_telp'),
            'barang_diterima' => $this->request->getPost('barang_diterima'),
            'jumlah'          => $this->request->getPost('jumlah'),
        ]);

        return redirect()->to('admin/supplier')
            ->with('success', 'Supplier berhasil diperbarui');
    }

    public function delete($id)
    {
        $produkModel = new \App\Models\ProdukModel();

        $dipakai = $produkModel
            ->where('id_supplier', $id)
            ->countAllResults();

        if ($dipakai > 0) {
            return redirect()->back()->with(
                'error',
                'Supplier tidak dapat dihapus karena masih digunakan oleh produk'
            );
        }

        $this->supplierModel->delete($id);

        return redirect()->back()->with('success', 'Supplier berhasil dihapus');
    }
}
