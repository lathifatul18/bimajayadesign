<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\ProdukModel;
use App\Models\TransaksiModel;
use App\Models\DetailTransaksiModel;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class DashboardController extends BaseController
{
    protected $transaksiModel;
    protected $produkModel;
    protected $detailModel;

    public function __construct()
    {
        $this->transaksiModel = new TransaksiModel();
        $this->produkModel = new ProdukModel();
        $this->detailModel = new DetailTransaksiModel();
    }

    public function index()
    {
        $role = session()->get('role');
        $data = [];

        // Statistik umum
        $data['produkMenipis'] = $this->produkModel
            ->where('stok <=', 5)
            ->findAll();

        $data['transaksiTerbaru'] = $this->transaksiModel
            ->orderBy('tanggal_transaksi', 'DESC')
            ->limit(5)
            ->findAll();

        $data['totalTransaksiHariIni'] = $this->transaksiModel
            ->where("DATE(tanggal_transaksi) = CURDATE()", null, false)
            ->countAllResults();

        // Mingguan
        $weekStart = date('Y-m-d', strtotime('monday this week'));
        $weekEnd   = date('Y-m-d', strtotime('sunday this week'));
        $transaksiMingguan = $this->transaksiModel->getWeeklyReport($weekStart, $weekEnd);

        $data['totalTransaksiMingguan'] = count($transaksiMingguan);
        $data['totalOmzetMingguan'] = array_sum(array_column($transaksiMingguan, 'total_harga'));
        $data['transaksiMingguan'] = $transaksiMingguan;
        $data['weekStart'] = $weekStart;
        $data['weekEnd']   = $weekEnd;

        $data['totalProduk'] = $this->produkModel->countAll();

        if ($role === 'kasir') {
            // Kasir hanya lihat widget terbatas
            return view('admin/dashboard/kasir_dashboard', [
                'totalTransaksiHariIni' => $data['totalTransaksiHariIni'],
                'produkMenipis' => $data['produkMenipis'],
                'transaksiTerbaru' => $data['transaksiTerbaru'],
            ]);
        }

        // Admin lihat semua
        // Produk terlaris
        $data['produkTerlaris'] = $this->detailModel
            ->select('produk.nama_produk, SUM(detail_transaksi.jumlah) as total_terjual')
            ->join('produk', 'produk.id_produk = detail_transaksi.id_produk')
            ->groupBy('detail_transaksi.id_produk')
            ->orderBy('total_terjual', 'DESC')
            ->limit(5)
            ->findAll();

        return view('admin/dashboard/index', $data);
    }

    public function laporanMingguan()
    {
        // Hanya admin yang bisa akses
        if(session()->get('role') !== 'admin'){
            return redirect()->to('/admin/dashboard')->with('error', 'Anda tidak memiliki akses laporan.');
        }

        $start = $this->request->getGet('start') ?? date('Y-m-d', strtotime('monday this week'));
        $end   = $this->request->getGet('end') ?? date('Y-m-d', strtotime('sunday this week'));

        $transaksi = $this->transaksiModel->getWeeklyReport($start, $end);

        return view('admin/dashboard/laporan', [
            'transaksi'       => $transaksi,
            'weekStart'       => $start,
            'weekEnd'         => $end,
            'totalTransaksi'  => count($transaksi),
            'totalOmzet'      => array_sum(array_column($transaksi, 'total_harga'))
        ]);
    }

    public function exportExcel()
    {
        // Hanya admin yang bisa export
        if(session()->get('role') !== 'admin'){
            return redirect()->to('/admin/dashboard')->with('error', 'Anda tidak memiliki akses export.');
        }

        $start = $this->request->getGet('start') ?? date('Y-m-d', strtotime('monday this week'));
        $end   = $this->request->getGet('end') ?? date('Y-m-d', strtotime('sunday this week'));

        $transaksi = $this->transaksiModel->getWeeklyReport($start, $end);

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        $sheet->setCellValue('A1', 'No');
        $sheet->setCellValue('B1', 'Kode Transaksi');
        $sheet->setCellValue('C1', 'Tanggal');
        $sheet->setCellValue('D1', 'Kasir');
        $sheet->setCellValue('E1', 'Total');
        $sheet->setCellValue('F1', 'Metode Pembayaran');

        $row = 2;
        $no = 1;
        foreach ($transaksi as $t) {
            $sheet->setCellValue('A'.$row, $no++);
            $sheet->setCellValue('B'.$row, $t['kode_transaksi']);
            $sheet->setCellValue('C'.$row, $t['tanggal_transaksi']);
            $sheet->setCellValue('D'.$row, $t['kasir']);
            $sheet->setCellValue('E'.$row, $t['total_harga']);
            $sheet->setCellValue('F'.$row, $t['metode_pembayaran']);
            $row++;
        }

        $writer = new Xlsx($spreadsheet);
        $filename = "Laporan_{$start}_sd_{$end}.xlsx";

        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment;filename="'. $filename .'"');
        header('Cache-Control: max-age=0');

        $writer->save('php://output');
        exit;
    }
}
