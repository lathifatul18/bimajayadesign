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
      <h5>Tambah Produk</h5>
  </div>
      <form action="<?= base_url('admin/produk/store') ?>" method="post">
        <?= csrf_field()?>
        <div class="card-body">
            <div class="form-group">
                <label for="demo-text-input" class="form-label">Nama Produk</label>
                  <input class="form-control" type="text" value="<?= old('nama_produk') ?>" name="nama_produk">
                </div>
                <div class="form-group">
                  <label for="demo-text-input" class="form-label">Kategori</label>
                  <input class="form-control" type="text" value="<?= old('kategori') ?>" name="kategori">
                </div>
                <div class="form-group">
                  <label for="demo-number-input" class="form-label">Harga</label>
                  <input class="form-control" type="number" value="<?= old('harga') ?>" name="harga">
                </div>
                <div class="form-group">
                  <label for="demo-number-input" class="form-label">Stok</label>
                  <input class="form-control" type="number" value="<?= old('stok') ?>" name="stok">
                </div>
                <div class="form-group">
                  <label for="demo-text-input" class="form-label">Supplier</label>
                  <select name="id_supplier" class="form-control">
                  <option value="">-- Pilih Supplier --</option>
                  <?php foreach ($supplier as $s): ?>
                    <option value="<?= $s['id_supplier'] ?>"
                      <?= old('id_supplier') == $s['id_supplier'] ? 'selected' : '' ?>>
                      <?= $s['nama_supplier'] ?>
                    </option>
                  <?php endforeach ?>
                </select>
                </div>
                <div class="form-group">
                  <label for="demo-text-input" class="form-label">Satuan</label>
                  <input class="form-control" type="text" value="<?= old('satuan') ?>" name="satuan">
                </div>
              </div>
              <div class="card-footer">
                <button type="submit" class="btn btn-primary me-2">Simpan</button>
                <a href="<?= base_url('admin/produk') ?>" class="btn btn-secondary">Cancel</a>
              </div>
</div>

<?= $this->endSection() ?>