<?php
session_start();
require "../koneksi.php";

// Hapus item dari cart
if (isset($_GET['hapus'])) {
    $index = $_GET['hapus'];
    unset($_SESSION['customer_cart'][$index]);
    $_SESSION['customer_cart'] = array_values($_SESSION['customer_cart']); // Reindex array
    header("Location: keranjang.php");
    exit();
}

// Update jumlah
if (isset($_POST['update_jumlah'])) {
    $index = $_POST['index'];
    $jumlah = $_POST['jumlah'];

    if ($jumlah > 0) {
        $_SESSION['customer_cart'][$index]['jumlah'] = $jumlah;
        $_SESSION['customer_cart'][$index]['total'] = $_SESSION['customer_cart'][$index]['harga'] * $jumlah;
    }

    header("Location: keranjang.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Keranjang Belanja | DailyOutfit</title>
    <link rel="stylesheet" href="../bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        body {
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            min-height: 100vh;
        }
        .cart-container {
            background: white;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            padding: 30px;
            margin: 30px auto;
        }
        .cart-item {
            border-bottom: 1px solid #eee;
            padding: 20px 0;
        }
        .total-section {
            background: #f8f9fa;
            border-radius: 10px;
            padding: 20px;
            margin-top: 20px;
        }
    </style>
</head>
<body>

<?php require "navbar.php"; ?>

<div class="container">
    <div class="cart-container">
        <h2 class="text-center mb-4"><i class="fas fa-shopping-cart me-2"></i>Keranjang Belanja</h2>

        <?php if (isset($_GET['added'])): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="fas fa-check-circle me-2"></i>Produk berhasil ditambahkan ke keranjang!
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <?php if (empty($_SESSION['customer_cart'])): ?>
            <div class="text-center py-5">
                <i class="fas fa-shopping-cart fa-3x text-muted mb-3"></i>
                <h4>Keranjang Kosong</h4>
                <p class="text-muted">Belum ada produk di keranjang Anda.</p>
                <a href="index.php" class="btn btn-primary">
                    <i class="fas fa-arrow-left me-2"></i>Lanjut Belanja
                </a>
            </div>
        <?php else: ?>
            <div class="cart-items">
                <?php
                $total_semua = 0;
                foreach ($_SESSION['customer_cart'] as $index => $item):
                    $total_semua += $item['total'];
                ?>
                <div class="cart-item row align-items-center">
                    <div class="col-md-6">
                        <h5><?php echo htmlspecialchars($item['nama_produk']); ?></h5>
                        <p class="text-muted mb-0">Rp <?php echo number_format($item['harga'], 0, ',', '.'); ?> per item</p>
                    </div>
                    <div class="col-md-3">
                        <form method="post" class="d-flex align-items-center">
                            <input type="hidden" name="index" value="<?php echo $index; ?>">
                            <input type="number" name="jumlah" value="<?php echo $item['jumlah']; ?>" min="1" class="form-control me-2" style="width: 80px;">
                            <button type="submit" name="update_jumlah" class="btn btn-sm btn-outline-primary">Update</button>
                        </form>
                    </div>
                    <div class="col-md-2">
                        <strong>Rp <?php echo number_format($item['total'], 0, ',', '.'); ?></strong>
                    </div>
                    <div class="col-md-1">
                        <a href="keranjang.php?hapus=<?php echo $index; ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Hapus dari keranjang?')">
                            <i class="fas fa-trash"></i>
                        </a>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>

            <div class="total-section">
                <div class="row">
                    <div class="col-md-8">
                        <h4>Total: Rp <?php echo number_format($total_semua, 0, ',', '.'); ?></h4>
                    </div>
                    <div class="col-md-4 text-end">
                        <a href="index.php" class="btn btn-outline-secondary me-2">
                            <i class="fas fa-arrow-left me-1"></i>Lanjut Belanja
                        </a>
                        <a href="checkout.php" class="btn btn-success">
                            <i class="fas fa-credit-card me-1"></i>Checkout
                        </a>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>

<script src="../js/bootstrap.bundle.min.js"></script>
</body>
</html>
