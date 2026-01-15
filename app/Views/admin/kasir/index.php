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
          <li class="breadcrumb-item" aria-current="page">Kasir</li>
        </ul>
      </div>
      <div class="col-md-12">
        <div class="page-header-title">
          <h2 class="mb-0">Daftar Kasir</h2>
        </div>
      </div>
    </div>
  </div>
</div>
<!-- [ breadcrumb ] end -->

<!-- Config table start -->
<div class="col-sm-12">
  <div class="card">
    <div class="card-body">
      <table id="res-config" class="display table table-striped table-hover dt-responsive nowrap" style="width: 100%">
        <a href="<?= base_url('admin/kasir/create') ?>" class="btn btn-success d-inline-flex">Tambah</a>
        <thead>
          <tr>
            <th>No</th>
            <th>Nama Kasir</th>
            <th>Username</th>
            <th>No Telp</th>
            <th>Status</th>
            <th>Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php $no = 1;
          foreach ($kasir as $k) : ?>
            <tr>
              <td><?= $no++ ?></td>
              <td><?= $k['nama_kasir'] ?></td>
              <td><?= $k['username'] ?></td>
              <td><?= $k['no_telp'] ?></td>
              <td><?= $k['status'] ?></td>
              <td>
                <a href="<?= base_url('admin/kasir/edit/' . $k['id_kasir']) ?>" class="btn btn-icon btn-light-primary"><i class="ti ti-pencil"></i></a>
                <a href="<?= base_url('admin/kasir/delete/' . $k['id_kasir']) ?>" class="btn btn-icon btn-light-danger" onclick="return confirm('Yakin ingin menghapus kasir ini?')"><i class="ti ti-trash"></i></a>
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