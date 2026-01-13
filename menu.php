<?php 
session_start();
include 'config/database.php';
include 'layouts/header.php';
include 'layouts/navbar.php';

$limit = 6;
$page = isset($_GET['halaman']) && $_GET['halaman'] > 0 ? (int)$_GET['halaman'] : 1;
$offset = ($page - 1) * $limit;

$kategori_filter = isset($_GET['kategori']) 
    ? mysqli_real_escape_string($conn, $_GET['kategori']) 
    : 'Semua';

$query_base = "
    SELECT menu.*, kategori.nama_kategori 
    FROM menu 
    LEFT JOIN kategori ON menu.id_kategori = kategori.id_kategori
";

if ($kategori_filter !== 'Semua') {
    $query_sql = "$query_base 
        WHERE kategori.nama_kategori = '$kategori_filter' 
        ORDER BY id_menu DESC 
        LIMIT $offset, $limit";

    $total_data_query = "
        SELECT COUNT(*) as total 
        FROM menu 
        WHERE id_kategori IN (
            SELECT id_kategori FROM kategori WHERE nama_kategori = '$kategori_filter'
        )
    ";
} else {
    $query_sql = "$query_base ORDER BY id_menu DESC LIMIT $offset, $limit";
    $total_data_query = "SELECT COUNT(*) as total FROM menu";
}

$menu_items = mysqli_query($conn, $query_sql);
$total_result = mysqli_query($conn, $total_data_query);
$total_data = mysqli_fetch_assoc($total_result)['total'];
$total_pages = ceil($total_data / $limit);
?>

