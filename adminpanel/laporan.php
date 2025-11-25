<?php
session_start();
require "../koneksi.php";

// Check login
if (!isset($_SESSION['login']) || $_SESSION['login'] != true) {
    header("Location: login.php");
    exit();
}

// Check role
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: index.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Penjualan | LookUp Store</title>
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

        .form-control {
            border-radius: 10px;
            border: 2px solid #e9ecef;
            transition: all 0.3s ease;
        }

        .form-control:focus {
            border-color: #f39c12;
            box-shadow: 0 0 0 0.2rem rgba(243, 156, 18, 0.25);
        }

        .btn {
            border-radius: 25px;
            font-weight: 600;
            padding: 10px 25px;
            transition: all 0.3s ease;
        }

        .btn-primary {
            background: linear-gradient(135deg, #f39c12 0%, #e67e22 100%);
            border: none;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(243, 156, 18, 0.4);
        }

        .card {
            border-radius: 15px;
            border: none;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
            background: white;
        }

        .table {
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }

        .table thead th {
            background: linear-gradient(135deg, #2c3e50 0%, #34495e 100%);
            color: white;
            border: none;
            font-weight: 600;
        }

        .table tfoot th {
            background: linear-gradient(135deg, #27ae60 0%, #229954 100%);
            color: white;
            border: none;
            font-weight: 600;
        }
    </style>
</head>
<body>

<?php require "navbar.php"; ?>

<div class="container mt-4">
    <h3><i class="fas fa-chart-line me-2"></i> Laporan Penjualan</h3>
    <hr style="border: 2px solid #f39c12; border-radius: 5px;">

    <!-- FORM FILTER TANGGAL -->
    <form method="GET" class="mb-4">
        <div class="row">
            <div class="col-md-4">
                <label>Pilih Tanggal</label>
                <input type="date" name="tanggal" class="form-control" value="<?= $_GET['tanggal'] ?? date('Y-m-d') ?>">
            </div>
            <div class="col-md-2">
                <label>&nbsp;</label>
                <button type="submit" class="btn btn-primary w-100">Filter</button>
            </div>
        </div>
    </form>

    <?php
    // Filter tanggal
    $filter_date = $_GET['tanggal'] ?? date('Y-m-d');
    $query = mysqli_query($con, "SELECT * FROM transaksi WHERE DATE(tanggal) = '$filter_date' ORDER BY tanggal DESC");
    ?>

    <div class="card shadow-sm">
        <div class="card-body">
            <table class="table table-bordered align-middle">
                <thead class="text-center">
                    <tr>
                        <th>No</th>
                        <th>Tanggal</th>
                        <th>Total Harga</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $no = 1;
                    $total_harian = 0;

                    while ($data = mysqli_fetch_assoc($query)) {
                        $total_harian += $data['total'];

                        echo "
                        <tr>
                            <td class='text-center'>$no</td>
                            <td>".date('d-m-Y H:i', strtotime($data['tanggal']))."</td>
                            <td class='text-end'>Rp ".number_format($data['total'],0,',','.')."</td>
                        </tr>";

                        $no++;
                    }

                    if ($no == 1) {
                        echo "<tr><td colspan='3' class='text-center text-muted'>Tidak ada transaksi di tanggal ini.</td></tr>";
                    }
                    ?>
                </tbody>

                <tfoot>
                    <tr>
                        <th colspan="2" class="text-end">
                            Total Penjualan Keseluruhan:
                        </th>
                        <th class="text-end text-success">
                            Rp <?= number_format($total_harian, 0, ',', '.') ?>
                        </th>
                    </tr>
                </tfoot>

            </table>
        </div>
    </div>
</div>

<script src="../bootstrap/js/bootstrap.bundle.min.js"></script>
</body>
</html>
