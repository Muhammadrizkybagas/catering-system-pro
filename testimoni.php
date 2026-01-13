<?php 
session_start();
include 'config/database.php';
include 'layouts/header.php';
include 'layouts/navbar.php';

if (isset($_POST['kirim_testi'])) {
    $nama = query_safe($_POST['nama_customer']);
    $rating = query_safe($_POST['rating']);
    $komentar = query_safe($_POST['komentar']);

    $query_insert = "INSERT INTO testimoni (nama_customer, rating, komentar) VALUES ('$nama', '$rating', '$komentar')";
    
    if (mysqli_query($conn, $query_insert)) {
        echo "<script>
            setTimeout(function() {
                Swal.fire({
                    icon: 'success',
                    title: 'Terima Kasih!',
                    text: 'Testimoni Anda sangat berarti bagi kami.',
                    background: '#0f172a',
                    color: '#fff',
                    confirmButtonColor: '#38bdf8'
                }).then(function() {
                    window.location = 'testimoni.php';
                });
            }, 100);
        </script>";
    }
}

$testi_data = mysqli_query($conn, "SELECT * FROM testimoni ORDER BY tgl_testi DESC");
?>

<div class="container py-5">
    <div class="row">
        <div class="col-lg-7" data-aos="fade-right">
            <h2 class="fw-bold mb-2">Apa Kata <span class="text-gradient">Mereka?</span></h2>
            <p class="text-light mb-5">Pendapat jujur dari pelanggan setia Suling Kitchen.</p>

            <div class="row g-4">
                <?php if(mysqli_num_rows($testi_data) > 0): ?>
                    <?php while($row = mysqli_fetch_assoc($testi_data)): ?>
                    <div class="col-12" data-aos="zoom-in">
                        <div class="glass-card p-4">
                            <div class="d-flex justify-content-between align-items-start mb-3">
                                <div>
                                    <h5 class="fw-bold mb-1"><?= $row['nama_customer']; ?></h5>
                                    <small class="text-secondary"><?= date('d M Y', strtotime($row['tgl_testi'])); ?></small>
                                </div>
                                <div class="text-warning">
                                    <?php for($i=1; $i<=5; $i++): ?>
                                        <i class="mdi <?= ($i <= $row['rating']) ? 'mdi-star' : 'mdi-star-outline'; ?>"></i>
                                    <?php endfor; ?>
                                </div>
                            </div>
                            <p class="text-light mb-0 fst-italic">"<?= $row['komentar']; ?>"</p>
                        </div>
                    </div>
                    <?php endwhile; ?>
                <?php else: ?>
                    <div class="glass-card p-5 text-center">
                        <i class="mdi mdi-message-bulleted-off text-secondary display-4"></i>
                        <p class="text-light mt-3">Belum ada testimoni. Jadilah yang pertama!</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <div class="col-lg-5" data-aos="fade-left">
            <div class="sticky-top" style="top: 100px;">
                <div class="glass-card p-4 border-primary">
                    <h4 class="fw-bold mb-3">Berikan <span class="text-gradient">Ulasan</span></h4>
                    <p class="text-light small mb-4">Saran dan kritikan Anda membantu kami terus berkembang.</p>
                    
                    <form action="" method="POST">
                        <div class="mb-3">
                            <label class="form-label small">Nama Lengkap</label>
                            <input type="text" name="nama_customer" class="form-control bg-dark border-secondary text-white shadow-none" placeholder="Masukkan nama Anda..." required>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label small d-block">Rating Makanan</label>
                            <div class="rating-input h4 text-secondary">
                                <i class="mdi mdi-star-outline star-btn" data-value="1"></i>
                                <i class="mdi mdi-star-outline star-btn" data-value="2"></i>
                                <i class="mdi mdi-star-outline star-btn" data-value="3"></i>
                                <i class="mdi mdi-star-outline star-btn" data-value="4"></i>
                                <i class="mdi mdi-star-outline star-btn" data-value="5"></i>
                                <input type="hidden" name="rating" id="rating_value" value="5">
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="form-label small">Komentar / Saran</label>
                            <textarea name="komentar" rows="4" class="form-control bg-dark border-secondary text-white shadow-none" placeholder="Bagaimana rasa makanan kami?" required></textarea>
                        </div>

                        <button type="submit" name="kirim_testi" class="btn btn-primary-glass w-100 py-2">
                            Kirim Testimoni <i class="mdi mdi-send ms-2"></i>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="text-center py-5 opacity-50">
    <small class="text-light small">Created with ❤️ by Muhammad Rizky Bagas</small>
</div>

<?php include 'layouts/footer.php'; ?>

<script>
    const stars = document.querySelectorAll('.star-btn');
    const ratingInput = document.getElementById('rating_value');

    stars.forEach(star => {
        star.addEventListener('click', function() {
            const val = this.getAttribute('data-value');
            ratingInput.value = val;
            
            stars.forEach(s => {
                if(s.getAttribute('data-value') <= val) {
                    s.classList.remove('mdi-star-outline');
                    s.classList.add('mdi-star', 'text-warning');
                } else {
                    s.classList.remove('mdi-star', 'text-warning');
                    s.classList.add('mdi-star-outline');
                }
            });
        });
    });
</script>

<style>
    .star-btn { cursor: pointer; transition: 0.2s; }
    .star-btn:hover { transform: scale(1.2); }
    .form-control:focus {
        border-color: #38bdf8;
        background-color: rgba(15, 23, 42, 0.8);
    }
</style>