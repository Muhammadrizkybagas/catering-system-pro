<?php 
include 'auth.php';
include '../config/database.php';

$query_user = mysqli_query($conn, "SELECT * FROM users WHERE role = 'admin' ORDER BY id_user DESC");

if (isset($_POST['tambah_admin'])) {
    $nama = query_safe($_POST['nama_lengkap']);
    $user = query_safe($_POST['username']);
    $pass = password_hash($_POST['password'], PASSWORD_DEFAULT); // Enkripsi Password

    $insert = mysqli_query($conn, "INSERT INTO users (nama_lengkap, username, password, role) VALUES ('$nama', '$user', '$pass', 'admin')");
    if ($insert) {
        header("Location: users.php?notif=added");
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Admin - Suling Kitchen</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@mdi/font@7.2.96/css/materialdesignicons.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.4/css/dataTables.bootstrap5.min.css">
    <link rel="stylesheet" href="../assets/css/style.css">
    
</head>
<body>

    <?php include 'layouts/sidebar.php'; ?>

    <div class="main-content">
        <div class="d-flex justify-content-between align-items-center mb-5">
            <div>
                <h3 class="fw-bold mb-0">Manajemen <span class="text-gradient">Admin</span></h3>
                <p class="text-secondary small">Kelola pengguna yang memiliki hak akses dashboard.</p>
            </div>
            <button class="btn btn-primary-glass px-4" data-bs-toggle="modal" data-bs-target="#modalTambah">
                <i class="mdi mdi-account-plus me-1"></i> Tambah Admin
            </button>
        </div>

        <div class="glass-card p-4 shadow">
            <div class="table-responsive">
                <table id="userTable" class="table table-hover align-middle">
                    <thead>
                        <tr>
                            <th width="5%">No</th>
                            <th>Profil</th>
                            <th>Username</th>
                            <th>Role</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $n = 1; while($row = mysqli_fetch_assoc($query_user)): ?>
                        <tr>
                            <td class="text-secondary small"><?= $n++ ?></td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="avatar-circle me-3"><?= strtoupper(substr($row['nama_lengkap'], 0, 1)) ?></div>
                                    <div>
                                        <div class="text-light fw-bold"><?= $row['nama_lengkap'] ?></div>
                                        <small class="text-secondary">ID: #ADM-0<?= $row['id_user'] ?></small>
                                    </div>
                                </div>
                            </td>
                            <td><span class="badge bg-primary border border-secondary border-opacity-25 px-3 py-2"><?= $row['username'] ?></span></td>
                            <td><span class="text-info small"><i class="mdi mdi-shield-check me-1"></i> Administrator</span></td>
                            <td class="text-center">
                                <button onclick="hapusUser(<?= $row['id_user'] ?>)" class="btn btn-sm btn-outline-danger border-0">
                                    <i class="mdi mdi-delete-outline fs-5"></i>
                                </button>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="modal fade" id="modalTambah" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content glass-card border-primary p-2">
                <form method="POST">
                    <div class="modal-header border-0">
                        <h5 class="fw-bold text-white">Tambah <span class="text-gradient">Admin Baru</span></h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="small text-secondary mb-2">Nama Lengkap</label>
                            <input type="text" name="nama_lengkap" class="form-control" placeholder="Contoh: Budi Santoso" required>
                        </div>
                        <div class="mb-3">
                            <label class="small text-secondary mb-2">Username</label>
                            <input type="text" name="username" class="form-control" placeholder="Username untuk login" required>
                        </div>
                        <div class="mb-0">
                            <label class="small text-secondary mb-2">Password</label>
                            <input type="password" name="password" class="form-control" placeholder="Min. 8 Karakter" required>
                        </div>
                    </div>
                    <div class="modal-footer border-0">
                        <button type="submit" name="tambah_admin" class="btn btn-primary-glass w-100 py-2">Simpan Akun</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.4/js/dataTables.bootstrap5.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        $(document).ready(function() {
            $('#userTable').DataTable({
                "pageLength": 10,
                "language": { "search": "Cari Admin:", "lengthMenu": "_MENU_ data" }
            });
            
            // Notifikasi Sukses
            const urlParams = new URLSearchParams(window.location.search);
            if (urlParams.get('notif') === 'added') {
                Swal.fire({ icon: 'success', title: 'Berhasil!', text: 'Admin baru telah ditambahkan.', background: '#0f172a', color: '#fff' });
                window.history.replaceState({}, document.title, window.location.pathname);
            }
        });

        function hapusUser(id) {
            Swal.fire({
                title: 'Hapus Akses?',
                text: "Admin ini tidak akan bisa login lagi!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#ef4444',
                cancelButtonColor: '#334155',
                confirmButtonText: 'Ya, Hapus!',
                background: '#0f172a',
                color: '#fff'
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = "user_hapus.php?id=" + id;
                }
            })
        }
    </script>
</body>
</html>