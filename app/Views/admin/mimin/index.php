<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<!-- [ breadcrumb ] start -->
<div class="page-header">
  <div class="page-block">
    <div class="row align-items-center">
      <div class="col-md-12">
        <ul class="breadcrumb">
          <li class="breadcrumb-item"><a href="<?= base_url('index.php') ?>">Home</a></li>
          <li class="breadcrumb-item">Manajemen Pengguna</li>
          <li class="breadcrumb-item" aria-current="page">Admin</li>
        </ul>
      </div>
      <div class="col-md-12">
        <div class="page-header-title">
          <h2 class="mb-0">Daftar Admin</h2>
        </div>
      </div>
    </div>
  </div>
</div>
<!-- [ breadcrumb ] end -->
<?php if (session()->getFlashdata('success')): ?>
    <div class="alert alert-success">
        <?= session()->getFlashdata('success') ?>
    </div>
<?php endif; ?>

<!-- Config table start -->
<div class="col-sm-12">
  <div class="card">
    <div class="card-body">
      <table id="res-config" class="display table table-striped table-hover dt-responsive nowrap" style="width: 100%">
        <a href="<?= base_url('admin/mimin/create') ?>" class="btn btn-success d-inline-flex">Tambah</a>
        <thead>
          <tr>
            <th>No</th>
            <th>Nama Admin</th>
            <th>Username</th>
            <th>Role</th>
            <th>Status</th>
            <th>Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php $no = 1;
          foreach ($admin as $a) : ?>
            <tr>
              <td><?= $no++ ?></td>
              <td><?= $a['nama_admin'] ?></td>
              <td><?= $a['username'] ?></td>
              <td><?= $a['role'] ?></td>
              <td><?= $a['status'] ?></td>
              <td>
                <a href="<?= base_url('admin/mimin/edit/' . $a['id_admin']) ?>" class="btn btn-icon btn-light-primary"><i class="ti ti-pencil"></i></a>
                <a href="<?= base_url('admin/mimin/delete/' . $a['id_admin']) ?>" class="btn btn-icon btn-light-danger" onclick="return confirm('Yakin ingin menghapus kasir ini?')"><i class="ti ti-trash"></i></a>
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