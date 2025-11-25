<?php
session_start();
require "../koneksi.php";

date_default_timezone_set('Asia/Jakarta');

// Check login
if (!isset($_SESSION['login']) || $_SESSION['login'] != true) {
    header("Location: login.php");
    exit();
}

// Check role admin
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: index.php");
    exit();
}

// Update status pesanan
if (isset($_POST['update_status'])) {
    $id = $_POST['pesanan_id'];
    $status = $_POST['status'];

    $query = mysqli_query($con, "UPDATE pesanan SET status='$status' WHERE id='$id'");
    if ($query) {
        header("Location: pesanan.php");
        exit();
    }
}

// Delete order
if (isset($_POST['delete_order'])) {
    $id = $_POST['delete_order'];

    // Get order details first to restore stock
    $order = mysqli_fetch_assoc(mysqli_query($con, "SELECT * FROM pesanan WHERE id='$id'"));
    if ($order) {
        $items = json_decode($order['items'], true);

        // Restore stock
        foreach ($items as $item) {
            $produk_id = $item['produk_id'];
            $jumlah = $item['jumlah'];
            mysqli_query($con, "UPDATE produk SET stok = stok + $jumlah WHERE id = $produk_id");
        }

        // Delete order
        $query = mysqli_query($con, "DELETE FROM pesanan WHERE id='$id'");
        if ($query) {
            header("Location: pesanan.php?deleted=1");
            exit();
        }
    }
}

// Add new order
if (isset($_POST['add_order'])) {
    $nama = trim($_POST['nama']);
    $telepon = trim($_POST['telepon']);
    $email = trim($_POST['email']);
    $alamat = trim($_POST['alamat']);
    $metode_pembayaran = $_POST['metode_pembayaran'];

    if (empty($nama) || empty($telepon) || empty($alamat) || empty($metode_pembayaran)) {
        $error = "Semua field harus diisi!";
    } else {
        // Handle products
        $produk_ids = $_POST['produk_id'] ?? [];
        $jumlahs = $_POST['jumlah'] ?? [];

        $items = [];
        $total_semua = 0;

        foreach ($produk_ids as $index => $produk_id) {
            if (!empty($produk_id) && !empty($jumlahs[$index]) && $jumlahs[$index] > 0) {
                $produk = mysqli_fetch_assoc(mysqli_query($con, "SELECT * FROM produk WHERE id='$produk_id'"));

                if ($produk && $produk['stok'] >= $jumlahs[$index]) {
                    $items[] = [
                        'produk_id' => $produk_id,
                        'nama_produk' => $produk['nama_produk'],
                        'harga' => $produk['harga'],
                        'jumlah' => $jumlahs[$index],
                        'total' => $produk['harga'] * $jumlahs[$index]
                    ];
                    $total_semua += $produk['harga'] * $jumlahs[$index];

                    // Decrease stock
                    mysqli_query($con, "UPDATE produk SET stok = stok - {$jumlahs[$index]} WHERE id = $produk_id");
                }
            }
        }

        if (!empty($items)) {
            $kode_pesanan = "PSN" . time() . rand(100, 999);
            $items_json = json_encode($items);

            $query = mysqli_query($con,
                "INSERT INTO pesanan (kode_pesanan, tanggal, nama_customer, telepon, email, alamat, items, total, metode_pembayaran, status)
                 VALUES ('$kode_pesanan', NOW(), '$nama', '$telepon', '$email', '$alamat', '$items_json', '$total_semua', '$metode_pembayaran', 'pending')"
            );

            if ($query) {
                header("Location: pesanan.php?added=1");
                exit();
            } else {
                $error = "Gagal menyimpan pesanan.";
            }
        } else {
            $error = "Minimal 1 produk harus dipilih.";
        }
    }
}

