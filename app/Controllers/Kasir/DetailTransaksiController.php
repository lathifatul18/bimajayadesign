<?php

namespace App\Controllers\Kasir;

use App\Controllers\BaseController;
use App\Models\DetailTransaksiModel;
use App\Models\ProdukModel;
use App\Models\TransaksiModel;

class DetailTransaksiController extends BaseController
{
    public function store()
    {
        $id_transaksi = $this->request->getPost('id_transaksi');
        $id_produk    = $this->request->getPost('id_produk');
        $jumlah       = (int) $this->request->getPost('jumlah');

        $produkModel = new \App\Models\ProdukModel();
        $produk = $produkModel->find($id_produk);
        

        if (!$produk) {
            return redirect()->back()->with('error', 'Produk tidak ditemukan');
        }

        $detailModel = new \App\Models\DetailTransaksiModel();
        $detailModel->insert([
            'id_transaksi' => $id_transaksi,
            'id_produk'    => $id_produk,
            'jumlah'       => $jumlah,
            'harga_satuan' => $produk['harga'],
            'subtotal'     => $produk['harga'] * $jumlah
        ]);

        $transaksiModel = new \App\Models\TransaksiModel();
 
        $totalSekarang = $detailModel->where('id_transaksi', $id_transaksi)->selectSum('subtotal')->get()->getRow()->subtotal;

        $transaksiModel->update($id_transaksi, ['total_harga' => $totalSekarang]);

        return redirect()->back()->with('success', 'Produk berhasil ditambahkan');
    }
}
