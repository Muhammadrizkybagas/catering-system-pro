<?php
session_start();
include 'config/database.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    header('Content-Type: application/json');
    
    $id_user = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : NULL;
    
    $nama    = query_safe($_POST['nama']);
    $wa      = query_safe($_POST['whatsapp']);
    $alamat  = query_safe($_POST['alamat']);
    $map     = query_safe($_POST['map_link']);
    $total   = query_safe($_POST['total_bayar']);
    $metode  = query_safe($_POST['metode']);
    $cart    = $_POST['cart'];
    
    $nama_file_bukti = NULL;

    if ($metode == 'QRIS' && isset($_FILES['bukti_file'])) {
        $folder = "assets/img/bukti_bayar/";
        if (!is_dir($folder)) mkdir($folder, 0777, true);

        $file_name = $_FILES['bukti_file']['name'];
        $tmp_name  = $_FILES['bukti_file']['tmp_name'];
        $ext       = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
        $new_name  = "BUKTI_" . time() . "_" . uniqid() . "." . $ext;
        
        if (move_uploaded_file($tmp_name, $folder . $new_name)) {
            $nama_file_bukti = $new_name;
        }
    }

    $session_token = bin2hex(random_bytes(16));
    
    $query_order = "INSERT INTO pesanan (id_user, nama_pemesan, wa_pemesan, alamat_lengkap, koordinat_map, total_bayar, session_token, status_pesanan, metode_bayar, bukti_bayar, tanggal_pesanan) 
                    VALUES ('$id_user', '$nama', '$wa', '$alamat', '$map', '$total', '$session_token', 'pending', '$metode', '$nama_file_bukti', NOW())";
    
    if (mysqli_query($conn, $query_order)) {
        $id_order = mysqli_insert_id($conn);
        $items = json_decode($cart, true);
        foreach ($items as $item) {
            $id_m = $item['id']; $q = $item['qty']; $sub = $item['harga'] * $q;
            mysqli_query($conn, "INSERT INTO detail_pesanan (id_pesanan, id_menu, jumlah, subtotal) VALUES ('$id_order', '$id_m', '$q', '$sub')");
        }

        $_SESSION['order_token'] = $session_token;
        
        echo json_encode(['status' => 'success', 'token' => $session_token]);
    } else {
        echo json_encode(['status' => 'error', 'message' => mysqli_error($conn)]);
    }
    exit; 
}

include 'layouts/header.php';
include 'layouts/navbar.php';

$token = isset($_GET['token']) ? query_safe($_GET['token']) : '';
$pesanan_ditemukan = false;

