<?php 
include 'auth.php';
include '../config/database.php';

// Ambil data testimoni
$query_testi = mysqli_query($conn, "SELECT * FROM testimoni ORDER BY id_testi DESC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Testimoni Pelanggan - Suling Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@mdi/font@7.2.96/css/materialdesignicons.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.4/css/dataTables.bootstrap5.min.css">
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="css/testimoni.css">
    
</head>
<body>

    <?php include 'layouts/sidebar.php'; ?>

    <div class="main-content">
        <div class="d-flex justify-content-between align-items-center mb-5">
            <div>
                <h3 class="fw-bold mb-0">Ulasan <span class="text-gradient">Customer</span></h3>
                <p class="text-secondary small">Monitoring testimoni masuk dari pelanggan.</p>
            </div>
        </div>

        <div class="glass-card p-4 shadow">
            <div class="table-responsive">
                <table id="testiTable" class="table table-hover align-middle">
                    <thead>
                        <tr>
                            <th width="5%">No</th>
                            <th width="20%">Nama Customer</th>
                            <th width="15%">Rating</th>
                            <th>Komentar</th>
                            <th width="12%">Tanggal</th>
                            <th width="8%" class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $n = 1; while($row = mysqli_fetch_assoc($query_testi)): ?>
                        <tr>
                            <td class="small text-secondary"><?= $n++ ?></td>
                            <td class="fw-bold"><?= $row['nama_customer'] ?></td>
                            <td>
                                <div class="star-rating">
                                    <?php for($i=1; $i<=5; $i++): ?>
                                        <i class="mdi mdi-star <?= ($i <= $row['rating']) ? 'star-active' : 'star-mute' ?>"></i>
                                    <?php endfor; ?>
                                </div>
                            </td>
                            <td>
                                <p class="mb-0 small text-white-50">"<?= $row['komentar'] ?>"</p>
                            </td>
                            <td class="small text-secondary">
                                <?= date('d/m/Y', strtotime($row['tgl_testi'])) ?>
                            </td>
                            <td class="text-center">
                                <button onclick="hapusTesti(<?= $row['id_testi'] ?>)" class="btn btn-sm btn-outline-danger border-0">
                                    <i class="mdi mdi-trash-can-outline fs-5"></i>
                                </button>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.4/js/dataTables.bootstrap5.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        $(document).ready(function() {
            $('#testiTable').DataTable({
                "pageLength": 10,
                "language": {
                    "search": "Cari:",
                    "lengthMenu": "_MENU_ data",
                }
            });
        });

        function hapusTesti(id) {
            Swal.fire({
                title: 'Hapus Testimoni?',
                text: "Ulasan ini akan hilang dari sistem!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#ef4444',
                cancelButtonColor: '#334155',
                confirmButtonText: 'Ya, Hapus!',
                background: '#0f172a',
                color: '#fff'
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = "testimoni_hapus.php?id=" + id;
                }
            })
        }
    </script>
</body>
</html>