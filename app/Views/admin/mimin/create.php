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
      <h5>Tambah Admin</h5>
  </div>
      <form action="<?= base_url('admin/mimin/store') ?>" method="post">
        <?= csrf_field()?>
        <div class="card-body">
            <div class="form-group">
                <label for="demo-text-input" class="form-label">Nama Admin</label>
                  <input class="form-control" type="text" value="<?= old('nama_admin') ?>" name="nama_admin">
                </div>
                <div class="form-group">
                  <label for="demo-text-input" class="form-label">Username</label>
                  <input class="form-control" type="text" value="<?= old('username') ?>" name="username">
                </div>
                <div class="form-group">
                  <label for="demo-text-input" class="form-label">Password</label>
                  <input class="form-control" type="password" value="<?= old('password') ?>" name="password">
                </div>
                <div class="form-group">
                  <label for="demo-number-input" class="form-label">Role</label>
                  <input class="form-control" type="text" value="<?= old('role') ?>" name="role">
                </div>
                <div class="form-group">
                  <label for="demo-text-input" class="form-label">Status</label>
                  <input class="form-control" type="text" value="<?= old('status') ?>" name="status">
                </div>
              </div>
              <div class="card-footer">
                <button type="submit" class="btn btn-primary me-2">Simpan</button>
                <a href="<?= base_url('admin/mimin') ?>" class="btn btn-secondary">Cancel</a>
              </div>
</div>

<?= $this->endSection() ?>