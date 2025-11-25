<?php

$current_page = basename($_SERVER['PHP_SELF']);
?>
<nav class="navbar navbar-expand-lg navbar-light" style="background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%); box-shadow: 0 4px 12px rgba(0,0,0,0.1); border: 1px solid #3498db;">
  <div class="container">
    <a class="navbar-brand fw-bold d-flex align-items-center" href="index.php" style="font-family: 'Poppins', sans-serif; font-size: 2rem; margin-top: 10px;">
      <i class="fas fa-tshirt me-2" style="color: #e74c3c;"></i> DailyOutfit
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" style="border: none;">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto">
        <?php if(isset($_SESSION['login']) && $_SESSION['login'] == true && isset($_SESSION['role']) && $_SESSION['role'] == 'admin'): ?>
          <!-- Admin Menu -->
          <li class="nav-item">
            <a href="produk.php" class="nav-link px-3 py-2 rounded-pill mx-1 <?php if($current_page == 'produk.php') echo 'active'; ?>" style="transition: all 0.3s ease;">
              <i class="fas fa-shirt me-1"></i> Produk
            </a>
          </li>
          <li class="nav-item">
            <a href="kasir.php" class="nav-link px-3 py-2 rounded-pill mx-1 <?php if($current_page == 'kasir.php') echo 'active'; ?>" style="transition: all 0.3s ease;">
              <i class="fas fa-cash-register me-1"></i> Kasir
            </a>
          </li>
          <li class="nav-item">
            <a href="pesanan.php" class="nav-link px-3 py-2 rounded-pill mx-1 <?php if($current_page == 'pesanan.php') echo 'active'; ?>" style="transition: all 0.3s ease;">
              <i class="fas fa-shopping-bag me-1"></i> Pesanan
            </a>
          </li>
          <li class="nav-item">
            <a href="laporan.php" class="nav-link px-3 py-2 rounded-pill mx-1 <?php if($current_page == 'laporan.php') echo 'active'; ?>" style="transition: all 0.3s ease;">
              <i class="fas fa-chart-line me-1"></i> Laporan
            </a>
          </li>
          <li class="nav-item">
            <a href="logout.php" class="nav-link px-3 py-2 rounded-pill mx-1 text-danger" style="transition: all 0.3s ease; background-color: rgba(231, 76, 60, 0.1);">
              <i class="fas fa-sign-out-alt me-1"></i> Keluar
            </a>
          </li>
        <?php elseif(isset($_SESSION['login']) && $_SESSION['login'] == true): ?>
          <!-- User Menu (non-admin logged in) -->
          <li class="nav-item">
            <a href="index.php" class="nav-link px-3 py-2 rounded-pill mx-1 <?php if($current_page == 'index.php') echo 'active'; ?>" style="transition: all 0.3s ease;">
              <i class="fas fa-home me-1"></i> Beranda
            </a>
          </li>
          <li class="nav-item">
            <a href="index.php#produk" class="nav-link px-3 py-2 rounded-pill mx-1" style="transition: all 0.3s ease;">
              <i class="fas fa-shirt me-1"></i> Produk
            </a>
          </li>
          <li class="nav-item">
            <a href="keranjang.php" class="nav-link px-3 py-2 rounded-pill mx-1 <?php if($current_page == 'keranjang.php') echo 'active'; ?>" style="transition: all 0.3s ease;">
              <i class="fas fa-shopping-cart me-1"></i> Keranjang
              <?php
              $cart_count = 0;
              if(isset($_SESSION['customer_cart']) && is_array($_SESSION['customer_cart'])) {
                foreach($_SESSION['customer_cart'] as $item) {
                  $cart_count += $item['jumlah'];
                }
              }
              if($cart_count > 0) echo "<span class='badge bg-danger'>$cart_count</span>";
              ?>
            </a>
          </li>
          <li class="nav-item">
            <a href="index.php#tentang" class="nav-link px-3 py-2 rounded-pill mx-1" style="transition: all 0.3s ease;">
              <i class="fas fa-users me-1"></i> Tentang Kami
            </a>
          </li>
          <li class="nav-item">
            <a href="logout.php" class="nav-link px-3 py-2 rounded-pill mx-1 text-danger" style="transition: all 0.3s ease; background-color: rgba(231, 76, 60, 0.1);">
              <i class="fas fa-sign-out-alt me-1"></i> Keluar
            </a>
          </li>
        <?php else: ?>
          <!-- Public Menu -->
          <li class="nav-item">
            <a href="index.php" class="nav-link px-3 py-2 rounded-pill mx-1 <?php if($current_page == 'index.php') echo 'active'; ?>" style="transition: all 0.3s ease;">
              <i class="fas fa-home me-1"></i> Beranda
            </a>
          </li>
          <li class="nav-item">
            <a href="index.php#produk" class="nav-link px-3 py-2 rounded-pill mx-1" style="transition: all 0.3s ease;">
              <i class="fas fa-shirt me-1"></i> Produk
            </a>
          </li>
          <li class="nav-item">
            <a href="keranjang.php" class="nav-link px-3 py-2 rounded-pill mx-1 <?php if($current_page == 'keranjang.php') echo 'active'; ?>" style="transition: all 0.3s ease;">
              <i class="fas fa-shopping-cart me-1"></i> Keranjang
              <?php
              $cart_count = 0;
              if(isset($_SESSION['customer_cart']) && is_array($_SESSION['customer_cart'])) {
                foreach($_SESSION['customer_cart'] as $item) {
                  $cart_count += $item['jumlah'];
                }
              }
              if($cart_count > 0) echo "<span class='badge bg-danger'>$cart_count</span>";
              ?>
            </a>
          </li>
          <li class="nav-item">
            <a href="index.php#tentang" class="nav-link px-3 py-2 rounded-pill mx-1" style="transition: all 0.3s ease;">
              <i class="fas fa-users me-1"></i> Tentang Kami
            </a>
          </li>
          <li class="nav-item">
            <a href="login.php" class="nav-link px-3 py-2 rounded-pill mx-1 <?php if($current_page == 'login.php') echo 'active'; ?>" style="transition: all 0.3s ease;">
              <i class="fas fa-sign-in-alt me-1"></i> Masuk
            </a>
          </li>
        <?php endif; ?>
      </ul>
    </div>
  </div>
</nav>

<style>
.navbar-nav .nav-link:hover {
  background-color: rgba(255, 255, 255, 0.1);
  transform: translateY(-2px);
}
.navbar-nav .nav-link.active {
  background-color: rgba(52, 152, 219, 0.2);
  color: #2980b9 !important;
  font-weight: bold;
}
</style>
