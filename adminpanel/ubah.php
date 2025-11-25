<?php
require "../koneksi.php";

$id = $_GET['id'] ?? '';
$produk = null;

if ($id) {
    $query = mysqli_query($con, "SELECT * FROM produk WHERE id = '$id'");
    $produk = mysqli_fetch_assoc($query);
}

if (!$produk) {
    header("Location: produk.php");
    exit;
}

// Update data
if (isset($_POST['ubah'])) {
    $nama = $_POST['nama'];
    $harga = $_POST['harga'];
    $stok = $_POST['stok'];
    $deskripsi = $_POST['deskripsi'];
    $gambar_lama = $produk['gambar'];

    $gambar = $_FILES['gambar']['name'] ?? '';
    $tmp = $_FILES['gambar']['tmp_name'] ?? '';

    if ($gambar != "") {
        $target = "images/" . basename($gambar);
        if (move_uploaded_file($tmp, $target)) {
            // Hapus gambar lama jika bukan default
            if ($gambar_lama && $gambar_lama != "default.jpg" && file_exists("images/" . $gambar_lama)) {
                unlink("images/" . $gambar_lama);
            }
            $gambar_baru = basename($gambar);
        } else {
            $gambar_baru = $gambar_lama;
        }
    } else {
        $gambar_baru = $gambar_lama;
    }

    mysqli_query($con, "UPDATE produk SET 
                        nama_produk = '$nama', 
                        harga = '$harga', 
                        stok = '$stok', 
                        deskripsi = '$deskripsi', 
                        gambar = '$gambar_baru' 
                        WHERE id = '$id'");
    header("Location: produk.php");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Ubah Produk | LookUp Store</title>
    <link rel="stylesheet" href="../bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        body {
            background: linear-gradient(135deg, #ffffffff 0%, #ffffffff 100%);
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
            margin-bottom: 30px;
            text-align: center;
        }

        .form-control {
            border-radius: 10px;
            border: 2px solid #e9ecef;
            transition: all 0.3s ease;
        }

        .form-control:focus {
            border-color: #2585c5ff;
            box-shadow: 0 0 0 0.2rem rgba(52, 152, 219, 0.25);
        }

        .btn {
            border-radius: 25px;
            font-weight: 600;
            padding: 10px 25px;
            transition: all 0.3s ease;
        }

        .btn-primary {
            background: linear-gradient(135deg, #054a78ff 0%, #2980b9 100%);
            border: none;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(52, 152, 219, 0.4);
        }

        .btn-secondary {
            border-radius: 25px;
            font-weight: 600;
            padding: 10px 25px;
            transition: all 0.3s ease;
        }

        .btn-secondary:hover {
            transform: translateY(-2px);
        }
    </style>
</head>
<body>
<?php require "navbar.php"; ?>

<div class="container mt-4">
    <h3><i class="fas fa-edit me-2"></i> Ubah Produk</h3>
    <hr style="border: 2px solid #3498db; border-radius: 5px;">

    <form action="" method="post" enctype="multipart/form-data">
        <div class="row g-3">
            <div class="col-md-6">
                <label for="nama" class="form-label">Nama Produk</label>
                <input type="text" class="form-control" id="nama" name="nama" value="<?= htmlspecialchars($produk['nama_produk']); ?>" required>
            </div>
            <div class="col-md-6">
                <label for="harga" class="form-label">Harga</label>
                <input type="number" class="form-control" id="harga" name="harga" value="<?= htmlspecialchars($produk['harga']); ?>" required>
            </div>
            <div class="col-md-6">
                <label for="stok" class="form-label">Stok</label>
                <input type="number" class="form-control" id="stok" name="stok" value="<?= htmlspecialchars($produk['stok']); ?>" required>
            </div>
            <div class="col-md-6">
                <label for="deskripsi" class="form-label">Deskripsi</label>
                <input type="text" class="form-control" id="deskripsi" name="deskripsi" value="<?= htmlspecialchars($produk['deskripsi']); ?>">
            </div>
            <div class="col-12">
                <label for="gambar" class="form-label">Gambar Produk</label>
                <input type="file" class="form-control" id="gambar" name="gambar" accept="image/*">
                <small class="form-text text-muted">Biarkan kosong jika tidak ingin mengubah gambar.</small>
                <?php if ($produk['gambar'] && file_exists("images/" . $produk['gambar'])): ?>
                    <div class="mt-2">
                        <img src="images/<?= $produk['gambar']; ?>" alt="Gambar Lama" style="max-width: 200px; max-height: 200px; border-radius: 10px; box-shadow: 0 4px 8px rgba(0,0,0,0.1);">
                    </div>
                <?php endif; ?>
            </div>
        </div>
        <div class="mt-4">
            <button type="submit" name="ubah" class="btn btn-primary">Simpan Perubahan</button>
            <a href="produk.php" class="btn btn-secondary ms-2">Kembali</a>
        </div>
    </form>
</div>

<script src="../bootstrap/js/bootstrap.bundle.min.js"></script>
</body>
</html>
