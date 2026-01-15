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
      <h5>Edit Admin</h5>
  </div>
      <form action="<?= base_url('admin/mimin/update/' . $admin['id_admin']) ?>" method="post">
        <?= csrf_field()?>
        <div class="card-body">
            <div class="form-group">
                <label for="demo-text-input" class="form-label">Nama Admin</label>
                  <input class="form-control" type="text" value="<?= old('nama_admin') ?? $admin['nama_admin'] ?>" name="nama_admin">
                </div>
                <div class="form-group">
                  <label for="demo-text-input" class="form-label">Username</label>
                  <input class="form-control" type="text" value="<?= old('username') ?? $admin['username'] ?>" name="username">
                </div>
                <div class="form-group">
                  <label for="demo-text-input" class="form-label">Password</label>
                  <input class="form-control" type="password" name="password" placeholder="Kosongkan jika tidak ingin mengganti password">
                </div>
                <div class="form-group">
                  <label for="demo-number-input" class="form-label">Role</label>
                  <select name="role" class="form-control">
                    <option value="admin" <?= ($admin['role'] == 'admin') ? 'selected' : '' ?>>Admin</option>
                    <option value="kasir" <?= ($admin['role'] == 'kasir') ? 'selected' : '' ?>>Kasir</option>
                  </select>
                </div>
                <div class="form-group">
                  <label for="demo-text-input" class="form-label">Status</label>
                  <select name="status" class="form-control">
                    <option value="aktif" <?= ($admin['status'] == 'aktif') ? 'selected' : '' ?>>Aktif</option>
                    <option value="nonaktif" <?= ($admin['status'] == 'nonaktif') ? 'selected' : '' ?>>Nonaktif</option>
                  </select>
                </div>
              </div>
              <div class="card-footer">
                <button type="submit" class="btn btn-primary me-2">Update</button>
                <a href="<?= base_url('admin/mimin') ?>" class="btn btn-secondary">Cancel</a>
              </div>
</div>

<?= $this->endSection() ?>