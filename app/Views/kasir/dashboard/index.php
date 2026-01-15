<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>


<!-- Selamat Datang -->
<?php
$hour = date('H');
if ($hour < 12) $greeting = "Selamat pagi";
elseif ($hour < 18) $greeting = "Selamat siang";
else $greeting = "Selamat malam";
?>
<?php if(session()->get('isLoggedIn')): ?>
<div class="alert alert-success text-center">
    <h5 class="mb-0">
        <?= $greeting ?>, <b><?= esc(session()->get('nama')) ?></b>!
    </h5>
    <small>Anda login sebagai <b><?= esc(session()->get('role')) ?></b></small>
</div>
<?php endif; ?>


<!-- Statistik -->
<div class="row">
    <div class="col-md-6 col-xl-3">
        <div class="card text-center">
            <div class="card-body">
                <h6 class="mb-2 f-w-400 text-muted">Transaksi Hari Ini</h6>
                <h4 class="mb-3"><?= $totalTransaksiHariIni ?></h4>
            </div>
        </div>
    </div>

    <div class="col-md-6 col-xl-3">
        <div class="card text-center">
            <div class="card-body">
                <h6 class="mb-2 f-w-400 text-muted">Total Produk</h6>
                <h4 class="mb-3"><?= $totalProduk ?></h4>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