<div class="container py-5" style="min-height: 100vh;">
    <div class="row">
        <div class="col-lg-8">
            <div class="mb-5" data-aos="fade-down">
                <h2 class="fw-bold text-white mb-2">Eksplorasi <span class="text-gradient">Rasa</span></h2>
                <p class="text-secondary">Pilih paket katering terbaik untuk momen spesial Anda.</p>
            </div>
            
            <div class="d-flex flex-wrap gap-2 mb-5" data-aos="fade-up">
                <a href="menu.php?kategori=Semua" class="btn <?= $kategori_filter == 'Semua' ? 'btn-primary-glass' : 'btn-outline-light' ?> rounded-pill px-4 shadow-sm">Semua</a>
                <a href="menu.php?kategori=Paket Murah" class="btn <?= $kategori_filter == 'Paket Murah' ? 'btn-primary-glass' : 'btn-outline-light' ?> rounded-pill px-4 shadow-sm">Paket Murah</a>
                <a href="menu.php?kategori=Terlaris" class="btn <?= $kategori_filter == 'Terlaris' ? 'btn-primary-glass' : 'btn-outline-light' ?> rounded-pill px-4 shadow-sm">Terlaris</a>
                <a href="menu.php?kategori=Paket Spesial" class="btn <?= $kategori_filter == 'Paket Spesial' ? 'btn-primary-glass' : 'btn-outline-light' ?> rounded-pill px-4 shadow-sm">Paket Spesial</a>
            </div>

            <div class="row g-4">
                <?php if(mysqli_num_rows($menu_items) > 0): ?>
                    <?php while($item = mysqli_fetch_assoc($menu_items)): ?>
                    <div class="col-md-6" data-aos="zoom-in" data-aos-delay="100">
                        <div class="glass-card h-100 overflow-hidden border-0 position-relative">
                            <div class="position-absolute top-0 start-0 m-3" style="z-index: 2;">
                                <span class="badge bg-primary bg-opacity-75 backdrop-blur px-3 py-2 rounded-pill small">
                                    <i class="mdi mdi-tag-outline me-1"></i> <?= $item['nama_kategori'] ?? 'Umum' ?>
                                </span>
                            </div>

                            <div class="img-container overflow-hidden">
                                <img src="assets/img/uploads/<?= $item['foto'] ?>" class="card-img-top hover-zoom" alt="<?= $item['nama_paket'] ?>" style="height: 220px; object-fit: cover;" onerror="this.src='https://via.placeholder.com/500x350?text=Suling+Kitchen+Food'">
                            </div>

                            <div class="p-4">
                                <h5 class="fw-bold text-white mb-2"><?= $item['nama_paket'] ?></h5>
                                <p class="text-light small mb-4" style="height: 40px; overflow: hidden;"><?= $item['deskripsi'] ?></p>
                                
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <small class="text-warning d-block">Harga mulai</small>
                                        <span class="h5 fw-bold text-gradient mb-0"><?= formatRupiah($item['harga']) ?></span>
                                    </div>
                                    <button onclick="addToCart(<?= $item['id_menu'] ?>, '<?= $item['nama_paket'] ?>', <?= $item['harga'] ?>)" class="btn btn-primary-glass rounded-circle p-2 shadow" style="width: 45px; height: 45px;">
                                        <i class="mdi mdi-cart-plus h4 mb-0"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php endwhile; ?>
                <?php else: ?>
                    <div class="col-12 text-center py-5" data-aos="fade-up">
                        <div class="glass-card p-5">
                            <i class="mdi mdi-food-off text-secondary display-1 opacity-25"></i>
                            <h4 class="text-white mt-3">Menu Tidak Ditemukan</h4>
                            <p class="text-secondary">Maaf, kategori "<?= $kategori_filter ?>" belum tersedia saat ini.</p>
                        </div>
                    </div>
                <?php endif; ?>
            </div>

            <?php if($total_pages > 1): ?>
            <nav class="mt-5" data-aos="fade-up">
                <ul class="pagination justify-content-center">
                    <?php for($i=1; $i<=$total_pages; $i++): ?>
                        <li class="page-item <?= ($page == $i) ? 'active' : '' ?>">
                            <a class="page-link border-0 glass-card mx-1 text-white shadow-sm" href="menu.php?halaman=<?= $i ?>&kategori=<?= $kategori_filter ?>"><?= $i ?></a>
                        </li>
                    <?php endfor; ?>
                </ul>
            </nav>
            <?php endif; ?>
        </div>

        <div class="col-lg-4" data-aos="fade-left">
            <div class="sticky-top" style="top: 100px; z-index: 10;">
                <div class="glass-card p-4 border-primary shadow-lg">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h5 class="fw-bold text-white mb-0"><i class="mdi mdi-shopping-outline text-gradient me-2"></i> Pesanan Anda</h5>
                        <span id="cart-count" class="badge rounded-pill bg-info text-dark">0</span>
                    </div>
                    
                    <div id="cart-items" class="mb-4" style="max-height: 350px; overflow-y: auto;">
                        <div class="text-center py-5 text-secondary">
                            <i class="mdi mdi-cart-off-outline d-block h1 opacity-25"></i>
                            <p class="small mt-2">Belum ada menu dipilih</p>
                        </div>
                    </div>

                    <div id="cart-summary" style="display: none;">
                        <div class="p-3 rounded-3 bg-white bg-opacity-5 mb-4">
                            <div class="d-flex justify-content-between mb-2 small">
                                <span class="text-black">Subtotal</span>
                                <span id="subtotal" class="text-secondary fw-bold">Rp 0</span>
                            </div>
                            <div class="d-flex justify-content-between mb-0 small">
                                <span class="text-black">Biaya Layanan</span>
                                <span class="text-primary fw-bold">Gratis</span>
                            </div>
                            <hr class="border-secondary opacity-25">
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="text-white fw-bold">Total</span>
                                <span id="total-price" class="h4 fw-bold text-gradient mb-0">Rp 0</span>
                            </div>
                        </div>
                        <button onclick="checkout()" class="btn btn-primary-glass w-100 py-3 fw-bold shadow">
                            CHECKOUT SEKARANG <i class="mdi mdi-chevron-right ms-1"></i>
                        </button>
                    </div>
                </div>
                <div class="mt-4 text-center opacity-50">
                    <small class="text-light">Created with ❤️ by Muhammad Rizky Bagas</small>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'layouts/footer.php'; ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>

