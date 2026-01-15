<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Struk Transaksi</title>

<style>
/* === KERTAS STRUK === */
@page {
    size: 80mm auto; /* ganti 58mm kalau printer kecil */
    margin: 0;
}

html, body {
    margin: 0;
    padding: 0;
    width: 80mm;
    background: #f2f2f2;
    font-family: monospace;
}

/* === CONTAINER STRUK === */
.wrapper {
    display: flex;
    justify-content: center;
}

.struk {
    width: 80mm;
    background: #fff;
    padding: 8px;
    font-size: 11px;
}

/* === HEADER === */
.header {
    text-align: center;
    font-weight: bold;
}

.header small {
    font-weight: normal;
}

/* === GARIS === */
.line {
    border-top: 1px dashed #000;
    margin: 6px 0;
}

/* === TABEL === */
table {
    width: 100%;
    border-collapse: collapse;
}

td {
    vertical-align: top;
}

.right {
    text-align: right;
}

/* === TOTAL === */
.total {
    font-weight: bold;
}

/* === FOOTER === */
.footer {
    text-align: center;
    margin-top: 8px;
}
.footer2 {
    text-align: left;
    margin-top: 10px;
    font-size: 8px;
}

/* === PRINT ONLY === */
@media print {
    body {
        background: none;
    }
    .no-print {
        display: none;
    }
}
</style>
</head>

<body>

<div class="wrapper">
<div class="struk">

    <div class="header">
        BIMA JAYA DESIGN<br>
        <small>Jl. Raya Payakumbuh-Bukitinggi KM 5</small><br>
        <small>Telp: 081234567890</small>
    </div>

    <div class="line"></div>

    <div>
        No : <?= $transaksi['kode_transaksi'] ?><br>
        Tgl: <?= $transaksi['tanggal_transaksi'] ?>
    </div>

    <div class="line"></div>

    <table>
        <?php foreach ($detail as $d): ?>
        <tr>
            <td><?= $d['nama_produk'] ?><br>x<?= $d['jumlah'] ?></td>
            <td class="right"><?= number_format($d['subtotal']) ?></td>
        </tr>
        <?php endforeach; ?>
    </table>

    <div class="line"></div>

    <table>
        <tr class="total">
            <td>TOTAL</td>
            <td class="right"><?= number_format($transaksi['total_harga']) ?></td>
        </tr>
    </table>

    <div class="line"></div>

    <div class="footer">
        TERIMA KASIH<br>
        SELAMAT BELANJA<br>
        ====================<br>
    </div>

    <div class="footer2">
        app by Lathifatul
    </div>
</div>
</div>

<div class="no-print" style="text-align:center; margin-top:10px;">
    <button onclick="window.print()">CETAK</button>
</div>
<script>
function printStruk() {
    window.print();

    // fallback jika afterprint tidak dipicu
    setTimeout(() => {
        closePage();
    }, 1500);
}

function closePage() {
    // coba tutup tab
    window.close();

    // kalau gagal (browser blok), redirect
    window.location.href = "<?= base_url('admin/transaksi') ?>";
}

// event setelah print
window.onafterprint = function () {
    closePage();
};
</script>
</body>
</html>
