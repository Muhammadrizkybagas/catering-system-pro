<?php 
include 'auth.php';
include '../config/database.php';


$limit = 6;
$page = isset($_GET['halaman']) ? (int)$_GET['halaman'] : 1;
$offset = ($page - 1) * $limit;

$filter = isset($_GET['status']) ? query_safe($_GET['status']) : 'Semua';

$where_clause = "";
if ($filter !== 'Semua') {
    $where_clause = " WHERE status_pesanan = '$filter'";
}

$total_data_res = mysqli_query($conn, "SELECT COUNT(*) as total FROM pesanan" . $where_clause);
$total_data = mysqli_fetch_assoc($total_data_res)['total'];
$total_halaman = ceil($total_data / $limit);

$query_sql = "SELECT * FROM pesanan" . $where_clause . " ORDER BY id_pesanan DESC LIMIT $offset, $limit";
$pesanan = mysqli_query($conn, $query_sql);


?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Pesanan Masuk - Suling Kitchen</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@mdi/font@7.2.96/css/materialdesignicons.min.css">
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="css/pesanan.css">

</head>
<body>

<?php include 'layouts/sidebar.php'; ?>

    <div class="main-content">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h3 class="fw-bold mb-0">Pesanan <span class="text-gradient">Masuk</span></h3>
                <p class="text-secondary small">Monitoring pesanan pelanggan</p>
            </div>
            <div class="text-end">
                <span class="badge bg-primary px-3 py-2 rounded-pill shadow-sm">Total Data: <?= $total_data ?></span>
            </div>
        </div>

        <div class="d-flex flex-wrap gap-2 mb-4">
            <?php $statuses = ['Semua', 'pending', 'diproses', 'siap_ambil', 'selesai']; 
                  foreach($statuses as $st): ?>
                <a href="pesanan.php?status=<?= $st ?>" class="btn filter-btn <?= $filter == $st ? 'active' : '' ?>">
                    <?= ucfirst($st == 'pending' ? 'Baru Masuk' : ($st == 'siap_ambil' ? 'Siap Kirim' : ($st == 'diproses' ? 'Dimasak' : $st))) ?>
                </a>
            <?php endforeach; ?>
        </div>

        <div class="row g-4">
            <?php if(mysqli_num_rows($pesanan) > 0): ?>
                <?php while($row = mysqli_fetch_assoc($pesanan)): ?>
                <div class="col-xl-4 col-md-6">
                    <div class="glass-card p-4 order-card">
                        <div class="d-flex justify-content-between align-items-start mb-3">
                            <div>
                                <h6 class="fw-bold mb-0 text-white"><?= $row['nama_pemesan'] ?></h6>
                                <small class="text-secondary"><?= date('d M Y, H:i', strtotime($row['tanggal_pesanan'])) ?></small>
                            </div>
                            <?php 
                                $s = $row['status_pesanan'];
                                $badge_class = ($s == 'pending') ? 'bg-danger' : (($s == 'diproses') ? 'bg-warning text-dark' : (($s == 'siap_ambil') ? 'bg-info text-dark' : 'bg-success'));
                                $s_text = ($s == 'pending') ? 'Baru' : (($s == 'diproses') ? 'Masak' : (($s == 'siap_ambil') ? 'Siap' : 'Selesai'));
                            ?>
                            <span class="status-badge <?= $badge_class ?>"><?= $s_text ?></span>
                        </div>

                        <div class="bg-dark bg-opacity-25 rounded p-3 mb-3">
                            <div class="d-flex justify-content-between small mb-1">
                                <span class="text-secondary">Metode:</span>
                                <span class="text-white"><?= $row['metode_bayar'] ?></span>
                            </div>
                            <div class="d-flex justify-content-between mb-0">
                                <span class="text-secondary small">Total Bayar:</span>
                                <span class="fw-bold text-gradient"><?= formatRupiah($row['total_bayar']) ?></span>
                            </div>
                        </div>

                        <p class="small text-secondary mb-3 text-truncate"><i class="mdi mdi-map-marker me-1 text-danger"></i> <?= $row['alamat_lengkap'] ?></p>

                        <div class="d-flex gap-2">
                            <div class="dropdown flex-grow-1">
                                <button class="btn btn-outline-light btn-sm w-100 dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                    Update Status
                                </button>
                                <ul class="dropdown-menu dropdown-menu-dark shadow-lg">
                                    <li><a class="dropdown-item small" href="update_status.php?id=<?= $row['id_pesanan'] ?>&s=diproses"><i class="mdi mdi-stove me-2"></i>Set: Dimasak</a></li>
                                    <li><a class="dropdown-item small" href="update_status.php?id=<?= $row['id_pesanan'] ?>&s=siap_ambil"><i class="mdi mdi-truck-delivery me-2"></i>Set: Siap Kirim</a></li>
                                    <li><a class="dropdown-item small" href="update_status.php?id=<?= $row['id_pesanan'] ?>&s=selesai"><i class="mdi mdi-check-decagram me-2"></i>Set: Selesai</a></li>
                                </ul>
                            </div>
                            
                            <button onclick="lihatDetail(<?= $row['id_pesanan'] ?>)" class="btn btn-info-detail btn-sm px-3" title="Detail Pesanan">
                                <i class="mdi mdi-information"></i>
                            </button>

                            <a href="https://wa.me/<?= $row['wa_pemesan'] ?>?text=Halo%20<?= $row['nama_pemesan'] ?>,%20kami%20dari%20Suling%20Kitchen..." target="_blank" class="btn btn-wa btn-sm px-3">
                                <i class="mdi mdi-whatsapp"></i>
                            </a>
                            
                            <?php if($row['metode_bayar'] == 'QRIS' && $row['bukti_bayar']): ?>
                                <button onclick="lihatBukti('../assets/img/bukti_bayar/<?= $row['bukti_bayar'] ?>')" class="btn btn-info btn-sm px-3">
                                    <i class="mdi mdi-image"></i>
                                </button>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
                <?php endwhile; ?>
            <?php else: ?>
                <div class="col-12 text-center py-5">
                    <i class="mdi mdi-cart-off-outline display-1 opacity-10"></i>
                    <p class="text-secondary mt-3">Tidak ada pesanan ditemukan.</p>
                </div>
            <?php endif; ?>
        </div>

        <?php if($total_halaman > 1): ?>
        <div class="d-flex justify-content-center gap-2 mt-5 mb-4">
            <?php for($i=1; $i<=$total_halaman; $i++): ?>
                <a href="pesanan.php?halaman=<?= $i ?>&status=<?= $filter ?>" class="page-link-custom <?= $page == $i ? 'active' : '' ?>">
                    <?= $i ?>
                </a>
            <?php endfor; ?>
        </div>
        <?php endif; ?>
    </div>

    <div class="modal fade" id="modalDetail" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content glass-card border-primary">
                <div class="modal-header border-secondary border-opacity-25">
                    <h6 class="modal-title fw-bold text-white"><i class="mdi mdi-information text-info me-2"></i>Rincian Pesanan</h6>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body" id="isiDetail">
                    <div class="text-center py-4">
                        <div class="spinner-border text-info" role="status"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="modalBukti" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content glass-card border-primary">
                <div class="modal-header border-0">
                    <h6 class="modal-title fw-bold">Bukti Pembayaran QRIS</h6>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body text-center">
                    <img id="imgBukti" src="" class="img-fluid rounded shadow border border-secondary border-opacity-25">
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function lihatBukti(src) {
            document.getElementById('imgBukti').src = src;
            new bootstrap.Modal(document.getElementById('modalBukti')).show();
        }

        function lihatDetail(id) {
            const modal = new bootstrap.Modal(document.getElementById('modalDetail'));
            modal.show();
            
            fetch(`get_detail_pesanan.php?id=${id}`)
                .then(response => response.text())
                .then(data => {
                    document.getElementById('isiDetail').innerHTML = data;
                });
        }
    </script>
</body>
</html>