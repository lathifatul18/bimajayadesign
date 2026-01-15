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

<!-- Config table start -->
<div class="col-sm-12">
  <div class="card">
    <div class="card-body">
      <table id="res-config" class="display table table-striped table-hover dt-responsive nowrap" style="width: 100%">
         <a href="<?= base_url('kasir/transaksi/create') ?>" class="btn btn-success">+ Transaksi Baru</a>
        <thead>
          <tr>
            <th>No</th>
            <th>Kode Transaksi</th>
            <th>Nama Kasir</th>
            <th>Tanggal Transaksi</th>
            <th>Total Harga</th>
          </tr>
        </thead>
        
        <tbody>
          <?php $no = 1;
          foreach ($transaksi as $t) : ?>
            <tr>
              <td><?= $no++ ?></td>
              <td><?= $t['kode_transaksi'] ?></td>
              <td><?= $t['nama_kasir'] ?></td>
              <td><?= $t['tanggal_transaksi'] ?></td>
              <td><?= number_format($t['total_harga']) ?></td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<!-- Config table end -->

<?= $this->endSection() ?>