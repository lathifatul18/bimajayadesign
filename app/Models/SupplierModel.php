<?php

namespace App\Models;

use CodeIgniter\Model;

class SupplierModel extends Model
{
    protected $table = 'supplier';
    protected $primaryKey = 'id_supplier';
    protected $allowedFields = ['nama_supplier', 'alamat', 'no_telp', 'barang_diterima', 'jumlah', 'email'];
    public function getAllSupplier()
    {
        return $this->findAll();
    }
}

