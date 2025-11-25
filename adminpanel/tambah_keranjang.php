<?php
session_start();
require "../koneksi.php";

if (isset($_POST['produk_id'])) {
    $produk_id = $_POST['produk_id'];

    // Ambil data produk
    $produk = mysqli_fetch_assoc(mysqli_query($con, "SELECT * FROM produk WHERE id='$produk_id'"));

    if ($produk) {
        // Siapkan cart untuk customer jika belum ada
        if (!isset($_SESSION['customer_cart'])) {
            $_SESSION['customer_cart'] = [];
        }

        // Cek apakah produk sudah ada di cart
        $found = false;
        foreach ($_SESSION['customer_cart'] as &$item) {
            if ($item['produk_id'] == $produk_id) {
                // Jika sudah ada, tambah jumlah
                $item['jumlah'] += 1;
                $item['total'] = $item['harga'] * $item['jumlah'];
                $found = true;
                break;
            }
        }

        // Jika belum ada, tambah baru
        if (!$found) {
            $_SESSION['customer_cart'][] = [
                'produk_id' => $produk_id,
                'nama_produk' => $produk['nama_produk'],
                'harga' => $produk['harga'],
                'jumlah' => 1,
                'total' => $produk['harga'] * 1
            ];
        }

        // Redirect ke keranjang dengan pesan sukses
        header("Location: keranjang.php?added=1");
        exit();
    }
}

// Jika ada error, redirect kembali
header("Location: index.php");
exit();
?>