// Edit order
if (isset($_POST['edit_order'])) {
    $id = $_POST['order_id'];
    $nama = trim($_POST['nama']);
    $telepon = trim($_POST['telepon']);
    $email = trim($_POST['email']);
    $alamat = trim($_POST['alamat']);
    $metode_pembayaran = $_POST['metode_pembayaran'];

    if (empty($nama) || empty($telepon) || empty($alamat) || empty($metode_pembayaran)) {
        $error = "Semua field harus diisi!";
    } else {
        // Get current order
        $current_order = mysqli_fetch_assoc(mysqli_query($con, "SELECT * FROM pesanan WHERE id='$id'"));
        $current_items = json_decode($current_order['items'], true);

        // Restore current stock
        foreach ($current_items as $item) {
            mysqli_query($con, "UPDATE produk SET stok = stok + {$item['jumlah']} WHERE id = {$item['produk_id']}");
        }

        // Handle new products
        $produk_ids = $_POST['produk_id'] ?? [];
        $jumlahs = $_POST['jumlah'] ?? [];

        $new_items = [];
        $total_semua = 0;

        foreach ($produk_ids as $index => $produk_id) {
            if (!empty($produk_id) && !empty($jumlahs[$index]) && $jumlahs[$index] > 0) {
                $produk = mysqli_fetch_assoc(mysqli_query($con, "SELECT * FROM produk WHERE id='$produk_id'"));

                if ($produk && $produk['stok'] >= $jumlahs[$index]) {
                    $new_items[] = [
                        'produk_id' => $produk_id,
                        'nama_produk' => $produk['nama_produk'],
                        'harga' => $produk['harga'],
                        'jumlah' => $jumlahs[$index],
                        'total' => $produk['harga'] * $jumlahs[$index]
                    ];
                    $total_semua += $produk['harga'] * $jumlahs[$index];

                    // Decrease stock
                    mysqli_query($con, "UPDATE produk SET stok = stok - {$jumlahs[$index]} WHERE id = $produk_id");
                }
            }
        }

        if (!empty($new_items)) {
            $items_json = json_encode($new_items);

            $query = mysqli_query($con,
                "UPDATE pesanan SET nama_customer='$nama', telepon='$telepon', email='$email',
                 alamat='$alamat', items='$items_json', total='$total_semua', metode_pembayaran='$metode_pembayaran'
                 WHERE id='$id'"
            );

            if ($query) {
                header("Location: pesanan.php?updated=1");
                exit();
            } else {
                $error = "Gagal mengupdate pesanan.";
            }
        } else {
            $error = "Minimal 1 produk harus dipilih.";
        }
    }
}

// Filter by status
$status_filter = isset($_GET['status']) ? $_GET['status'] : 'all';

// Count orders by status
$pending_count = mysqli_fetch_assoc(mysqli_query($con, "SELECT COUNT(*) as count FROM pesanan WHERE status='pending'"))['count'];
$confirmed_count = mysqli_fetch_assoc(mysqli_query($con, "SELECT COUNT(*) as count FROM pesanan WHERE status='confirmed'"))['count'];
$processing_count = mysqli_fetch_assoc(mysqli_query($con, "SELECT COUNT(*) as count FROM pesanan WHERE status='processing'"))['count'];
$shipped_count = mysqli_fetch_assoc(mysqli_query($con, "SELECT COUNT(*) as count FROM pesanan WHERE status='shipped'"))['count'];
$delivered_count = mysqli_fetch_assoc(mysqli_query($con, "SELECT COUNT(*) as count FROM pesanan WHERE status='delivered'"))['count'];
$cancelled_count = mysqli_fetch_assoc(mysqli_query($con, "SELECT COUNT(*) as count FROM pesanan WHERE status='cancelled'"))['count'];

// Statistics
$total_orders = mysqli_fetch_assoc(mysqli_query($con, "SELECT COUNT(*) as count FROM pesanan"))['count'];
$total_revenue = mysqli_fetch_assoc(mysqli_query($con, "SELECT SUM(total) as total FROM pesanan WHERE status != 'cancelled'"))['total'] ?? 0;
$today_orders = mysqli_fetch_assoc(mysqli_query($con, "SELECT COUNT(*) as count FROM pesanan WHERE DATE(tanggal) = CURDATE()"))['count'];

