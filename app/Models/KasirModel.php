<?php

namespace App\Models;

use CodeIgniter\Model;

class KasirModel extends Model
{
    protected $table = 'kasir';
    protected $primaryKey = 'id_kasir';
    protected $allowedFields = ['nama_kasir', 'username', 'password', 'no_telp', 'status'];
    public function getAllKasir()
    {
        return $this->findAll();
    }
}

