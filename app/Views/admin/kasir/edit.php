<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<?php if(session()->getFlashdata('validation')): ?>
<div class="alert alert-danger">
    <ul class="mb-0">
        <?php foreach(session()->getFlashdata('validation')->getErrors() as $error): ?>
            <li><?= esc($error) ?></li>
        <?php endforeach ?>
    </ul>
</div>
<?php endif ?>

<div class="card">
    <div class="card-header"><h5>Edit Kasir</h5></div>
    <form action="<?= base_url('admin/kasir/update/' . $kasir['id_kasir']) ?>" method="post">
        <?= csrf_field() ?>
        <div class="card-body">
            <div class="form-group">
                <label>Nama Kasir</label>
                <input type="text" name="nama_kasir" value="<?= old('nama_kasir') ?? $kasir['nama_kasir'] ?>" class="form-control">
            </div>
            <div class="form-group">
                <label>Username</label>
                <input type="text" name="username" value="<?= old('username') ?? $kasir['username'] ?>" class="form-control">
            </div>
            <div class="form-group">
                <label>Password <small class="text-muted">(biarkan kosong jika tidak ingin diubah)</small></label>
                <input type="password" name="password" class="form-control">
            </div>
            <div class="form-group">
                <label>No. Telp</label>
                <input type="text" name="no_telp" value="<?= old('no_telp') ?? $kasir['no_telp'] ?>" class="form-control">
            </div>
            <div class="form-group">
                <label>Status</label>
                <input type="text" name="status" value="<?= old('status') ?? $kasir['status'] ?>" class="form-control">
            </div>
        </div>
        <div class="card-footer">
            <button type="submit" class="btn btn-primary">Update</button>
            <a href="<?= base_url('admin/kasir') ?>" class="btn btn-secondary">Cancel</a>
        </div>
    </form>
</div>

<?= $this->endSection() ?>
