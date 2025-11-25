<?php
session_start();
require "../koneksi.php";
date_default_timezone_set('Asia/Jakarta');

// Cek login
if (!isset($_SESSION['login']) || $_SESSION['login'] != true) {
    header("Location: login.php");
    exit();
}

// Cek role admin
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: index.php");
    exit();
}

// Siapkan keranjang jika belum ada
if (!isset($_SESSION['keranjang'])) {
    $_SESSION['keranjang'] = [];
}

/* =================== TAMBAH KERANJANG =================== */
if (isset($_POST['tambah_keranjang'])) {
    $produk_id = $_POST['produk_id'];
    $jumlah = $_POST['jumlah'];

    $produk = mysqli_fetch_assoc(mysqli_query($con, "SELECT * FROM produk WHERE id='$produk_id'"));

    $_SESSION['keranjang'][] = [
        'produk_id' => $produk_id,
        'nama_produk' => $produk['nama_produk'],
        'harga' => $produk['harga'],
        'jumlah' => $jumlah,
        'total' => $produk['harga'] * $jumlah
    ];

    echo "<script>alert('Barang ditambahkan!');</script>";
}

/* =================== HAPUS KERANJANG =================== */
if (isset($_GET['hapus_keranjang'])) {
    $index = $_GET['hapus_keranjang'];
    unset($_SESSION['keranjang'][$index]);
    $_SESSION['keranjang'] = array_values($_SESSION['keranjang']);
}

/* =================== CHECKOUT =================== */
if (isset($_POST['checkout'])) {

    $bayar = $_POST['bayar'];

    $total_semua = 0;
    foreach ($_SESSION['keranjang'] as $i) {
        $total_semua += $i['total'];
    }

    if ($bayar < $total_semua) {
        echo "<script>alert('Uang tidak cukup!');</script>";
    } else {

        $kembalian = $bayar - $total_semua;
        $kode = "TRX" . time();

        // → FIX TANPA KOLOM "kasir"
        $query = mysqli_query($con,
            "INSERT INTO transaksi (kode_transaksi, tanggal, total, bayar, kembalian)
             VALUES ('$kode', NOW(), '$total_semua', '$bayar', '$kembalian')"
        );

        if ($query) {
            // Kurangi stok produk berdasarkan keranjang
            foreach ($_SESSION['keranjang'] as $item) {
                $produk_id = $item['produk_id'];
                $jumlah = $item['jumlah'];
                mysqli_query($con, "UPDATE produk SET stok = stok - $jumlah WHERE id = $produk_id");
            }

            $_SESSION['keranjang'] = [];
            echo "<script>alert('Transaksi berhasil! Kembalian: Rp " . number_format($kembalian,0,',','.') . "');window.location='kasir.php';</script>";
        } else {
            echo "<script>alert('Gagal menyimpan transaksi!');</script>";
        }
    }
}

/* =================== UBAH TRANSAKSI =================== */
if (isset($_POST['ubah'])) {
    $id = $_POST['id'];
    $total = $_POST['total'];
    $bayar = $_POST['bayar'];
    $kembalian = $_POST['kembalian'];

    $calculated_kembalian = $bayar - $total;

    if ($bayar >= $total && $kembalian == $calculated_kembalian) {
        mysqli_query($con, "UPDATE transaksi SET total='$total', bayar='$bayar', kembalian='$kembalian' WHERE id='$id'");
        header("Location: kasir.php");
    } else {
        echo "<script>alert('Data tidak valid!');</script>";
    }
}

/* =================== HAPUS TRANSAKSI =================== */
if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    mysqli_query($con, "DELETE FROM transaksi WHERE id='$id'");
    header("Location: kasir.php");
}

?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kasir | LookUp Store</title>
    <link rel="stylesheet" href="../bootstrap/css/bootstrap.min.css">
</head>
<body>

<?php require "navbar.php"; ?>

<div class="container mt-4">

<h3>Kasir</h3>
<hr>

<!-- FORM TAMBAH KERANJANG -->
<h5>Tambah Barang</h5>
<form action="" method="post">
    <div class="row">
        <div class="col-md-4">
            <label>Pilih Produk</label>
            <select name="produk_id" class="form-control" required>
                <option value="">Pilih Produk</option>
                <?php
                $p = mysqli_query($con, "SELECT * FROM produk ORDER BY nama_produk ASC");
                while ($d = mysqli_fetch_assoc($p)) {
                    echo "<option value='{$d['id']}'>{$d['nama_produk']} - Rp " . number_format($d['harga'],0,',','.') . "</option>";
                }
                ?>
            </select>
        </div>
        <div class="col-md-3">
            <label class="text-center">Jumlah</label>
            <input type="number" name="jumlah" class="form-control" min="1" required>
        </div>
        <div class="col-md-3">
            <label>&nbsp;</label>
            <button name="tambah_keranjang" class="btn btn-primary w-100">Tambah</button>
        </div>
    </div>
