<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="row mb-3">
    <div class="col">
        <div class="card bg-light">
            <div class="card-body">
                <h5 class="card-title">Laporan Transaksi</h5>

                <!-- Form Filter Tanggal -->
                <form class="row mb-3" method="get">
                    <div class="col-auto">
                        <input type="date" name="start" value="<?= $weekStart ?>" class="form-control">
                    </div>
                    <div class="col-auto">
                        <input type="date" name="end" value="<?= $weekEnd ?>" class="form-control">
                    </div>
                    <div class="col-auto">
                        <button class="btn btn-primary">Filter</button>
                    </div>
                    <div class="col-auto">
                        <a href="<?= base_url('admin/dashboard/laporan-mingguan/export?start='.$weekStart.'&end='.$weekEnd) ?>" class="btn btn-success">
                            Export Excel
                        </a>
                    </div>
                </form>

                <!-- Ringkasan -->
                <p>Total Transaksi: <b><?= $totalTransaksi ?></b></p>
                <p>Total Omzet: <b>Rp <?= number_format($totalOmzet,0,',','.') ?></b></p>

                <!-- Tabel Transaksi -->
                <div class="table-responsive">
                    <table class="table table-bordered table-striped">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Kode Transaksi</th>
                                <th>Tanggal</th>
                                <th>Kasir</th>
                                <th>Total</th>
                                <th>Metode Pembayaran</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if(!empty($transaksi)): ?>
                                <?php $no=1; foreach($transaksi as $t): ?>
                                <tr>
                                    <td><?= $no++ ?></td>
                                    <td><?= $t['kode_transaksi'] ?></td>
                                    <td><?= date('d-m-Y', strtotime($t['tanggal_transaksi'])) ?></td>
                                    <td><?= esc($t['kasir']) ?></td>
                                    <td>Rp <?= number_format($t['total_harga'],0,',','.') ?></td>
                                    <td><?= $t['metode_pembayaran'] ?></td>
                                </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="6" class="text-center">Tidak ada transaksi pada periode ini</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>

            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
