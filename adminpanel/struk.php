<?php
session_start();
require "../koneksi.php";

if (!isset($_SESSION['login']) || $_SESSION['login'] != true) {
    header("Location: login.php");
    exit();
}

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: index.php");
    exit();
}

if (!isset($_GET['id'])) {
    header("Location: kasir.php");
    exit();
}

$id = $_GET['id'];
$query = mysqli_query($con, "SELECT * FROM transaksi WHERE id='$id'");
$data = mysqli_fetch_assoc($query);

if (!$data) {
    header("Location: kasir.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Struk - Transaksi #<?= $data['id']; ?> | LookUp Store</title>
    <style>
        body {
            font-family: "Courier New", monospace;
            font-size: 12px;
            width: 58mm;
            margin: 0 auto;
            border: 1px solid #ccc;
            padding: 10px;
        }

        @media print {
            body {
                border: none;
                width: auto;
                margin: 0;
                -webkit-print-color-adjust: exact;
            }
        }

        .header {
            text-align: center;
            font-weight: bold;
            font-size: 14px;
            margin-bottom: 10px;
        }

        .divider {
            border-top: 1px dashed #000;
            margin: 5px 0;
        }

        .line {
            margin: 5px 0;
        }

        .total {
            font-weight: bold;
            border-top: 1px solid #000;
            padding-top: 5px;
        }

        .footer {
            text-align: center;
            margin-top: 10px;
            font-size: 10px;
        }
    </style>
</head>
<body>
    <div class="header">
        LookUp Store
        <br>Jln. Contoh No. 123
        <br>Telp: 08123456789
    </div>

    <div class="divider"></div>

    <div class="line">Transaksi ID: #<?= $data['id']; ?></div>
    <div class="line">Kode: <?= $data['kode_transaksi']; ?></div>
    <div class="line">Tanggal: <?= $data['tanggal']; ?></div>

    <div class="divider"></div>

    <div class="line">Total Belanja:</div>
    <div class="total">Rp <?= number_format($data['total'], 0, ',', '.'); ?></div>

    <div class="divider"></div>

    <div class="line">Bayar: Rp <?= number_format($data['bayar'], 0, ',', '.'); ?></div>
    <div class="line">Kembalian: Rp <?= number_format($data['kembalian'], 0, ',', '.'); ?></div>

    <div class="divider"></div>

    <div class="line">Terima Kasih!</div>

    <div class="footer">
        Struk dicetak otomatis
    </div>

    <script>
        window.onload = function() {
            window.print();
        }
    </script>
</body>
</html>
