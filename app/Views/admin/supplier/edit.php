<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<?php if (session()->getFlashdata('validation')) : ?>
  <div class="alert alert-danger">
    <ul class="mb-0">
      <?php foreach (session()->getFlashdata('validation')->getErrors() as $error) : ?>
        <li><?= esc($error) ?></li>
      <?php endforeach ?>
    </ul>
  </div>
<?php endif; ?>

<div class="card">
  <div class="card-header">
      <h5>Edit Supplier</h5>
  </div>
      <form action="<?= base_url('admin/supplier/update/' . $supplier['id_supplier']) ?>" method="post">
        <?= csrf_field()?>
        <div class="card-body">
            <div class="form-group">
                <label for="demo-text-input" class="form-label">Nama Supplier</label>
                  <input class="form-control" type="text" value="<?= old('nama_supplier'), $supplier['nama_supplier'] ?>" name="nama_supplier">
                </div>
                <div class="form-group">
                  <label for="demo-text-input" class="form-label">Alamat</label>
                  <input class="form-control" type="text" value="<?= old('alamat'), $supplier['alamat'] ?>" name="alamat">
                </div>
                <div class="form-group">
                  <label for="demo-number-input" class="form-label">No. Telp</label>
                  <input class="form-control" type="number" value="<?= old('no_telp'), $supplier['no_telp'] ?>" name="no_telp">
                </div>
                <div class="form-group">
                  <label for="demo-number-input" class="form-label">Barang yang Diterima</label>
                  <input class="form-control" type="text" value="<?= old('barang_diterima'), $supplier['barang_diterima'] ?>" name="barang_diterima">
                </div>
                <div class="form-group">
                  <label for="demo-text-input" class="form-label">Jumlah Barang</label>
                  <input class="form-control" type="text" value="<?= old('jumlah'), $supplier['jumlah'] ?>" name="jumlah">
                </div>
              </div>
              <div class="card-footer">
                <button type="submit" class="btn btn-primary me-2">Update</button>
                <a href="<?= base_url('admin/supplier') ?>" class="btn btn-secondary">Cancel</a>
              </div>
</div>

<?= $this->endSection() ?>