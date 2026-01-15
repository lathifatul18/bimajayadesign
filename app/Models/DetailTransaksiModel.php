<?php

namespace App\Models;

use CodeIgniter\Model;

class DetailTransaksiModel extends Model
{
    protected $table = 'detail_transaksi';
    protected $primaryKey = 'id_detail';
    protected $allowedFields = [
        'id_transaksi',
        'id_produk',
        'jumlah',
        'harga_satuan',
        'subtotal'
    ];

    public function getByTransaksi($id)
    {
        return $this->select('detail_transaksi.*, produk.nama_produk')
            ->join('produk', 'produk.id_produk = detail_transaksi.id_produk')
            ->where('id_transaksi', $id)
            ->findAll();
    }

    public function getTotal($id)
    {
        return $this->where('id_transaksi', $id)
            ->selectSum('subtotal')
            ->first()['subtotal'] ?? 0;
    }

}