</form>

<?php if (!empty($_SESSION['keranjang'])): ?>
<br>
<h5>Keranjang</h5>
<table class="table table-bordered">
    <thead class="table-dark text-center">
        <tr>
            <th>No</th>
            <th>Produk</th>
            <th>Harga</th>
            <th>Jumlah</th>
            <th>Total</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
    <?php 
    $no = 1; 
    $total_keranjang = 0;
    foreach ($_SESSION['keranjang'] as $i => $item):
        $total_keranjang += $item['total'];
    ?>
        <tr class="text-center">
            <td><?= $no++; ?></td>
            <td><?= $item['nama_produk']; ?></td>
            <td>Rp <?= number_format($item['harga'],0,',','.'); ?></td>
            <td><?= $item['jumlah']; ?></td>
            <td>Rp <?= number_format($item['total'],0,',','.'); ?></td>
            <td>
                <a href="kasir.php?hapus_keranjang=<?= $i; ?>" class="btn btn-danger btn-sm">Hapus</a>
            </td>
        </tr>
    <?php endforeach; ?>
    </tbody>
    <tfoot>
        <tr class="table-dark text-center">
            <th colspan="4">Total Semua</th>
            <th>Rp <?= number_format($total_keranjang,0,',','.'); ?></th>
            <th></th>
        </tr>
    </tfoot>
</table>

<!-- CHECKOUT -->
<h5>Checkout</h5>
<form method="post">
    <div class="row">
        <div class="col-md-4">
            <input type="number" name="bayar" class="form-control" placeholder="Bayar (Rp)" required>
        </div>
        <div class="col-md-4">
            <button name="checkout" class="btn btn-success w-100">Bayar & Simpan</button>
        </div>
    </div>
</form>
<?php endif; ?>

<?php if (isset($_GET['edit'])):
$row = mysqli_fetch_assoc(mysqli_query($con, "SELECT * FROM transaksi WHERE id='{$_GET['edit']}'"));
?>
<hr>
<h5>Edit Transaksi #<?= $row['id']; ?></h5>
<form action="" method="post">
    <input type="hidden" name="id" value="<?= $row['id']; ?>">
    <div class="row">
        <div class="col-md-3">
            <input type="number" name="total" class="form-control" placeholder="Total" value="<?= $row['total']; ?>" required>
        </div>
        <div class="col-md-3">
            <input type="number" name="bayar" class="form-control" placeholder="Bayar" value="<?= $row['bayar']; ?>" required>
        </div>
        <div class="col-md-3">
            <input type="number" name="kembalian" class="form-control" placeholder="Kembalian" value="<?= $row['kembalian']; ?>" required>
        </div>
        <div class="col-md-3">
            <button type="submit" name="ubah" class="btn btn-warning w-100">Simpan</button>
        </div>
    </div>
</form>
<a href="kasir.php" class="btn btn-secondary mt-2">Batal</a>
<?php endif; ?>

<hr>

<h5>Riwayat Transaksi</h5>
<table class="table table-bordered">
    <thead class="table-dark text-center">
        <tr>
            <th>No</th>
            <th>Tanggal</th>
            <th>Total</th>
            <th>Bayar</th>
            <th>Kembalian</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
    <?php
    $q = mysqli_query($con, "SELECT * FROM transaksi ORDER BY id DESC");
    $n = 1;
    while ($r = mysqli_fetch_assoc($q)):
    ?>
        <tr class="text-center">
            <td><?= $n++; ?></td>
            <td><?= $r['tanggal']; ?></td>
            <td>Rp <?= number_format($r['total'],0,',','.'); ?></td>
            <td>Rp <?= number_format($r['bayar'],0,',','.'); ?></td>
            <td>Rp <?= number_format($r['kembalian'],0,',','.'); ?></td>
            <td>
                <a href="kasir.php?edit=<?= $r['id']; ?>" class="btn btn-warning btn-sm">Ubah</a>
                <a href="struk.php?id=<?= $r['id']; ?>" class="btn btn-info btn-sm" target="_blank">Struk</a>
                <a onclick="return confirm('Hapus transaksi?')"
                   href="kasir.php?hapus=<?= $r['id']; ?>"
                   class="btn btn-danger btn-sm">Hapus</a>
            </td>
        </tr>
    <?php endwhile; ?>
    </tbody>
</table>

</div>

</body>
</html>
