<nav class="navbar navbar-expand-lg navbar-dark navbar-glass">
    <div class="container">
        <a class="navbar-brand fw-bold" href="index.php">
            <span class="text-gradient">SULING</span> KITCHEN
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto text-uppercase small fw-semibold">
                <li class="nav-item"><a class="nav-link" href="index.php">Beranda</a></li>
                <li class="nav-item"><a class="nav-link" href="tentang.php">Tentang Kami</a></li>
                <li class="nav-item"><a class="nav-link" href="menu.php">Menu</a></li>
                <li class="nav-item"><a class="nav-link" href="testimoni.php">Testimoni</a></li>
                <!-- <li class="nav-item"><a class="nav-link" href="pesanan.php">Pesanan Saya</a></li> -->
                
                <li class="nav-item border-start ms-lg-3 ps-lg-3">
                    <?php if(isset($_SESSION['user_id'])): ?>
                        <a class="nav-link btn btn-primary-glass btn-sm px-3 text-white" href="pesanan.php">
                            <i class="mdi mdi-cart-outline"></i> Pesanan Saya
                        </a>
                    <?php else: ?>
                        <div class="d-flex align-items-center">
                            <a class="nav-link d-inline small" href="login.php">Login</a>
                            <span class="text-secondary mx-2">/</span>
                            <a class="nav-link d-inline text-gradient small fw-bold" href="register.php">Daftar</a>
                        </div>
                    <?php endif; ?>
                </li>
            </ul>
        </div>
    </div>
</nav>