<?php

namespace App\Controllers\Kasir;

use App\Controllers\BaseController;
use App\Models\ProdukModel;

class ProdukController extends BaseController
{
    public function index()
    {
        $produkModel = new ProdukModel();

        $data['produk'] = $produkModel
            ->select('produk.*, supplier.nama_supplier')
            ->join('supplier', 'supplier.id_supplier = produk.id_supplier', 'left')
            ->findAll();

        return view('kasir/produk/index', $data);
    }
}
