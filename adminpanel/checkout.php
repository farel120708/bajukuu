<?php
session_start();
require "../koneksi.php";

date_default_timezone_set('Asia/Jakarta');

// Redirect jika cart kosong atau belum login sebagai customer
if (empty($_SESSION['customer_cart'])) {
    header("Location: keranjang.php");
    exit();
}

// Proses checkout
if (isset($_POST['checkout'])) {
    $nama = trim($_POST['nama']);
    $telepon = trim($_POST['telepon']);
    $email = trim($_POST['email']);
    $alamat = trim($_POST['alamat']);
    $metode_pembayaran = $_POST['metode_pembayaran'];

    if (empty($nama) || empty($telepon) || empty($alamat) || empty($metode_pembayaran)) {
        $error = "Semua field harus diisi!";
    } else {
        // Hitung total
        $total_semua = 0;
        $items = [];
        foreach ($_SESSION['customer_cart'] as $item) {
            $total_semua += $item['total'];
            $items[] = [
                'produk_id' => $item['produk_id'],
                'nama_produk' => $item['nama_produk'],
                'harga' => $item['harga'],
                'jumlah' => $item['jumlah'],
                'total' => $item['total']
            ];
        }

        // Generate kode pesanan
        $kode_pesanan = "PSN" . time() . rand(100, 999);

        // Simpan ke tabel pesanan
        $items_json = json_encode($items);
        $query = mysqli_query($con,
            "INSERT INTO pesanan (kode_pesanan, tanggal, nama_customer, telepon, email, alamat, items, total, metode_pembayaran, status)
             VALUES ('$kode_pesanan', NOW(), '$nama', '$telepon', '$email', '$alamat', '$items_json', '$total_semua', '$metode_pembayaran', 'pending')"
        );

        if ($query) {
            // Kurangi stok produk
            foreach ($items as $item) {
                $produk_id = $item['produk_id'];
                $jumlah = $item['jumlah'];
                mysqli_query($con, "UPDATE produk SET stok = stok - $jumlah WHERE id = $produk_id");
            }

            // Kosongkan cart
            unset($_SESSION['customer_cart']);

            // Redirect ke halaman konfirmasi
            header("Location: konfirmasi_pesanan.php?kode=$kode_pesanan");
            exit();
        } else {
            $error = "Gagal menyimpan pesanan. Silakan coba lagi.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout | DailyOutfit</title>
    <link rel="stylesheet" href="../bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        body {
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            min-height: 100vh;
        }
        .checkout-container {
            background: white;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            padding: 30px;
            margin: 30px auto;
        }
        .order-summary {
            background: #f8f9fa;
            border-radius: 10px;
            padding: 20px;
        }
    </style>
</head>
<body>

<?php require "navbar.php"; ?>

<div class="container">
    <div class="row">
        <div class="col-lg-8">
            <div class="checkout-container">
                <h2 class="mb-4"><i class="fas fa-credit-card me-2"></i>Checkout</h2>

                <?php if (isset($error)): ?>
                    <div class="alert alert-danger"><?php echo $error; ?></div>
                <?php endif; ?>

                <form method="post">
                    <h4>Informasi Pengiriman</h4>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="nama" class="form-label">Nama Lengkap *</label>
                            <input type="text" class="form-control" id="nama" name="nama" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="telepon" class="form-label">Nomor Telepon *</label>
                            <input type="tel" class="form-control" id="telepon" name="telepon" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" class="form-control" id="email" name="email">
                    </div>
                    <div class="mb-3">
                        <label for="alamat" class="form-label">Alamat Lengkap Pengiriman *</label>
                        <textarea class="form-control" id="alamat" name="alamat" rows="3" required placeholder="Masukkan alamat lengkap beserta kode pos"></textarea>
                    </div>

                    <h4 class="mt-4">Metode Pembayaran</h4>
                    <div class="mb-3">
                        <select class="form-control" name="metode_pembayaran" required>
                            <option value="">Pilih Metode Pembayaran</option>
                            <option value="cod">Bayar di Tempat (COD)</option>
                            <option value="transfer">Transfer Bank</option>
                            <option value="e-wallet">E-Wallet (GoPay, OVO, Dana)</option>
                        </select>
                    </div>

                    <button type="submit" name="checkout" class="btn btn-success btn-lg w-100">
                        <i class="fas fa-shopping-bag me-2"></i>Selesaikan Pesanan
                    </button>
                </form>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="order-summary sticky-top">
                <h4>Ringkasan Pesanan</h4>
                <hr>
                <div class="order-items">
                    <?php
                    $total_semua = 0;
                    foreach ($_SESSION['customer_cart'] as $item):
                        $total_semua += $item['total'];
                    ?>
                    <div class="d-flex justify-content-between mb-2">
                        <div>
                            <strong><?php echo htmlspecialchars($item['nama_produk']); ?></strong><br>
                            <small class="text-muted"><?php echo $item['jumlah']; ?> x Rp <?php echo number_format($item['harga'], 0, ',', '.'); ?></small>
                        </div>
                        <strong>Rp <?php echo number_format($item['total'], 0, ',', '.'); ?></strong>
                    </div>
                    <?php endforeach; ?>
                </div>
                <hr>
                <div class="d-flex justify-content-between">
                    <h5>Total:</h5>
                    <h4 class="text-success">Rp <?php echo number_format($total_semua, 0, ',', '.'); ?></h4>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="../js/bootstrap.bundle.min.js"></script>
</body>
</body>
</html>
