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
          <li class="breadcrumb-item" aria-current="page">Produk</li>
        </ul>
      </div>
      <div class="col-md-12">
        <div class="page-header-title">
          <h2 class="mb-0">Daftar Produk</h2>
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
        <a href="<?= base_url('admin/produk/create') ?>" class="btn btn-success d-inline-flex">Tambah</a>
        <thead>
          <tr>
            <th>No</th>
            <th>Nama Produk</th>
            <th>Kategori</th>
            <th>Harga</th>
            <th>Stok</th>
            <th>Supplier</th>
            <th>Satuan</th>
            <th>Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php $no = 1;
          foreach ($produk as $p) : ?>
            <tr>
              <td><?= $no++ ?></td>
              <td><?= $p['nama_produk'] ?></td>
              <td><?= $p['kategori'] ?></td>
              <td><?= $p['harga'] ?></td>
              <td><?= $p['stok'] ?></td>
              <td><?= $p['nama_supplier'] ?></td>
              <td><?= $p['satuan'] ?></td>
              <td>
                <a href="<?= base_url('admin/produk/edit/' . $p['id_produk']) ?>" class="btn btn-icon btn-light-primary"><i class="ti ti-pencil"></i></a>
                <a href="<?= base_url('admin/produk/delete/' . $p['id_produk']) ?>" class="btn btn-icon btn-light-danger" onclick="return confirm('Yakin ingin menghapus produk ini?')"><i class="ti ti-trash"></i></a>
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