<?php
session_start();
require "../koneksi.php";

// Ambil semua data produk
$search = isset($_GET['search']) ? trim($_GET['search']) : '';
$query_str = "SELECT * FROM produk";
if (!empty($search)) {
    $query_str .= " WHERE nama_produk LIKE '%" . mysqli_real_escape_string($con, $search) . "%'";
}
$query_str .= " ORDER BY (stok > 0) DESC, id DESC";

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DailyOutfit | Fashion Modern</title>

    <!-- Bootstrap -->
    <link rel="stylesheet" href="../bootstrap/css/bootstrap.min.css">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <style>
        body {
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            font-family: "Poppins", sans-serif;
            min-height: 100vh;
        }

        .dashboard-header {
            text-align: center;
            margin: 40px 0;
            padding: 20px;
            background: rgba(255, 255, 255, 0.8);
            border-radius: 20px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
        }

        .dashboard-header h2 {
            font-weight: 800;
            color: #2c3e50;
            font-size: 2.3rem;
        }

        .product-card {
            border: none;
            border-radius: 20px;
            box-shadow: 0 8px 25px rgba(0,0,0,0.1);
            transition: all 0.3s ease;
            overflow: hidden;
            background: white;
        }

        .product-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 35px rgba(0,0,0,0.15);
        }

        .product-img {
            width: 100%;
            height: 220px;
            object-fit: cover;
            border-radius: 20px 20px 0 0;
        }

        .card-body {
            text-align: center;
        }

        .card-title {
            font-weight: 700;
            color: #2c3e50;
        }

        .card-text {
            color: #27ae60;
            font-weight: 600;
            font-size: 1.1rem;
        }

        .footer {
            margin-top: 80px;
            text-align: center;
            padding: 30px 0;
            background: linear-gradient(135deg, #2c3e50 0%, #34495e 100%);
            color: white;
            border-top: 4px solid #e74c3c;
        }

        .section {
            margin-top: 80px;
            padding: 60px 30px;
            border-radius: 20px;
            background: rgba(255, 255, 255, 0.85);
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }

        .section h3 {
            color: #2c3e50;
            font-weight: 700;
            text-align: center;
            margin-bottom: 30px;
        }

        .steps {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 30px;
            text-align: center;
        }

        .step {
            background: white;
            border-radius: 15px;
            padding: 25px;
            width: 250px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
            transition: all 0.3s ease;
        }

        .step:hover {
            transform: translateY(-5px);
        }

        .step i {
            font-size: 2.5rem;
            color: #3498db;
            margin-bottom: 15px;
        }

        .about {
            text-align: center;
        }

        .about img {
            width: 150px;
            border-radius: 50%;
            margin-bottom: 20px;
        }

        @media (max-width: 768px) {
            .dashboard-header h2 {
                font-size: 2rem;
            }
            .step { width: 100%; }
        }

        .welcome-banner {
            background: linear-gradient(135deg, #03a32bff 0%, #20c997 100%);
            color: white;
            padding: 30px 20px;
            border-radius: 20px;
            margin: 20px 0;
            text-align: center;
            box-shadow: 0 10px 30px rgba(150, 165, 153, 0.3);
            animation: fadeIn 1s ease-in-out;
        }

        .welcome-banner h4 {
            font-size: 2.5rem;
            font-weight: 800;
            margin-bottom: 10px;
            text-shadow: 0 2px 4px rgba(0,0,0,0.3);
        }

        .welcome-banner p {
            font-size: 1.2rem;
            margin: 0;
            opacity: 0.9;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(-20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .sold-out-overlay {
            position: absolute;
            top: 10px;
            left: 10px;
            background: red;
            color: white;
            padding: 5px 10px;
            border-radius: 5px;
            font-weight: bold;
            font-size: 0.9em;
        }

        .ready-overlay {
            position: absolute;
            top: 10px;
            right: 10px;
            background: green;
            color: white;
            padding: 5px 10px;
            border-radius: 5px;
            font-weight: bold;
            font-size: 0.9em;
        }

        .product-card {
            position: relative;
        }
    </style>
</head>
<body>

<?php require "navbar.php"; ?>

<div class="container mt-4">
    <?php if (isset($_SESSION['login']) && $_SESSION['login'] == true && (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin')): ?>
        <div class="welcome-banner">
            <h4>Selamat Datang!</h4>
            <p>Kamu Mau Cari Baju Apa, <?php echo htmlspecialchars($_SESSION['username']); ?>!</p>
        </div>
    <?php endif; ?>
    <div class="dashboard-header">
        <h2 id="produk">Produk Kami</h2>
        <p class="text-muted">Temukan berbagai produk fashion terbaik dari DailyOutfit</p>
        <?php if (!(isset($_SESSION['role']) && $_SESSION['role'] == 'admin')): ?>
        <!-- Search Form -->
        <form method="GET" class="row g-3 justify-content-center mt-4">
            <div class="col-md-6">
                <div class="input-group">
                    <input type="text" name="search" class="form-control" placeholder="Cari nama produk..." value="<?php echo htmlspecialchars($_GET['search'] ?? ''); ?>" style="border-radius: 10px; border: 2px solid #e9ecef;">
                    <button type="submit" class="btn btn-primary" style="border-radius: 10px; background: linear-gradient(135deg, #3498db 0%, #2980b9 100%);">
                        <i class="fas fa-search"></i> Cari
                    </button>
                    <?php if(isset($_GET['search'])) { ?>
                    <a href="index.php" class="btn btn-secondary ms-2" style="border-radius: 10px;">Reset</a>
                    <?php } ?>
                </div>
            </div>
        </form>
        <?php endif; ?>
    </div>

    <div class="row g-4">
        <?php
        if (isset($_SESSION['role']) && $_SESSION['role'] == 'admin') {
            // Admin view: show DB products with management buttons
            $query = mysqli_query($con, $query_str);
            $produk = mysqli_fetch_all($query, MYSQLI_ASSOC);
            foreach ($produk as $p) {
                ?>
                <div class="col-md-4">
                    <div class="card product-card h-100">
                        <img src="images/<?php echo $p['gambar']; ?>" class="product-img" alt="<?php echo $p['nama_produk']; ?>">
                        <?php if ($p['stok'] <= 0): ?>
                            <div class="sold-out-overlay">SOLD OUT</div>
                        <?php else: ?>
                            <div class="ready-overlay">READY</div>
                        <?php endif; ?>
                        <div class="card-body">
                            <h5 class="card-title"><?php echo $p['nama_produk']; ?></h5>
                            <p class="card-text">Rp <?php echo number_format($p['harga'], 0, ',', '.'); ?></p>

                            <a href="ubah.php?id=<?php echo $p['id']; ?>" class="btn btn-warning me-2">
                                <i class="fas fa-edit"></i> Ubah
                            </a>
                            <a href="hapus.php?id=<?php echo $p['id']; ?>" onclick="return confirm('Hapus produk ini?')" class="btn btn-danger">
                                <i class="fas fa-trash"></i> Hapus
                            </a>
                        </div>
                    </div>
                </div>
                <?php
            }
        } else {
            // Public view: show all dynamic products from DB for users and non-logged in
            $query_public = mysqli_query($con, $query_str);
            $produk_public = mysqli_fetch_all($query_public, MYSQLI_ASSOC);

            foreach ($produk_public as $p) {
                $isSoldOut = $p['stok'] <= 0;
                ?>
                <div class="col-md-4">
                    <div class="card product-card h-100">
                        <img src="images/<?php echo $p['gambar']; ?>" class="product-img" alt="<?php echo $p['nama_produk']; ?>">
                        <?php if ($isSoldOut): ?>
                            <div class="sold-out-overlay">SOLD OUT</div>
                        <?php else: ?>
                            <div class="ready-overlay">READY</div>
                        <?php endif; ?>
                        <div class="card-body">
                            <h5 class="card-title"><?php echo $p['nama_produk']; ?></h5>
                            <p class="card-text">Rp <?php echo number_format($p['harga'], 0, ',', '.'); ?></p>
                            <?php if ($isSoldOut): ?>
                                <button class="btn btn-secondary" disabled>
                                    <i class="fas fa-ban"></i> Stok Habis
                                </button>
                            <?php else: ?>
                                <form action="tambah_keranjang.php" method="post" style="display: inline;">
                                    <input type="hidden" name="produk_id" value="<?php echo $p['id']; ?>">
                                    <button type="submit" class="btn btn-success">
                                        <i class="fas fa-shopping-cart"></i> Tambah ke Keranjang
                                    </button>
                                </form>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
                <?php
            }
        }
        ?>
    </div>



    <!-- Tentang Kami -->
    <div class="section about" id="tentang">
        <h3><i class="fas fa-info-circle me-2"></i>Tentang Kami</h3>
        <img src="images/logo.png" alt="DailyOutfit Logo" onerror="this.style.display='none'">
        <p>DailyOutfit adalah toko fashion online yang menyediakan berbagai produk fashion berkualitas tinggi dengan harga terjangkau. Kami berkomitmen untuk memberikan pengalaman berbelanja yang menyenangkan dan memuaskan bagi pelanggan kami.</p>
        <p>Dengan koleksi terbaru dan tren fashion terkini, DailyOutfit siap menjadi pilihan utama Anda untuk gaya hidup yang modis dan nyaman. Kami selalu berusaha memberikan pelayanan terbaik dan produk terbaik untuk Anda.</p>
    </div>
</div>


<script src="../bootstrap/js/bootstrap.bundle.min.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const sections = ['produk', 'tentang'];
    const navLinks = document.querySelectorAll('.navbar-nav .nav-link');

    function setActiveNav() {
        let scrollY = window.scrollY + 100; // offset
        let current = '';

        sections.forEach(section => {
            const element = document.getElementById(section);
            if (element) {
                const rect = element.getBoundingClientRect();
                if (rect.top <= window.innerHeight / 2 && rect.bottom >= window.innerHeight / 2) {
                    current = section;
                }
            }
        });

        navLinks.forEach(link => {
            link.classList.remove('active');
            if (link.getAttribute('href') === 'index.php#' + current) {
                link.classList.add('active');
            }
        });

        // Special case for home if no section matched
        if (!current && window.scrollY < 400) {
            navLinks.forEach(link => {
                link.classList.remove('active');
                if (link.textContent.trim().includes('Home')) {
                    link.classList.add('active');
                }
            });
        }
    }

    window.addEventListener('scroll', setActiveNav);
    // Initial check
    setActiveNav();

    // Smooth scroll for nav links
    navLinks.forEach(link => {
        link.addEventListener('click', function(e) {
            const href = this.getAttribute('href');
            if (href.startsWith('index.php#') && href !== 'index.php#') {
                e.preventDefault();
                const target = href.split('#')[1];
                const element = document.getElementById(target);
                if (element) {
                    element.scrollIntoView({ behavior: 'smooth' });
                    // Immediately set active
                    navLinks.forEach(l => l.classList.remove('active'));
                    this.classList.add('active');
                }
            }
        });
    });
});
</script>
</body>
</html>
<!-- ===== FOOTER FULL WITH SOCIAL MEDIA ===== -->
<style>
    .footer {
        margin-top: 80px;
        text-align: center;
        padding: 40px 0;
        background: linear-gradient(135deg, #2c3e50 0%, #34495e 100%);
        color: white;
        border-top: 4px solid #e74c3c;
    }

    .footer .social-icons a {
        margin: 0 15px;
        font-size: 40px;
        transition: 0.3s ease;
        display: inline-block;
        text-decoration: none;
    }

    /* Hover effect */
    .footer .social-icons a:hover {
        transform: scale(1.2);
        opacity: 0.8;
    }

    /* Click effect */
    .footer .social-icons a:active {
        transform: scale(0.9);
        opacity: 0.6;
    }
</style>

<div class="footer">

    <!-- Ikon Sosial Media -->
    <div class="social-icons mb-3">

        <!-- WhatsApp -->
        <a href="https://wa.me/6282333869950" target="_blank" style="color: #25D366;">
            <i class="fab fa-whatsapp"></i>
        </a>

        <!-- Instagram -->
        <a href="https://www.instagram.com/farelafandii12?igsh=dm5rNnJ2eDA5ZmRq" target="_blank" style="color: #E1306C;">
            <i class="fab fa-instagram"></i>
        </a>

        <!-- TikTok -->
        <a href="https://www.tiktok.com/@lertzyyy0?_r=1&_t=ZS-91fEpB5oqk0" target="_blank" style="color: #ffffff;">
            <i class="fab fa-tiktok"></i>
        </a>

    </div>

    <p>&copy; <?php echo date("Y"); ?> LookUp Store | All Rights Reserved</p>
</div>
<!-- ===== END FOOTER ===== -->
