<?php 
include 'auth.php';
include '../config/database.php';


$query_menu = mysqli_query($conn, "SELECT menu.*, kategori.nama_kategori 
                                   FROM menu 
                                   LEFT JOIN kategori ON menu.id_kategori = kategori.id_kategori 
                                   ORDER BY id_menu DESC");
?>

<!DOCTYPE html>
<html lang="id">
<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Paket - Suling Admin</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@mdi/font@7.2.96/css/materialdesignicons.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.4/css/dataTables.bootstrap5.min.css">
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="css/menu.css">

</head>
<body>

    <?php include 'layouts/sidebar.php'; ?>

    <div class="main-content">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h3 class="fw-bold mb-0">Manajemen <span class="text-gradient">Paket Menu</span></h3>
                <p class="text-secondary small">Tambah, edit, atau hapus menu katering Anda.</p>
            </div>
            <a href="menu_tambah.php" class="btn btn-primary-glass px-4">
                <i class="mdi mdi-plus-circle me-1"></i> Tambah Menu
            </a>
        </div>

        <div class="glass-card p-4">
            <div class="table-responsive">
                <table id="tabelMenu" class="table table-hover align-middle">
                    <thead>
                        <tr>
                            <th width="5%">No</th>
                            <th width="10%">Foto</th>
                            <th>Nama Paket</th>
                            <th>Kategori</th>
                            <th>Harga</th>
                            <th width="15%" class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no = 1; while($row = mysqli_fetch_assoc($query_menu)): ?>
                        <tr>
                            <td class="text-secondary small"><?= $no++ ?></td>
                            <td>
                                <img src="../assets/img/uploads/<?= $row['foto'] ?>" class="img-menu" onerror="this.src='https://via.placeholder.com/100?text=Food'">
                            </td>
                            <td>
                                <div class="fw-bold text-white"><?= $row['nama_paket'] ?></div>
                                <small class="text-secondary d-block text-truncate" style="max-width: 200px;"><?= $row['deskripsi'] ?></small>
                            </td>
                            <td>
                                <span class="badge bg-info bg-opacity-10 text-info border border-info border-opacity-25 px-3">
                                    <?= $row['nama_kategori'] ?? 'Umum' ?>
                                </span>
                            </td>
                            <td class="fw-bold text-gradient"><?= formatRupiah($row['harga']) ?></td>
                            <td>
                                <div class="d-flex justify-content-center gap-2">
                                    <a href="menu_edit.php?id=<?= $row['id_menu'] ?>" class="btn btn-sm btn-outline-info" title="Edit">
                                        <i class="mdi mdi-pencil"></i>
                                    </a>
                                    <button onclick="hapusMenu(<?= $row['id_menu'] ?>, '<?= $row['nama_paket'] ?>')" class="btn btn-sm btn-outline-danger" title="Hapus">
                                        <i class="mdi mdi-trash-can-outline"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.4/js/dataTables.bootstrap5.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>

        const urlParams = new URLSearchParams(window.location.search);
            if (urlParams.has('status') && urlParams.get('status') === 'deleted') {
                Swal.fire({
                    icon: 'success',
                    title: 'Terhapus!',
                    text: 'Menu telah berhasil dihapus dari sistem.',
                    background: '#0f172a',
                    color: '#fff',
                    confirmButtonColor: '#ef4444'
                });
                // Bersihkan URL dari parameter status
                window.history.replaceState({}, document.title, window.location.pathname);
            }

        $(document).ready(function() {
            $('#tabelMenu').DataTable({
                "pageLength": 10,
                "language": {
                    "search": "Cari Menu:",
                    "lengthMenu": "Tampilkan _MENU_ data",
                    "zeroRecords": "Menu tidak ditemukan",
                    "info": "Menampilkan halaman _PAGE_ dari _PAGES_",
                    "paginate": {
                        "previous": "<i class='mdi mdi-chevron-left'></i>",
                        "next": "<i class='mdi mdi-chevron-right'></i>"
                    }
                }
            });
        });

        function hapusMenu(id, nama) {
            Swal.fire({
                title: 'Hapus Menu?',
                text: "Menu '" + nama + "' akan dihapus permanen!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#ef4444',
                cancelButtonColor: '#334155',
                confirmButtonText: 'Ya, Hapus!',
                cancelButtonText: 'Batal',
                background: '#0f172a',
                color: '#fff'
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = "menu_hapus.php?id=" + id;
                }
            })
        }
    </script>
</body>
</html>