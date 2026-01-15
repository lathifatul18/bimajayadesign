<!DOCTYPE html>
<html>
<head>
    <title>Struk Transaksi</title>
    <style>
        body {
            font-family: 'Courier New', Courier, monospace;
            width: 80mm;
            margin: 10px;
            font-size: 12px;
        }
        .center { text-align: center; }
        .line { border-bottom: 1px dashed #000; margin: 5px 0; }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        td {
            padding: 2px 0;
        }
        .total {
            border-top: 1px dashed #000;
            margin-top: 5px;
            padding-top: 5px;
        }
        @media print {
            .no-print { display: none; }
        }
        .footer2 {
            text-align: left;
            margin-top: 10px;
            font-size: 8px;
        }
    </style>
</head>

<div class="center">
    <strong>Bima Jaya Design</strong><br>
    <small>Jl. Raya Payakumbuh-Bukitinggi KM 5</small><br>
    <small>Telp: 081234567890</small><br>
    =====================
</div>

<p>
Tanggal            : <?= date('d-m-Y H:i', strtotime($transaksi['tanggal_transaksi'])) ?><br>
Nama Kasir         : <?= esc(session()->get('nama')) ?><br>
Kode Transaksi     : <?= $transaksi['kode_transaksi'] ?><br>
NO                 : <?= $transaksi['id_transaksi'] ?>
</p>

<table>
<?php foreach ($detail as $d): ?>
<tr>
    <td><?= esc($d['nama_produk']) ?></td>
</tr>
<tr>
    <td><?= $d['jumlah'] ?> x <?= number_format($d['harga_satuan']) ?></td>
    <td align="right"><?= number_format($d['subtotal']) ?></td>
</tr>
<?php endforeach ?>
</table>

<div class="total">
<table>
<tr>
    <td><strong>TOTAL</strong></td>
    <td align="right"><strong><?= number_format($transaksi['total_harga']) ?></strong></td>
</tr>
</table>
</div>

<div class="center">
    Terima kasih 
    Selamat Berbelanja
    =====================<br>
</div>

<div class="footer2">
    app by Lathifatul
</div>

<script>
        window.print();

        // Event listener 'afterprint' akan berjalan setelah dialog print tertutup
        window.onafterprint = function() {
            window.location.href = "<?= base_url('kasir/transaksi') ?>";
        };

        // Backup: Jika user terjebak di halaman ini, beri waktu 2 detik lalu pindah
        setTimeout(function() {
            // window.location.href = "<?= base_url('kasir/transaksi') ?>";
        }, 2000);
    </script>

</body>
</html>
