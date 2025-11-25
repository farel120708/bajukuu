<?php
require "../koneksi.php";

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    // Ambil data gambar produk untuk dihapus
    $query = mysqli_query($con, "SELECT gambar FROM produk WHERE id = '$id'");
    $data = mysqli_fetch_assoc($query);
    $gambar = $data['gambar'];

    // Hapus file gambar jika ada
    if ($gambar && file_exists("images/" . $gambar)) {
        unlink("images/" . $gambar);
    }

    // Hapus data produk dari database
    mysqli_query($con, "DELETE FROM produk WHERE id = '$id'");
    
    header("Location: produk.php");
}
?>
