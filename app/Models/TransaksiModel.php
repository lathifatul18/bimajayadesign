<?php

namespace App\Models;

use CodeIgniter\Model;

class TransaksiModel extends Model
{
    protected $table = 'transaksi';
    protected $primaryKey = 'id_transaksi';
    protected $allowedFields = ['kode_transaksi', 'id_admin', 'tanggal_transaksi', 'total_harga', 'metode_pembayaran', 'catatan', 'status_transaksi'];
    public function getAllTransaksi()
    {
        return $this->select('transaksi.*, admin.nama_admin')
            ->join('admin', 'admin.id_admin = transaksi.id_admin', 'left')
            ->orderBy('transaksi.id_transaksi', 'DESC')
            ->findAll();
    }

    public function generateKodeTransaksi()
    {
        $today = date('Ymd');

        $last = $this->select('kode_transaksi')
            ->like('kode_transaksi', "TRX-$today-", 'after')
            ->orderBy('kode_transaksi', 'DESC')
            ->first();

        if ($last) {
            $number = substr($last['kode_transaksi'], -4);
            $newNumber = str_pad($number + 1, 4, '0', STR_PAD_LEFT);
        } else {
            $newNumber = '0001';
        }

        return "TRX-$today-$newNumber";
    }
    public function getDetailTransaksi($id)
    {
        return $this->select('transaksi.*, admin.nama_admin')
            ->join('admin', 'admin.id_admin = transaksi.id_admin', 'left')
            ->where('transaksi.id_transaksi', $id)
            ->first();
    }
    public function getWeeklyReport($start, $end)
    {
        return $this->select('transaksi.*, admin.nama_admin AS kasir')
            ->join('admin', 'admin.id_admin = transaksi.id_admin', 'left')
            ->where('DATE(tanggal_transaksi) >=', $start)
            ->where('DATE(tanggal_transaksi) <=', $end)
            ->orderBy('tanggal_transaksi', 'ASC')
            ->findAll();
    }
}