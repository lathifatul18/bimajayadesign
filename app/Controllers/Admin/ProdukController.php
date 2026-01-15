<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\ProdukModel;
use App\Models\SupplierModel;


class ProdukController extends BaseController
{
    protected $produkModel;
    protected $supplierModel;

    public function __construct()
    {
        $this->produkModel = new ProdukModel();
        $this->supplierModel = new SupplierModel();
    }

    public function index()
    {
        $produk = $this->produkModel->getAllProduk();

        $data = [
            'produk' => $produk
        ];
        return view('admin/produk/index', $data);
    }
    public function create()
    {
        $supplierModel = new SupplierModel();
        return view('admin/produk/create', [
        'supplier' => $supplierModel->findAll()
    ]);
    }

    public function store() 
    {
        $rules = [
            'nama_produk' => [
                'rules'  => 'required|min_length[3]',
                'errors' => [
                    'required'   => 'Nama produk wajib diisi',
                    'min_length' => 'Nama produk minimal 3 karakter'
                ]
            ],
            'kategori' => [
                'rules'  => 'required',
                'errors' => [
                    'required' => 'Kategori wajib diisi'
                ]
            ],
            'harga' => [
                'rules'  => 'required|numeric|greater_than[0]',
                'errors' => [
                    'required'      => 'Harga wajib diisi',
                    'numeric'       => 'Harga harus berupa angka',
                    'greater_than'  => 'Harga harus lebih dari 0'
                ]
            ],
            'stok' => [
                'rules'  => 'required|integer|greater_than_equal_to[0]',
                'errors' => [
                    'required' => 'Stok wajib diisi',
                    'integer'  => 'Stok harus berupa angka bulat',
                    'greater_than_equal_to' => 'Stok tidak boleh negatif'
                ]
            ],
            'id_supplier' => [
                'rules'  => 'required',
                'errors' => [
                    'required' => 'Supplier wajib dipilih'
                ]
            ],
            'satuan' => [
                'rules'  => 'required',
                'errors' => [
                    'required' => 'Satuan wajib diisi'
                ]
            ]
        ];

        if (! $this->validate($rules)) {
            return redirect()
                ->back()
                ->withInput()
                ->with('validation', $this->validator);
        }

        $this->produkModel->insert([
            'nama_produk' => $this->request->getPost('nama_produk'),
            'kategori'    => $this->request->getPost('kategori'),
            'harga'       => $this->request->getPost('harga'),
            'stok'        => $this->request->getPost('stok'),
            'id_supplier' => $this->request->getPost('id_supplier'),
            'satuan'      => $this->request->getPost('satuan'),
        ]);

        return redirect()->to('/admin/produk')->with('success', 'Produk berhasil ditambahkan');
    }
    public function edit($id)
    {
        $produk = $this->produkModel->find($id);

        if (!$produk) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Produk tidak ditemukan');
        }

        $supplierModel = new SupplierModel();

        return view('admin/produk/edit', [
            'produk' => $produk,
            'supplier' => $supplierModel->findAll()
        ]);
    }

    public function update($id)
    {
        $this->produkModel->update($id, [
            'nama_produk' => $this->request->getPost('nama_produk'),
            'kategori'    => $this->request->getPost('kategori'),
            'harga'       => $this->request->getPost('harga'),
            'stok'        => $this->request->getPost('stok'),
            'id_supplier' => $this->request->getPost('id_supplier'),
            'satuan'      => $this->request->getPost('satuan'),
        ]);

        return redirect()->to('/admin/produk')
            ->with('success', 'Produk berhasil diperbarui');
    }
    public function delete($id)
    {
        $produk = $this->produkModel->find($id);

        if (! $produk) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Produk tidak ditemukan');
        }

        $this->produkModel->delete($id);

        return redirect()->to('/admin/produk')
            ->with('success', 'Produk berhasil dihapus');
    }
    public function search()
    {
        $keyword = $this->request->getGet('q');

        $produk = $this->produkModel
            ->like('nama_produk', $keyword)
            ->findAll(10);

        $result = [];
        foreach ($produk as $p) {
            $result[] = [
                'id'   => $p['id_produk'],
                'text' => $p['nama_produk'] . ' - Rp ' . number_format($p['harga'])
            ];
        }

        return $this->response->setJSON($result);
    }
}
