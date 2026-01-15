<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<!-- [ breadcrumb ] start -->
<div class="page-header">
  <div class="page-block">
    <div class="row align-items-center">
      <div class="col-md-12">
        <ul class="breadcrumb">
          <li class="breadcrumb-item"><a href="<?= base_url('index.php') ?>">Home</a></li>
          <li class="breadcrumb-item">Manajemen Toko</li>
          <li class="breadcrumb-item" aria-current="page">Transaksi</li>
        </ul>
      </div>
      <div class="col-md-12">
        <div class="page-header-title">
          <h2 class="mb-0">Daftar Transaksi</h2>
        </div>
      </div>
    </div>
  </div>
</div>
<!-- [ breadcrumb ] end -->
<?php if (session()->getFlashdata('success')) : ?>
  <div class="alert alert-success" id="flash-alert">
    <?= session()->getFlashdata('success') ?>
  </div>
<?php endif; ?>
<!-- Config table start -->
<div class="col-sm-12">
  <div class="card">
    <div class="card-body">
      <table id="res-config" class="display table table-striped table-hover dt-responsive nowrap" style="width: 100%">
         <a href="<?= base_url('admin/transaksi/create') ?>" class="btn btn-success">+ Transaksi Baru</a>
        <thead>
          <tr>
            <th>No</th>
            <th>Kode Transaksi</th>
            <th>Nama Kasir</th>
            <th>Tanggal Transaksi</th>
            <th>Total Harga</th>
            <th>Aksi</th>
          </tr>
        </thead>
        
        <tbody>
          <?php $no = 1;
          foreach ($transaksi as $t) : ?>
            <tr>
              <td><?= $no++ ?></td>
              <td><?= $t['kode_transaksi'] ?></td>
              <td><?= $t['nama_admin'] ?></td>
              <td><?= $t['tanggal_transaksi'] ?></td>
              <td><?= number_format($t['total_harga']) ?></td>
              <td><a href="<?= base_url('admin/transaksi/delete/' . $t['id_transaksi']) ?>" class="btn btn-danger btn-sm" onclick="return confirm('Apakah Anda yakin ingin membatalkan transaksi ini?')"> Batal </a></td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<!-- Config table end -->

<?= $this->endSection() ?>