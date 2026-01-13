<?php 
session_start();
include 'config/database.php';
include 'layouts/header.php';
include 'layouts/navbar.php';

$query_menu = mysqli_query($conn, "SELECT menu.*, kategori.nama_kategori FROM menu 
              JOIN kategori ON menu.id_kategori = kategori.id_kategori 
              LIMIT 3");
?>

<header class="py-5 overflow-hidden">
    <div class="container py-5">
        <div class="row align-items-center">
            <div class="col-lg-6" data-aos="fade-right" data-aos-duration="1000">
                <span class="badge rounded-pill bg-primary bg-opacity-25 text-info mb-3 px-3 py-2">✨ Katering Terbaik di Kota</span>
                <h1 class="display-3 fw-bold mb-3">Suling <span class="text-gradient">Kitchen</span></h1>
                <p class="lead text-secondary mb-4">Nikmati sensasi masakan rumah bintang lima. Kami melayani pesanan harian, acara kantor, hingga pesta pernikahan dengan harga yang masuk akal.</p>
                <div class="d-flex gap-3">
                    <a href="views/menu.php" class="btn btn-primary-glass btn-lg px-4">
                        <i class="mdi mdi-food-outline"></i> Pesan Sekarang
                    </a>
                    <a href="#tentang" class="btn btn-outline-light btn-lg px-4">
                        Tentang Kami
                    </a>
                </div>
            </div>
            <div class="col-lg-6 d-none d-lg-block" data-aos="zoom-in" data-aos-duration="1200">
                <div class="position-relative">
                    <div class="glass-card p-3 shadow-lg rotate-3">
                        <img src="assets/img/hero-catering.jpg" alt="Catering" class="img-fluid rounded" style="min-height: 400px; object-fit: cover;">
                    </div>
                </div>
            </div>
        </div>
    </div>
</header>

<section class="py-5 border-top border-secondary border-opacity-25">
    <div class="container">
        <div class="row g-4 text-center">
            <div class="col-md-4" data-aos="fade-up" data-aos-delay="100">
                <div class="glass-card p-4 h-100">
                    <div class="h1 text-gradient"><i class="mdi mdi-truck-fast"></i></div>
                    <h5 class="fw-bold">Pengiriman Cepat</h5>
                    <p class="small text-light">Pesanan tiba tepat waktu sesuai jadwal acara Anda tanpa telat.</p>
                </div>
            </div>
            <div class="col-md-4" data-aos="fade-up" data-aos-delay="200">
                <div class="glass-card p-4 h-100 border-primary">
                    <div class="h1 text-gradient"><i class="mdi mdi-silverware-clean"></i></div>
                    <h5 class="fw-bold">Higienis & Sehat</h5>
                    <p class="small text-light">Bahan makanan segar pilihan dan proses masak standar protokol kesehatan.</p>
                </div>
            </div>
            <div class="col-md-4" data-aos="fade-up" data-aos-delay="300">
                <div class="glass-card p-4 h-100">
                    <div class="h1 text-gradient"><i class="mdi mdi-sale"></i></div>
                    <h5 class="fw-bold">Gratis Ongkir</h5>
                    <p class="small text-light">Nikmati gratis biaya pengiriman untuk wilayah radius 5KM dari outlet.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<section id="tentang" class="py-5">
    <div class="container">
        <div class="glass-card p-5" data-aos="fade-up">
            <div class="row align-items-center">
                <div class="col-md-6 mb-4 mb-md-0">
                    <h2 class="fw-bold">Siapa <span class="text-gradient">Suling Kitchen?</span></h2>
                    <p class="text-light mt-3">
                        Suling Kitchen (sebelumnya dikenal sebagai Jawir Catering) adalah penyedia jasa catering profesional yang berfokus pada kualitas rasa dan efisiensi harga. Kami percaya bahwa makanan enak tidak harus mahal...
                    </p>
                    <a href="views/tentang.php" class="btn btn-link text-gradient p-0 text-decoration-none fw-bold">
                        Baca Selengkapnya <i class="mdi mdi-arrow-right"></i>
                    </a>
                </div>
                <div class="col-md-6">
                    <div class="row g-2">
                        <div class="col-6"><img src="https://images.unsplash.com/photo-1555244162-803834f70033?q=80&w=500" class="img-fluid rounded" alt="food"></div>
                        <div class="col-6"><img src="https://images.unsplash.com/photo-1567103472667-6898f3a79cf2?q=80&w=500" class="img-fluid rounded" alt="food"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="py-5" id="menu">
    <div class="container">
        <div class="d-flex justify-content-between align-items-end mb-4" data-aos="fade-right">
            <div>
                <h2 class="fw-bold mb-0">Menu <span class="text-gradient">Populer</span></h2>
                <p class="text-secondary">Paling sering dipesan oleh pelanggan kami</p>
            </div>
            <a href="views/menu.php" class="btn btn-outline-info btn-sm rounded-pill px-3">Lihat Semua</a>
        </div>

        <div class="row g-4">
            <?php while($row = mysqli_fetch_assoc($query_menu)) : ?>
            <div class="col-lg-4 col-md-6" data-aos="zoom-in-up">
                <div class="glass-card h-100 overflow-hidden">
                    <div class="position-relative">
                        <img src="assets/img/uploads/<?= $row['foto']; ?>" class="card-img-top" alt="<?= $row['nama_paket']; ?>" style="height: 200px; object-fit: cover;">
                        <span class="position-absolute top-0 end-0 bg-primary px-3 py-1 rounded-bl-lg small"><?= $row['nama_kategori']; ?></span>
                    </div>
                    <div class="p-4">
                        <h5 class="fw-bold"><?= $row['nama_paket']; ?></h5>
                        <p class="text-secondary small mb-3"><?= substr($row['deskripsi'], 0, 80); ?>...</p>
                        <h4 class="text-gradient fw-bold mb-4"><?= formatRupiah($row['harga']); ?></h4>
                        
                        <div class="d-flex gap-2">
                            <button class="btn btn-sm btn-outline-light w-100" data-bs-toggle="modal" data-bs-target="#modalDetail<?= $row['id_menu']; ?>">Detail</button>
                            <a href="views/menu.php?id=<?= $row['id_menu']; ?>" class="btn btn-sm btn-primary-glass w-100">Beli</a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="modal fade" id="modalDetail<?= $row['id_menu']; ?>" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content border-0 glass-card text-white">
                        <div class="modal-header border-secondary border-opacity-25">
                            <h5 class="modal-title fw-bold"><?= $row['nama_paket']; ?></h5>
                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body">
                            <img src="assets/img/uploads/<?= $row['foto']; ?>" class="img-fluid rounded mb-3 w-100" alt="">
                            <h6 class="text-gradient fw-bold">Deskripsi Menu:</h6>
                            <p class="small text-secondary"><?= $row['deskripsi']; ?></p>
                            <hr class="border-secondary">
                            <div class="d-flex justify-content-between">
                                <span>Harga Paket:</span>
                                <span class="h5 fw-bold text-gradient"><?= formatRupiah($row['harga']); ?></span>
                            </div>
                        </div>
                        <div class="modal-footer border-secondary border-opacity-25">
                            <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Tutup</button>
                        </div>
                    </div>
                </div>
            </div>
            <?php endwhile; ?>
        </div>
    </div>
</section>

<?php include 'layouts/footer.php'; ?>

<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>
  AOS.init({
    once: true,
    duration: 800
  });
</script>