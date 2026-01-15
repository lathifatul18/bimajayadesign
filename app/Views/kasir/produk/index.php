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
<!-- Config table start -->
<div class="col-sm-12">
  <div class="card">
    <div class="card-body">
      <table id="res-config" class="display table table-striped table-hover dt-responsive nowrap" style="width: 100%">
          <tr class="bg-light-primary">
            <th>No</th>
            <th>Nama Produk</th>
            <th>Kategori</th>
            <th>Harga</th>
            <th>Stok</th>
            <th>Supplier</th>
            <th>Satuan</th>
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
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>
<!-- Config table end -->

<?= $this->endSection() ?>