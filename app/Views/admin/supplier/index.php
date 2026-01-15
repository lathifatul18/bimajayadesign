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
          <li class="breadcrumb-item" aria-current="page">Supplier</li>
        </ul>
      </div>
      <div class="col-md-12">
        <div class="page-header-title">
          <h2 class="mb-0">Daftar Supplier</h2>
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

<?php if (session()->getFlashdata('error')): ?>
  <div class="alert alert-danger" id="flash-alert">
    <?= session()->getFlashdata('error') ?>
  </div>
<?php endif ?>
<!-- Config table start -->
<div class="col-sm-12">
  <div class="card">
    <div class="card-body">
      <table id="res-config" class="display table table-striped table-hover dt-responsive nowrap" style="width: 100%">
        <a href="<?= base_url('admin/supplier/create') ?>" class="btn btn-success d-inline-flex">Tambah</a>
        <thead>
          <tr>
            <th>No</th>
            <th>Nama Supplier</th>
            <th>Alamat</th>
            <th>No. Telp</th>
            <th>Barang yang Diterima</th>
            <th>Jumlah Barang</th>
            <th>Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php $no = 1;
          foreach ($supplier as $s) : ?>
            <tr>
              <td><?= $no++ ?></td>
              <td><?= $s['nama_supplier'] ?></td>
              <td><?= $s['alamat'] ?></td>
              <td><?= $s['no_telp'] ?></td>
              <td><?= $s['barang_diterima'] ?></td>
              <td><?= $s['jumlah'] ?></td>
              <td>
                <a href="<?= base_url('admin/supplier/edit/' . $s['id_supplier']) ?>" class="btn btn-icon btn-light-primary"><i class="ti ti-pencil"></i></a>
                <a href="<?= base_url('admin/supplier/delete/' . $s['id_supplier']) ?>" class="btn btn-icon btn-light-danger" onclick="return confirm('Yakin ingin menghapus supplier ini?')"><i class="ti ti-trash"></i></a>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>
<!-- Config table end -->

<?= $this->endSection() ?>