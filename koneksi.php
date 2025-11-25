<?php
    $con = mysqli_connect("localhost", "root", "", "toko_bajukuu");

    if (mysqli_connect_errno()) {
        echo "Koneksi database gagal: " . mysqli_connect_error();
        exit();
    }
?>