if (!empty($token)) {
    $query_pesanan = mysqli_query($conn, "SELECT * FROM pesanan WHERE session_token = '$token' LIMIT 1");
    if ($query_pesanan && mysqli_num_rows($query_pesanan) > 0) {
        $data = mysqli_fetch_assoc($query_pesanan);
        $pesanan_ditemukan = true;
        $id_p = $data['id_pesanan'];
        $query_detail = mysqli_query($conn, "SELECT detail_pesanan.*, menu.nama_paket, menu.foto 
                                            FROM detail_pesanan 
                                            JOIN menu ON detail_pesanan.id_menu = menu.id_menu 
                                            WHERE detail_pesanan.id_pesanan = '$id_p'");
    }
}
?>

<div class="container py-5" style="min-height: 80vh; margin-top: 80px;">
    <?php if ($pesanan_ditemukan): ?>
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="mb-4" data-aos="fade-down">
                    <h2 class="fw-bold text-white">Status <span class="text-gradient">Pesanan Anda</span></h2>
                    <p class="text-secondary small">ID Pesanan: #SK-<?= str_pad($data['id_pesanan'], 5, '0', STR_PAD_LEFT); ?></p>
                </div>

                <div class="row g-4">
                    <div class="col-md-5" data-aos="fade-left">
                        <div class="glass-card p-4 mb-4 shadow">
                            <h6 class="fw-bold text-white mb-3 text-gradient">Item yang Dipesan</h6>
                            <?php while($item = mysqli_fetch_assoc($query_detail)): ?>
                            <div class="d-flex align-items-center mb-3">
                                <img src="assets/img/uploads/<?= $item['foto'] ?>" class="rounded" style="width: 50px; height: 50px; object-fit: cover;" onerror="this.src='https://via.placeholder.com/50x50'">
                                <div class="ms-3 flex-grow-1">
                                    <h6 class="small fw-bold text-white mb-0"><?= $item['nama_paket'] ?></h6>
                                    <small class="text-secondary"><?= $item['jumlah'] ?>x @ <?= formatRupiah($item['subtotal']/$item['jumlah']) ?></small>
                                </div>
                                <span class="small text-white fw-bold"><?= formatRupiah($item['subtotal']) ?></span>
                            </div>
                            <?php endwhile; ?>
                            <hr class="border-secondary opacity-25">
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="text-white small">Total Pembayaran</span>
                                <span class="h5 fw-bold text-gradient mb-0"><?= formatRupiah($data['total_bayar']) ?></span>
                            </div>
                        </div>
                        <div class="glass-card p-4">
                            <h6 class="fw-bold text-white mb-3">Informasi Pengiriman</h6>
                            <p class="small text-white mb-1 fw-bold"><?= $data['nama_pemesan'] ?></p>
                            <p class="small text-warning mb-0"><?= $data['alamat_lengkap'] ?></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    <?php elseif (isset($_SESSION['user_id'])): ?>
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <h2 class="fw-bold text-white mb-4">Riwayat <span class="text-gradient">Pesanan Saya</span></h2>
                <div class="row g-4">
                    <?php 
                    $u_id = $_SESSION['user_id'];
                    $res_history = mysqli_query($conn, "SELECT * FROM pesanan WHERE id_user = '$u_id' ORDER BY id_pesanan DESC");
                    if (mysqli_num_rows($res_history) > 0):
                        while($h = mysqli_fetch_assoc($res_history)):
                    ?>
                        <div class="col-md-6">
                            <div class="glass-card p-4 card-stat h-100 position-relative">
                                <div class="d-flex justify-content-between mb-3">
                                    <span class="badge bg-primary bg-opacity-10 text-primary">#SK-<?= $h['id_pesanan'] ?></span>
                                    <small class="text-secondary"><?= date('d M Y', strtotime($h['tanggal_pesanan'])) ?></small>
                                </div>
                                <h4 class="fw-bold text-white mb-1"><?= formatRupiah($h['total_bayar']) ?></h4>
                                <p class="small text-secondary mb-3">Status: <span class="text-info"><?= ucfirst($h['status_pesanan']) ?></span></p>
                                <a href="pesanan.php?token=<?= $h['session_token'] ?>" class="btn btn-outline-info w-100 btn-sm rounded-pill">Lacak Pesanan</a>
                            </div>
                        </div>
                    <?php endwhile; else: ?>
                        <div class="text-center py-5">
                            <p class="text-secondary">Anda belum memiliki pesanan.</p>
                            <a href="index.php#menu" class="btn btn-primary-glass px-4">Pesan Sekarang</a>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

    <?php else: ?>
        <div class="text-center py-5" data-aos="zoom-in">
            <div class="glass-card d-inline-block p-5 text-center shadow-lg">
                <i class="mdi mdi-cart-off-outline text-secondary display-1 opacity-25"></i>
                <h3 class="fw-bold text-white mt-4">Pesanan Tidak Ditemukan</h3>
                <p class="text-secondary mb-4">Sepertinya Anda belum memesan atau belum login.</p>
                <a href="index.php#menu" class="btn btn-primary-glass px-5 py-3 rounded-pill fw-bold shadow">Cari Menu Enak</a>
            </div>
        </div>
    <?php endif; ?>
</div>

<style>
    .step-item.active .step-icon { 
        border: 1px solid #38bdf8 !important; 
        background: rgba(56, 189, 248, 0.1); 
        box-shadow: 0 0 15px rgba(56, 189, 248, 0.3); 
    }
    .step-item:not(:last-child)::after { 
        content: ''; position: absolute; left: 20px; top: 41px; width: 2px; height: 35px; background: rgba(255, 255, 255, 0.1); 
    }
    .step-item.active:not(:last-child)::after { 
        background: linear-gradient(to bottom, #38bdf8, rgba(255, 255, 255, 0.1)); 
    }
    .card-stat { transition: 0.3s; border: 1px solid rgba(255,255,255,0.05); }
    .card-stat:hover { transform: translateY(-5px); border-color: #38bdf8; }
</style>

<?php include 'layouts/footer.php'; ?>