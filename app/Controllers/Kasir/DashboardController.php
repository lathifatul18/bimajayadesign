<?php

namespace App\Controllers\Kasir;

use App\Controllers\BaseController;
use App\Models\ProdukModel;
use App\Models\TransaksiModel;

class DashboardController extends BaseController
{
    protected $produkModel;
    public function __construct()
    {
        $this->transaksiModel = new TransaksiModel();
        $this->produkModel = new ProdukModel();
    }
    public function index()
    {
        $totalProduk = $this->produkModel->countAllResults();
        $totalTransaksiHariIni = $this->transaksiModel
            ->where("DATE(tanggal_transaksi) = CURDATE()", null, false)
            ->countAllResults();

        return view('kasir/dashboard/index', [
            'totalTransaksiHariIni' => $totalTransaksiHariIni,
            'totalProduk' => $totalProduk,
        ]);
    }
}
