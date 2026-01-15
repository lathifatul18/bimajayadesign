<?php

namespace App\Models;

use CodeIgniter\Model;

class ProdukModel extends Model
{
    protected $table = 'produk';
    protected $primaryKey = 'id_produk';
    protected $allowedFields = ['nama_produk', 'kategori', 'harga', 'stok', 'id_supplier', 'satuan'];
    protected $useTimestamps = true;
    
    public function getAllProduk()
    {
        return $this->select('produk.*, supplier.nama_supplier')
                    ->join('supplier', 'supplier.id_supplier = produk.id_supplier', 'left')
                    ->findAll();
    }
    
}

