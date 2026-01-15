<?php

namespace App\Controllers\Kasir;

use App\Controllers\BaseController;
use App\Models\TransaksiModel;
use App\Models\ProdukModel;
use App\Models\DetailTransaksiModel;

class TransaksiController extends BaseController
{
    protected $transaksiModel;
    protected $produkModel;
    protected $detailModel;

    public function __construct()
    {
        $this->transaksiModel = new TransaksiModel();
        $this->produkModel    = new ProdukModel();
        $this->detailModel    = new DetailTransaksiModel();
    }

    public function index()
    {
        $data['transaksi'] = $this->transaksiModel
            ->select('transaksi.*, admin.nama_admin as nama_kasir')
            ->join('admin', 'admin.id_admin = transaksi.id_admin')
            ->orderBy('id_transaksi', 'DESC')
            ->findAll();

        return view('kasir/transaksi/index', $data);
    }

    public function create()
    {
        return view('kasir/transaksi/create');
    }

    public function store()
    {
        $model = new \App\Models\TransaksiModel();

        $idAdmin = session()->get('id_admin'); 
        
        if (!$idAdmin) {
            return redirect()->to('/login')->with('error', 'Session login hilang');
        }

        $data = [
            'kode_transaksi'    => $model->generateKodeTransaksi(),
            'id_admin'          => $idAdmin,
            'tanggal_transaksi' => date('Y-m-d H:i:s'),
            'metode_pembayaran' => $this->request->getPost('metode_pembayaran'),
            'catatan'           => $this->request->getPost('catatan'),
            'total_harga'       => 0,
            'status_transaksi'  => 'draft'
        ];

        $model->insert($data);

        $id_transaksi = $model->getInsertID();

        return redirect()->to(base_url('kasir/transaksi/detail_transaksi/' . $id_transaksi));
    }
    public function detail_transaksi($id)
    {
        $transaksi = $this->transaksiModel->getDetailTransaksi($id);

        if (!$transaksi || $transaksi['id_admin'] != session()->get('id_admin')) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException("Transaksi tidak ditemukan.");
        }

        $data = [
            'transaksi' => $transaksi,
            'produk'    => $this->produkModel->findAll(),
            'detail'    => $this->detailModel->getByTransaksi($id),
            'total'     => $transaksi['total_harga'] // Pastikan baris ini ada dan tidak typo
        ];

        return view('kasir/transaksi/detail_transaksi', $data);
    }
    public function selesai($id)
    {
        $detail = $this->detailModel->getByTransaksi($id);

        if (empty($detail)) {
            return redirect()->back()->with('error', 'Belum ada item');
        }

        foreach ($detail as $d) {
            $this->produkModel
                ->where('id_produk', $d['id_produk'])
                ->decrement('stok', (int) $d['jumlah']);
        }

        $this->transaksiModel->update($id, ['status_transaksi' => 'selesai']);

        return redirect()->to(base_url('kasir/transaksi/struk/' . $id));
    }

    public function struk($id)
    {
        return view('kasir/transaksi/struk', [
            'transaksi' => $this->transaksiModel->find($id),
            'detail'    => $this->detailModel->getByTransaksi($id)
        ]);
    }
    public function hapus_item($id_transaksi, $id_detail)
    {
        $this->detailModel->delete($id_detail);

        $semua_item = $this->detailModel->where('id_transaksi', $id_transaksi)->findAll();
        $totalBaru = 0;
        foreach ($semua_item as $item) {
            $totalBaru += $item['subtotal'];
        }

        $this->transaksiModel->update($id_transaksi, [
            'total_harga' => $totalBaru
        ]);

        return redirect()->to(base_url('kasir/transaksi/detail_transaksi/' . $id_transaksi))
                        ->with('success', 'Item berhasil dihapus');
    }
    public function batal($id)
    {
        $transaksi = $this->transaksiModel->find($id);
        
        if ($transaksi) {
            $this->detailModel->where('id_transaksi', $id)->delete();
 
            $this->transaksiModel->delete($id);
            
            return redirect()->to(base_url('kasir/transaksi'))->with('success', 'Transaksi dibatalkan dan dihapus.');
        }

        return redirect()->to(base_url('kasir/transaksi'))->with('error', 'Transaksi tidak ditemukan.');
    }
}
