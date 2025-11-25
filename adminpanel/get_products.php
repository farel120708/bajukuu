<?php
session_start();
require "../koneksi.php";

// Check login and admin role
if (!isset($_SESSION['login']) || $_SESSION['login'] != true || !isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    exit('Unauthorized');
}

// Get all products
$query = mysqli_query($con, "SELECT id, nama_produk, harga, stok FROM produk WHERE stok > 0 ORDER BY nama_produk");
$products = array();

while($row = mysqli_fetch_assoc($query)) {
    $products[] = $row;
}

// Return as JSON
header('Content-Type: application/json');
echo json_encode($products);
?>
