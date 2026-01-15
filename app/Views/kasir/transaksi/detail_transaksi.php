<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="page-header mb-3 d-flex justify-content-between align-items-center">
    <div>
        <h4 class="mb-0">Detail Transaksi</h4>
    </div>
    <div class="text-right">
        <small class="text-muted d-block">Tanggal: <?= date('d/m/Y H:i', strtotime($transaksi['tanggal_transaksi'])) ?></small>
    </div>
</div>
    


<?php if (session()->getFlashdata('error')) : ?>
    <div class="alert alert-danger"><?= session()->getFlashdata('error') ?></div>
<?php endif ?>
<?php if (session()->getFlashdata('success')) : ?>
    <div class="alert alert-success"><?= session()->getFlashdata('success') ?></div>
<?php endif ?>

<div class="card mb-3">
    <div class="card-header"><b>Tambah Produk</b></div>
    <div class="card-body">
        <form action="<?= base_url('kasir/detail_transaksi/store') ?>" method="post">
            <?= csrf_field() ?>
            <input type="hidden" name="id_transaksi" value="<?= $transaksi['id_transaksi'] ?>">

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label font-weight-bold">Nama Produk</label>
                    <select name="id_produk" class="form-control" required>
                        <option value="" disabled selected>-- Pilih Produk --</option>
                        <?php foreach ($produk as $p): ?>
                            <option value="<?= $p['id_produk'] ?>">
                                <?= $p['nama_produk'] ?> | Stok: <?= $p['stok'] ?> | Rp <?= number_format($p['harga'], 0, ',', '.') ?>
                            </option>
                        <?php endforeach ?>
                    </select>
                </div>

                <div class="col-md-3 mb-3">
                    <label class="form-label font-weight-bold">Jumlah Beli</label>
                    <input type="number" name="jumlah" min="1" class="form-control" placeholder="Masukan angka..." required>
                </div>

                <div class="col-md-3 mb-3 d-flex align-items-end">
                    <button type="submit" class="btn btn-success btn-block w-100">
                        <i class="fas fa-plus"></i> Tambah ke Keranjang
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-header"><b>Daftar Produk</b></div>
    <div class="card-body">
        <table class="table table-bordered table-striped">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Produk</th>
                    <th>Harga</th>
                    <th>Jumlah</th>
                    <th>Subtotal</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($detail)) : ?>
                    <tr>
                        <td colspan="6" class="text-center text-muted">Belum ada produk</td>
                    </tr>
                <?php else : ?>
                    <?php $no = 1; foreach ($detail as $d) : ?>
                        <tr>
                            <td><?= $no++ ?></td>
                            <td><?= esc($d['nama_produk']) ?></td>
                            <td>Rp <?= number_format($d['harga_satuan'], 0, ',', '.') ?></td>
                            <td><?= $d['jumlah'] ?></td>
                            <td>Rp <?= number_format($d['jumlah'] * $d['harga_satuan'], 0, ',', '.') ?></td>
                            <td>
                                <form action="<?= base_url('kasir/transaksi/'.$transaksi['id_transaksi'].'/hapus/'.$d['id_detail']) ?>" method="post" onsubmit="return confirm('Hapus item ini?')">
                                    <?= csrf_field() ?> <button class="btn btn-danger btn-sm">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach ?>
                <?php endif ?>
            </tbody>
        </table>
    </div>
</div>

<div class="card mt-3">
    <div class="card-body d-flex justify-content-between align-items-center">
        <h5>Total: Rp <?= number_format($transaksi['total_harga'] ?? 0, 0, ',', '.') ?></h5>
        <div>
            <a href="<?= base_url('kasir/transaksi/' . $transaksi['id_transaksi'] . '/batal') ?>" class="btn btn-secondary" onclick="return confirm('Apakah Anda yakin ingin membatalkan transaksi ini? Semua data yang diinput akan dihapus.')"> Batal </a>
            <?php if (($transaksi['total_harga'] ?? 0) > 0) : ?>
                <a href="<?= base_url('kasir/transaksi/' . $transaksi['id_transaksi'] . '/selesai') ?>" class="btn btn-success" onclick="return confirm('Selesaikan transaksi ini?')"> Selesaikan Transaksi </a>
            <?php endif ?>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
