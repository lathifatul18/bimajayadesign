<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="card mb-3">
  <div class="card-header"><h5>Tambah Transaksi</h5></div>
  <div class="card-body">
    <form action="<?= base_url('kasir/transaksi/store') ?>" method="post">
      <?= csrf_field() ?>
      <input type="hidden" name="id_kasir" value="<?= session()->get('user_id') ?>">
      <div class="mb-3">
        <label>Metode Pembayaran</label>
        <select name="metode_pembayaran" class="form-control" required>
          <option value="cash">Cash</option>
          <option value="transfer">Transfer</option>
        </select>
      </div>

      <div class="mb-3">
        <label>Catatan</label>
        <textarea name="catatan" class="form-control"></textarea>
      </div>

      <button type="submit" class="btn btn-primary">Lanjut Pilih Produk</button>
      <a href="<?= base_url('kasir/transaksi') ?>" class="btn btn-secondary">Batal</a>
    </form>

  </div>
</div>


<?= $this->endSection() ?>
