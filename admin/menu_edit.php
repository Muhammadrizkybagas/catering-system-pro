<?php 
include 'auth.php';
include '../config/database.php';
 

$id = $_GET['id'];
$menu_data = mysqli_query($conn, "SELECT * FROM menu WHERE id_menu = '$id'");
$m = mysqli_fetch_assoc($menu_data);

$kategori_query = mysqli_query($conn, "SELECT * FROM kategori ORDER BY nama_kategori ASC");

$success_update = false;

if (isset($_POST['update'])) {
    $nama_paket  = query_safe($_POST['nama_paket']);
    $id_kategori = query_safe($_POST['id_kategori']);
    $harga       = query_safe($_POST['harga']);
    $deskripsi   = query_safe($_POST['deskripsi']);
    
    $foto      = $_FILES['foto']['name'];
    $tmp_name  = $_FILES['foto']['tmp_name'];

    if ($foto != "") {
        $ext       = strtolower(pathinfo($foto, PATHINFO_EXTENSION));
        $nama_baru = "MENU_" . time() . "." . $ext;
        $path      = "../assets/img/uploads/" . $nama_baru;

        if (move_uploaded_file($tmp_name, $path)) {
            if (file_exists("../assets/img/uploads/" . $m['foto'])) {
                unlink("../assets/img/uploads/" . $m['foto']);
            }
            $query = "UPDATE menu SET id_kategori='$id_kategori', nama_paket='$nama_paket', deskripsi='$deskripsi', harga='$harga', foto='$nama_baru' WHERE id_menu='$id'";
        }
    } else {
        $query = "UPDATE menu SET id_kategori='$id_kategori', nama_paket='$nama_paket', deskripsi='$deskripsi', harga='$harga' WHERE id_menu='$id'";
    }

    if (mysqli_query($conn, $query)) {
        $success_update = true;
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Menu - Suling Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@mdi/font@7.2.96/css/materialdesignicons.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="css/menu_edit.css">
    <style>

    </style>
</head>
<body>

    <?php include 'layouts/sidebar.php'; ?>

    <div class="main-content">
        <div class="mb-5">
            <a href="menu_data.php" class="btn btn-sm btn-outline-secondary mb-3"><i class="mdi mdi-arrow-left"></i> Kembali</a>
            <h3 class="fw-bold">Edit <span class="text-gradient">Paket Menu</span></h3>
        </div>

        <form action="" method="POST" enctype="multipart/form-data">
            <div class="row g-4">
                <div class="col-lg-7">
                    <div class="glass-card p-4 shadow">
                        <div class="mb-3">
                            <label class="form-label small text-secondary fw-bold">NAMA PAKET</label>
                            <input type="text" name="nama_paket" class="form-control" value="<?= $m['nama_paket'] ?>" required>
                        </div>
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label small text-secondary fw-bold">KATEGORI</label>
                                <select name="id_kategori" class="form-select" required>
                                    <?php while($kat = mysqli_fetch_assoc($kategori_query)): ?>
                                        <option value="<?= $kat['id_kategori'] ?>" <?= $kat['id_kategori'] == $m['id_kategori'] ? 'selected' : '' ?>>
                                            <?= $kat['nama_kategori'] ?>
                                        </option>
                                    <?php endwhile; ?>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small text-secondary fw-bold">HARGA (RP)</label>
                                <input type="number" name="harga" class="form-control" value="<?= $m['harga'] ?>" required>
                            </div>
                        </div>
                        <div class="mb-0">
                            <label class="form-label small text-secondary fw-bold">DESKRIPSI</label>
                            <textarea name="deskripsi" class="form-control" rows="5" required><?= $m['deskripsi'] ?></textarea>
                        </div>
                    </div>
                </div>

                <div class="col-lg-5">
                    <div class="glass-card p-4 shadow text-center">
                        <label class="form-label small text-secondary fw-bold d-block text-start">FOTO PRODUK</label>
                        <div class="preview-container mb-3" id="dropArea" style="cursor: pointer;">
                            <img src="../assets/img/uploads/<?= $m['foto'] ?>" id="imgPreview">
                        </div>
                        <input type="file" name="foto" id="fileInput" class="form-control form-control-sm" accept="image/*">
                        <p class="text-secondary mt-2" style="font-size: 0.75rem;">Klik gambar atau tombol untuk ganti foto. Kosongkan jika tidak ingin mengubah.</p>
                        
                        <div class="d-grid mt-4">
                            <button type="submit" name="update" class="btn btn-primary-glass py-2">Update Menu</button>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>

    <script>

        <?php if($success_update): ?>
            Swal.fire({
                icon: 'success',
                title: 'Berhasil!',
                text: 'Data menu telah diperbarui.',
                background: '#0f172a',
                color: '#fff',
                confirmButtonColor: '#38bdf8'
            }).then(() => {
                window.location.href = 'menu_data.php';
            });
        <?php endif; ?>

        const fileInput = document.getElementById('fileInput');
        const imgPreview = document.getElementById('imgPreview');
        const dropArea = document.getElementById('dropArea');

        fileInput.addEventListener('change', function() {
            const file = this.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function() {
                    imgPreview.src = reader.result;
                }
                reader.readAsDataURL(file);
            }
        });

        dropArea.addEventListener('click', () => fileInput.click());
    </script>
</body>
</html>