<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<h4 class="mb-4">
  Hasil pencarian: <strong><?= esc($keyword) ?></strong>
</h4>

<?php function emptyMsg($text) {
  echo "<p class='text-muted'>Tidak ada $text ditemukan</p>";
} ?>

<!-- PRODUK -->
<h5>Produk</h5>
<?php if (empty($produk)) : emptyMsg('produk'); else : ?>
<ul class="list-group mb-3">
<?php foreach ($produk as $p): ?>
  <li class="list-group-item d-flex justify-content-between">
    <?= esc($p['nama_produk']) ?>
    <a href="<?= base_url('admin/produk?search='.$p['nama_produk']) ?>" class="btn btn-sm btn-primary">
      Lihat
    </a>
  </li>
<?php endforeach ?>
</ul>
<?php endif ?>

<!-- SUPPLIER -->
<h5>Supplier</h5>
<?php if (empty($supplier)) : emptyMsg('supplier'); else : ?>
<ul class="list-group mb-3">
<?php foreach ($supplier as $s): ?>
  <li class="list-group-item d-flex justify-content-between">
    <?= esc($s['nama_supplier']) ?>
    <a href="<?= base_url('admin/supplier?search='.$s['nama_supplier']) ?>" class="btn btn-sm btn-primary">
      Lihat
    </a>
  </li>
<?php endforeach ?>
</ul>
<?php endif ?>

<!-- TRANSAKSI -->
<h5>Transaksi</h5>
<?php if (empty($transaksi)) : emptyMsg('transaksi'); else : ?>
<ul class="list-group mb-3">
<?php foreach ($transaksi as $t): ?>
  <li class="list-group-item d-flex justify-content-between">
    <?= esc($t['kode_transaksi']) ?>
    <a href="<?= base_url('admin/transaksi?kode='.$t['kode_transaksi']) ?>" class="btn btn-sm btn-secondary">
      Lihat
    </a>
  </li>
<?php endforeach ?>
</ul>
<?php endif ?>

<!-- KASIR -->
<h5>Kasir</h5>
<?php if (empty($kasir)) : emptyMsg('kasir'); else : ?>
<ul class="list-group mb-3">
<?php foreach ($kasir as $k): ?>
  <li class="list-group-item d-flex justify-content-between">
    <?= esc($k['nama_kasir']) ?>
    <span class="badge bg-info"><?= esc($k['status']) ?></span>
  </li>
<?php endforeach ?>
</ul>
<?php endif ?>

<!-- ADMIN -->
<h5>Admin</h5>
<?php if (empty($admin)) : emptyMsg('admin'); else : ?>
<ul class="list-group mb-3">
<?php foreach ($admin as $a): ?>
  <li class="list-group-item d-flex justify-content-between">
    <?= esc($a['nama_admin']) ?>
    <span class="badge bg-dark"><?= esc($a['role']) ?></span>
  </li>
<?php endforeach ?>
</ul>
<?php endif ?>

<?= $this->endSection() ?>
