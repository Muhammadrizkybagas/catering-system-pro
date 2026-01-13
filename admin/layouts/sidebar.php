<div class="sidebar glass-card rounded-0 border-0 border-end border-secondary border-opacity-25">
    <div class="p-4 border-bottom border-secondary border-opacity-25 text-center">
        <h4 class="fw-bold text-gradient mb-0">SULING ADMIN</h4>
    </div>
    <div class="py-4">
        <?php $current_page = basename($_SERVER['PHP_SELF']); ?>
        
        <a href="index.php" class="nav-link-admin <?= $current_page == 'index.php' ? 'active' : '' ?>">
            <i class="mdi mdi-view-dashboard me-2"></i> Dashboard
        </a>
        <a href="pesanan.php" class="nav-link-admin <?= $current_page == 'pesanan.php' ? 'active' : '' ?>">
            <i class="mdi mdi-cart-arrow-down me-2"></i> Pesanan Masuk
        </a>
        
        <div class="nav-link-admin text-uppercase small fw-bold opacity-50 mt-3">Produk & Konten</div>
        <a href="menu_data.php" class="nav-link-admin <?= $current_page == 'menu_data.php' ? 'active' : '' ?>">
            <i class="mdi mdi-food-outline me-2"></i> Data Paket
        </a>
        <a href="testimoni.php" class="nav-link-admin <?= $current_page == 'testimoni.php' ? 'active' : '' ?>">
            <i class="mdi mdi-message-star-outline me-2"></i> Testimoni
        </a>

        <div class="nav-link-admin text-uppercase small fw-bold opacity-50 mt-3">Sistem</div>
        <a href="logout.php" class="nav-link-admin text-danger border-0">
            <i class="mdi mdi-logout me-2"></i> Keluar
        </a>
    </div>
</div>