<?php 
include 'auth.php';
include '../config/database.php';


function getStats($conn, $query) {
    $res = mysqli_query($conn, $query);
    return mysqli_fetch_assoc($res);
}

// Chart Produk
$total_produk  = getStats($conn, "SELECT COUNT(*) as jml FROM menu")['jml'];
$total_pesanan = getStats($conn, "SELECT COUNT(*) as jml FROM pesanan")['jml'];

// Chart Pendapatan
$stats_hari   = getStats($conn, "SELECT SUM(total_bayar) as uang FROM pesanan WHERE DATE(tanggal_pesanan) = CURDATE() AND status_pesanan = 'selesai'");
$stats_minggu = getStats($conn, "SELECT SUM(total_bayar) as uang FROM pesanan WHERE YEARWEEK(tanggal_pesanan, 1) = YEARWEEK(CURDATE(), 1) AND status_pesanan = 'selesai'");
$stats_bulan  = getStats($conn, "SELECT SUM(total_bayar) as uang FROM pesanan WHERE MONTH(tanggal_pesanan) = MONTH(CURDATE()) AND YEAR(tanggal_pesanan) = YEAR(CURDATE()) AND status_pesanan = 'selesai'");

// Chart perminggu
$labels_chart = [];
$data_pendapatan = [];
$data_pesanan = [];

for ($i = 6; $i >= 0; $i--) {
    $tgl = date('Y-m-d', strtotime("-$i days"));
    $labels_chart[] = date('d M', strtotime($tgl));
    
    $q = getStats($conn, "SELECT COUNT(*) as jml, SUM(total_bayar) as uang FROM pesanan WHERE DATE(tanggal_pesanan) = '$tgl' AND status_pesanan = 'selesai'");
    $data_pendapatan[] = (int)($q['uang'] ?? 0);
    $data_pesanan[] = (int)($q['jml'] ?? 0);
}

