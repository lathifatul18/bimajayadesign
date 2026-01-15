<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\ProdukModel;
use App\Models\SupplierModel;
use App\Models\TransaksiModel;
use App\Models\KasirModel;
use App\Models\AdminModel;

class SearchController extends BaseController
{
    public function index()
    {
        $q = trim($this->request->getGet('q'));

        if ($q === '') {
            return redirect()->to('/admin/dashboard');
        }

        $data = [
            'keyword' => $q,

            'produk' => (new ProdukModel())
                ->like('nama_produk', $q)
                ->findAll(10),

            'supplier' => (new SupplierModel())
                ->like('nama_supplier', $q)
                ->findAll(10),

            'transaksi' => (new TransaksiModel())
                ->groupStart()
                    ->like('kode_transaksi', $q)
                ->groupEnd()
                ->findAll(10),

            'kasir' => (new KasirModel())
                ->like('nama_kasir', $q)
                ->findAll(10),

            'admin' => (new AdminModel())
                ->like('nama_admin', $q)
                ->findAll(10),
        ];

        return view('admin/search/index', $data);
    }
}