// Search functionality
$search = isset($_GET['search']) ? trim($_GET['search']) : '';
$query_str = "SELECT * FROM pesanan";
$conditions = [];

if ($status_filter != 'all') {
    $conditions[] = "status = '$status_filter'";
}
if (!empty($search)) {
    $conditions[] = "(kode_pesanan LIKE '%$search%' OR nama_customer LIKE '%$search%' OR telepon LIKE '%$search%')";
}

if (!empty($conditions)) {
    $query_str .= " WHERE " . implode(" AND ", $conditions);
}

$query_str .= " ORDER BY tanggal DESC";
$orders = mysqli_query($con, $query_str);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Pesanan | DailyOutfit Admin</title>
    <link rel="stylesheet" href="../bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        body {
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            font-family: "Poppins", sans-serif;
            min-height: 100vh;
        }

        .container {
            background: rgba(255, 255, 255, 0.9);
            border-radius: 20px;
            padding: 30px;
            margin-top: 30px;
            margin-bottom: 30px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        }

        h3 {
            color: #2c3e50;
            font-weight: 700;
            text-align: center;
            margin-bottom: 30px;
        }

        .status-badge {
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 0.85em;
            font-weight: 600;
        }

        .status-pending { background: #f39c12; color: white; }
        .status-confirmed { background: #3498db; color: white; }
        .status-processing { background: #e74c3c; color: white; }
        .status-shipped { background: #9b59b6; color: white; }
        .status-delivered { background: #27ae60; color: white; }
        .status-cancelled { background: #7f8c8d; color: white; }

        .status-filter {
            display: flex;
            gap: 8px;
            margin-bottom: 20px;
            flex-wrap: wrap;
        }

        .status-btn {
            padding: 8px 16px;
            border: none;
            border-radius: 20px;
            cursor: pointer;
            font-size: 0.9em;
            font-weight: 500;
            transition: all 0.3s ease;
        }

        .status-btn.active {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0,0,0,0.2);
        }
    </style>
</head>
<body>

<?php require "navbar.php"; ?>

<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3><i class="fas fa-shopping-bag me-2"></i>Manajemen Pesanan</h3>
        <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#addOrderModal">
            <i class="fas fa-plus me-2"></i>Tambah Pesanan
        </button>
    </div>

    <!-- Statistics Cards -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card text-white bg-primary mb-3">
                <div class="card-body">
                    <div class="card-title">
                        <h5><i class="fas fa-shopping-cart me-2"></i>Total Pesanan</h5>
                    </div>
                    <h3><?php echo number_format($total_orders); ?></h3>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-white bg-success mb-3">
                <div class="card-body">
                    <div class="card-title">
                        <h5><i class="fas fa-dollar-sign me-2"></i>Total Pendapatan</h5>
                    </div>
                    <h3>Rp <?php echo number_format($total_revenue, 0, ',', '.'); ?></h3>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-white bg-warning mb-3">
                <div class="card-body">
                    <div class="card-title">
                        <h5><i class="fas fa-clock me-2"></i>Pending</h5>
                    </div>
                    <h3><?php echo number_format($pending_count); ?></h3>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-white bg-info mb-3">
                <div class="card-body">
                    <div class="card-title">
                        <h5><i class="fas fa-calendar-day me-2"></i>Pesanan Hari Ini</h5>
                    </div>
                    <h3><?php echo number_format($today_orders); ?></h3>
                </div>
            </div>
        </div>
    </div>

    <!-- Search and Filter -->
    <div class="row mb-3">
        <div class="col-md-6">
            <form method="GET" class="d-flex">
                <input type="hidden" name="status" value="<?php echo $status_filter; ?>">
                <input type="text" name="search" class="form-control me-2" placeholder="Cari kode pesanan, nama customer, telepon..." value="<?php echo htmlspecialchars($search); ?>">
                <button type="submit" class="btn btn-outline-primary">Cari</button>
                <?php if(!empty($search)): ?>
                <a href="pesanan.php?status=<?php echo $status_filter; ?>" class="btn btn-outline-secondary ms-2">Reset</a>
                <?php endif; ?>
            </form>
        </div>
    </div>

    <!-- Status Filter -->
    <div class="status-filter mb-4">
        <a href="pesanan.php<?php echo !empty($search) ? '?search=' . urlencode($search) . '&status=all' : '?status=all'; ?>" class="status-btn <?php echo ($status_filter == 'all') ? 'active' : ''; ?>"
           style="background: #95a5a6; color: white;">All (<?php echo $total_orders; ?>)
        </a>
        <a href="pesanan.php<?php echo !empty($search) ? '?search=' . urlencode($search) . '&status=pending' : '?status=pending'; ?>" class="status-btn <?php echo ($status_filter == 'pending') ? 'active' : ''; ?> status-pending">
            Pending (<?php echo $pending_count; ?>)
        </a>
        <a href="pesanan.php<?php echo !empty($search) ? '?search=' . urlencode($search) . '&status=confirmed' : '?status=confirmed'; ?>" class="status-btn <?php echo ($status_filter == 'confirmed') ? 'active' : ''; ?> status-confirmed">
            Confirmed (<?php echo $confirmed_count; ?>)
        </a>
        <a href="pesanan.php<?php echo !empty($search) ? '?search=' . urlencode($search) . '&status=processing' : '?status=processing'; ?>" class="status-btn <?php echo ($status_filter == 'processing') ? 'active' : ''; ?> status-processing">
            Processing (<?php echo $processing_count; ?>)
        </a>
        <a href="pesanan.php<?php echo !empty($search) ? '?search=' . urlencode($search) . '&status=shipped' : '?status=shipped'; ?>" class="status-btn <?php echo ($status_filter == 'shipped') ? 'active' : ''; ?> status-shipped">
            Shipped (<?php echo $shipped_count; ?>)
        </a>
        <a href="pesanan.php<?php echo !empty($search) ? '?search=' . urlencode($search) . '&status=delivered' : '?status=delivered'; ?>" class="status-btn <?php echo ($status_filter == 'delivered') ? 'active' : ''; ?> status-delivered">
            Delivered (<?php echo $delivered_count; ?>)
        </a>
    </div>

    <div class="table-responsive">
        <table class="table table-striped table-hover">
            <thead class="table-dark">
                <tr>
                    <th>ID Pesanan</th>
                    <th>Tanggal</th>
                    <th>Customer</th>
                    <th>Total</th>
                    <th>Pembayaran</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php while($order = mysqli_fetch_assoc($orders)): ?>
                <tr>
                    <td><?php echo htmlspecialchars($order['kode_pesanan']); ?></td>
                    <td><?php echo date('d/m/Y H:i', strtotime($order['tanggal'])); ?></td>
                    <td><?php echo htmlspecialchars($order['nama_customer']); ?><br><small class="text-muted"><?php echo htmlspecialchars($order['telepon']); ?></small></td>
                    <td>Rp <?php echo number_format($order['total'], 0, ',', '.'); ?></td>
                    <td><?php echo htmlspecialchars(ucfirst($order['metode_pembayaran'])); ?></td>
                    <td>
                        <form method="post" class="d-inline">
                            <input type="hidden" name="pesanan_id" value="<?php echo $order['id']; ?>">
                            <select name="status" class="form-control form-control-sm" onchange="this.form.submit()">
                                <option value="pending" <?php echo ($order['status'] == 'pending') ? 'selected' : ''; ?>>Pending</option>
                                <option value="confirmed" <?php echo ($order['status'] == 'confirmed') ? 'selected' : ''; ?>>Confirmed</option>
                                <option value="processing" <?php echo ($order['status'] == 'processing') ? 'selected' : ''; ?>>Processing</option>
                                <option value="shipped" <?php echo ($order['status'] == 'shipped') ? 'selected' : ''; ?>>Shipped</option>
                                <option value="delivered" <?php echo ($order['status'] == 'delivered') ? 'selected' : ''; ?>>Delivered</option>
                                <option value="cancelled" <?php echo ($order['status'] == 'cancelled') ? 'selected' : ''; ?>>Cancelled</option>
                            </select>
                            <input type="hidden" name="update_status" value="1">
                        </form>
                    </td>
                    <td>
                        <div class="btn-group" role="group">
                            <button class="btn btn-sm btn-info" data-bs-toggle="modal" data-bs-target="#orderDetailModal<?php echo $order['id']; ?>" title="Detail">
                                <i class="fas fa-eye"></i>
                            </button>
                            <button class="btn btn-sm btn-warning" data-bs-toggle="modal" data-bs-target="#editOrderModal<?php echo $order['id']; ?>" title="Edit">
                                <i class="fas fa-edit"></i>
                            </button>
                            <button class="btn btn-sm btn-danger" onclick="deleteOrder(<?php echo $order['id']; ?>, '<?php echo htmlspecialchars($order['kode_pesanan']); ?>')" title="Hapus">
                                <i class="fas fa-trash"></i>
                            </button>
                        </div>
                    </td>
                </tr>

                <!-- Order Detail Modal -->
                <div class="modal fade" id="orderDetailModal<?php echo $order['id']; ?>" tabindex="-1" aria-labelledby="orderDetailModalLabel" aria-hidden="true">
                    <div class="modal-dialog modal-lg">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="orderDetailModalLabel">Detail Pesanan - <?php echo htmlspecialchars($order['kode_pesanan']); ?></h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                                <div class="row">
                                    <div class="col-md-6">
                                        <h6>Informasi Customer</h6>
                                        <p><strong>Nama:</strong> <?php echo htmlspecialchars($order['nama_customer']); ?></p>
                                        <p><strong>Telepon:</strong> <?php echo htmlspecialchars($order['telepon']); ?></p>
                                        <p><strong>Email:</strong> <?php echo htmlspecialchars($order['email'] ?? '-'); ?></p>
                                        <p><strong>Alamat:</strong> <?php echo nl2br(htmlspecialchars($order['alamat'])); ?></p>
                                    </div>
                                    <div class="col-md-6">
                                        <h6>Informasi Pesanan</h6>
                                        <p><strong>Kode Pesanan:</strong> <?php echo htmlspecialchars($order['kode_pesanan']); ?></p>
                                        <p><strong>Tanggal:</strong> <?php echo date('d/m/Y H:i', strtotime($order['tanggal'])); ?></p>
                                        <p><strong>Pembayaran:</strong> <?php echo htmlspecialchars(ucfirst($order['metode_pembayaran'])); ?></p>
                                        <p><strong>Status:</strong> <span class="status-badge status-<?php echo $order['status']; ?>"><?php echo ucfirst($order['status']); ?></span></p>
                                    </div>
                                </div>
                                <hr>
                                <h6>Detail Produk</h6>
                                <div class="table-responsive">
                                    <table class="table table-sm">
                                        <thead>
                                            <tr>
                                                <th>Produk</th>
                                                <th>Harga</th>
                                                <th>Jumlah</th>
                                                <th>Subtotal</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                            $items = json_decode($order['items'], true);
                                            foreach($items as $item):
                                            ?>
                                            <tr>
                                                <td><?php echo htmlspecialchars($item['nama_produk']); ?></td>
                                                <td>Rp <?php echo number_format($item['harga'], 0, ',', '.'); ?></td>
                                                <td><?php echo $item['jumlah']; ?></td>
                                                <td>Rp <?php echo number_format($item['total'], 0, ',', '.'); ?></td>
                                            </tr>
                                            <?php endforeach; ?>
                                        </tbody>
                                        <tfoot>
                                            <tr>
                                                <th colspan="3">Total</th>
                                                <th>Rp <?php echo number_format($order['total'], 0, ',', '.'); ?></th>
                                            </tr>
                                        </tfoot>
                                    </table>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Edit Order Modal -->
                <div class="modal fade" id="editOrderModal<?php echo $order['id']; ?>" tabindex="-1" aria-labelledby="editOrderModalLabel" aria-hidden="true">
                    <div class="modal-dialog modal-xl">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="editOrderModalLabel">Edit Pesanan - <?php echo htmlspecialchars($order['kode_pesanan']); ?></h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <form method="post">
                                <div class="modal-body">
                                    <input type="hidden" name="order_id" value="<?php echo $order['id']; ?>">
                                    <input type="hidden" name="edit_order" value="1">

                                    <div class="row">
                                        <div class="col-md-6">
                                            <h6>Informasi Customer</h6>
                                            <div class="mb-3">
                                                <label class="form-label">Nama Customer</label>
                                                <input type="text" class="form-control" name="nama" value="<?php echo htmlspecialchars($order['nama_customer']); ?>" required>
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label">Telepon</label>
                                                <input type="text" class="form-control" name="telepon" value="<?php echo htmlspecialchars($order['telepon']); ?>" required>
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label">Email</label>
                                                <input type="email" class="form-control" name="email" value="<?php echo htmlspecialchars($order['email'] ?? ''); ?>">
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label">Alamat</label>
                                                <textarea class="form-control" name="alamat" rows="3" required><?php echo htmlspecialchars($order['alamat']); ?></textarea>
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label">Metode Pembayaran</label>
                                                <select class="form-control" name="metode_pembayaran" required>
                                                    <option value="cod" <?php echo ($order['metode_pembayaran'] == 'cod') ? 'selected' : ''; ?>>COD (Cash on Delivery)</option>
                                                    <option value="transfer" <?php echo ($order['metode_pembayaran'] == 'transfer') ? 'selected' : ''; ?>>Transfer Bank</option>
                                                    <option value="ewallet" <?php echo ($order['metode_pembayaran'] == 'ewallet') ? 'selected' : ''; ?>>E-Wallet</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <h6>Produk Pesanan</h6>
                                            <div id="productList<?php echo $order['id']; ?>">
                                                <?php
                                                $current_items = json_decode($order['items'], true);
                                                foreach($current_items as $index => $item):
                                                ?>
                                                <div class="product-item mb-3 p-3 border rounded">
                                                    <div class="row">
                                                        <div class="col-md-6">
                                                            <label class="form-label">Produk</label>
                                                            <select class="form-control produk-select" name="produk_id[]">
                                                                <?php
                                                                $produk_query = mysqli_query($con, "SELECT * FROM produk ORDER BY nama_produk");
                                                                while($p = mysqli_fetch_assoc($produk_query)){
                                                                    $selected = ($p['id'] == $item['produk_id']) ? 'selected' : '';
                                                                    echo "<option value='{$p['id']}' {$selected} data-price='{$p['harga']}' data-stock='{$p['stok']}'>{$p['nama_produk']} (Stok: {$p['stok']}) - Rp " . number_format($p['harga'], 0, ',', '.') . "</option>";
                                                                }
                                                                ?>
                                                            </select>
                                                        </div>
                                                        <div class="col-md-3">
                                                            <label class="form-label">Jumlah</label>
                                                            <input type="number" class="form-control jumlah-input" name="jumlah[]" value="<?php echo $item['jumlah']; ?>" min="1" required>
                                                        </div>
                                                        <div class="col-md-3">
                                                            <label class="form-label">Total</label>
                                                            <input type="text" class="form-control total-display" value="Rp <?php echo number_format($item['total'], 0, ',', '.'); ?>" readonly>
                                                            <input type="hidden" class="total-hidden" name="total_hidden[]" value="0">
                                                            <button type="button" class="btn btn-sm btn-danger mt-1 remove-product float-end">
                                                                <i class="fas fa-trash"></i> Hapus
                                                            </button>
                                                        </div>
                                                    </div>
                                                </div>
                                                <?php endforeach; ?>
                                            </div>
                                            <button type="button" class="btn btn-outline-primary" onclick="addProduct(<?php echo $order['id']; ?>)">
                                                <i class="fas fa-plus"></i> Tambah Produk
                                            </button>
                                        </div>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                    <button type="submit" class="btn btn-warning">
                                        <i class="fas fa-save"></i> Update Pesanan
                                    </button>
                                </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

                <?php endwhile; ?>
            </tbody>
        </table>
    </div>

    <?php if(mysqli_num_rows($orders) == 0): ?>
        <div class="text-center py-5">
            <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
            <h5>Tidak ada pesanan</h5>
            <p class="text-muted">Belum ada pesanan dengan status ini.</p>
        </div>
    <?php endif; ?>

    <!-- Add Order Modal -->
    <div class="modal fade" id="addOrderModal" tabindex="-1" aria-labelledby="addOrderModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="addOrderModalLabel">Tambah Pesanan Baru</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form method="post">
                    <div class="modal-body">
                        <input type="hidden" name="add_order" value="1">

                        <div class="row">
                            <div class="col-md-6">
                                <h6>Informasi Customer</h6>
                                <div class="mb-3">
                                    <label class="form-label">Nama Customer*</label>
                                    <input type="text" class="form-control" name="nama" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Telepon*</label>
                                    <input type="text" class="form-control" name="telepon" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Email</label>
                                    <input type="email" class="form-control" name="email">
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Alamat*</label>
                                    <textarea class="form-control" name="alamat" rows="3" required></textarea>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Metode Pembayaran*</label>
                                    <select class="form-control" name="metode_pembayaran" required>
                                        <option value="">Pilih metode pembayaran</option>
                                        <option value="cod">COD (Cash on Delivery)</option>
                                        <option value="transfer">Transfer Bank</option>
                                        <option value="ewallet">E-Wallet</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <h6>Produk Pesanan</h6>
                                <div id="addProductList">
                                    <!-- Products will be added here -->
                                </div>
                                <button type="button" class="btn btn-outline-primary" onclick="addNewProduct()">
                                    <i class="fas fa-plus"></i> Tambah Produk
                                </button>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-success">
                            <i class="fas fa-save"></i> Simpan Pesanan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

</div>

<script src="../bootstrap/js/bootstrap.bundle.min.js"></script>

<script>
function deleteOrder(id, kode) {
    if (confirm('Apakah Anda yakin ingin menghapus pesanan ' + kode + '?')) {
        // Create a form and submit it
        var form = document.createElement('form');
        form.method = 'POST';
        form.action = '';

        var inputId = document.createElement('input');
        inputId.type = 'hidden';
        inputId.name = 'delete_order';
        inputId.value = id;

        form.appendChild(inputId);
        document.body.appendChild(form);
        form.submit();
    }
}

function addNewProduct() {
    // Get available products
    fetch('get_products.php')
        .then(response => response.json())
        .then(products => {
            const container = document.getElementById('addProductList');
            const productDiv = document.createElement('div');
            productDiv.className = 'product-item mb-3 p-3 border rounded';

            productDiv.innerHTML = `
                <div class="row">
                    <div class="col-md-6">
                        <label class="form-label">Produk</label>
                        <select class="form-control produk-select" name="produk_id[]" required>
                            <option value="">Pilih produk</option>
                            ${products.map(p => `<option value="${p.id}" data-price="${p.harga}" data-stock="${p.stok}">${p.nama_produk} (Stok: ${p.stok}) - Rp ${p.harga.toLocaleString('id-ID')}</option>`).join('')}
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Jumlah</label>
                        <input type="number" class="form-control jumlah-input" name="jumlah[]" min="1" value="1" required>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Total</label>
                        <input type="text" class="form-control total-display" value="Rp 0" readonly>
                        <input type="hidden" class="total-hidden" value="0">
                        <button type="button" class="btn btn-sm btn-danger mt-1 remove-new-product float-end">
                            <i class="fas fa-trash"></i> Hapus
                        </button>
                    </div>
                </div>
            `;

            container.appendChild(productDiv);

            // Add event listeners
            const select = productDiv.querySelector('.produk-select');
            const jumlahInput = productDiv.querySelector('.jumlah-input');
            const totalDisplay = productDiv.querySelector('.total-display');
            const totalHidden = productDiv.querySelector('.total-hidden');
            const removeBtn = productDiv.querySelector('.remove-new-product');

            select.addEventListener('change', () => updateTotal(select, jumlahInput, totalDisplay, totalHidden));
            jumlahInput.addEventListener('input', () => updateTotal(select, jumlahInput, totalDisplay, totalHidden));
            removeBtn.addEventListener('click', () => productDiv.remove());
        });
}

function addProduct(orderId) {
    // Get available products for editing
    fetch('get_products.php')
        .then(response => response.json())
        .then(products => {
            const container = document.getElementById('productList' + orderId);
            const productDiv = document.createElement('div');
            productDiv.className = 'product-item mb-3 p-3 border rounded';

            productDiv.innerHTML = `
                <div class="row">
                    <div class="col-md-6">
                        <label class="form-label">Produk</label>
                        <select class="form-control produk-select" name="produk_id[]" required>
                            <option value="">Pilih produk</option>
                            ${products.map(p => `<option value="${p.id}" data-price="${p.harga}" data-stock="${p.stok}">${p.nama_produk} (Stok: ${p.stok}) - Rp ${p.harga.toLocaleString('id-ID')}</option>`).join('')}
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Jumlah</label>
                        <input type="number" class="form-control jumlah-input" name="jumlah[]" min="1" value="1" required>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Total</label>
                        <input type="text" class="form-control total-display" value="Rp 0" readonly>
                        <input type="hidden" class="total-hidden" value="0">
                        <button type="button" class="btn btn-sm btn-danger mt-1 remove-new-product float-end">
                            <i class="fas fa-trash"></i> Hapus
                        </button>
                    </div>
                </div>
            `;

            container.appendChild(productDiv);

            // Add event listeners
            const select = productDiv.querySelector('.produk-select');
            const jumlahInput = productDiv.querySelector('.jumlah-input');
            const totalDisplay = productDiv.querySelector('.total-display');
            const totalHidden = productDiv.querySelector('.total-hidden');
            const removeBtn = productDiv.querySelector('.remove-new-product');

            select.addEventListener('change', () => updateTotal(select, jumlahInput, totalDisplay, totalHidden));
            jumlahInput.addEventListener('input', () => updateTotal(select, jumlahInput, totalDisplay, totalHidden));
            removeBtn.addEventListener('click', () => productDiv.remove());
        });
}

function updateTotal(selectElement, jumlahElement, displayElement, hiddenElement) {
    const price = parseInt(selectElement.selectedOptions[0]?.getAttribute('data-price') || 0);
    const jumlah = parseInt(jumlahElement.value || 0);
    const total = price * jumlah;

    displayElement.value = 'Rp ' + total.toLocaleString('id-ID');
    hiddenElement.value = total;
}

// Initialize event listeners for existing products
document.addEventListener('DOMContentLoaded', function() {
    // Add listeners for remove buttons
    document.querySelectorAll('.remove-product').forEach(btn => {
        btn.addEventListener('click', function() {
            if (confirm('Apakah Anda yakin ingin menghapus produk ini dari pesanan?')) {
                this.closest('.product-item').remove();
            }
        });
    });

    // Initialize totals for existing products in edit modal
    document.querySelectorAll('.produk-select').forEach(select => {
        const productItem = select.closest('.product-item');
        const jumlahInput = productItem.querySelector('.jumlah-input');
        const totalDisplay = productItem.querySelector('.total-display');
        const totalHidden = productItem.querySelector('.total-hidden');

        // Update initial total
        updateTotal(select, jumlahInput, totalDisplay, totalHidden);

        // Add listeners
        select.addEventListener('change', () => updateTotal(select, jumlahInput, totalDisplay, totalHidden));
        jumlahInput.addEventListener('input', () => updateTotal(select, jumlahInput, totalDisplay, totalHidden));
    });
});
</script>

</body>
