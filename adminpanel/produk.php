<?php
session_start();
require "../koneksi.php";

// Check if user is logged in
if (!isset($_SESSION['login']) || $_SESSION['login'] != true) {
    header("Location: login.php");
    exit();
}

// Check if user is admin
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: index.php");
    exit();
}

// Tambah data
if (isset($_POST['tambah'])) {
    $nama = $_POST['nama'];
    $harga = $_POST['harga'];
    $stok = $_POST['stok'];
    $deskripsi = $_POST['deskripsi'];
    $gambar = $_FILES['gambar']['name'];
    $tmp = $_FILES['gambar']['tmp_name'];

    if ($gambar != "") {
        $target = "images/" . basename($gambar);
        move_uploaded_file($tmp, $target);
    } else {
        $gambar = "default.jpg";
    }

    mysqli_query($con, "INSERT INTO produk (nama_produk, harga, stok, deskripsi, gambar) 
                        VALUES ('$nama', '$harga', '$stok', '$deskripsi', '$gambar')");
    header("Location: produk.php");
}

/* ================= UBAH PRODUK ================= */
if (isset($_POST['ubah'])) {
    $id = $_POST['id'];
    $nama = $_POST['nama'];
    $harga = $_POST['harga'];
    $stok = $_POST['stok'];
    $deskripsi = $_POST['deskripsi'];
    $gambar_baru = $_FILES['gambar_baru']['name'];
    $tmp = $_FILES['gambar_baru']['tmp_name'];

    // Ambil gambar lama
    $old_gambar = mysqli_fetch_assoc(mysqli_query($con, "SELECT gambar FROM produk WHERE id='$id'"))['gambar'];

    if ($gambar_baru != "") {
        $target = "images/" . basename($gambar_baru);
        move_uploaded_file($tmp, $target);
        $gambar = $gambar_baru;
    } else {
        $gambar = $old_gambar;
    }

    mysqli_query($con, "UPDATE produk SET nama_produk='$nama', harga='$harga', stok='$stok', deskripsi='$deskripsi', gambar='$gambar' WHERE id='$id'");
    header("Location: produk.php");
}

// Ambil semua data produk
$query = mysqli_query($con, "SELECT * FROM produk ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Produk | LookUp Store</title>
    <link rel="stylesheet" href="../bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <style>
        body {
            background: #ffffff;
            font-family: "Poppins", sans-serif;
        }
        .container {
            background: #fff;
            border-radius: 20px;
            padding: 30px;
            margin-top: 30px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        }
        .btn-primary {
            background: linear-gradient(135deg, #054a78ff, #2980b9);
            border: none;
        }
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(52,152,219,0.4);
        }
        .table thead th {
            background: #2c3e50;
            color: white;
        }
    </style>
</head>
<body>

<?php require "navbar.php"; ?>

<div class="container mt-4">
    <h3><i class="fas fa-tshirt me-2"></i> Kelola Produk</h3>
    <hr>

    <!-- Form Tambah Produk -->
    <form action="" method="post" enctype="multipart/form-data" class="mb-4">
        <div class="row g-2">

            <div class="col-md-3">
                <label>Nama Produk</label>
                <input type="text" name="nama" class="form-control" required>
            </div>

            <div class="col-md-2">
                <label>Harga</label>
                <input type="number" name="harga" class="form-control" required>
            </div>

            <div class="col-md-2">
                <label>Stok</label>
                <input type="number" name="stok" class="form-control" required>
            </div>

            <div class="col-md-3">
                <label>Deskripsi</label>
                <input type="text" name="deskripsi" class="form-control">
            </div>

            <!-- Tombol Custom Tambah Foto -->
            <div class="col-md-2">
                <label>Tambah Foto</label>

                <button type="button" id="btnUpload"
                        class="btn btn-primary w-100"
                        style="border-radius: 10px;">
                    Tambah Foto
                </button>

                <!-- Input File Hidden -->
                <input type="file"
                       name="gambar"
                       id="gambar"
                       accept="image/*"
                       style="display:none;">
            </div>
        </div>

        <!-- Preview Image -->
        <div class="mt-3" id="preview-container" style="display:none;">
            <img id="preview" src=""
                 style="max-width:200px; border-radius:10px;">
        </div>

        <button type="submit" name="tambah" class="btn btn-primary mt-3">
            Tambah Produk
        </button>
    </form>

    <!-- Tabel Produk -->
    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>No</th>
                <th>Produk</th>
                <th>Harga</th>
                <th>Stok</th>
                <th>Deskripsi</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php $no=1; while($data = mysqli_fetch_assoc($query)) { ?>
            <tr>
                <td><?= $no++; ?></td>
                <td><img src="images/<?= $data['gambar']; ?>" width="70"><br>
                    <strong><?= $data['nama_produk']; ?></strong>
                </td>
                <td>Rp <?= number_format($data['harga'],0,',','.'); ?></td>
                <td><?= $data['stok']; ?></td>
                <td><?= $data['deskripsi']; ?></td>
                <td>
                    <a href="produk.php?edit=<?= $data['id']; ?>" class="btn btn-warning btn-sm">Ubah</a>
                    <a href="hapus.php?id=<?= $data['id']; ?>" onclick="return confirm('Hapus produk ini?')" class="btn btn-danger btn-sm">Hapus</a>
                </td>
            </tr>
            <?php } ?>
        </tbody>
    </table>

    <?php if (isset($_GET['edit'])):
        $edit_data = mysqli_fetch_assoc(mysqli_query($con, "SELECT * FROM produk WHERE id='{$_GET['edit']}'"));
    ?>
    <hr>
    <h5>Ubah Produk #<?= $edit_data['id']; ?></h5>
    <form action="" method="post" enctype="multipart/form-data">
        <input type="hidden" name="id" value="<?= $edit_data['id']; ?>">
        <div class="row g-2">
            <div class="col-md-3">
                <label>Nama Produk</label>
                <input type="text" name="nama" class="form-control" value="<?= $edit_data['nama_produk']; ?>" required>
            </div>
            <div class="col-md-2">
                <label>Harga</label>
                <input type="number" name="harga" class="form-control" value="<?= $edit_data['harga']; ?>" required>
            </div>
            <div class="col-md-2">
                <label>Stok</label>
                <input type="number" name="stok" class="form-control" value="<?= $edit_data['stok']; ?>" required>
            </div>
            <div class="col-md-3">
                <label>Deskripsi</label>
                <input type="text" name="deskripsi" class="form-control" value="<?= $edit_data['deskripsi']; ?>">
            </div>
            <div class="col-md-2">
                <label>Ubah Foto (Opsional)</label>
                <input type="file" name="gambar_baru" id="gambar_baru" class="form-control" accept="image/*">
            </div>
        </div>
        <div class="mt-3">
            <div class="current-image">
                <strong>Gambar Saat Ini:</strong><br>
                <img src="images/<?= $edit_data['gambar']; ?>" width="100" style="border-radius:10px;">
            </div>
        </div>
        <button type="submit" name="ubah" class="btn btn-warning mt-3">Simpan Perubahan</button>
        <a href="produk.php" class="btn btn-secondary mt-3 ms-2">Batal</a>
    </form>
    <?php endif; ?>

</div>

<script src="../bootstrap/js/bootstrap.bundle.min.js"></script>

<script>
// Klik tombol = buka pilih file
document.getElementById('btnUpload').addEventListener('click', function() {
    document.getElementById('gambar').click();
});

// Preview gambar
document.getElementById('gambar').addEventListener('change', function(e) {
    const file = e.target.files[0];
    const preview = document.getElementById('preview');
    const container = document.getElementById('preview-container');

    if (file) {
        const reader = new FileReader();
        reader.onload = function(a) {
            preview.src = a.target.result;
            container.style.display = "block";
        };
        reader.readAsDataURL(file);
    }
});
</script>

</body>
</html>
