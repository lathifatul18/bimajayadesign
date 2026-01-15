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
          <li class="breadcrumb-item" aria-current="page">Detail Transaksi</li>
        </ul>
      </div>
      <div class="col-md-12">
        <div class="page-header-title">
          <h2 class="mb-0">Detail Transaksi</h2>
        </div>
      </div>
    </div>
  </div>
</div>
<!-- [ breadcrumb ] end -->

<!-- Config table start -->
<div class="card">
  <div class="card-body">
  <p><strong>Kode:</strong> <?= $transaksi['kode_transaksi'] ?></p>
  <p><strong>Tanggal:</strong> <?= $transaksi['tanggal_transaksi'] ?></p>
  <hr>

  <h5>Tambah Produk</h5>

  <form action="<?= base_url('admin/detail_transaksi/store') ?>" method="post">
  <?= csrf_field() ?>

  <input type="hidden" name="id_transaksi" value="<?= $transaksi['id_transaksi'] ?>">

  <div class="row">
    <div class="col-md-6">
        
      <select name="id_produk" id="id_produk" class="form-control" required>
        <option value="">-- Pilih Produk --</option>
        <?php foreach ($produk as $p): ?>
          <option value="<?= $p['id_produk'] ?>">
            <?= $p['nama_produk'] ?> | Rp <?= number_format($p['harga']) ?>
          </option>
        <?php endforeach ?>
      </select>

    </div>

    <div class="col-md-3">
      <input type="number" name="jumlah" class="form-control" min="1" required>
    </div>

    <div class="col-md-3">
      <button class="btn btn-success">Tambah</button>
    </div>
  </div>
  </form>

  <hr>

  <h5>Item Transaksi</h5>

  <table class="table table-striped">
  <thead>
  <tr>
    <th>Produk</th>
    <th>Qty</th>
    <th>Harga</th>
    <th>Subtotal</th>
  </tr>
  </thead>
  <tbody>
  <?php foreach ($detail as $d): ?>
  <tr>
    <td><?= $d['nama_produk'] ?></td>
    <td><?= $d['jumlah'] ?></td>
    <td><?= number_format($d['harga_satuan']) ?></td>
    <td><?= number_format($d['subtotal']) ?></td>
  </tr>
  <?php endforeach ?>
  </tbody>
  </table>

  <h4>Total: <?= number_format($transaksi['total_harga']) ?></h4>

  <a href="<?= base_url('admin/transaksi/selesai/' . $transaksi['id_transaksi']) ?>" class="btn btn-success">Bayar</a>
  <a href="<?= base_url('admin/transaksi/delete/' . $transaksi['id_transaksi']) ?>" class="btn btn-outline-danger" onclick="return confirm('Batalkan transaksi ini dan hapus semua item?')"> Batalkan Transaksi </a>


  </div>
</div>

<!-- Config table end -->

<?= $this->endSection() ?>

<?= $this->section('script') ?>
<script>
$(function () {
    if ($('#id_produk').length) {
        $('#id_produk').select2({
            placeholder: 'Ketik nama produk',
            allowClear: true,
            width: '100%',
            height: '100%'
        });
    }
});
</script>
<?= $this->endSection() ?>
