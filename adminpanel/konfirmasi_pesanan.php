<?php
session_start();
require "../koneksi.php";

if (!isset($_GET['kode'])) {
    header("Location: index.php");
    exit();
}

$kode = $_GET['kode'];
$query = mysqli_query($con, "SELECT * FROM pesanan WHERE kode_pesanan = '$kode'");
$pesanan = mysqli_fetch_assoc($query);

if (!$pesanan) {
    header("Location: index.php");
    exit();
}

$items = json_decode($pesanan['items'], true);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Konfirmasi Pesanan | DailyOutfit</title>
    <link rel="stylesheet" href="../bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        body {
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            min-height: 100vh;
        }
        .confirmation-container {
            background: white;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            padding: 40px;
            margin: 30px auto;
            text-align: center;
        }
        .order-details {
            background: #f8f9fa;
            border-radius: 10px;
            padding: 20px;
            margin: 20px 0;
            text-align: left;
        }
    </style>
</head>
<body>

<?php require "navbar.php"; ?>

<div class="container">
    <div class="confirmation-container">
        <div class="mb-4">
            <i class="fas fa-check-circle fa-4x text-success mb-3"></i>
            <h2>Pesanan Berhasil!</h2>
            <p class="text-muted">Terima kasih atas pesanan Anda. Kami akan segera memproses pesanan Anda.</p>
        </div>

        <div class="row">
            <div class="col-md-6">
                <div class="order-details">
                    <h4>Detail Pesanan</h4>
                    <hr>
                    <p><strong>Kode Pesanan:</strong> <?php echo htmlspecialchars($pesanan['kode_pesanan']); ?></p>
                    <p><strong>Tanggal Pesanan:</strong> <?php echo date('d-m-Y H:i', strtotime($pesanan['tanggal'])); ?></p>
                    <p><strong>Status:</strong>
                        <span class="badge bg-warning">Menunggu Konfirmasi</span>
                    </p>
                </div>
            </div>
            <div class="col-md-6">
                <div class="order-details">
                    <h4>Informasi Pengiriman</h4>
                    <hr>
                    <p><strong>Nama:</strong> <?php echo htmlspecialchars($pesanan['nama_customer']); ?></p>
                    <p><strong>Telepon:</strong> <?php echo htmlspecialchars($pesanan['telepon']); ?></p>
                    <?php if (!empty($pesanan['email'])): ?>
                    <p><strong>Email:</strong> <?php echo htmlspecialchars($pesanan['email']); ?></p>
                    <?php endif; ?>
                    <p><strong>Alamat:</strong> <?php echo nl2br(htmlspecialchars($pesanan['alamat'])); ?></p>
                    <p><strong>Pembayaran:</strong> <?php echo htmlspecialchars($pesanan['metode_pembayaran']); ?></p>
                </div>
            </div>
        </div>

        <div class="order-details">
            <h4>Detail Produk</h4>
            <hr>
            <?php foreach ($items as $item): ?>
            <div class="d-flex justify-content-between align-items-center mb-2">
                <div>
                    <strong><?php echo htmlspecialchars($item['nama_produk']); ?></strong><br>
                    <small class="text-muted"><?php echo $item['jumlah']; ?> x Rp <?php echo number_format($item['harga'], 0, ',', '.'); ?></small>
                </div>
                <strong>Rp <?php echo number_format($item['total'], 0, ',', '.'); ?></strong>
            </div>
            <?php endforeach; ?>
            <hr>
            <div class="d-flex justify-content-between">
                <h5>Total Pembayaran:</h5>
                <h4 class="text-success">Rp <?php echo number_format($pesanan['total'], 0, ',', '.'); ?></h4>
            </div>
        </div>

        <div class="mt-4">
            <p class="text-muted">
                Simpan kode pesanan Anda untuk melacak status pesanan.<br>
                Kami akan menghubungi Anda untuk konfirmasi pengiriman.
            </p>
            <a href="index.php" class="btn btn-primary">
                <i class="fas fa-home me-2"></i>Kembali ke Beranda
            </a>
        </div>
    </div>
</div>

<script src="../js/bootstrap.bundle.min.js"></script>
</body>
</html>