// Function modal input manual
if (isset($_POST['input_cash'])) {
    $nama_p  = query_safe($_POST['nama_pembeli']);
    $total_p = query_safe($_POST['nominal']);
    $query = "INSERT INTO pesanan (nama_pemesan, wa_pemesan, alamat_lengkap, total_bayar, status_pesanan, metode_bayar, tanggal_pesanan) 
              VALUES ('$nama_p', 'Manual', 'Offline Store', '$total_p', 'selesai', 'Cash', NOW())";
    if (mysqli_query($conn, $query)) {
        echo "<script>alert('Dana Cash Berhasil Dicatat!'); window.location='index.php';</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>

    <meta charset="UTF-8">
    <title>Suling Kitchen - Admin Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@mdi/font@7.2.96/css/materialdesignicons.min.css">
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="css/index.css">

</head>
<body>

<?php include 'layouts/sidebar.php'; ?>

    <div class="main-content">
        <div class="d-flex justify-content-between align-items-center mb-5">
            <div>
                <h3 class="fw-bold text-white mb-0">Laporan <span class="text-gradient">Suling Kitchen</span></h3>
                <p class="text-secondary small">Monitoring pendapatan & volume pesanan secara real-time.</p>
            </div>
            <button class="btn btn-primary-glass px-4 shadow" data-bs-toggle="modal" data-bs-target="#modalCash">
                <i class="mdi mdi-cash-plus me-1"></i> Input Penjualan Cash
            </button>
        </div>

        <div class="row g-4 mb-5">
            <div class="col-md-4">
                <div class="glass-card p-4 card-stat">
                    <div class="d-flex justify-content-between mb-3">
                        <span class="badge bg-primary bg-opacity-10 text-primary">Database</span>
                        <i class="mdi mdi-cart-heart text-secondary"></i>
                    </div>
                    <h5 class="text-secondary small mb-1">Total Pesanan</h5>
                    <h4 class="fw-bold"><?= $total_pesanan ?> <span class="fs-6 fw-normal">Orders</span></h4>
                    <hr class="opacity-10">
                    <p class="mb-0 small text-secondary">Status: <span class="text-info">Aktif</span></p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="glass-card p-4 card-stat border-info border-opacity-25">
                    <div class="d-flex justify-content-between mb-3 align-items-center">
                        <span class="badge bg-success bg-opacity-10 text-success">Pendapatan</span>
                        <i class="mdi mdi-cash-multiple text-info"></i>
                    </div>
                    <h5 class="text-secondary small mb-1">Pendapatan Anda</h5>
                    <h4 class="fw-bold text-gradient" id="inc-val"><?= formatRupiah($stats_hari['uang'] ?? 0) ?></h4>
                    <hr class="opacity-10">
                    <p class="mb-0 small text-secondary" id="inc-label">Total penjualan hari ini</p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="glass-card p-4 card-stat">
                    <div class="d-flex justify-content-between mb-3">
                        <span class="badge bg-warning bg-opacity-10 text-warning">Katalog</span>
                        <i class="mdi mdi-food text-secondary"></i>
                    </div>
                    <h5 class="text-secondary small mb-1">Jumlah Produk</h5>
                    <h4 class="fw-bold"><?= $total_produk ?> <span class="fs-6 fw-normal">Paket</span></h4>
                    <hr class="opacity-10">
                    <p class="mb-0 small text-secondary">Status: <span class="text-success">Tersedia</span></p>
                </div>
            </div>
        </div>

        <div class="row g-4">
            <div class="col-lg-6">
                <div class="glass-card p-4 h-100">
                    <h6 class="fw-bold mb-4"><i class="mdi mdi-chart-line me-2 text-info"></i>Pendapatan Perminggu</h6>
                    <canvas id="incomeChart"></canvas>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="glass-card p-4 h-100">
                    <h6 class="fw-bold mb-4"><i class="mdi mdi-chart-bar me-2 text-primary"></i>Jumlah Pesanan Perminggu</h6>
                    <canvas id="orderChart"></canvas>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="modalCash" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content glass-card border-primary p-2">
                <form method="POST">
                    <div class="modal-header border-0">
                        <h5 class="fw-bold text-white">Input Penjualan <span class="text-gradient">Manual</span></h5>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="small text-secondary">Nama Pembeli</label>
                            <input type="text" name="nama_pembeli" class="form-control bg-dark text-white border-secondary" placeholder="Masukkan nama pembeli..." required>
                        </div>
                        <div class="mb-3">
                            <label class="small text-secondary">Nominal (Rp)</label>
                            <input type="number" name="nominal" class="form-control bg-dark text-white border-secondary" placeholder="Contoh: 50000" required>
                        </div>
                    </div>
                    <div class="modal-footer border-0">
                        <button type="submit" name="input_cash" class="btn btn-primary-glass w-100 py-2">Simpan Penjualan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <?php include 'layouts/footer.php'; ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
    // 1. DATA SWITCHER
    const dStats = {
        h: { v: "<?= formatRupiah($stats_hari['uang'] ?? 0) ?>", l: "Total penjualan hari ini" },
        m: { v: "<?= formatRupiah($stats_minggu['uang'] ?? 0) ?>", l: "Total penjualan minggu ini" },
        b: { v: "<?= formatRupiah($stats_bulan['uang'] ?? 0) ?>", l: "Total penjualan bulan ini" }
    };
    function sw(p) {
        document.getElementById('inc-val').innerText = dStats[p].v;
        document.getElementById('inc-label').innerText = dStats[p].l;
        document.querySelectorAll('.btn-tab').forEach(b => b.classList.remove('active'));
        document.getElementById('b'+p).classList.add('active');
    }

    // 2. LINE CHART - OMZET
    new Chart(document.getElementById('incomeChart').getContext('2d'), {
        type: 'line',
        data: {
            labels: <?= json_encode($labels_chart) ?>,
            datasets: [{
                label: 'Omzet',
                data: <?= json_encode($data_pendapatan) ?>,
                borderColor: '#38bdf8',
                backgroundColor: 'rgba(56, 189, 248, 0.1)',
                fill: true,
                tension: 0.4
            }]
        },
        options: { plugins: { legend: { display: false } }, scales: { y: { grid: { color: 'rgba(255,255,255,0.05)' }, ticks: { color: '#94a3b8' } }, x: { grid: { display: false }, ticks: { color: '#94a3b8' } } } }
    });

    // 3. BAR CHART - PESANAN
    new Chart(document.getElementById('orderChart').getContext('2d'), {
        type: 'bar',
        data: {
            labels: <?= json_encode($labels_chart) ?>,
            datasets: [{
                label: 'Pesanan',
                data: <?= json_encode($data_pesanan) ?>,
                backgroundColor: '#818cf8',
                borderRadius: 5
            }]
        },
        options: { plugins: { legend: { display: false } }, scales: { y: { ticks: { stepSize: 1, color: '#94a3b8' }, grid: { color: 'rgba(255,255,255,0.05)' } }, x: { grid: { display: false }, ticks: { color: '#94a3b8' } } } }
    });
    </script>
</body>
</html>