</body>
</html>
<script>
    // Ambil data dari localStorage agar tidak hilang saat refresh
    let cart = JSON.parse(localStorage.getItem('suling_cart')) || [];
    
    // Jalankan render saat pertama kali buka
    document.addEventListener('DOMContentLoaded', function() {
        renderCart();
    });

    function addToCart(id, nama, harga) {
        const itemExist = cart.find(item => item.id === id);
        if (itemExist) {
            itemExist.qty++;
        } else {
            cart.push({ id, nama, harga, qty: 1 });
        }
        
        saveAndRender();

        // SweetAlert Toast Notification
        const Toast = Swal.mixin({
            toast: true,
            position: 'top-end',
            showConfirmButton: false,
            timer: 2000,
            timerProgressBar: true,
            background: 'rgba(15, 23, 42, 0.95)',
            color: '#fff'
        });

        Toast.fire({
            icon: 'success',
            title: nama + ' ditambahkan!'
        });
    }

function renderCart() {
    const container = document.getElementById('cart-items');
    const summary = document.getElementById('cart-summary');
    const countBadge = document.getElementById('cart-count');
    
    // Gunakan pengecekan elemen agar script tidak berhenti (crash) jika elemen tidak ditemukan
    if (!container || !countBadge) return;

    countBadge.innerText = cart.reduce((sum, item) => sum + item.qty, 0);

    if (cart.length === 0) {
        container.innerHTML = `
            <div class="text-center py-5 text-secondary">
                <i class="mdi mdi-cart-off-outline d-block h1 opacity-25"></i>
                <p class="small mt-2">Belum ada menu dipilih</p>
            </div>`;
        if (summary) summary.style.display = 'none';
        return;
    }

    if (summary) summary.style.display = 'block';
    
    let htmlContent = '';
    cart.forEach((item, index) => {
        htmlContent += `
            <div class="d-flex justify-content-between align-items-center mb-3 p-2 rounded-3 border border-secondary border-opacity-10">
                <div style="max-width: 60%;">
                    <h6 class="mb-0 small fw-bold text-white text-truncate">${item.nama}</h6>
                    <small class="text-gradient fw-bold">Rp ${new Intl.NumberFormat('id-ID').format(item.harga)}</small>
                </div>
                <div class="d-flex align-items-center gap-2">
                    <button onclick="updateQty(${index}, -1)" class="btn btn-sm p-0 border-0 text-white"><i class="mdi mdi-minus-box text-danger h5 mb-0"></i></button>
                    <span class="text-white small fw-bold">${item.qty}</span>
                    <button onclick="updateQty(${index}, 1)" class="btn btn-sm p-0 border-0 text-white"><i class="mdi mdi-plus-box text-info h5 mb-0"></i></button>
                </div>
            </div>`;
    });
    container.innerHTML = htmlContent;

    const total = cart.reduce((sum, item) => sum + (item.harga * item.qty), 0);
    const subtotalElem = document.getElementById('subtotal');
    const totalElem = document.getElementById('total-price');
    
    if (subtotalElem) subtotalElem.innerText = 'Rp ' + new Intl.NumberFormat('id-ID').format(total);
    if (totalElem) totalElem.innerText = 'Rp ' + new Intl.NumberFormat('id-ID').format(total);
}

    function updateQty(index, change) {
        cart[index].qty += change;
        if (cart[index].qty <= 0) cart.splice(index, 1);
        saveAndRender();
    }

    function saveAndRender() {
        localStorage.setItem('suling_cart', JSON.stringify(cart));
        renderCart();
    }

    function checkout() {
        window.location.href = 'checkout.php';
    }
</script>

<style>
    .hover-zoom { 
        transition: transform 0.5s ease; 
    }

    .glass-card:hover .hover-zoom { 
        transform: scale(1.1); 
    }

    .backdrop-blur { 
        backdrop-filter: blur(5px); 
        -webkit-backdrop-filter: blur(5px); 
    }

    .pagination .page-item.active .page-link {
        background: linear-gradient(45deg, #38bdf8, #818cf8) !important;
        border: none;
    }

    #cart-items::-webkit-scrollbar { 
        width: 4px; 
    }
    #cart-items::-webkit-scrollbar-thumb { 
        background: rgba(56, 189, 248, 0.3); 
        border-radius: 10px; 
    }
</style>