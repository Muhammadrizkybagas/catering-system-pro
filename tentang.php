<?php 
session_start();
include 'config/database.php';
include 'layouts/header.php';
include 'layouts/navbar.php';
?>

<section class="py-5 overflow-hidden">
    <div class="container py-5">
        <div class="text-center mb-5" data-aos="fade-down">
            <h1 class="display-4 fw-bold">Tentang <span class="text-gradient">Suling Kitchen</span></h1>
            <p class="text-light lead">Mengenal lebih dekat perjalanan rasa dan dedikasi kami.</p>
        </div>

        <div class="row g-4 align-items-center">
            <div class="col-lg-6" data-aos="fade-right">
                <div class="glass-card p-2">
                    <img src="https://images.unsplash.com/photo-1556910103-1c02745aae4d?q=80&w=1000" class="img-fluid rounded shadow" alt="Kitchen Team">
                </div>
            </div>
            <div class="col-lg-6" data-aos="fade-left">
                <div class="ps-lg-4">
                    <h2 class="fw-bold mb-3">Sejarah <span class="text-gradient">Kami</span></h2>
                    <p class="text-light">
                        Berawal dari sebuah dapur rumahan sederhana pada tahun 2015, <b>Suling Kitchen</b> 
                        (sebelumnya dikenal sebagai Jawir Catering) lahir dari kecintaan kami terhadap masakan 
                        otentik Nusantara. 
                    </p>
                    <p class="text-light">
                        Kami melihat adanya kebutuhan akan layanan katering yang tidak hanya lezat, 
                        tetapi juga transparan dalam kualitas bahan dan harga. Dengan komitmen 
                        "Rasa Bintang Lima, Harga Kaki Lima", kami bertransformasi menjadi salah 
                        satu penyedia katering terpercaya di kota ini.
                    </p>
                    <div class="glass-card p-3 mt-4 border-start border-4 border-info">
                        <p class="fst-italic mb-0 text-light">
                            "Misi kami sederhana: Menghidangkan kebahagiaan di setiap meja makan melalui masakan yang diolah dengan kasih sayang dan kebersihan yang terjaga."
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="py-5 bg-black bg-opacity-25">
    <div class="container">
        <div class="row g-4">
            <div class="col-md-4" data-aos="zoom-in" data-aos-delay="100">
                <div class="glass-card p-4 h-100 text-center">
                    <div class="h1 text-gradient"><i class="mdi mdi-bullseye-arrow"></i></div>
                    <h4 class="fw-bold">Visi</h4>
                    <p class="small text-light">Menjadi mitra katering nomor satu yang dikenal karena kualitas rasa yang konsisten dan inovasi menu yang modern.</p>
                </div>
            </div>
            <div class="col-md-4" data-aos="zoom-in" data-aos-delay="200">
                <div class="glass-card p-4 h-100 text-center border-primary">
                    <div class="h1 text-gradient"><i class="mdi mdi-hand-heart"></i></div>
                    <h4 class="fw-bold">Misi</h4>
                    <p class="small text-light">Menyediakan layanan katering yang higienis, pengiriman tepat waktu, serta pelayanan yang ramah bagi seluruh kalangan masyarakat.</p>
                </div>
            </div>
            <div class="col-md-4" data-aos="zoom-in" data-aos-delay="300">
                <div class="glass-card p-4 h-100 text-center">
                    <div class="h1 text-gradient"><i class="mdi mdi-shield-check"></i></div>
                    <h4 class="fw-bold">Moto</h4>
                    <p class="small text-light">"Suling Kitchen: Rasa yang Berbisik, Kualitas yang Berbicara."</p>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="py-5">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-md-5" data-aos="fade-up">
                <h2 class="fw-bold mb-4">Kenapa <span class="text-gradient">Harus Kami?</span></h2>
                <ul class="list-unstyled">
                    <li class="mb-3 d-flex align-items-center">
                        <i class="mdi mdi-check-circle text-gradient h4 me-2"></i>
                        <span>Bahan Baku Segar Setiap Hari</span>
                    </li>
                    <li class="mb-3 d-flex align-items-center">
                        <i class="mdi mdi-check-circle text-gradient h4 me-2"></i>
                        <span>Tanpa Bahan Pengawet & MSG Berlebih</span>
                    </li>
                    <li class="mb-3 d-flex align-items-center">
                        <i class="mdi mdi-check-circle text-gradient h4 me-2"></i>
                        <span>Kapasitas Produksi Hingga 1000 Box/Hari</span>
                    </li>
                    <li class="mb-3 d-flex align-items-center">
                        <i class="mdi mdi-check-circle text-gradient h4 me-2"></i>
                        <span>Sertifikasi Halal & Higienitas Terjamin</span>
                    </li>
                </ul>
            </div>
            <div class="col-md-7" data-aos="fade-up" data-aos-delay="200">
                <div class="row g-2">
                    <div class="col-6">
                        <img src="https://images.unsplash.com/photo-1556910110-a5a63dfd393c?q=80&w=500" class="img-fluid rounded shadow-sm mb-2" alt="Gallery">
                        <img src="https://images.unsplash.com/photo-1600565193348-f74bd3c7ccdf?q=80&w=500" class="img-fluid rounded shadow-sm" alt="Gallery">
                    </div>
                    <div class="col-6">
                        <img src="https://images.unsplash.com/photo-1512621776951-a57141f2eefd?q=80&w=500" class="img-fluid rounded shadow-sm" alt="Gallery">
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<div class="text-center py-5 opacity-50">
    <small class="text-light small">Created with ❤️ by Muhammad Rizky Bagas</small>
</div>

<?php include 'layouts/footer.php'; ?>

<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>
  AOS.init({
    once: true,
    duration: 1000
  });
</script>