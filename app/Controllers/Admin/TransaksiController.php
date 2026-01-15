<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\TransaksiModel;
use App\Models\KasirModel;
use App\Models\ProdukModel;
use App\Models\DetailTransaksiModel;

class TransaksiController extends BaseController
{
    protected $transaksiModel;
    protected $produkModel;
    protected $detailModel;

    public function __construct()
    {
        $this->transaksiModel  = new TransaksiModel();
        $this->produkModel     = new ProdukModel();
        $this->detailModel     = new DetailTransaksiModel();
    }

    // ================= INDEX =================
    public function index()
    {
        return view('admin/transaksi/index', [
            'transaksi' => $this->transaksiModel->getAllTransaksi()
        ]);
    }
    // ================= CREATE =================
    public function create()
    {
        return view('admin/transaksi/create');
    }

    // ================= STORE =================
    public function store()
    {
        $idAdmin = session()->get('id_admin');

        if (!$idAdmin) {
            return redirect()->to('/login')->with('error', 'Sesi login tidak valid.');
        }

        $metode = $this->request->getPost('metode_pembayaran');
        $catatan = $this->request->getPost('catatan');

        $data = [
            'kode_transaksi'    => $this->transaksiModel->generateKodeTransaksi(),
            'id_admin'          => $idAdmin,
            'tanggal_transaksi' => date('Y-m-d H:i:s'),
            'metode_pembayaran' => $metode,
            'catatan'           => $catatan,
            'total_harga'       => 0,
            'status_transaksi'  => 'draft'
        ];

        if ($this->transaksiModel->insert($data)) {
            // Ambil ID yang baru saja dibuat
            $id_transaksi = $this->transaksiModel->getInsertID();

            return redirect()->to(base_url('admin/transaksi/detail_transaksi/' . $id_transaksi));
        } else {
            return redirect()->back()->with('error', 'Gagal membuat transaksi.');
        }
    }
    // ================= DETAIL =================
    public function detail_transaksi($id)
    {
        $transaksi = $this->transaksiModel->getDetailTransaksi($id);

        if (!$transaksi) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Transaksi tidak ditemukan');
        }
        return view('admin/transaksi/detail_transaksi', [
            'transaksi'       => $transaksi,
            'produk'          => $this->produkModel->findAll(),
            'detail'          => $this->detailModel->getByTransaksi($id)
        ]);
    }
    public function selesai($id)
    {
        $transaksi = $this->transaksiModel->find($id);

        if (!$transaksi || $transaksi['status_transaksi'] === 'selesai') {
            return redirect()->back();
        }

        $detail = $this->detailModel->getByTransaksi($id);

        if (empty($detail)) {
            return redirect()->back()->with('error', 'Transaksi belum memiliki item');
        }

        foreach ($detail as $d) {
            $this->produkModel
                ->where('id_produk', $d['id_produk'])
                ->decrement('stok', (int)$d['jumlah']);
        }

        $this->transaksiModel->update($id, [
            'status_transaksi' => 'selesai'
        ]);

        return redirect()->to('admin/transaksi/struk/' . $id);
    }
    public function preview($id)
    {
        $transaksi = $this->transaksiModel->getDetailTransaksi($id);

        if (!$transaksi) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Transaksi tidak ditemukan');
        }

        if ($transaksi['status_transaksi'] !== 'selesai') {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Transaksi belum selesai');
        }

        $detail = $this->detailModel->getByTransaksi($id);

        return view('admin/transaksi/struk', [
            'transaksi' => $transaksi,
            'detail'    => $detail
        ]);
    }
    public function struk($id)
    {
        $transaksi = $this->transaksiModel->find($id);

        if (!$transaksi) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $detail = $this->detailModel->getByTransaksi($id);

        return view('admin/transaksi/struk', [
            'transaksi' => $transaksi,
            'detail'    => $detail
        ]);
    }
    public function delete($id)
    {
        $transaksi = $this->transaksiModel->find($id);
        
        if (!$transaksi) {
            return redirect()->back()->with('error', 'Transaksi tidak ditemukan.');
        }
        if ($transaksi['status_transaksi'] === 'selesai') {
            $items = $this->detailModel->where('id_transaksi', $id)->findAll();

            foreach ($items as $item) {
                $this->produkModel
                    ->where('id_produk', $item['id_produk'])
                    ->increment('stok', (int)$item['jumlah']);
            }
        }
        $this->detailModel->where('id_transaksi', $id)->delete();

        $this->transaksiModel->delete($id);

        return redirect()->to(base_url('admin/transaksi'))->with('success', 'Transaksi dibatalkan dan stok telah dikembalikan.');
    }
}
