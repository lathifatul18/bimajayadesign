<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<!-- Selamat Datang -->
<?php
$hour = date('H');
if ($hour < 12) {
    $greeting = "Selamat pagi";
} elseif ($hour < 18) {
    $greeting = "Selamat siang";
} else {
    $greeting = "Selamat sore";
}
?>
<?php if(session()->get('isLoggedIn')): ?>
<div class="alert alert-success text-center">
    <h5 class="mb-0"><?= $greeting ?>, <b><?= esc(session()->get('nama')) ?></b>!</h5>
    <small>Anda login sebagai <b><?= esc(session()->get('role')) ?></b></small>
</div>
<?php endif; ?>

<!-- [ breadcrumb ] start -->
<div class="page-header">
  <div class="page-block">
    <div class="row align-items-center">
      <div class="col-md-12">
        <div class="page-header-title">
          <h5 class="m-b-10">Home</h5>
        </div>
        <ul class="breadcrumb">
          <li class="breadcrumb-item"><a href="<?= base_url('admin/dashboard') ?>">Home</a></li>
          <li class="breadcrumb-item" aria-current="page">Dashboard</li>
        </ul>
      </div>
    </div>
  </div>
</div>
<!-- [ breadcrumb ] end -->

<!-- [ Main Content ] start -->
<div class="row">
  <!-- Statistik -->
  <div class="col-md-6 col-xl-3">
    <div class="card text-center">
      <div class="card-body">
        <h6 class="mb-2 f-w-400 text-muted">Transaksi Hari Ini</h6>
        <h4 class="mb-3"><?= $totalTransaksiHariIni ?></h4>
      </div>
    </div>
  </div>

  <div class="col-md-6 col-xl-3">
    <div class="card text-center">
      <div class="card-body">
        <h6 class="mb-2 f-w-400 text-muted">Total Produk</h6>
        <h4 class="mb-3"><?= $totalProduk ?></h4>
      </div>
    </div>
  </div>
</div>

<!-- Produk Stok Menipis -->
<div class="card mb-4">
  <div class="card-header bg-danger text-white">
    <h5 class="mb-0">Produk Stok Menipis</h5>
  </div>
  <div class="card-body">
    <?php if (empty($produkMenipis)) : ?>
      <p class="text-muted">Semua stok aman 👍</p>
    <?php else : ?>
      <table class="table table-sm">
        <thead>
          <tr>
            <th>Produk</th>
            <th>Stok</th>
            <th>Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($produkMenipis as $p) : ?>
            <tr>
              <td><?= esc($p['nama_produk']) ?></td>
              <td><span class="badge bg-danger"><?= $p['stok'] ?></span></td>
              <td>
                <a href="<?= base_url('admin/produk/edit/'.$p['id_produk']) ?>" class="btn btn-sm btn-warning">
                  Restok
                </a>
              </td>
            </tr>
          <?php endforeach ?>
        </tbody>
      </table>
    <?php endif ?>
  </div>
</div>

<!-- Transaksi Mingguan -->
<div class="card mb-4">
  <div class="card-header">
    <h5>Preview Transaksi Minggu Ini (<?= $weekStart ?> s/d <?= $weekEnd ?>)</h5>
  </div>
  <div class="card-body table-responsive">
    <table class="table table-bordered table-striped">
      <thead>
        <tr>
          <th>No</th>
          <th>Tanggal</th>
          <th>Kasir</th>
          <th>Total</th>
        </tr>
      </thead>
      <tbody>
        <?php if(!empty($transaksiMingguan)): ?>
          <?php $no=1; foreach(array_slice($transaksiMingguan,0,5) as $t): ?>
          <tr>
            <td><?= $no++ ?></td>
            <td><?= date('d-m-Y', strtotime($t['tanggal_transaksi'])) ?></td>
            <td><?= esc($t['kasir']) ?></td>
            <td>Rp <?= number_format($t['total_harga'],0,',','.') ?></td>
          </tr>
          <?php endforeach; ?>
        <?php else: ?>
          <tr>
            <td colspan="4" class="text-center">Tidak ada transaksi minggu ini</td>
          </tr>
        <?php endif; ?>
      </tbody>
    </table>
    <a href="<?= base_url('admin/dashboard/laporan-mingguan/export') ?>" class="btn btn-success mt-3">
        Export Excel
    </a>
  </div>
</div>

<!-- Transaksi Terbaru -->
<div class="card mb-4">
  <div class="card-header">
    <h5 class="mb-0">Transaksi Terbaru</h5>
  </div>
  <div class="card-body">
    <table class="table table-hover table-sm">
      <thead>
        <tr>
          <th>Kode</th>
          <th>Tanggal</th>
          <th>Total</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($transaksiTerbaru as $t) : ?>
          <tr>
            <td><?= esc($t['kode_transaksi']) ?></td>
            <td><?= date('d-m-Y H:i', strtotime($t['tanggal_transaksi'])) ?></td>
            <td>Rp <?= number_format($t['total_harga'],0,',','.') ?></td>
          </tr>
        <?php endforeach ?>
      </tbody>
    </table>
  </div>
</div>

<!-- Produk Terlaris -->
<div class="card mb-4">
  <div class="card-header">
    <h5 class="mb-0">Produk Paling Laku</h5>
  </div>
  <div class="card-body">
    <ul class="list-group">
      <?php foreach ($produkTerlaris as $p) : ?>
        <li class="list-group-item d-flex justify-content-between">
          <?= esc($p['nama_produk']) ?>
          <span class="badge bg-success"><?= $p['total_terjual'] ?> terjual</span>
        </li>
      <?php endforeach ?>
    </ul>
  </div>
</div>

<?= $this->endSection() ?>
