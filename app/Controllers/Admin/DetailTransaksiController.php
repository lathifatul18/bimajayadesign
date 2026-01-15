<?php

namespace App\Controllers\Admin; 

use App\Controllers\BaseController;
use App\Models\DetailTransaksiModel;
use App\Models\ProdukModel;
use App\Models\TransaksiModel; 

class DetailTransaksiController extends BaseController
{
    public function store()
    {
        $detailModel    = new DetailTransaksiModel();
        $produkModel    = new ProdukModel();
        $transaksiModel = new TransaksiModel();

        $id_transaksi = $this->request->getPost('id_transaksi');
        $id_produk    = $this->request->getPost('id_produk');
        $jumlah       = $this->request->getPost('jumlah');

        $produk = $produkModel->find($id_produk);

        if (!$produk) {
            return redirect()->back()->with('error', 'Produk tidak ditemukan');
        }

        $subtotal = $produk['harga'] * $jumlah;

        $detailModel->insert([
            'id_transaksi' => $id_transaksi,
            'id_produk'    => $id_produk,
            'jumlah'       => $jumlah,
            'harga_satuan' => $produk['harga'],
            'subtotal'     => $subtotal
        ]);

        $totalBaru = $detailModel->getTotal($id_transaksi);

        $transaksiModel->update($id_transaksi, [
            'total_harga' => $totalBaru
        ]);

        return redirect()->to(base_url('admin/transaksi/detail_transaksi/' . $id_transaksi))
                         ->with('success', 'Produk berhasil ditambahkan');
    }
}